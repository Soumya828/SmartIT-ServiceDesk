<?php

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders ticket list, create, and taxonomy pages', function () {
    $this->get(route('tickets.index'))->assertOk();
    $this->get(route('tickets.create'))->assertOk();
    $this->get(route('tickets.options'))->assertOk();
});

it('creates and manages a ticket workflow', function () {
    $requester = User::factory()->create(['name' => 'Requester One']);
    $engineer = User::factory()->create(['name' => 'Engineer One']);
    $category = TicketCategory::firstOrFail();
    $priority = TicketPriority::where('name', 'High')->firstOrFail();
    $open = TicketStatus::where('name', 'Open')->firstOrFail();
    $resolved = TicketStatus::where('name', 'Resolved')->firstOrFail();

    $payload = [
        'subject' => 'VPN access is unavailable',
        'description' => 'The requester cannot connect to the corporate VPN.',
        'requester_id' => $requester->id,
        'assigned_to' => $engineer->id,
        'category_id' => $category->id,
        'priority_id' => $priority->id,
        'status_id' => $open->id,
        'source' => 'portal',
        'impact' => 'high',
        'urgency' => 'high',
        'due_at' => now()->addHours(4)->format('Y-m-d H:i'),
    ];

    $response = $this->post(route('tickets.store'), $payload);
    $ticket = Ticket::firstOrFail();

    $response->assertRedirect(route('tickets.show', $ticket));
    expect($ticket->ticket_number)->toStartWith('INC-')
        ->and($ticket->assigned_to)->toBe($engineer->id);

    $this->get(route('tickets.index', ['search' => 'VPN access']))->assertSee($ticket->ticket_number);
    $this->patch(route('tickets.status', $ticket), ['status_id' => $resolved->id])->assertRedirect();
    expect($ticket->fresh()->resolved_at)->not->toBeNull();

    $this->post(route('tickets.comments.store', $ticket), ['body' => 'Investigating the VPN gateway logs.'])->assertRedirect();
    $this->patch(route('tickets.resolution', $ticket), ['resolution_note' => 'VPN gateway credentials were refreshed.'])->assertRedirect();
    expect($ticket->fresh()->comments)->toHaveCount(1)
        ->and($ticket->fresh()->resolution_note)->toBe('VPN gateway credentials were refreshed.');
});
