@extends('layouts.app')
@section('title', $asset->asset_tag)
@section('content')
<div class="asset-page-heading">
    <div>
        <div class="eyebrow">Asset details</div>
        <h1>{{ $asset->asset_tag }}</h1>
        <p>{{ $asset->hostname ?: 'No hostname' }} · {{ $asset->asset_type }}</p>
    </div>
    <div class="asset-heading-actions">
        <a href="{{ route('warranty-report') }}" class="btn btn-light">Warranty report</a>
        <a href="{{ route('assets.qr.show', $asset) }}" class="btn btn-outline-secondary">QR</a>
        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary">✎ Edit asset</a>
        <a href="{{ route('assets.index') }}" class="btn btn-light">All assets</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="detail-summary">
    <div>
        <span class="detail-kicker">Status</span>
        <strong><span class="asset-status status-{{ $asset->status }}">{{ ucfirst(str_replace('_', ' ', $asset->status)) }}</span></strong>
    </div>
    <div>
        <span class="detail-kicker">Assigned to</span>
        <strong>{{ $asset->assignedUserAccount?->name ?? 'Unassigned' }}</strong>
    </div>
    <div>
        <span class="detail-kicker">Location</span>
        <strong>{{ $asset->location?->name ?? '—' }}</strong>
    </div>
    <div>
        <span class="detail-kicker">Last seen</span>
        <strong>{{ $asset->last_seen_at?->format('d M Y, H:i') ?? 'Never' }}</strong>
    </div>
</div>

