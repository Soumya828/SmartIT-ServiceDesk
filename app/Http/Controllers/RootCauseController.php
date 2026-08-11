<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use App\Models\RootCause;
use Illuminate\Http\Request;

class RootCauseController extends Controller
{
    public function store(Request $request, Problem $problem)
    {
        $data = $request->validate(['cause'=>'required|string','analysis'=>'nullable|string']);
        $rc = $problem->rootCauses()->create($data);
        return redirect()->route('problems.show', $problem);
    }

    public function update(Request $request, Problem $problem, RootCause $rootCause)
    {
        $data = $request->validate(['cause'=>'required|string','analysis'=>'nullable|string']);
        $rootCause->update($data);
        return redirect()->route('problems.show', $problem);
    }

    public function destroy(Problem $problem, RootCause $rootCause)
    {
        $rootCause->delete();
        return redirect()->route('problems.show', $problem);
    }
}
