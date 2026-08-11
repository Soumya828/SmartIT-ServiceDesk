<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiscoveredDevice;
use App\Models\Asset;

class DiscoveredDeviceController extends Controller
{
    public function index()
    {
        $devices = DiscoveredDevice::with('asset', 'scan')->orderByDesc('last_seen_at')->paginate(50);
        return view('network.discovered', compact('devices'));
    }

    public function addToAsset(Request $request, DiscoveredDevice $device)
    {
        $data = $request->validate(['asset_id' => 'required|exists:assets,id']);
        $asset = Asset::findOrFail($data['asset_id']);
        $device->asset()->associate($asset);
        $device->save();
        return redirect()->back()->with('success', 'Device linked to asset '.$asset->asset_tag);
    }
}
