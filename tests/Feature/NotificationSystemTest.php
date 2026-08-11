<?php

use App\Models\User;
use App\Notifications\SystemNotification;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('sends database and email-capable system notifications', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'support@example.com']);

    app(NotificationService::class)->sendToUser($user, 'ticket_created', 'New ticket', 'A new ticket was created.');

    Notification::assertSentTo($user, SystemNotification::class, function (SystemNotification $notification) {
        return $notification->eventType === 'ticket_created' && $notification->subject === 'New ticket';
    });
});

it('renders and marks notifications as read', function () {
    $user = User::factory()->create();
    $user->notify(new SystemNotification('agent_offline', 'Agent offline', 'No heartbeat received.'));
    $notification = $user->notifications()->first();

    $this->get(route('notifications.index'))->assertOk()->assertSee('Agent offline');
    $this->get(route('notifications.read', $notification->id))->assertRedirect(route('notifications.index'));
    expect($notification->fresh()->read_at)->not->toBeNull();
});

it('renders an empty notification page when no user exists', function () {
    $this->get(route('notifications.index'))
        ->assertOk()
        ->assertSee('No notifications');
});
