@extends('layouts.app')
@section('title', 'Agent details')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Endpoint details</div>
        <h1>{{ $agent->hostname ?: $agent->agent_uuid }}</h1>
        <p>Preview agent health, asset assignment, network and heartbeat history for this endpoint.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('agents.index') }}" class="btn btn-light">Agent list</a>
        <a href="{{ route('agents.health') }}" class="btn btn-light">Health</a>
        <a href="{{ route('agents.alerts') }}" class="btn btn-primary">Alerts</a>
    </div>
</div>

<div class="agent-detail-grid">
    <section class="report-paper">
        <div class="panel-header">
            <div>
                <strong class="panel-title">Agent overview</strong>
                <p class="text-muted">Current status, last check-in, and deployment record.</p>
            </div>
            @include('agents._status-badge', ['status' => $agent->status])
        </div>

        <table class="agent-info-table">
            <tr><th>Agent ID</th><td>{{ $agent->agent_uuid }}</td></tr>
            <tr><th>Hostname</th><td>{{ $agent->hostname ?? '—' }}</td></tr>
            <tr><th>Version</th><td>{{ $agent->version ?? '—' }}</td></tr>
            <tr><th>Platform</th><td>{{ $agent->platform ?? '—' }}</td></tr>
            <tr><th>Last seen</th><td>{{ $agent->last_seen_at?->format('d M Y, H:i') ?? 'Never' }}</td></tr>
            <tr><th>Asset</th><td>{{ $agent->asset?->asset_tag ? $agent->asset->asset_tag . ' · ' . ($agent->asset->hostname ?: 'No hostname') : 'Unassigned' }}</td></tr>
            <tr><th>Location</th><td>{{ $agent->asset?->location?->name ?? '—' }}</td></tr>
            <tr><th>Department</th><td>{{ $agent->asset?->department?->name ?? '—' }}</td></tr>
        </table>

        <div class="report-paper" style="margin-top:20px;">
            <div class="panel-header">
                <div>
                    <strong class="panel-title">Connectivity snapshot</strong>
                    <p class="text-muted">Latest heartbeat and sync status for the selected agent.</p>
                </div>
            </div>
            <div class="agent-panel-grid" style="grid-template-columns:repeat(2,minmax(160px,1fr)); margin-top:0;">
                <div class="report-card">
                    <span class="report-card-icon">⏱</span>
                    <span><strong>{{ $healthStatus['heartbeat'] }}</strong><small>Last heartbeat</small></span>
                </div>
                <div class="report-card">
                    <span class="report-card-icon">🔄</span>
                    <span><strong>{{ $healthStatus['last_sync'] }}</strong><small>Last sync</small></span>
                </div>
                <div class="report-card">
                    <span class="report-card-icon">📡</span>
                    <span><strong>{{ $healthStatus['connection_status'] }}</strong><small>Connection state</small></span>
                </div>
                <div class="report-card">
                    <span class="report-card-icon">🧭</span>
                    <span><strong>{{ $latestHeartbeat?->ip_address ?? 'Unknown' }}</strong><small>Recent IP address</small></span>
                </div>
            </div>
        </div>

        <div class="report-paper" style="margin-top:20px;">
            <div class="panel-header">
                <div>
                    <strong class="panel-title">Recent alerts</strong>
                    <p class="text-muted">Latest endpoint alerts and resolutions tied to this agent.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table report-table align-middle">
                    <thead>
                        <tr>
                            <th>Severity</th>
                            <th>Title</th>
                            <th>Occurred</th>
                            <th>Resolved</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agentAlerts as $alert)
                            <tr>
                                <td>{{ $alert->severity }}</td>
                                <td>{{ $alert->title }}</td>
                                <td>{{ $alert->occurred_at?->format('d M Y, H:i') ?? 'Unknown' }}</td>
                                <td>{{ $alert->resolved_at?->format('d M Y, H:i') ?? 'Open' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">
                                    <strong>No alerts for this agent</strong>
                                    <span>All recent activity appears clear for this endpoint.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <aside>
        <div class="report-paper">
            <div class="panel-header"><strong class="panel-title">Asset details</strong></div>
            <table class="agent-info-table">
                <tr><th>Asset tag</th><td>{{ $agent->asset?->asset_tag ?? 'Unassigned' }}</td></tr>
                <tr><th>Hostname</th><td>{{ $agent->asset?->hostname ?? '—' }}</td></tr>
                <tr><th>Status</th><td>{{ $agent->asset?->status ? ucfirst(str_replace('_', ' ', $agent->asset->status)) : '—' }}</td></tr>
                <tr><th>Assigned user</th><td>{{ $agent->asset?->assignedUserAccount?->name ?? '—' }}</td></tr>
                <tr><th>OS</th><td>{{ trim(($agent->asset?->os_name ?: '') . ' ' . ($agent->asset?->os_version ?: '')) ?: '—' }}</td></tr>
            </table>
        </div>

        <div class="report-paper" style="margin-top:18px;">
            <div class="panel-header"><strong class="panel-title">Network</strong></div>
            @if($network)
                <table class="agent-info-table">
                    <tr><th>IP</th><td>{{ $network->ip_address ?? '—' }}</td></tr>
                    <tr><th>MAC</th><td>{{ $network->mac_address ?? '—' }}</td></tr>
                    <tr><th>Network</th><td>{{ $network->network_name ?? '—' }}</td></tr>
                </table>
            @else
                <div class="empty-state">No network telemetry available.</div>
            @endif
        </div>

        <div class="report-paper" style="margin-top:18px;">
            <div class="panel-header"><strong class="panel-title">Quick actions</strong></div>
            <div class="agent-action-group">
                <button class="btn btn-light" type="button">Refresh status</button>
                <button class="btn btn-light" type="button">View asset</button>
                <button class="btn btn-primary" type="button">Open alert feed</button>
            </div>
        </div>
    </aside>
</div>
@endsection
