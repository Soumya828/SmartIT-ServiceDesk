<?php

namespace App\Services;

use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Services\NotificationService;

class SlaService
{
    public function applyDeadlines(Ticket $ticket): Ticket
    {
        $policy = SlaPolicy::where('priority_id', $ticket->priority_id)->where('is_active', true)->first();
        if (! $policy) {
            return $ticket;
        }

        $base = $ticket->created_at ?: now();
        $ticket->update([
            'response_due_at' => $ticket->response_due_at ?: $base->copy()->addMinutes($policy->response_time_minutes),
            'resolution_due_at' => $ticket->resolution_due_at ?: $base->copy()->addMinutes($policy->resolution_time_minutes),
        ]);

        return $ticket->fresh();
    }

    public function checkTicket(Ticket $ticket): bool
    {
        $ticket = $this->applyDeadlines($ticket);
        $statusIsOpen = $ticket->status && ! $ticket->status->is_closed;
        $responseBreached = ! $ticket->first_response_at && $ticket->response_due_at?->isPast();
        $resolutionBreached = ! $ticket->resolved_at && $ticket->resolution_due_at?->isPast();

        if (! $statusIsOpen || (! $responseBreached && ! $resolutionBreached)) {
            return false;
        }

        if (! $ticket->sla_breached_at) {
            $ticket->update(['sla_breached_at' => now()]);
        }

        $event = $responseBreached && $resolutionBreached ? 'response_and_resolution_breached' : ($responseBreached ? 'response_breached' : 'resolution_breached');
        $exists = $ticket->slaLogs()->where('event', $event)->exists();
        if (! $exists) {
            $elapsed = $resolutionBreached ? $ticket->resolution_due_at->diffInMinutes(now()) : $ticket->response_due_at->diffInMinutes(now());
            $ticket->slaLogs()->create(['event' => $event, 'occurred_at' => now(), 'elapsed_minutes' => $elapsed, 'notes' => 'SLA deadline exceeded.']);
            app(NotificationService::class)->sendToTicketStakeholders($ticket, 'sla_breach', 'SLA breached: ' . $ticket->ticket_number, 'The ' . str_replace('_', ' ', $event) . ' deadline has been exceeded.');
        }

        return true;
    }

}
