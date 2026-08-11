<?php

namespace App\Http\Controllers;

use App\Models\Patch;
use App\Models\PatchDeployment;
use App\Models\PatchDeploymentTarget;
use Illuminate\Http\Request;

class PatchDeploymentController extends Controller
{
    public function index()
    {
        $deployments = PatchDeployment::latest()->paginate(20);
        return view('patches.deployments.index', compact('deployments'));
    }

    public function create()
    {
        $patches = Patch::all();
        return view('patches.deployments.create', compact('patches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['patch_id'=>'required|exists:patches,id','scheduled_at'=>'nullable|date','targets'=>'nullable|array','notes'=>'nullable|string']);
        $data['created_by'] = auth()->id();
        $dep = PatchDeployment::create($data);
        foreach($request->input('targets', []) as $deviceId){
            PatchDeploymentTarget::create(['patch_deployment_id'=>$dep->id,'device_id'=>$deviceId]);
        }
        return redirect()->route('patches.deployments.index');
    }

    public function show(PatchDeployment $patchDeployment)
    {
        $patchDeployment->load('targets');
        return view('patches.deployments.show', ['deployment'=>$patchDeployment]);
    }
}
