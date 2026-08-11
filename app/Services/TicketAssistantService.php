<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use App\Services\OpenAiClient;
use Illuminate\Support\Collection;

class TicketAssistantService
{
    protected TicketAnalysisEngine $engine;
    protected OpenAiClient $openAi;

    public function __construct(TicketAnalysisEngine $engine, OpenAiClient $openAi)
    {
        $this->engine = $engine;
        $this->openAi = $openAi;
    }

    public function analyze(Ticket $ticket): array
    {
        $insights = $this->generateAiInsights($ticket);

        return array_merge($insights, [
            'categorySuggestion' => $insights['categorySuggestion'] ?? $this->engine->categorize($ticket)?->name,
            'prioritySuggestion' => $insights['prioritySuggestion'] ?? $this->engine->prioritize($ticket)?->name,
            'assigneeSuggestion' => $this->engine->suggestAssignment($ticket),
            'resolutionSuggestions' => $insights['resolutionSuggestions'] ?? $this->engine->suggestResolutions($ticket),
            'similarTickets' => $this->engine->recommendSimilarTickets($ticket),
        ]);
    }

    public function dashboardInsights(int $limit = 3): array
    {
        $candidates = Ticket::with(['requester', 'category', 'priority', 'status'])
            ->whereNull('assigned_to')
            ->whereHas('status', fn ($q) => $q->where('is_closed', false))
            ->latest('created_at')
            ->limit($limit)
            ->get()
            ->map(fn (Ticket $ticket) => [
                'ticket' => $ticket,
                'categorySuggestion' => $this->engine->categorize($ticket)?->name,
                'prioritySuggestion' => $this->engine->prioritize($ticket)?->name,
                'assigneeSuggestion' => $this->engine->suggestAssignment($ticket)?->name,
            ]);

        return [
            'openUnassigned' => Ticket::whereNull('assigned_to')->whereHas('status', fn ($q) => $q->where('is_closed', false))->count(),
            'assignmentCandidates' => $candidates,
        ];
    }

    protected function generateAiInsights(Ticket $ticket): array
    {
        $prompt = $this->buildPrompt($ticket);
        $response = $this->openAi->complete($prompt, ['max_tokens' => 350]);

        if (! $response) {
            return [];
        }

        $parsed = $this->parseAiResponse($response);

        return array_merge([
            'aiResponse' => $response,
            'categorySuggestion' => null,
            'prioritySuggestion' => null,
            'resolutionSuggestions' => [],
        ], $parsed);
    }

    protected function buildPrompt(Ticket $ticket): string
    {
        $currentCategory = $ticket->category?->name ?: 'Uncategorized';
        $currentPriority = $ticket->priority?->name ?: 'Medium';

        return trim(<<<PROMPT
Analyze the ticket text below and provide:
1. A recommended category name matching existing ITSM ticket category names.
2. A recommended priority level (Low, Medium, High, Critical).
3. A suggested engineer or support role title for assignment.
4. Three short resolution suggestions.
5. A short list of keywords to use for finding similar tickets.

Ticket subject: {$ticket->subject}
Ticket description: {$ticket->description}
Current category: {$currentCategory}
Current priority: {$currentPriority}

Provide your answer as JSON with keys: categorySuggestion, prioritySuggestion, assigneeSuggestion, resolutionSuggestions, keywords.
PROMPT
        );
    }

    protected function parseAiResponse(string $response): array
    {
        $json = $this->extractJson($response);

        if (! $json) {
            return [];
        }

        $data = json_decode($json, true);

        return is_array($data) ? [
            'categorySuggestion' => $data['categorySuggestion'] ?? null,
            'prioritySuggestion' => $data['prioritySuggestion'] ?? null,
            'assigneeSuggestion' => $data['assigneeSuggestion'] ?? null,
            'resolutionSuggestions' => $data['resolutionSuggestions'] ?? [],
            'similarKeywords' => $data['keywords'] ?? [],
        ] : [];
    }

    protected function extractJson(string $text): ?string
    {
        if (! str_contains($text, '{')) {
            return null;
        }

        $start = strpos($text, '{');
        $end = strrpos($text, '}');

        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        return substr($text, $start, $end - $start + 1);
    }
}
