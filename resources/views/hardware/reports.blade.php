@extends('layouts.app')
@section('title', 'Hardware reports')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Hardware reporting</div>
        <h1>Hardware reports</h1>
        <p>Export hardware inventory, compliance, and utilization reports for ITAM and audit workflows.</p>
    </div>
    <div class="report-actions">
        <button class="btn btn-light" type="button" onclick="window.print()">Print</button>
        <a class="btn btn-light" href="{{ route('hardware.inventory.reports.export', ['format' => 'csv']) }}">Export CSV</a>
        <a class="btn btn-light" href="{{ route('hardware.inventory.reports.export', ['format' => 'json']) }}">Export JSON</a>
    </div>
</div>

<div class="report-card-grid">
    <a class="report-card" href="#hardware-inventory"><span class="report-card-icon">▣</span><span><strong>Hardware Inventory</strong><small>Full inventory overview by device and asset record.</small></span><b>→</b></a>
    <a class="report-card" href="#manufacturer-report"><span class="report-card-icon">🏭</span><span><strong>Devices by manufacturer</strong><small>Breakdown of devices grouped by vendor.</small></span><b>→</b></a>
    <a class="report-card" href="#os-report"><span class="report-card-icon">🖥️</span><span><strong>Devices by OS</strong><small>Operating system distribution across inventory.</small></span><b>→</b></a>
    <a class="report-card" href="#ram-report"><span class="report-card-icon">🧠</span><span><strong>RAM utilization</strong><small>Average and total RAM consumption per device.</small></span><b>→</b></a>
    <a class="report-card" href="#storage-report"><span class="report-card-icon">💾</span><span><strong>Storage summary</strong><small>Total disk capacity, free space, and utilization.</small></span><b>→</b></a>
    <a class="report-card" href="#compliance-report"><span class="report-card-icon">🔒</span><span><strong>Hardware compliance</strong><small>TPM, Secure Boot and antivirus enforcement status.</small></span><b>→</b></a>
</div>

<div class="report-paper" id="hardware-inventory">
    <div class="report-paper-header">
        <div><strong>Hardware inventory</strong><span>Inventory by manufacturer and OS</span></div>
        <small>Generated {{ now()->format('d M Y, H:i') }}</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table">
            <thead><tr><th>Manufacturer</th><th>Device count</th></tr></thead>
            <tbody>
                @foreach($hardwareByManufacturer as $item)
                    <tr><td>{{ $item->manufacturer ?: 'Unknown' }}</td><td>{{ $item->total }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="report-paper" id="os-report" style="margin-top:24px;">
    <div class="report-paper-header">
        <div><strong>Devices by operating system</strong><span>OS distribution across hardware inventory</span></div>
        <small>{{ $hardwareByOs->sum('total') }} devices</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table">
            <thead><tr><th>Operating system</th><th>Device count</th></tr></thead>
            <tbody>
                @foreach($hardwareByOs as $item)
                    <tr><td>{{ $item->operating_system }}</td><td>{{ $item->total }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="report-paper" id="ram-report" style="margin-top:24px;">
    <div class="report-paper-header">
        <div><strong>RAM utilization</strong><span>Aggregate and average memory capacity.</span></div>
        <small>{{ number_format(($ramSummary->total_ram_mb ?? 0) / 1024, 1) }} GB total</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table">
            <thead><tr><th>Devices</th><th>Total RAM</th><th>Average RAM</th></tr></thead>
            <tbody>
                <tr><td>{{ $ramSummary->devices ?? 0 }}</td><td>{{ number_format(($ramSummary->total_ram_mb ?? 0) / 1024, 1) }} GB</td><td>{{ number_format(($ramSummary->average_ram_mb ?? 0) / 1024, 1) }} GB</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="report-paper" id="storage-report" style="margin-top:24px;">
    <div class="report-paper-header">
        <div><strong>Storage summary</strong><span>Total disk capacity across managed devices.</span></div>
        <small>{{ number_format(($storageSummary->total_storage_gb ?? 0), 0) }} GB total</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table">
            <thead><tr><th>Device count</th><th>Total storage</th><th>Average storage</th></tr></thead>
            <tbody>
                <tr><td>{{ $storageSummary->devices ?? 0 }}</td><td>{{ number_format($storageSummary->total_storage_gb ?? 0) }} GB</td><td>{{ number_format($storageSummary->average_storage_gb ?? 0, 0) }} GB</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="report-paper" id="compliance-report" style="margin-top:24px;">
    <div class="report-paper-header">
        <div><strong>Hardware compliance</strong><span>Devices meeting endpoint security requirements.</span></div>
        <small>{{ $complianceCounts }} compliant devices</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table">
            <thead><tr><th>Compliant devices</th></tr></thead>
            <tbody>
                <tr><td>{{ $complianceCounts }}</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="report-paper" id="change-summary" style="margin-top:24px;">
    <div class="report-paper-header">
        <div><strong>Hardware change summary</strong><span>Most frequently updated inventory fields.</span></div>
        <small>Last {{ $recentChanges->count() }} changes</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table">
            <thead><tr><th>Field</th><th>Change count</th></tr></thead>
            <tbody>
                @foreach($changeSummary as $summary)
                    <tr><td>{{ ucfirst(str_replace('_', ' ', $summary->field)) }}</td><td>{{ $summary->total }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="report-paper" id="recent-changes" style="margin-top:24px;">
    <div class="report-paper-header">
        <div><strong>Recent hardware changes</strong><span>Latest inventory updates with owner and asset context.</span></div>
        <small>Most recent change log entries</small>
    </div>
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead><tr><th>Date</th><th>Asset</th><th>Field</th><th>User</th><th>Old</th><th>New</th></tr></thead>
            <tbody>
                @foreach($recentChanges as $change)
                    <tr>
                        <td>{{ $change->created_at?->format('d M Y H:i') }}</td>
                        <td>{{ $change->asset?->asset_tag ?? 'Unknown' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $change->field)) }}</td>
                        <td>{{ $change->changedBy?->name ?? 'System' }}</td>
                        <td>{{ Str::limit($change->old_value, 40) ?: '—' }}</td>
                        <td>{{ Str::limit($change->new_value, 40) ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
