@extends('layouts.app')
@section('title', 'User details')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">User</div>
        <h1>{{ $user->name }}</h1>
        <p>Account details and activity summary.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-light">Edit</a>
        <a href="{{ route('users.index') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="report-paper">
    <div class="panel-header"><strong class="panel-title">Basic information</strong></div>
    <table class="agent-info-table">
        <tr><th>Employee #</th><td>{{ $user->employee_number ?? '—' }}</td></tr>
        <tr><th>Name</th><td>{{ $user->name }}</td></tr>
        <tr><th>Email</th><td>{{ $user->email }}</td></tr>
        <tr><th>Phone</th><td>{{ $user->phone ?? '—' }}</td></tr>
    </table>
</div>

<div class="agent-detail-grid">
    <div class="report-paper">
        <div class="panel-header"><strong class="panel-title">Organization</strong></div>
        <table class="agent-info-table">
            <tr><th>Department</th><td>{{ $user->department?->name ?? '—' }}</td></tr>
                <tr><th>Location</th><td>{{ $user->location?->name ?? '—' }}</td></tr>
        </table>
    </div>

    <div class="report-paper">
        <div class="panel-header"><strong class="panel-title">Access</strong></div>
        <table class="agent-info-table">
            <tr><th>Role</th><td>{{ $user->roles->pluck('name')->join(', ') }}</td></tr>
            <tr><th>Permissions</th><td>{{ $user->getAllPermissions()->pluck('name')->join(', ') }}</td></tr>
            <tr><th>Status</th><td>{{ ucfirst($user->status ?? 'active') }}</td></tr>
        </table>
    </div>
</div>

<div class="report-paper" style="margin-top:16px;">
    <div class="panel-header"><strong class="panel-title">Activity summary</strong></div>
    <table class="agent-info-table">
        <tr><th>Assigned assets</th><td>{{ $assignedAssets->count() }}</td></tr>
        <tr><th>Open tickets</th><td>{{ $openTickets }}</td></tr>
        <tr><th>Closed tickets</th><td>{{ $closedTickets }}</td></tr>
        <tr><th>Last login</th><td>{{ $user->last_login_at?->format('d M Y H:i') ?? '—' }}</td></tr>
        <tr><th>Login count</th><td>{{ $user->login_count ?? 0 }}</td></tr>
    </table>
</div>
@endsection
