@extends('layouts.app')
@section('title', 'Hardware Inventory')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Hardware inventory</div>
        <h1>Hardware devices</h1>
        <p>Browse hardware inventory from managed assets with compliance summary, policy checks, and history links.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('hardware.inventory.dashboard') }}" class="btn btn-light">Dashboard</a>
        <a href="{{ route('hardware.inventory.reports') }}" class="btn btn-light">Reports</a>
        <a href="{{ route('hardware.index') }}" class="btn btn-primary">Legacy hardware</a>
    </div>
</div>

<div class="report-filter">
    <form method="GET" action="{{ route('hardware.inventory.index') }}">
        <div>
            <label class="form-label">Manufacturer</label>
            <select name="manufacturer" class="form-select">
                <option value="">All manufacturers</option>
                @foreach($manufacturers as $manufacturer)
                    <option value="{{ $manufacturer }}" @selected(request('manufacturer') === $manufacturer)>{{ $manufacturer }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Model</label>
            <select name="model" class="form-select">
                <option value="">All models</option>
                @foreach($models as $model)
                    <option value="{{ $model }}" @selected(request('model') === $model)>{{ $model }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Operating system</label>
            <select name="operating_system" class="form-select">
                <option value="">All operating systems</option>
                @foreach($operatingSystems as $operatingSystem)
                    <option value="{{ $operatingSystem }}" @selected(request('operating_system') === $operatingSystem)>{{ $operatingSystem }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">RAM min (GB)</label>
            <input type="number" name="ram_min" class="form-control" value="{{ request('ram_min') }}" min="0">
        </div>
        <div>
            <label class="form-label">RAM max (GB)</label>
            <input type="number" name="ram_max" class="form-control" value="{{ request('ram_max') }}" min="0">
        </div>
        <div>
            <label class="form-label">Disk min (GB)</label>
            <input type="number" name="disk_min" class="form-control" value="{{ request('disk_min') }}" min="0">
        </div>
        <div>
            <label class="form-label">Disk max (GB)</label>
            <input type="number" name="disk_max" class="form-control" value="{{ request('disk_max') }}" min="0">
        </div>
        <div>
            <label class="form-label">TPM status</label>
            <select name="tpm_status" class="form-select">
                <option value="">Any</option>
                <option value="enabled" @selected(request('tpm_status') === 'enabled')>Enabled</option>
                <option value="disabled" @selected(request('tpm_status') === 'disabled')>Disabled</option>
            </select>
        </div>
        <div>
            <label class="form-label">Compliance</label>
            <select name="compliance_status" class="form-select">
                <option value="">All</option>
                <option value="Compliant" @selected(request('compliance_status') === 'Compliant')>Compliant</option>
                <option value="Non-Compliant" @selected(request('compliance_status') === 'Non-Compliant')>Non-Compliant</option>
            </select>
        </div>
        <div>
            <label class="form-label">Location</label>
            <select name="location_id" class="form-select">
                <option value="">All locations</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected(request('location_id') == $location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select">
                <option value="">All departments</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Search</label>
            <input type="search" name="q" class="form-control" placeholder="Hostname, asset tag, serial" value="{{ request('q') }}">
        </div>
        <div class="report-filter-actions">
            <button class="btn btn-filter" type="submit">Filter</button>
            <a href="{{ route('hardware.inventory.index') }}" class="clear-filter">Reset</a>
        </div>
    </form>
</div>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Asset Tag</th>
                    <th>Hostname</th>
                    <th>Manufacturer</th>
                    <th>Model</th>
                    <th>Serial Number</th>
                    <th>CPU</th>
                    <th>RAM</th>
                    <th>Storage</th>
                    <th>Operating System</th>
                    <th>Last Inventory Scan</th>
                    <th>Compliance Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                    <tr>
                        <td>{{ $asset->asset_tag }}</td>
                        <td>{{ $asset->hostname ?? '—' }}</td>
                        <td>{{ $asset->manufacturer ?? '—' }}</td>
                        <td>{{ $asset->model ?? '—' }}</td>
                        <td>{{ $asset->serial_number ?? '—' }}</td>
                        <td>{{ $asset->hardwareDetail?->cpu ?? '—' }}</td>
                        <td>{{ $asset->hardwareDetail?->ram_mb ? number_format($asset->hardwareDetail->ram_mb / 1024, 1) . ' GB' : '—' }}</td>
                        <td>{{ $asset->hardwareDetail?->disk_total_gb ? $asset->hardwareDetail->disk_total_gb . ' GB' : '—' }}</td>
                        <td>{{ $asset->hardwareDetail?->operating_system ?? '—' }}</td>
                        <td>{{ $asset->hardwareDetail?->updated_at?->format('d M Y, H:i') ?? '—' }}</td>
                        <td>
                            @php
                                $specs = $asset->hardwareDetail?->specifications ?? [];
                                $compliant = isset($specs['tpm_enabled'], $specs['secure_boot_enabled'], $specs['antivirus_status']) && $specs['tpm_enabled'] && $specs['secure_boot_enabled'] && $specs['antivirus_status'] !== 'disabled';
                            @endphp
                            <span class="agent-status-badge {{ $compliant ? 'online' : 'offline' }}">{{ $compliant ? 'Compliant' : 'Non-Compliant' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('hardware.inventory.show', $asset) }}" class="btn btn-sm btn-light">View Details</a>
                            <a href="{{ route('assets.show', $asset) }}" class="btn btn-sm btn-light">View Asset</a>
                            <a href="#" class="btn btn-sm btn-light">Compliance</a>
                            <a href="{{ route('hardware.inventory.history', $asset) }}" class="btn btn-sm btn-light">History</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="empty-state">
                            <strong>No hardware inventory found</strong>
                            <span>Try widening the search or wait for endpoint inventory sync.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $assets->links() }}</div>
</div>
@endsection
