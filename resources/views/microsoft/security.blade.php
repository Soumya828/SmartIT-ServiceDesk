@extends('layouts.app')
@section('title', 'M365 Security Reports')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Security reporting</div><h1>MFA Status</h1><p>Review multi-factor authentication posture across the Entra ID directory.</p></div>
</div>

<div class="panel"><div class="panel-header"><div><h2 class="panel-title">MFA posture</h2><div class="panel-subtitle">Current enrollment and enforcement states</div></div></div>
<div class="table-responsive"><table class="table report-table align-middle"><thead><tr><th>User</th><th>Status</th><th>Updated</th></tr></thead><tbody>@forelse($mfaStatus as $entry)<tr><td>{{ $entry['userPrincipalName'] ?? '—' }}</td><td>{{ ucfirst($entry['state'] ?? 'unknown') }}</td><td>{{ isset($entry['lastUpdatedDateTime']) ? \Carbon\Carbon::parse($entry['lastUpdatedDateTime'])->format('d M Y') : '—' }}</td></tr>@empty<tr><td colspan="3" class="empty-state"><strong>No MFA data found</strong><span>Verify Microsoft Graph reporting permissions.</span></td></tr>@endforelse</tbody></table></div></div>
@endsection
