<?php

namespace App\Http\Controllers;

use App\Models\RemediationTask;
use App\Models\Vulnerability;
use Illuminate\Http\Request;

class RemediationController extends Controller
{
    public function index()
    {
        $tasks = RemediationTask::latest()->paginate(20);
        return view('vulnerabilities.remediation.index', compact('tasks'));
    }

    public function store(Request $request, Vulnerability $vulnerability)
    {
        $data = $request->validate(['asset_id'=>'nullable|exists:assets,id','action'=>'required|string','assigned_to'=>'nullable|exists:users,id','due_at'=>'nullable|date']);
        $data['vulnerability_id'] = $vulnerability->id;
        RemediationTask::create($data);
        return redirect()->route('vulnerabilities.show', $vulnerability);
    }

    public function update(Request $request, RemediationTask $task)
    {
        $data = $request->validate(['status'=>'required|in:open,in_progress,resolved','resolved_at'=>'nullable|date']);
        $task->update($data);
        return redirect()->back();
    }
}
