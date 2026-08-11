<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChangeApproval;
use App\Models\ChangeRequest;

class CabController extends Controller
{
    public function index()
    {
        $approvals = ChangeApproval::with('change','approver')->where('decision','pending')->orderBy('created_at')->paginate(30);
        return view('cab.index', compact('approvals'));
    }

    public function decide(Request $request, ChangeApproval $approval)
    {
        $data = $request->validate(['decision' => 'required|in:approved,rejected','comments' => 'nullable|string']);
        $approval->update(['decision' => $data['decision'], 'comments' => $data['comments'] ?? null, 'approver_id' => auth()->id(), 'decided_at' => now()]);
        // update change status
        $change = $approval->change;
        $change->update(['status' => $data['decision'] === 'approved' ? 'approved' : 'rejected']);
        return redirect()->back()->with('success','Decision recorded');
    }
}
