<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeploymentTarget;
use App\Models\DeploymentStatus;
use Illuminate\Http\Request;

class AgentDeploymentController extends Controller
{
    // Agents poll for pending targets assigned to them (no auto-exec)
    public function poll(Request $request, $agentId)
    {
        $targets = DeploymentTarget::where('target_type', 'agent')
            ->where('target_id', $agentId)
            ->where('status', 'pending')
            ->with('deployment.package')
            ->latest('created_at')
            ->limit(50)
            ->get();

        return response()->json($targets);
    }

    // Agent reports status for a target
    public function reportStatus(Request $request, $targetId)
    {
        $data = $request->validate(['status'=>'required|string','message'=>'nullable|string']);
        $target = DeploymentTarget::findOrFail($targetId);
        $target->status = $data['status'];
        $target->last_message = $data['message'] ?? null;
        $target->save();

        DeploymentStatus::create(['deployment_target_id'=>$target->id,'status'=>$data['status'],'message'=>$data['message'] ?? null,'reported_at'=>now()]);

        return response()->json(['ok'=>true]);
    }
}
