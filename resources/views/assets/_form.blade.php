@csrf
<div class="asset-form-grid">
    <div class="asset-form-section"><h2>Identity</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Asset tag <span class="required">*</span></label><input name="asset_tag" value="{{ old('asset_tag', $asset->asset_tag ?? '') }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Asset type <span class="required">*</span></label><select name="asset_type" class="form-select" required><option value="">Select type</option>@foreach (['Laptop', 'Desktop', 'Server', 'Network Device', 'Mobile Device', 'Peripheral'] as $type)<option value="{{ $type }}" @selected(old('asset_type', $asset->asset_type ?? '') === $type)>{{ $type }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Hostname</label><input name="hostname" value="{{ old('hostname', $asset->hostname ?? '') }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Serial number</label><input name="serial_number" value="{{ old('serial_number', $asset->serial_number ?? '') }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Manufacturer</label><input name="manufacturer" value="{{ old('manufacturer', $asset->manufacturer ?? '') }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Model</label><input name="model" value="{{ old('model', $asset->model ?? '') }}" class="form-control"></div>
        </div>
    </div>
    <div class="asset-form-section"><h2>Ownership & status</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Assigned user</label><select name="assigned_user_id" class="form-select"><option value="">Unassigned</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected((string) old('assigned_user_id', $asset->assigned_user_id ?? '') === (string) $user->id)>{{ $user->name }} ({{ $user->email }})</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Status <span class="required">*</span></label><select name="status" class="form-select" required>@foreach (['in_stock' => 'In Stock', 'assigned' => 'Assigned', 'in_repair' => 'In Repair', 'retired' => 'Retired', 'lost' => 'Lost', 'disposed' => 'Disposed'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $asset->status ?? 'in_stock') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select"><option value="">No department</option>@foreach ($departments as $department)<option value="{{ $department->id }}" @selected((string) old('department_id', $asset->department_id ?? '') === (string) $department->id)>{{ $department->name }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Location</label><select name="location_id" class="form-select"><option value="">No location</option>@foreach ($locations as $location)<option value="{{ $location->id }}" @selected((string) old('location_id', $asset->location_id ?? '') === (string) $location->id)>{{ $location->name }}</option>@endforeach</select></div>
        </div>
    </div>
    <div class="asset-form-section"><h2>System & lifecycle</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Operating system</label><input name="os_name" value="{{ old('os_name', $asset->os_name ?? '') }}" class="form-control" placeholder="e.g. Windows 11"></div>
            <div class="col-md-6"><label class="form-label">OS version</label><input name="os_version" value="{{ old('os_version', $asset->os_version ?? '') }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Purchase date</label><input type="date" name="purchase_date" value="{{ old('purchase_date', isset($asset->purchase_date) ? $asset->purchase_date?->format('Y-m-d') : '') }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Warranty expiry</label><input type="date" name="warranty_expiry_date" value="{{ old('warranty_expiry_date', isset($asset->warranty_expiry_date) ? $asset->warranty_expiry_date?->format('Y-m-d') : '') }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Last seen</label><input type="datetime-local" name="last_seen_at" value="{{ old('last_seen_at', isset($asset->last_seen_at) ? $asset->last_seen_at?->format('Y-m-d\TH:i') : '') }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="4">{{ old('notes', $asset->notes ?? '') }}</textarea></div>
        </div>
    </div>
</div>
<div class="asset-form-actions"><a href="{{ route('assets.index') }}" class="btn btn-light">Cancel</a><button type="submit" class="btn btn-primary">{{ $submitLabel }}</button></div>
