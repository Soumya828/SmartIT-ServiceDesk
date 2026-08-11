@extends('layouts.app')
@section('title', 'Agent Dashboard')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Agent operations</div>
        <h1>Agent dashboard</h1>
        <p>Monitor endpoint health, registration status, and active deployments across managed agents.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('agents.index') }}" class="btn btn-light">Agent list</a>
        <a href="{{ route('agents.health') }}" class="btn btn-light">Health</a>
        <a href="{{ route('agents.alerts') }}" class="btn btn-primary">Alerts</a>
    </div>
</div>

<div class="agent-panel-grid">
    <div class="report-card">
        <span class="report-card-icon">◉</span>
        <span>
            <strong>{{ number_format($totalAgents) }}</strong>
            <small>Total agents</small>
        </span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">✔</span>
        <span>
            <strong>{{ number_format($onlineAgents) }}</strong>
            <small>Online agents</small>
        </span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">✖</span>
        <span>
            <strong>{{ number_format($offlineAgents) }}</strong>
            <small>Offline agents</small>
        </span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">⚠</span>
        <span>
            <strong>{{ number_format($unhealthyAgents) }}</strong>
            <small>Unhealthy endpoints</small>
        </span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">⟳</span>
        <span>
            <strong>{{ number_format($last24HourCheckIns) }}</strong>
            <small>Checked in last 24h</small>
        </span>
        <b>↗</b>
    </div>
    <div class="report-card">
        <span class="report-card-icon">⏳</span>
        <span>
            <strong>{{ number_format($pendingRegistration) }}</strong>
            <small>Pending registration</small>
        </span>
        <b>↗</b>
    </div>
</div>

<div class="agent-quick-links">
    <a href="{{ route('agents.index') }}" class="agent-quick-card">
        <h3>Agent list</h3>
        <p>Review individual endpoint details, version, and connection history.</p>
    </a>
    <a href="{{ route('agents.health') }}" class="agent-quick-card">
        <h3>Health monitoring</h3>
        <p>See recent heartbeats and active warning or offline endpoints.</p>
    </a>
    <a href="{{ route('agents.deployment') }}" class="agent-quick-card">
        <h3>Deploy agent</h3>
        <p>Copy installation and configuration guidance for new endpoints.</p>
    </a>
</div>

<div class="report-page-heading" style="margin-top:32px;">
    <div>
        <div class="eyebrow">Recent activity</div>
        <h1>Latest connected agents</h1>
        <p>Agents that most recently checked in to the platform.</p>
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
                    <th>Location</th>
                    <th>Platform</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentAgents as $agent)
                    <tr>
                        <td><a href="{{ route('agents.show', $agent) }}">{{ $agent->agent_uuid }}</a></td>
                        <td>{{ $agent->hostname ?? '—' }}</td>
                        <td>@include('agents._status-badge', ['status' => $agent->status])</td>
                        <td>{{ $agent->last_seen_at?->diffForHumans() ?? 'Never' }}</td>
                        <td>{{ $agent->asset?->location?->name ?? '—' }}</td>
                        <td>{{ $agent->platform ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <strong>No recent agents available</strong>
                            <span>Registered agents will appear here once they connect.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
