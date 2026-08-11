@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Operational report</div>
        <h1>{{ $title }}</h1>
        <p>Generated {{ now()->format('d M Y, H:i') }} · {{ $rows->total() }} records</p>
    </div>
    <div class="report-actions">
        <button class="btn btn-light" type="button" title="Excel export placeholder">⇩ Excel</button>
        <button class="btn btn-light" type="button" title="PDF export placeholder">⇩ PDF</button>
        <button class="btn btn-primary" type="button" onclick="window.print()">⎙ Print</button>
    </div>
</div>

<div class="report-filter">
    <form method="GET" action="{{ route('reports.show', $type) }}">
        <div>
            <label class="form-label">From</label>
            <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
        </div>
        <div>
            <label class="form-label">To</label>
            <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
        </div>
        <div>
            <label class="form-label">Location</label>
            <select name="location_id" class="form-select">
                <option value="">All locations</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected(($filters['location_id'] ?? '') == $location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select">
                <option value="">All departments</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" @selected(($filters['department_id'] ?? '') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="report-filter-actions">
            <button class="btn btn-filter" type="submit">Apply filters</button>
            <a href="{{ route('reports.show', $type) }}" class="clear-filter">Reset</a>
        </div>
    </form>
</div>

<div class="report-paper">
    <div class="report-paper-header">
        <div>
            <strong>SmartIT Service Desk</strong>
            <span>{{ $title }}</span>
        </div>
        <small>Generated {{ now()->format('d M Y, H:i') }}</small>
    </div>

    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    @if($type === 'assets')
                        <th>Asset tag</th>
                        <th>Hostname</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Location</th>
                        <th>Department</th>
                    @elseif($type === 'hardware')
                        <th>Asset</th>
                        <th>Manufacturer / model</th>
                        <th>Operating system</th>
                        <th>CPU</th>
                        <th>RAM</th>
                        <th>Storage</th>
                    @elseif($type === 'software')
                        <th>Software</th>
                        <th>Version</th>
                        <th>Publisher</th>
                        <th>Asset</th>
                        <th>Location</th>
                        <th>Installed</th>
                    @elseif($type === 'tickets' || $type === 'sla')
                        <th>Ticket</th>
                        <th>Subject</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned to</th>
                        <th>{{ $type === 'sla' ? 'Breached at' : 'Created' }}</th>
                    @elseif($type === 'agents')
                        <th>Agent</th>
                        <th>Hostname</th>
                        <th>Status</th>
                        <th>Last seen</th>
                        <th>Asset</th>
                        <th>Location</th>
                    @elseif($type === 'warranty')
                        <th>Asset</th>
                        <th>Hostname</th>
                        <th>Assigned to</th>
                        <th>Location</th>
                        <th>Expiry date</th>
                        <th>Days remaining</th>
                    @else
                        <th>Software</th>
                        <th>Publisher</th>
                        <th>Entitled</th>
                        <th>Installed</th>
                        <th>Remaining</th>
                        <th>Compliance</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        @if($type === 'assets')
                            <td>{{ $row->asset_tag }}</td>
                            <td>{{ $row->hostname ?: '—' }}</td>
                            <td>{{ $row->asset_type }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $row->status)) }}</td>
                            <td>{{ $row->location?->name ?? '—' }}</td>
                            <td>{{ $row->department?->name ?? '—' }}</td>
                        @elseif($type === 'hardware')
                            <td>{{ $row->asset_tag }}</td>
                            <td>{{ trim(($row->manufacturer ?: '') . ' ' . ($row->model ?: '')) ?: '—' }}</td>
                            <td>{{ trim(($row->os_name ?: '') . ' ' . ($row->os_version ?: '')) ?: '—' }}</td>
                            <td>{{ $row->hardwareDetail?->cpu ?: '—' }}</td>
                            <td>{{ $row->hardwareDetail?->ram_mb ? number_format($row->hardwareDetail->ram_mb / 1024, 1).' GB' : '—' }}</td>
                            <td>{{ $row->hardwareDetail?->storage_gb ? $row->hardwareDetail->storage_gb.' GB' : '—' }}</td>
                        @elseif($type === 'software')
                            <td>{{ $row->software_name }}</td>
                            <td>{{ $row->version ?: '—' }}</td>
                            <td>{{ $row->publisher ?: '—' }}</td>
                            <td>{{ $row->asset?->asset_tag ?? '—' }}</td>
                            <td>{{ $row->asset?->location?->name ?? '—' }}</td>
                            <td>{{ $row->installed_at?->format('d M Y') ?? '—' }}</td>
                        @elseif($type === 'tickets' || $type === 'sla')
                            <td>{{ $row->ticket_number }}</td>
                            <td>{{ $row->subject }}</td>
                            <td>{{ $row->priority?->name ?? '—' }}</td>
                            <td>{{ $row->status?->name ?? '—' }}</td>
                            <td>{{ $row->assignedUser?->name ?? 'Unassigned' }}</td>
                            <td>{{ ($type === 'sla' ? $row->sla_breached_at : $row->created_at)?->format('d M Y, H:i') ?? '—' }}</td>
                        @elseif($type === 'agents')
                            <td>{{ $row->agent_uuid }}</td>
                            <td>{{ $row->hostname }}</td>
                            <td>{{ ucfirst($row->status) }}</td>
                            <td>{{ $row->last_seen_at?->format('d M Y, H:i') ?? 'Never' }}</td>
                            <td>{{ $row->asset?->asset_tag ?? '—' }}</td>
                            <td>{{ $row->asset?->location?->name ?? '—' }}</td>
                        @elseif($type === 'warranty')
                            <td>{{ $row->asset_tag }}</td>
                            <td>{{ $row->hostname ?: '—' }}</td>
                            <td>{{ $row->assignedUserAccount?->name ?? 'Unassigned' }}</td>
                            <td>{{ $row->location?->name ?? '—' }}</td>
                            <td>{{ $row->warranty_expiry_date?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $row->warranty_expiry_date ? now()->startOfDay()->diffInDays($row->warranty_expiry_date, false) : '—' }}</td>
                        @else
                            @php($total = $row->total_licenses ?? $row->seats_purchased ?? 0)
                            @php($remaining = $total - $row->installed_count)
                            <td>{{ $row->software_name }}</td>
                            <td>{{ $row->publisher ?: '—' }}</td>
                            <td>{{ $total }}</td>
                            <td>{{ $row->installed_count }}</td>
                            <td>{{ max(0, $remaining) }}</td>
                            <td>{{ $row->status === 'expired' ? 'Expired' : ($remaining < 0 ? 'Over limit' : 'Compliant') }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <strong>No records match these filters</strong>
                            <span>Adjust the date, location, or department selection.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
