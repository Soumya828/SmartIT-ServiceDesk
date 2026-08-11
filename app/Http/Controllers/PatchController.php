<?php

namespace App\Http\Controllers;

use App\Models\Patch;
use Illuminate\Http\Request;

class PatchController extends Controller
{
    public function dashboard()
    {
        $missing = PatchDevice::where('status','missing')->count();
        $critical = Patch::where('severity','critical')->count();
        // Compliance % = applied / total associations
        $total = \DB::table('patch_device')->count();
        $applied = \DB::table('patch_device')->where('status','applied')->count();
        $compliance = $total ? round(100 * $applied / $total, 1) : 100;
        return view('patches.dashboard', compact('missing','critical','compliance'));
    }

    public function index()
    {
        $patches = Patch::latest()->paginate(20);
        return view('patches.index', compact('patches'));
    }

    public function create()
    {
        return view('patches.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['patch_id'=>'required|string','title'=>'required|string','description'=>'nullable|string','severity'=>'nullable|string','product'=>'nullable|string','version'=>'nullable|string','released_at'=>'nullable|date']);
        Patch::create($data);
        return redirect()->route('patches.index');
    }

    public function show(Patch $patch)
    {
        $patch->load('devices');
        return view('patches.show', compact('patch'));
    }
}
