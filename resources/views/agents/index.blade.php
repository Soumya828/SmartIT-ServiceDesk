@extends('layouts.app')
@section('title', 'Agents')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Endpoint inventory</div>
        <h1>Agents</h1>
        <p>Browse managed endpoint agents, filter by health state, platform, location, and version.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('agents.dashboard') }}" class="btn btn-light">Dashboard</a>
        <a href="{{ route('agents.health') }}" class="btn btn-light">Health</a>
        <a href="{{ route('agents.deployment') }}" class="btn btn-primary">Deployment</a>
    </div>
</div>

<div class="agent-filter-grid">
    <div>
        <label class="form-label">Status</label>
        <select class="form-select" name="status" form="agent-filter-form">
            <option value="">All statuses</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Platform</label>
        <select class="form-select" name="platform" form="agent-filter-form">
            <option value="">All platforms</option>
            @foreach($platforms as $platform)
                <option value="{{ $platform }}" @selected(request('platform') === $platform)>{{ $platform }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Location</label>
        <select class="form-select" name="location_id" form="agent-filter-form">
            <option value="">All locations</option>
            @foreach($locations as $location)
                <option value="{{ $location->id }}" @selected(request('location_id') == $location->id)>{{ $location->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Department</label>
        <select class="form-select" name="department_id" form="agent-filter-form">
            <option value="">All departments</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Version</label>
        <input type="text" name="version" class="form-control" form="agent-filter-form" placeholder="e.g. 3.4.1" value="{{ request('version') }}">
    </div>
    <div>
        <label class="form-label">Search</label>
        <input type="search" name="q" class="form-control" form="agent-filter-form" placeholder="Hostname, agent ID, tag or user" value="{{ request('q') }}">
    </div>
</div>

<form id="agent-filter-form" method="GET" action="{{ route('agents.index') }}"></form>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Hostname</th>
                    <th>Status</th>
                    <th>Platform</th>
                    <th>Version</th>
                    <th>Last seen</th>
                    <th>Location</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                    <tr>
                        <td>{{ $agent->agent_uuid }}</td>
                        <td>{{ $agent->hostname ?? '—' }}</td>
                        <td>@include('agents._status-badge', ['status' => $agent->status])</td>
                        <td>{{ $agent->platform ?? '—' }}</td>
                        <td>{{ $agent->version ?? '—' }}</td>
                        <td>{{ $agent->last_seen_at?->diffForHumans() ?? 'Never' }}</td>
                        <td>{{ $agent->asset?->location?->name ?? '—' }}</td>
                        <td><a href="{{ route('agents.show', $agent) }}" class="btn btn-sm btn-light">View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <strong>No agents found</strong>
                            <span>Try a broader search or verify agent registrations.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $agents->links() }}</div>
</div>
@endsection
