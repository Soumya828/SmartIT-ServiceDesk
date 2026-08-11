<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\AssetAssignmentHistory;

class AssetMovementController extends Controller
{
    public function index()
    {
        $movements = AssetAssignmentHistory::with('asset', 'user', 'assignedBy')->orderByDesc('created_at')->paginate(50);
        return view('assets.movements.index', compact('movements'));
    }

    public function checkOut(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'location_id' => 'nullable|exists:locations,id',
            'notes' => 'nullable|string',
        ]);
        $entry = AssetAssignmentHistory::create(array_merge($data, [
            'asset_id' => $asset->id,
            'assigned_at' => now(),
            'assigned_by' => auth()->id(),
        ]));
        // update asset status and assigned_to
        $asset->update(['status' => 'checked_out', 'assigned_to' => $data['user_id'] ?? null]);
        return redirect()->back()->with('success', 'Asset checked out');
    }

    public function checkIn(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'notes' => 'nullable|string',
        ]);
        $entry = AssetAssignmentHistory::create([
            'asset_id' => $asset->id,
            'returned_at' => now(),
            'assigned_by' => auth()->id(),
            'notes' => $data['notes'] ?? null,
        ]);
        $asset->update(['status' => 'in_stock', 'assigned_to' => null]);
        return redirect()->back()->with('success', 'Asset checked in');
    }
}
