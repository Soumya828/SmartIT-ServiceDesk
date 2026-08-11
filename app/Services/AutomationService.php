<?php

namespace App\Services;

use App\Models\AgentAlert;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AutomationService
{
    public function createTicketForAlert(AgentAlert $alert): ?Ticket
    {
        $alert->loadMissing('agent.asset');
        $asset = $alert->agent?->asset;
        $event = $this->eventForAlert($alert);
        $rule = $event && $alert->agent ? $this->activeRule($event) : null;

        if (! $rule || ! $asset) {
            return null;
        }

        if ($event === 'agent_offline' && (! $alert->agent->last_seen_at || $alert->agent->last_seen_at->gt(now()->subHours(24)))) {
            return null;
        }

        $key = $event . ':' . $asset->id;
        $openTicket = Ticket::where('automation_key', $key)
            ->whereHas('status', fn ($query) => $query->where('is_closed', false))
            ->first();

        if ($openTicket) {
            return $openTicket;
        }

        $action = $rule->actions()->where('action_type', 'create_ticket')->orderBy('sort_order')->first();
        $configuration = $action?->configuration ?? [];
        $requesterId = User::query()->value('id');

        if (! $requesterId) {
            return null;
        }

        $categoryId = TicketCategory::where('name', $configuration['category'] ?? 'Hardware')->value('id');
        $priorityId = TicketPriority::where('name', $configuration['priority'] ?? 'Medium')->value('id');
        $statusId = TicketStatus::where('name', 'Open')->value('id');
        $subject = str_replace('{hostname}', $asset->hostname ?: $alert->agent->hostname, $configuration['subject'] ?? $alert->title);

        return DB::transaction(function () use ($alert, $asset, $event, $key, $requesterId, $categoryId, $priorityId, $statusId, $subject, $rule) {
            $ticket = Ticket::where('automation_key', $key)
                ->whereHas('status', fn ($query) => $query->where('is_closed', false))
                ->first();

            if ($ticket) {
                return $ticket;
            }

            return Ticket::create([
                'ticket_number' => $this->nextTicketNumber(),
                'automation_key' => $key,
                'subject' => $subject,
                'description' => $this->descriptionFor($alert, $asset),
                'source' => 'monitoring',
                'impact' => 'medium',
                'urgency' => in_array($event, ['security', 'unauthorized_software'], true) ? 'high' : 'medium',
                'requester_id' => $requesterId,
                'assigned_to' => $this->assignedEngineer($rule),
                'asset_id' => $asset->id,
                'category_id' => $categoryId,
                'priority_id' => $priorityId,
                'status_id' => $statusId,
                'created_by' => $requesterId,
                'updated_by' => $requesterId,
            ]);
        });
    }

    private function activeRule(string $event)
    {
        return \App\Models\AutomationRule::with('actions')
            ->where('event', $event)
            ->where('is_active', true)
            ->first();
    }

    private function eventForAlert(AgentAlert $alert): ?string
    {
        return match ($alert->type) {
            'low_disk' => 'low_disk',
            'security' => 'security',
            'agent_offline' => 'agent_offline',
            'unauthorized_software' => 'unauthorized_software',
            'warranty_expiring' => 'warranty_expiring',
            default => null,
        };
    }

    private function descriptionFor(AgentAlert $alert, $asset): string
    {
        return "Automatically created from agent alert.\n\nHost: {$asset->hostname}\nAsset: {$asset->asset_tag}\nAlert: {$alert->title}\nDetails: {$alert->message}";
    }

    private function assignedEngineer($rule): ?int
    {
        $action = $rule->actions->firstWhere('action_type', 'create_ticket');

        return $action?->configuration['assigned_to'] ?? null;
    }

    private function nextTicketNumber(): string
    {
        return 'INC-' . now()->format('Y') . '-' . str_pad((string) ((Ticket::withTrashed()->max('id') ?? 0) + 1), 5, '0', STR_PAD_LEFT);
    }
}
