@extends('layouts.app')
@section('title', 'M365 User Sync')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">M365 user sync</div><h1>Entra ID Users</h1><p>Browse the latest Entra ID user records imported from Microsoft Graph.</p></div>
</div>

<div class="panel"><div class="panel-header"><div><h2 class="panel-title">User directory</h2><div class="panel-subtitle">Synchronized identities</div></div></div>
<div class="table-responsive"><table class="table report-table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Username</th><th>Enabled</th></tr></thead><tbody>@forelse($users as $user)<tr><td>{{ $user['displayName'] ?? '—' }}</td><td>{{ $user['mail'] ?? '—' }}</td><td>{{ $user['userPrincipalName'] ?? '—' }}</td><td>{{ $user['accountEnabled'] ? 'Yes' : 'No' }}</td></tr>@empty<tr><td colspan="4" class="empty-state"><strong>No users found</strong><span>Check Microsoft Graph access or sync settings.</span></td></tr>@endforelse</tbody></table></div></div>
@endsection
