@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="asset-page-heading"><div><div class="eyebrow">Activity center</div><h1>Notifications</h1><p>Stay current on tickets, endpoint health, compliance, and SLA events.</p></div><form method="POST" action="{{ route('notifications.read-all') }}">@csrf @method('PATCH')<button class="btn btn-light" type="submit">Mark all as read</button></form></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="notification-page-list">@forelse($notifications ?? [] as $notification)<a href="{{ route('notifications.read', $notification->id) }}" class="notification-page-item {{ $notification->read_at ? '' : 'unread' }}"><span class="notification-page-icon">{{ $notification->read_at ? '○' : '●' }}</span><span><strong>{{ $notification->data['subject'] ?? $notification->type }}</strong><small>{{ $notification->data['message'] ?? '' }}</small><em>{{ $notification->created_at?->diffForHumans() }}</em></span></a>@empty<div class="empty-state"><strong>No notifications</strong><span>New activity will appear here.</span></div>@endforelse</div>
@if(($notifications ?? false))<div class="asset-pagination">{{ $notifications->links() }}</div>@endif
@endsection
