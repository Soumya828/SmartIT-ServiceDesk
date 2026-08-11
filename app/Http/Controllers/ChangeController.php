<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChangeRequest;
use App\Models\ChangeApproval;

class ChangeController extends Controller
{
    public function index()
    {
        $changes = ChangeRequest::orderByDesc('created_at')->paginate(30);
        return view('changes.index', compact('changes'));
    }

    public function create()
    {
        return view('changes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'change_type' => 'nullable|string',
            'risk_level' => 'nullable|string',
            'planned_start' => 'nullable|date',
            'planned_end' => 'nullable|date',
            'cab_required' => 'nullable|boolean',
        ]);
        $data['change_number'] = 'CHG-' . strtoupper(uniqid());
        $data['requested_by'] = auth()->id();
        $change = ChangeRequest::create($data + ['status' => 'draft']);
        return redirect()->route('changes.show', $change)->with('success','Change request created');
    }

    public function show(ChangeRequest $change)
    {
        $change->load('approvals','requester','assignee');
        return view('changes.show', compact('change'));
    }

    public function edit(ChangeRequest $change)
    {
        return view('changes.edit', compact('change'));
    }

    public function update(Request $request, ChangeRequest $change)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'change_type' => 'nullable|string',
            'risk_level' => 'nullable|string',
            'planned_start' => 'nullable|date',
            'planned_end' => 'nullable|date',
        ]);
        $change->update($data);
        return redirect()->route('changes.show', $change)->with('success','Change updated');
    }

    public function submitForApproval(ChangeRequest $change)
    {
        $change->update(['status' => 'pending_approval', 'submitted_at' => now()]);
        // create a pending approval entry if CAB required
        if ($change->cab_required) {
            ChangeApproval::create(['change_request_id' => $change->id, 'decision' => 'pending']);
        }
        return redirect()->route('changes.show', $change)->with('success','Change submitted for approval');
    }

    public function close(ChangeRequest $change)
    {
        $change->update(['status' => 'closed', 'closed_at' => now()]);
        return redirect()->route('changes.show', $change)->with('success','Change closed');
    }

    public function calendar()
    {
        $changes = ChangeRequest::whereIn('status', ['approved','scheduled'])->get();
        return view('changes.calendar', compact('changes'));
    }

    public function reports()
    {
        $summary = ChangeRequest::selectRaw('status, count(*) as cnt')->groupBy('status')->get();
        return view('changes.reports', compact('summary'));
    }
}
