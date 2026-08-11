<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NetworkScan;
use App\Models\DiscoveredDevice;
use Illuminate\Support\Facades\Artisan;

class NetworkDiscoveryController extends Controller
{
    public function dashboard()
    {
        $latestScans = NetworkScan::orderByDesc('created_at')->limit(6)->get();
        $deviceCount = DiscoveredDevice::count();
        return view('network.dashboard', compact('latestScans', 'deviceCount'));
    }

    public function scans()
    {
        $scans = NetworkScan::orderByDesc('created_at')->paginate(20);
        return view('network.scans', compact('scans'));
    }

    public function startScan(Request $request)
    {
        $data = $request->validate(['range' => 'required|string', 'name' => 'nullable|string']);
        // create scan record
        $scan = NetworkScan::create(['name' => $data['name'] ?? null, 'range' => $data['range'], 'performed_by' => auth()->id(), 'started_at' => now()]);

        // run command synchronously for now (best-effort); consider queueing
        Artisan::call('network:scan', ['range' => $data['range'], '--name' => $data['name'] ?? null]);

        return redirect()->route('network.scans.index')->with('success', 'Scan started (may run in foreground).');
    }

    public function ipUtilization()
    {
        // basic IP utilization: group by /24
        $devices = DiscoveredDevice::selectRaw("INET_NTOA((INET_ATON(ip) & 0xFFFFFF00)) as subnet, count(*) as cnt")->groupBy('subnet')->orderByDesc('cnt')->get();
        return view('network.ip_utilization', compact('devices'));
    }
}
