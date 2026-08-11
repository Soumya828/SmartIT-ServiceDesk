@extends('layouts.app')
@section('title', 'Hardware details')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Hardware details</div>
        <h1>{{ $asset->asset_tag }}</h1>
        <p>Detailed hardware inventory, network, security, and compliance information for this device.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('hardware.inventory.index') }}" class="btn btn-light">Inventory</a>
        <a href="{{ route('hardware.inventory.history', $asset) }}" class="btn btn-light">History</a>
        <a href="{{ route('assets.show', $asset) }}" class="btn btn-primary">View asset</a>
    </div>
</div>

<div class="report-paper">
    <div class="panel-header">
        <div>
            <strong class="panel-title">General information</strong>
            <p class="text-muted">Asset, host, and serial details.</p>
        </div>
    </div>
    <table class="agent-info-table">
        <tr><th>Asset tag</th><td>{{ $asset->asset_tag }}</td></tr>
        <tr><th>Hostname</th><td>{{ $asset->hostname ?? '—' }}</td></tr>
        <tr><th>Manufacturer</th><td>{{ $asset->manufacturer ?? '—' }}</td></tr>
        <tr><th>Model</th><td>{{ $asset->model ?? '—' }}</td></tr>
        <tr><th>Serial number</th><td>{{ $asset->serial_number ?? '—' }}</td></tr>
    </table>
</div>

<div class="agent-detail-grid">
    <div class="report-paper">
        <div class="panel-header"><strong class="panel-title">CPU information</strong></div>
        <table class="agent-info-table">
            <tr><th>CPU name</th><td>{{ $asset->hardwareDetail?->cpu ?? '—' }}</td></tr>
            <tr><th>Core count</th><td>{{ $asset->hardwareDetail?->specifications['cpu_cores'] ?? '—' }}</td></tr>
            <tr><th>Thread count</th><td>{{ $asset->hardwareDetail?->specifications['cpu_threads'] ?? '—' }}</td></tr>
        </table>
    </div>

    <div class="report-paper">
        <div class="panel-header"><strong class="panel-title">Memory information</strong></div>
        <table class="agent-info-table">
            <tr><th>Total RAM</th><td>{{ $asset->hardwareDetail?->ram_mb ? number_format($asset->hardwareDetail->ram_mb / 1024, 1) . ' GB' : '—' }}</td></tr>
            <tr><th>RAM slots</th><td>{{ $asset->hardwareDetail?->specifications['ram_slots'] ?? '—' }}</td></tr>
            <tr><th>RAM speed</th><td>{{ $asset->hardwareDetail?->specifications['ram_speed'] ?? '—' }}</td></tr>
        </table>
    </div>
</div>

<div class="report-paper">
    <div class="panel-header"><strong class="panel-title">Storage information</strong></div>
    <table class="agent-info-table">
        <tr><th>Disk name</th><td>{{ $asset->hardwareDetail?->specifications['disk_name'] ?? '—' }}</td></tr>
        <tr><th>Disk type</th><td>{{ $asset->hardwareDetail?->specifications['disk_type'] ?? '—' }}</td></tr>
        <tr><th>Disk capacity</th><td>{{ $asset->hardwareDetail?->disk_total_gb ? $asset->hardwareDetail->disk_total_gb . ' GB' : '—' }}</td></tr>
        <tr><th>Free space</th><td>{{ $asset->hardwareDetail?->disk_free_gb ? $asset->hardwareDetail->disk_free_gb . ' GB' : '—' }}</td></tr>
    </table>
</div>

<div class="report-paper">
    <div class="panel-header"><strong class="panel-title">Network information</strong></div>
    <table class="agent-info-table">
        <tr><th>MAC address</th><td>{{ $asset->networkDetails->first()?->mac_address ?? '—' }}</td></tr>
        <tr><th>IP address</th><td>{{ $asset->networkDetails->first()?->ip_address ?? '—' }}</td></tr>
        <tr><th>Gateway</th><td>{{ $asset->networkDetails->first()?->gateway ?? '—' }}</td></tr>
    </table>
</div>

<div class="report-paper">
    <div class="panel-header"><strong class="panel-title">Security information</strong></div>
    <table class="agent-info-table">
        <tr><th>TPM status</th><td>{{ data_get($asset->hardwareDetail?->specifications, 'tpm_enabled') ? 'Enabled' : 'Disabled' }}</td></tr>
        <tr><th>Secure Boot</th><td>{{ data_get($asset->hardwareDetail?->specifications, 'secure_boot_enabled') ? 'Enabled' : 'Disabled' }}</td></tr>
        <tr><th>Antivirus</th><td>{{ data_get($asset->hardwareDetail?->specifications, 'antivirus_status') ?? 'Unknown' }}</td></tr>
    </table>
</div>
@endsection
