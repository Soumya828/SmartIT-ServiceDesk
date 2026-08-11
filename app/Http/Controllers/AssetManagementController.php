<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use App\Models\WarrantyRecord;
use Illuminate\Http\Request;

class AssetManagementController extends Controller
{
    public function index()
    {
        $query = Asset::with(['department', 'location', 'assignedUserAccount']);
        $search = request('search');

        if ($search) {
            $query->where(function ($assetQuery) use ($search) {
                $assetQuery->where('asset_tag', 'like', "%{$search}%")
                    ->orWhere('hostname', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhereHas('assignedUserAccount', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        foreach (['location_id', 'department_id', 'asset_type', 'status'] as $filter) {
            if (request()->filled($filter)) {
                $query->where($filter, request($filter));
            }
        }

        return view('assets.index', [
            'assets' => $query->latest()->paginate(12)->withQueryString(),
            'locations' => Location::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'assetTypes' => Asset::query()->whereNotNull('asset_type')->distinct()->orderBy('asset_type')->pluck('asset_type'),
            'statuses' => Asset::query()->whereNotNull('status')->distinct()->orderBy('status')->pluck('status'),
        ]);
    }

    public function create()
    {
        return view('assets.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $asset = Asset::create($this->validatedData($request));

        return redirect()->route('assets.show', $asset)->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['department', 'location', 'assignedUserAccount', 'hardwareDetail', 'softwareDetails', 'networkDetails', 'assignmentHistories.user', 'assignmentHistories.transferredTo', 'tickets.status', 'changeLogs.changedBy', 'warrantyRecords']);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', array_merge(['asset' => $asset], $this->formOptions()));
    }

    public function update(Request $request, Asset $asset)
    {
        $asset->update($this->validatedData($request, $asset));

        return redirect()->route('assets.show', $asset)->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset moved to the recycle bin.');
    }

    public function storeWarranty(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'provider' => ['nullable', 'string', 'max:255'],
            'warranty_number' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'coverage_details' => ['nullable', 'string'],
        ]);
        $asset->warrantyRecords()->create($data);
        $asset->update(['warranty_expiry_date' => $data['ends_at'], 'updated_by' => auth()->id()]);

        return back()->with('success', 'Warranty record added.');
    }

    public function updateWarranty(Request $request, WarrantyRecord $warrantyRecord)
    {
        $data = $request->validate([
            'provider' => ['nullable', 'string', 'max:255'],
            'warranty_number' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'coverage_details' => ['nullable', 'string'],
        ]);
        $warrantyRecord->update($data);
        $warrantyRecord->asset->update(['warranty_expiry_date' => $data['ends_at'], 'updated_by' => auth()->id()]);

        return back()->with('success', 'Warranty record updated.');
    }

    public function storeAssignment(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'event_type' => ['required', 'in:assigned,returned,transferred,retired'],
            'user_id' => ['nullable', 'exists:users,id'],
            'transferred_to' => ['nullable', 'exists:users,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'notes' => ['nullable', 'string'],
        ]);
        $event = $data['event_type'];
        $newUserId = $event === 'transferred' ? ($data['transferred_to'] ?? null) : ($event === 'assigned' ? ($data['user_id'] ?? null) : null);
        $asset->assignmentHistories()->create(array_merge($data, ['assigned_at' => now(), 'assigned_by' => auth()->id()]));
        $asset->update([
            'assigned_user_id' => $newUserId,
            'assigned_to' => $newUserId,
            'status' => $event === 'retired' ? 'retired' : ($event === 'returned' ? 'in_stock' : ($event === 'transferred' || $event === 'assigned' ? 'assigned' : $asset->status)),
            'department_id' => $data['department_id'] ?? $asset->department_id,
            'location_id' => $data['location_id'] ?? $asset->location_id,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Asset lifecycle event recorded.');
    }

    public function warrantyReport()
    {
        $soon = Asset::query()->whereNotNull('warranty_expiry_date')->whereBetween('warranty_expiry_date', [now()->toDateString(), now()->addDays(30)->toDateString()])->with(['location', 'assignedUserAccount'])->orderBy('warranty_expiry_date')->paginate(20);
        $expired = Asset::whereDate('warranty_expiry_date', '<', now()->toDateString())->count();

        return view('assets.warranty-report', compact('soon', 'expired'));
    }

    private function formOptions(): array
    {
        return [
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'locations' => Location::orderBy('name')->get(['id', 'name']),
        ];
    }

    private function validatedData(Request $request, ?Asset $asset = null): array
    {
        $data = $request->validate([
            'asset_tag' => ['required', 'string', 'max:255', 'unique:assets,asset_tag,' . ($asset?->id ?? 'NULL')],
            'hostname' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', 'unique:assets,serial_number,' . ($asset?->id ?? 'NULL')],
            'asset_type' => ['required', 'string', 'max:100'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'os_name' => ['nullable', 'string', 'max:255'],
            'os_version' => ['nullable', 'string', 'max:255'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'status' => ['required', 'string', 'max:50'],
            'purchase_date' => ['nullable', 'date'],
            'warranty_expiry_date' => ['nullable', 'date', 'after_or_equal:purchase_date'],
            'last_seen_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['name'] = $data['hostname'] ?: $data['asset_tag'];
        $data['created_by'] = $asset?->created_by ?? auth()->id();
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
