<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\SoftwarePackage;
use App\Models\DeploymentTarget;
use Illuminate\Http\Request;

class DeploymentController extends Controller
{
    public function index()
    {
        $deployments = Deployment::latest()->paginate(20);
        return view('deployments.index', compact('deployments'));
    }

    public function create()
    {
        $packages = SoftwarePackage::all();
        return view('deployments.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['software_package_id'=>'required|exists:software_packages,id','policy_id'=>'nullable|exists:deployment_policies,id','scheduled_at'=>'nullable|date','notes'=>'nullable|string','targets'=>'nullable|array']);
        $data['created_by'] = auth()->id();
        $deployment = Deployment::create($data);
        // create targets
        foreach($request->input('targets', []) as $t){
            DeploymentTarget::create(['deployment_id'=>$deployment->id,'target_type'=>'agent','target_id'=>$t]);
        }
        return redirect()->route('deployments.show', $deployment);
    }

    public function show(Deployment $deployment)
    {
        $deployment->load('package','policy','targets.statuses');
        return view('deployments.show', compact('deployment'));
    }
}
