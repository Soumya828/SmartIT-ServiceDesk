<?php

namespace App\Http\Controllers;

use App\Models\DeploymentPolicy;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function index()
    {
        $policies = DeploymentPolicy::all();
        return view('deployments.policies.index', compact('policies'));
    }

    public function create()
    {
        return view('deployments.policies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name'=>'required|string','rules'=>'nullable|string','require_approval'=>'boolean']);
        DeploymentPolicy::create($data);
        return redirect()->route('deployments.policies.index');
    }
}
