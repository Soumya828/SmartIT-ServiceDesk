@extends('layouts.app')
@section('title', 'Agent alerts')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Endpoint alerts</div>
        <h1>Alerts</h1>
        <p>Review active and resolved notifications across all agent endpoints.</p>
    </div>
</div>

<div class="report-filter">
    <form method="GET" action="{{ route('agents.alerts') }}">
        <div>
            <label class="form-label">Severity</label>
            <select name="severity" class="form-select">
                <option value="">All severities</option>
                @foreach($severities as $severity)
                    <option value="{{ $severity }}" @selected(request('severity') === $severity)>{{ $severity }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Search</label>
            <input type="search" name="q" class="form-control" placeholder="Agent hostname or alert message" value="{{ request('q') }}">
        </div>
        <div class="report-filter-actions">
            <button class="btn btn-filter" type="submit">Apply filters</button>
            <a href="{{ route('agents.alerts') }}" class="clear-filter">Reset</a>
        </div>
    </form>
</div>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Severity</th>
                    <th>Title</th>
                    <th>Occurred</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($alerts as $alert)
                    <tr>
                        <td><a href="{{ route('agents.show', $alert->agent) }}">{{ $alert->agent?->hostname ?? $alert->agent?->agent_uuid ?? 'Unassigned' }}</a></td>
                        <td>{{ $alert->severity }}</td>
                        <td>{{ $alert->title }}</td>
                        <td>{{ $alert->occurred_at?->format('d M Y, H:i') ?? 'Unknown' }}</td>
                        <td>{{ $alert->resolved_at ? 'Resolved' : 'Open' }}</td>
                        <td><a href="{{ route('agents.show', $alert->agent) }}" class="btn btn-sm btn-light">Agent</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <strong>No alerts matched</strong>
                            <span>Try a different severity or search phrase.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $alerts->links() }}</div>
</div>
@endsection