<div class="detail-grid">
    <section class="detail-panel">
        <div class="detail-panel-heading"><h2>Basic asset details</h2></div>
        <dl class="detail-list">
            <div><dt>Asset tag</dt><dd>{{ $asset->asset_tag }}</dd></div>
            <div><dt>Hostname</dt><dd>{{ $asset->hostname ?: '—' }}</dd></div>
            <div><dt>Serial number</dt><dd>{{ $asset->serial_number ?: '—' }}</dd></div>
            <div><dt>Type</dt><dd>{{ $asset->asset_type }}</dd></div>
            <div><dt>Manufacturer</dt><dd>{{ $asset->manufacturer ?: '—' }}</dd></div>
            <div><dt>Model</dt><dd>{{ $asset->model ?: '—' }}</dd></div>
            <div><dt>Operating system</dt><dd>{{ trim(($asset->os_name ?: '') . ' ' . ($asset->os_version ?: '')) ?: '—' }}</dd></div>
            <div><dt>Department</dt><dd>{{ $asset->department?->name ?? '—' }}</dd></div>
            <div><dt>Purchase date</dt><dd>{{ $asset->purchase_date?->format('d M Y') ?? '—' }}</dd></div>
            <div><dt>Notes</dt><dd>{{ $asset->notes ?: '—' }}</dd></div>
        </dl>
    </section>

    <section class="detail-panel">
        <div class="detail-panel-heading"><h2>Hardware details</h2></div>
        @if($asset->hardwareDetail)
            <dl class="detail-list">
                <div><dt>CPU</dt><dd>{{ $asset->hardwareDetail->cpu ?: '—' }}</dd></div>
                <div><dt>Memory</dt><dd>{{ $asset->hardwareDetail->ram_mb ? number_format($asset->hardwareDetail->ram_mb / 1024, 1).' GB' : '—' }}</dd></div>
                <div><dt>Storage</dt><dd>{{ $asset->hardwareDetail->storage_gb ? $asset->hardwareDetail->storage_gb.' GB' : '—' }}</dd></div>
                <div><dt>BIOS version</dt><dd>{{ $asset->hardwareDetail->bios_version ?: '—' }}</dd></div>
            </dl>
        @else
            <div class="empty-state">No hardware telemetry has been synced for this asset.</div>
        @endif
    </section>

    <section class="detail-panel">
        <div class="detail-panel-heading"><h2>Software list</h2>
            <span>{{ $asset->softwareDetails->count() + $asset->softwareInstallations->count() }} records</span>
        </div>
        @if($asset->softwareDetails->isNotEmpty() || $asset->softwareInstallations->isNotEmpty())
            <div class="related-list">
                @foreach($asset->softwareDetails as $software)
                    <div><strong>{{ $software->software_name }}</strong><small>{{ $software->version ?: 'Version unknown' }}</small></div>
                @endforeach
                @foreach($asset->softwareInstallations as $software)
                    <div><strong>{{ $software->software_name }}</strong><small>{{ $software->version ?: 'Version unknown' }}</small></div>
                @endforeach
            </div>
        @else
            <div class="empty-state">No software inventory records found.</div>
        @endif
    </section>

    <section class="detail-panel">
        <div class="detail-panel-heading"><h2>Network details</h2></div>
        @forelse($asset->networkDetails as $network)
            <dl class="detail-list">
                <div><dt>IP address</dt><dd>{{ $network->ip_address ?: '—' }}</dd></div>
                <div><dt>MAC address</dt><dd>{{ $network->mac_address ?: '—' }}</dd></div>
                <div><dt>Network</dt><dd>{{ $network->network_name ?: '—' }}</dd></div>
            </dl>
        @empty
            <div class="empty-state">No network details have been synced.</div>
        @endforelse
    </section>

    <section class="detail-panel detail-panel-wide">
        <div class="detail-panel-heading"><h2>Related tickets</h2><span>{{ $asset->tickets->count() }} tickets</span></div>
        @if($asset->tickets->isNotEmpty())
            <div class="related-list">
                @foreach($asset->tickets as $ticket)
                    <div><strong>{{ $ticket->ticket_number }} · {{ $ticket->subject }}</strong><small>{{ $ticket->status?->name ?? 'Unknown status' }}</small></div>
                @endforeach
            </div>
        @else
            <div class="empty-state">No tickets are linked to this asset.</div>
        @endif
    </section>

    <section class="detail-panel">
        <div class="detail-panel-heading"><h2>Change logs</h2></div>
        @if($asset->changeLogs->isNotEmpty())
            <div class="related-list">
                @foreach($asset->changeLogs as $log)
                    <div><strong>{{ $log->field }}</strong><small>{{ $log->changedBy?->name ?? 'System' }} · {{ $log->created_at?->format('d M Y, H:i') }}</small></div>
                @endforeach
            </div>
        @else
            <div class="empty-state">No change logs recorded.</div>
        @endif
    </section>

    <section class="detail-panel">
        <div class="detail-panel-heading"><h2>Warranty details</h2><button class="btn btn-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#warrantyForm">Add or update</button></div>
        @if($asset->warrantyRecords->isNotEmpty())
            <dl class="detail-list">
                @foreach($asset->warrantyRecords as $warranty)
                    <div><dt>Provider</dt><dd>{{ $warranty->provider ?: '—' }}</dd></div>
                    <div><dt>Coverage ends</dt><dd>{{ $warranty->ends_at?->format('d M Y') ?? '—' }}</dd></div>
                    <div><dt>Coverage</dt><dd>{{ $warranty->coverage_details ?: '—' }}</dd></div>
                @endforeach
            </dl>
        @else
            <div class="empty-state">No warranty record has been added.</div>
        @endif

        <div class="collapse mt-3" id="warrantyForm">
            <form method="POST" action="{{ route('assets.warranty.store', $asset) }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4"><input name="provider" class="form-control" placeholder="Provider"></div>
                    <div class="col-md-4"><input name="warranty_number" class="form-control" placeholder="Warranty number"></div>
                    <div class="col-md-4"><input name="ends_at" type="date" class="form-control" required></div>
                    <div class="col-12"><textarea name="coverage_details" class="form-control" placeholder="Coverage details"></textarea></div>
                </div>
                <button class="btn btn-primary btn-sm mt-2" type="submit">Add warranty record</button>
            </form>
        </div>
    </section>

    <section class="detail-panel detail-panel-wide">
        <div class="detail-panel-heading"><h2>Assignment history</h2></div>
        @if($asset->assignmentHistories->isNotEmpty())
            <div class="related-list">
                @foreach($asset->assignmentHistories as $history)
                    <div><strong>{{ ucfirst($history->event_type) }} · {{ $history->user?->name ?? $history->transferredTo?->name ?? 'Unassigned' }}</strong><small>{{ $history->assigned_at?->format('d M Y') }} · {{ $history->notes ?: 'No notes' }}</small></div>
                @endforeach
            </div>
        @else
            <div class="empty-state">No assignment changes recorded.</div>
        @endif

        <form method="POST" action="{{ route('assets.assignments.store', $asset) }}" class="lifecycle-form mt-3">
            @csrf
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label">Lifecycle event</label>
                    <select name="event_type" class="form-select">
                        <option value="assigned">Assign</option>
                        <option value="returned">Return</option>
                        <option value="transferred">Transfer</option>
                        <option value="retired">Retire</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-select">
                        <option value="">Select user</option>
                        @foreach(\App\Models\User::orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Notes</label>
                    <input name="notes" class="form-control">
                </div>
            </div>
            <button class="btn btn-primary mt-2" type="submit">Record event</button>
        </form>
    </section>
</div>

@endsection
