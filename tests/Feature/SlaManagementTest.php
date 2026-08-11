<?php

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use App\Services\SlaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('applies priority-based response and resolution deadlines', function () {
    $user = User::factory()->create();
    $ticket = Ticket::create([
        'ticket_number' => 'INC-SLA-1', 'subject' => 'SLA test', 'description' => 'Test',
        'requester_id' => $user->id, 'category_id' => TicketCategory::first()->id,
        'priority_id' => TicketPriority::where('name', 'Urgent')->first()->id,
        'status_id' => TicketStatus::where('name', 'Open')->first()->id,
        'source' => 'portal', 'impact' => 'high', 'urgency' => 'high',
    ]);

    app(SlaService::class)->applyDeadlines($ticket);
    $ticket = $ticket->fresh();

    expect($ticket->response_due_at)->not->toBeNull()
        ->and($ticket->resolution_due_at)->not->toBeNull()
        ->and(abs($ticket->response_due_at->diffInMinutes($ticket->created_at)))->toBeLessThanOrEqual(31)
        ->and(abs($ticket->resolution_due_at->diffInMinutes($ticket->created_at)))->toBeLessThanOrEqual(241);
});

it('logs an SLA breach and notifies ticket stakeholders', function () {
    $user = User::factory()->create();
    $ticket = Ticket::create([
        'ticket_number' => 'INC-SLA-2', 'subject' => 'Expired SLA', 'description' => 'Test',
        'requester_id' => $user->id, 'assigned_to' => $user->id, 'category_id' => TicketCategory::first()->id,
        'priority_id' => TicketPriority::where('name', 'High')->first()->id,
        'status_id' => TicketStatus::where('name', 'Open')->first()->id,
        'source' => 'portal', 'impact' => 'high', 'urgency' => 'high',
        'response_due_at' => now()->subHour(), 'resolution_due_at' => now()->addHour(),
    ]);

    expect(app(SlaService::class)->checkTicket($ticket))->toBeTrue()
        ->and($ticket->fresh()->sla_breached_at)->not->toBeNull()
        ->and($ticket->slaLogs()->where('event', 'response_breached')->exists())->toBeTrue()
        ->and(DB::table('notifications')->where('type', 'App\\Notifications\\SystemNotification')->count())->toBe(1);
});
