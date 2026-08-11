@extends('layouts.app')
@section('title', 'Hardware Dashboard')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Hardware operations</div>
        <h1>Hardware inventory dashboard</h1>
        <p>Monitor device posture, endpoint compliance, and recent inventory activity.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('hardware.inventory.index') }}" class="btn btn-light">Inventory</a>
        <a href="{{ route('hardware.inventory.reports') }}" class="btn btn-light">Reports</a>
        <a href="{{ route('hardware.index') }}" class="btn btn-primary">Legacy view</a>
    </div>
</div>

<div class="report-card-grid">
    <div class="report-card"><span class="report-card-icon">◉</span><span><strong>{{ number_format($totalDevices) }}</strong><small>Total devices</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">💻</span><span><strong>{{ number_format($totalLaptops) }}</strong><small>Total laptops</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">🖥️</span><span><strong>{{ number_format($totalDesktops) }}</strong><small>Total desktops</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">🖧</span><span><strong>{{ number_format($totalServers) }}</strong><small>Total servers</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">🔐</span><span><strong>{{ number_format($tpmEnabled) }}</strong><small>TPM enabled devices</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">🛡️</span><span><strong>{{ number_format($secureBootEnabled) }}</strong><small>Secure Boot enabled</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">⚠️</span><span><strong>{{ number_format($withoutAntivirus) }}</strong><small>Devices without antivirus</small></span><b>↗</b></div>
    <div class="report-card"><span class="report-card-icon">⬆️</span><span><strong>{{ number_format($needsUpgrade) }}</strong><small>Devices needing upgrade</small></span><b>↗</b></div>
</div>

<div class="report-page-heading" style="margin-top:32px;">
    <div>
        <div class="eyebrow">Recent inventory</div>
        <h1>Recently updated devices</h1>
        <p>Latest hardware inventory syncs from managed endpoints.</p>
    </div>
</div>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Asset tag</th>
                    <th>Hostname</th>
                    <th>Manufacturer</th>
                    <th>Model</th>
                    <th>OS</th>
                    <th>Last updated</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentAssets as $asset)
                    <tr>
                        <td><a href="{{ route('hardware.inventory.show', $asset) }}">{{ $asset->asset_tag }}</a></td>
                        <td>{{ $asset->hostname ?? '—' }}</td>
                        <td>{{ $asset->manufacturer ?? '—' }}</td>
                        <td>{{ $asset->model ?? '—' }}</td>
                        <td>{{ $asset->hardwareDetail?->operating_system ?? '—' }}</td>
                        <td>{{ $asset->updated_at?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <strong>No hardware inventory yet</strong>
                            <span>Connected endpoints will appear once they sync hardware data.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
