@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    @php
        $hour = now()->hour;
        if ($hour >= 5 && $hour < 12) {
            $greeting = 'Good morning';
        } elseif ($hour === 12) {
            $greeting = 'Good noon';
        } elseif ($hour > 12 && $hour < 17) {
            $greeting = 'Good afternoon';
        } elseif ($hour >= 17 && $hour < 21) {
            $greeting = 'Good evening';
        } else {
            $greeting = 'Good night';
        }
    @endphp
    <div><div class="eyebrow">Operations overview</div><h1>{{ $greeting }}, Admin</h1><p>Here is the latest pulse of your IT environment.</p></div>
    <div class="date-pill"><div class="date-line">⌁ &nbsp; {{ now()->format('D, d M Y') }}</div></div>
</div>

<section class="metrics-grid" aria-label="IT operations summary">
    @php
        $cards = [
            ['Total Assets', $metrics['total_assets'], '▣', 'Inventory coverage', 'good', '#0f9f98', '#e2f6f3'],
            ['Asset Value', '$' . number_format($metrics['asset_value']), '💰', 'Estimated replacement', 'good', '#0f9f98', '#e2f6f3'],
            ['Open Tickets', $metrics['open_tickets'], '▤', 'Across all queues', '', '#5d83c4', '#e9effa'],
            ['SLA Compliance', $metrics['sla_compliance'] . '%', '✔', 'Target adherence', 'good', '#0f9f98', '#e2f6f3'],
            ['MTTR', $metrics['mttr_display'], '⏱', 'Average resolution', '', '#5d83c4', '#e9effa'],
            ['Warranty Expiry', $metrics['warranty_expiring'], '▱', 'Next 90 days', 'warn', '#e8a23a', '#fff3df'],
            ['Compliance Score', $metrics['compliance_score'] . '%', '🛡', 'Endpoint posture', 'good', '#0f9f98', '#e2f6f3'],
            ['Security Score', $metrics['security_score'] . '%', '🔒', 'Threat posture', 'good', '#0f9f98', '#e2f6f3'],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $icon, $foot, $tone, $accent, $iconBg])
        <article class="metric-card" style="--accent: {{ $accent }}; --icon-bg: {{ $iconBg }}">
            <span class="metric-icon">{{ $icon }}</span><div class="metric-label">{{ $label }}</div>
            <div class="metric-value">{{ $value }}</div><div class="metric-foot {{ $tone }}">{{ $foot }}</div>
        </article>
    @endforeach
</section>

