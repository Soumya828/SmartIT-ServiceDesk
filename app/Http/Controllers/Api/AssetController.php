<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AssetController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $perPage = min(max((int) $request->query('per_page', 20), 10), 100);

        $assets = Asset::with(['location', 'department', 'assignedUserAccount', 'hardwareDetail'])
            ->where(function ($query) use ($user) {
                $query->where('assigned_to', $user->id)
                    ->orWhere('created_by', $user->id);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($assets);
    }

    public function show(Request $request, Asset $asset): JsonResponse
    {
        $user = $request->user();

        abort_unless($asset->assigned_to === $user->id || $asset->created_by === $user->id, 403);

        return response()->json(['data' => $asset->load(['location', 'department', 'assignedUserAccount', 'hardwareDetail', 'networkDetails', 'softwareDetails'])]);
    }
}
