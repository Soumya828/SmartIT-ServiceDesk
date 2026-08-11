<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('tickets.view') || $user->hasPermissionTo('tickets.view-own');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.view')
            || ($user->hasPermissionTo('tickets.view-own') && in_array($ticket->requester_id, [$user->id, $ticket->assigned_to], true));
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('tickets.create');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.manage')
            || ($user->hasPermissionTo('tickets.update-assigned') && $ticket->assigned_to === $user->id);
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.comment')
            || ($user->hasPermissionTo('tickets.comment-own') && $ticket->requester_id === $user->id);
    }

    public function resolve(User $user, Ticket $ticket): bool
    {
        return $user->hasPermissionTo('tickets.manage')
            || ($user->hasPermissionTo('tickets.resolve') && $ticket->assigned_to === $user->id);
    }
}
