@extends('layouts.app')
@section('title', 'Agent health')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Health monitoring</div>
        <h1>Agent health</h1>
        <p>Track connection state and performance for managed endpoints.</p>
    </div>
</div>

<div class="agent-panel-grid">
    <div class="report-card">
        <span class="report-card-icon">✔</span>
        <span><strong>{{ number_format($healthyAgents) }}</strong><small>Healthy</small></span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">⚠</span>
        <span><strong>{{ number_format($warningAgents) }}</strong><small>Warning</small></span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">✖</span>
        <span><strong>{{ number_format($offlineAgents) }}</strong><small>Offline</small></span>
        <b>↗</b>
    </div>
</div>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Hostname</th>
                    <th>Status</th>
                    <th>Last seen</th>
                    <th>Asset</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentHealth as $agent)
                    <tr>
                        <td><a href="{{ route('agents.show', $agent) }}">{{ $agent->agent_uuid }}</a></td>
                        <td>{{ $agent->hostname ?? '—' }}</td>
                        <td>@include('agents._status-badge', ['status' => $agent->health_state, 'label' => ucfirst($agent->health_state)])</td>
                        <td>{{ $agent->last_seen_at?->diffForHumans() ?? 'Never' }}</td>
                        <td>{{ $agent->asset?->asset_tag ?? '—' }}</td>
                        <td>{{ $agent->asset?->location?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <strong>No health telemetry available</strong>
                            <span>Agents will appear once they have synced heartbeat data.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
