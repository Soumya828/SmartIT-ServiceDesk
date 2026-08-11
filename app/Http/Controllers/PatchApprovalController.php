<?php

namespace App\Http\Controllers;

use App\Models\Patch;
use App\Models\PatchApproval;
use Illuminate\Http\Request;

class PatchApprovalController extends Controller
{
    public function index()
    {
        $approvals = PatchApproval::latest()->paginate(20);
        return view('patches.approvals.index', compact('approvals'));
    }

    public function requestApproval(Request $request, Patch $patch)
    {
        $approval = PatchApproval::create(['patch_id'=>$patch->id,'requested_by'=>auth()->id(),'status'=>'pending']);
        return redirect()->route('patches.show', $patch);
    }

    public function decide(Request $request, PatchApproval $approval)
    {
        $data = $request->validate(['decision'=>'required|in:approved,rejected','notes'=>'nullable|string']);
        $approval->status = $data['decision'];
        $approval->notes = $data['notes'] ?? null;
        $approval->decided_at = now();
        $approval->save();
        return redirect()->back();
    }
}
