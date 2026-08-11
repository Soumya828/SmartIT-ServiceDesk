<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketAnalysisEngine
{
    public function categorize(Ticket $ticket): ?TicketCategory
    {
        $text = strtolower($ticket->subject . ' ' . $ticket->description);
        $categories = TicketCategory::where('is_active', true)->get();

        if (Str::contains($text, ['vpn', 'remote access', 'network access'])) {
            return $categories->firstWhere('name', 'Access Request') ?? $categories->firstWhere('name', 'Network');
        }

        if (Str::contains($text, ['email', 'mail', 'outlook'])) {
            return $categories->firstWhere('name', 'Email') ?? $categories->firstWhere('name', 'Access Request');
        }

        if (Str::contains($text, ['software', 'install', 'application', 'license', 'update'])) {
            return $categories->firstWhere('name', 'Software') ?? $categories->firstWhere('name', 'Service Request');
        }

        if (Str::contains($text, ['hardware', 'printer', 'keyboard', 'monitor', 'laptop', 'desktop'])) {
            return $categories->firstWhere('name', 'Hardware') ?? $categories->firstWhere('name', 'Service Request');
        }

        if (Str::contains($text, ['password', 'account', 'access', 'login', 'signin'])) {
            return $categories->firstWhere('name', 'Access Request') ?? $categories->firstWhere('name', 'Service Request');
        }

        return $categories->firstWhere('name', 'Service Request') ?? $categories->first();
    }

    public function prioritize(Ticket $ticket): ?TicketPriority
    {
        $text = strtolower($ticket->subject . ' ' . $ticket->description);
        $priority = TicketPriority::where('name', 'High')->first();
        $medium = TicketPriority::where('name', 'Medium')->first();
        $low = TicketPriority::where('name', 'Low')->first();
        $critical = TicketPriority::where('name', 'Critical')->first();

        if (Str::contains($text, ['critical', 'down', 'outage', 'cannot access', 'failed', 'urgent'])) {
            return $critical ?? $priority ?? $medium;
        }

        if (Str::contains($text, ['important', 'asap', 'soon', 'blocked', 'unable', 'issue'])) {
            return $priority ?? $medium;
        }

        return $medium ?? $low;
    }

    public function suggestAssignment(Ticket $ticket): ?User
    {
        return User::select('users.*', DB::raw('COUNT(tickets.id) as open_tickets'))
            ->leftJoin('tickets', function ($join) {
                $join->on('tickets.assigned_to', '=', 'users.id')
                    ->whereNull('tickets.deleted_at')
                    ->where('tickets.status_id', '!=', DB::raw("(SELECT id FROM ticket_statuses WHERE is_closed = 1 LIMIT 1)"));
            })
            ->groupBy('users.id')
            ->orderBy('open_tickets')
            ->first();
    }

    public function suggestResolutions(Ticket $ticket): array
    {
        $category = $ticket->category?->name ?: $this->categorize($ticket)?->name;

        return match ($category) {
            'Hardware' => [
                'Check physical connections and power status.',
                'Verify device drivers or firmware updates.',
                'Replace the defective component or escalate to hardware support.',
            ],
            'Software' => [
                'Confirm the software version and license availability.',
                'Reinstall or repair the application and verify compatibility.',
                'Review recent changes and roll back if needed.',
            ],
            'Email' => [
                'Verify user mailbox settings and reset credentials if needed.',
                'Check mail server connectivity and account provisioning status.',
                'Confirm email alias access and forwarding settings.',
            ],
            'Access Request', 'VPN', 'Network' => [
                'Validate user identity and access permissions.',
                'Confirm correct group or VPN profile assignment.',
                'Restart the access client and review authentication logs.',
            ],
            default => [
                'Review the ticket details and confirm the reported issue.',
                'Ask the requester for missing information if required.',
                'Escalate to the appropriate support group when necessary.',
            ],
        };
    }

    public function recommendSimilarTickets(Ticket $ticket, int $limit = 5): Collection
    {
        $keywords = $this->extractKeywords($ticket->subject);
        $query = Ticket::where('id', '!=', $ticket->id)
            ->whereHas('status', function ($status) {
                $status->where('is_closed', false);
            })
            ->when($ticket->category_id, fn ($q) => $q->orWhere('category_id', $ticket->category_id))
            ->when($ticket->priority_id, fn ($q) => $q->orWhere('priority_id', $ticket->priority_id));

        foreach ($keywords as $keyword) {
            $query->orWhere('subject', 'like', "%{$keyword}%")->orWhere('description', 'like', "%{$keyword}%");
        }

        return $query->distinct()->limit($limit)->get();
    }

    protected function extractKeywords(string $text): array
    {
        $clean = preg_replace('/[^a-z0-9\s]/i', ' ', strtolower($text));
        $words = array_filter(array_count_values(explode(' ', $clean)), fn ($count, $word) => strlen($word) > 4 && $count > 0, ARRAY_FILTER_USE_BOTH);

        return array_slice(array_keys($words), 0, 5);
    }
}
