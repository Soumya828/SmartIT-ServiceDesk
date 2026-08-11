<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function send(string $eventType, iterable $users, string $subject, string $message, ?string $url = null): void
    {
        $recipients = collect($users)
            ->filter(fn ($user) => $user instanceof User && $user->is_active !== false)
            ->unique('id');

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new SystemNotification($eventType, $subject, $message, $url));
    }

    public function sendToUser(?User $user, string $eventType, string $subject, string $message, ?string $url = null): void
    {
        if ($user) {
            $this->send($eventType, [$user], $subject, $message, $url);
        }
    }

    public function sendToTicketStakeholders($ticket, string $eventType, string $subject, string $message): void
    {
        $ticket->loadMissing(['requester', 'assignedUser']);
        $this->send($eventType, [$ticket->requester, $ticket->assignedUser], $subject, $message, route('tickets.show', $ticket));
    }

    public function teamsWebhookPlaceholder(string $eventType, array $payload = []): void
    {
        // Reserved for an optional Microsoft Teams webhook integration.
    }
}
