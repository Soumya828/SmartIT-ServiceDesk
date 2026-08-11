@extends('layouts.app')
@section('title', 'M365 Dashboard')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">Microsoft 365 health</div><h1>M365 Dashboard</h1><p>Monitor Entra ID sync, license usage, mailbox health, and MFA posture.</p></div>
    <div class="date-pill"><div class="date-line">⌁ &nbsp; {{ now()->format('D, d M Y') }}</div></div>
</div>

<section class="metrics-grid" aria-label="Microsoft 365 summary">
    @php
        $cards = [
            ['Active users', $summary['users'], '👤', 'Entra ID catalog', 'good', '#0f9f98', '#e2f6f3'],
            ['License SKUs', $summary['licenses'], '📦', 'Subscribed plans', '', '#5d83c4', '#e9effa'],
            ['Mailboxes', $summary['mailboxes'], '✉️', 'Exchange inventory', '', '#5d83c4', '#e9effa'],
            ['MFA enforced', $summary['mfa_enforced'], '🔐', 'Strong access', 'good', '#0f9f98', '#e2f6f3'],
            ['MFA enabled', $summary['mfa_enabled'], '✅', 'User coverage', 'good', '#0f9f98', '#e2f6f3'],
            ['MFA disabled', $summary['mfa_disabled'], '⚠️', 'Action required', 'warn', '#e8a23a', '#fff3df'],
            ['Expired SKUs', $summary['expired_licenses'], '⏳', 'Subscription risk', 'danger', '#df6b6b', '#fceaea'],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $icon, $foot, $tone, $accent, $iconBg])
        <article class="metric-card" style="--accent: {{ $accent }}; --icon-bg: {{ $iconBg }}">
            <span class="metric-icon">{{ $icon }}</span><div class="metric-label">{{ $label }}</div>
            <div class="metric-value">{{ number_format($value) }}</div><div class="metric-foot {{ $tone }}">{{ $foot }}</div>
        </article>
    @endforeach
</section>

<section class="dashboard-grid">
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">Entra ID users</h2><div class="panel-subtitle">Most recent synced users</div></div><a class="panel-action" href="{{ route('microsoft.users') }}">View all users →</a></div><div class="table-responsive"><table class="table report-table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Account enabled</th></tr></thead><tbody>@foreach(array_slice($users, 0, 6) as $user)<tr><td>{{ $user['displayName'] ?? '—' }}</td><td>{{ $user['mail'] ?? $user['userPrincipalName'] }}</td><td>{{ $user['accountEnabled'] ? 'Yes' : 'No' }}</td></tr>@endforeach</tbody></table></div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">License summary</h2><div class="panel-subtitle">Subscribed Microsoft 365 SKUs</div></div><a class="panel-action" href="{{ route('microsoft.licenses') }}">View license report →</a></div><div class="horizontal-bars">@foreach(array_slice($licenses, 0, 5) as $sku)<div><div class="hbar-label"><span>{{ $sku['skuPartNumber'] ?? ($sku['prepaidUnits']['enabled'] ?? 'Unknown') }}</span><b>{{ $sku['consumedUnits'] ?? 0 }}/{{ $sku['prepaidUnits']['enabled'] ?? 0 }}</b></div><div class="hbar-track"><div class="hbar-fill" style="width: {{ max(12, min(100, ($sku['prepaidUnits']['enabled'] ? (($sku['consumedUnits'] ?? 0) / $sku['prepaidUnits']['enabled'] * 100) : 0))) }}%"></div></div></div>@endforeach</div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">MFA status</h2><div class="panel-subtitle">Recent authentication posture</div></div><a class="panel-action" href="{{ route('microsoft.security') }}">View security report →</a></div><div class="table-responsive"><table class="table report-table align-middle"><thead><tr><th>User</th><th>Status</th><th>Last updated</th></tr></thead><tbody>@foreach(array_slice($mfaStatus, 0, 6) as $entry)<tr><td>{{ $entry['userPrincipalName'] ?? '—' }}</td><td>{{ ucfirst($entry['state'] ?? 'unknown') }}</td><td>{{ isset($entry['lastUpdatedDateTime']) ? \Carbon\Carbon::parse($entry['lastUpdatedDateTime'])->format('d M Y') : '—' }}</td></tr>@endforeach</tbody></table></div></article>
</section>
@endsection
