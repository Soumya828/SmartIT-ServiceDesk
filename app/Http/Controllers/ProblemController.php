<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use Illuminate\Http\Request;

class ProblemController extends Controller
{
    public function dashboard()
    {
        $open = Problem::where('status','open')->count();
        $inProgress = Problem::where('status','in_progress')->count();
        $resolved = Problem::where('status','resolved')->count();
        return view('problems.dashboard', compact('open','inProgress','resolved'));
    }

    public function index()
    {
        $problems = Problem::latest()->paginate(20);
        return view('problems.index', compact('problems'));
    }

    public function create()
    {
        return view('problems.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'impact'=>'nullable|string',
        ]);
        $data['problem_number'] = 'PRB-'.time();
        $data['created_by'] = auth()->id();
        $p = Problem::create($data);
        return redirect()->route('problems.show', $p);
    }

    public function show(Problem $problem)
    {
        $problem->load('rootCauses','knownErrors');
        return view('problems.show', compact('problem'));
    }

    public function edit(Problem $problem)
    {
        return view('problems.edit', compact('problem'));
    }

    public function update(Request $request, Problem $problem)
    {
        $data = $request->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'impact'=>'nullable|string',
            'status'=>'nullable|string',
            'resolution_summary'=>'nullable|string',
            'resolved_at'=>'nullable|date',
        ]);
        $problem->update($data);
        return redirect()->route('problems.show', $problem);
    }

    public function destroy(Problem $problem)
    {
        $problem->delete();
        return redirect()->route('problems.index');
    }
}
