@extends('layouts.app')
@section('title', 'Hardware change history')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Change history</div>
        <h1>{{ $asset->asset_tag }} changes</h1>
        <p>Review hardware, BIOS, CPU, RAM, and OS inventory changes for this device.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('hardware.inventory.show', $asset) }}" class="btn btn-light">Device details</a>
        <a href="{{ route('hardware.inventory.index') }}" class="btn btn-light">Inventory</a>
        <a href="{{ route('hardware.index') }}" class="btn btn-primary">Legacy hardware</a>
    </div>
</div>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Field</th>
                    <th>Old value</th>
                    <th>New value</th>
                    <th>Changed by</th>
                    <th>Source</th>
                </tr>
            </thead>
            <tbody>
                @forelse($changeLogs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('d M Y, H:i') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $log->field)) }}</td>
                        <td>{{ json_decode($log->old_value, true) ? json_encode(json_decode($log->old_value, true), JSON_PRETTY_PRINT) : $log->old_value ?? '—' }}</td>
                        <td>{{ json_decode($log->new_value, true) ? json_encode(json_decode($log->new_value, true), JSON_PRETTY_PRINT) : $log->new_value ?? '—' }}</td>
                        <td>{{ $log->changedBy?->name ?? 'System' }}</td>
                        <td>Agent sync</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <strong>No change history recorded</strong>
                            <span>Hardware changes appear after endpoint inventory syncs.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $changeLogs->links() }}</div>
</div>
@endsection