<section class="dashboard-grid">
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">Ticket status summary</h2><div class="panel-subtitle">Current distribution across all tickets</div></div><a class="panel-action" href="{{ route('tickets.index') }}">View tickets →</a></div><div class="donut-wrap"><div class="donut"><div class="donut-center">{{ $metrics['open_tickets'] + $metrics['resolved_tickets'] }}<small>Total</small></div></div><div class="legend-list">@forelse ($statusSummary->take(4) as $status)<div class="legend-row"><span class="legend-name"><i style="--color: {{ $loop->index === 0 ? '#13a69c' : ($loop->index === 1 ? '#6b8bc5' : '#f1ba61') }}"></i>{{ $status->name }}</span><b>{{ $status->total }}</b></div>@empty<div class="panel-subtitle">Ticket statuses will appear here once tickets are created.</div>@endforelse</div></div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">Assets by location</h2><div class="panel-subtitle">Top locations by managed assets</div></div><a class="panel-action" href="{{ route('assets.index') }}">Manage assets →</a></div><div class="horizontal-bars">@forelse ($assetsByLocation as $location)<div><div class="hbar-label"><span>{{ $location->name }}</span><b>{{ $location->total }}</b></div><div class="hbar-track"><div class="hbar-fill" style="width: {{ max(12, min(100, $location->total / max(1, $assetsByLocation->max('total')) * 100)) }}%"></div></div></div>@empty<div class="panel-subtitle">Asset locations will appear here once inventory is assigned.</div>@endforelse</div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">Monthly ticket trend</h2><div class="panel-subtitle">Tickets opened vs resolved</div></div><span class="panel-action">Last 6 months</span></div><div class="chart-stage"><div class="chart-grid"></div><div class="chart-y">@foreach ([100, 75, 50, 25, 0] as $tick)<span>{{ $tick }}</span>@endforeach</div><div class="chart-bars">@foreach ($ticketTrend['opened'] as $index => $opened)<div class="bar-set"><i class="bar" style="height: {{ max(8, min(100, round($opened / $ticketTrend['max'] * 100))) }}%" title="Opened: {{ $opened }}"></i><i class="bar alt" style="height: {{ max(8, min(100, round($ticketTrend['resolved'][$index] / $ticketTrend['max'] * 100))) }}%" title="Resolved: {{ $ticketTrend['resolved'][$index] }}"></i></div>@endforeach</div><div class="chart-x">@foreach ($ticketTrend['labels'] as $label)<span>{{ $label }}</span>@endforeach</div></div><div class="legend"><span><i style="--color:#0f9f98"></i>Opened</span><span><i style="--color:#b6d9d6"></i>Resolved</span></div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">Assets by operating system</h2><div class="panel-subtitle">Detected across endpoint inventory</div></div><a class="panel-action" href="{{ route('hardware.index') }}">See inventory →</a></div><div class="horizontal-bars">@forelse ($assetsByOs as $os)<div><div class="hbar-label"><span>{{ $os->name }}</span><b>{{ $os->total }}</b></div><div class="hbar-track"><div class="hbar-fill" style="width: {{ max(12, min(100, $os->total / max(1, $assetsByOs->max('total')) * 100)) }}%; background:#6b8bc5"></div></div></div>@empty<div class="panel-subtitle">Operating system data will appear here once agent inventory syncs.</div>@endforelse</div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">AI Ticket Assistant</h2><div class="panel-subtitle">Suggested assignments for open tickets</div></div><a class="panel-action" href="{{ route('tickets.index') }}">View tickets →</a></div><div class="assistant-panel"><div class="assistant-summary"><strong>{{ $assistantInsights['openUnassigned'] }}</strong> unassigned open tickets</div>@if($assistantInsights['assignmentCandidates']->count())<div class="assistant-suggestions">@foreach($assistantInsights['assignmentCandidates'] as $candidate)<div class="assistant-card"><div><strong>{{ $candidate['ticket']->ticket_number }}</strong> · {{ $candidate['ticket']->subject }}</div><div>Suggested assignee: <strong>{{ $candidate['assigneeSuggestion'] ?? 'Auto-assign' }}</strong></div><div>Category: <strong>{{ $candidate['categorySuggestion'] ?? 'N/A' }}</strong></div><div>Priority: <strong>{{ $candidate['prioritySuggestion'] ?? 'N/A' }}</strong></div></div>@endforeach</div>@else<div class="panel-subtitle">No unassigned tickets available for suggestion.</div>@endif</div></article>
    <article class="panel"><div class="panel-header"><div><h2 class="panel-title">Software compliance</h2><div class="panel-subtitle">License and installation health</div></div><a class="panel-action" href="{{ route('software.index') }}">Review status →</a></div><div class="compliance"><div class="compliance-ring"><div class="compliance-value">88%<small>Compliant</small></div></div><div class="compliance-list"><div class="compliance-item"><i class="tiny-dot" style="--color:#0f9f98"></i>Compliant <b>88%</b></div><div class="compliance-item"><i class="tiny-dot" style="--color:#e8a23a"></i>Expiring soon <b>7%</b></div><div class="compliance-item"><i class="tiny-dot" style="--color:#df6b6b"></i>Unlicensed <b>5%</b></div></div></div></article>
</section>
@endsection
