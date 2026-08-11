<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use App\Models\KnownError;
use Illuminate\Http\Request;

class KnownErrorController extends Controller
{
    public function index()
    {
        $knownErrors = KnownError::latest()->paginate(20);
        return view('known_errors.index', compact('knownErrors'));
    }

    public function store(Request $request, Problem $problem = null)
    {
        $data = $request->validate(['error_code'=>'nullable|string','description'=>'nullable|string','workaround'=>'nullable|string']);
        if($problem) $data['problem_id'] = $problem->id;
        KnownError::create($data);
        return redirect()->back();
    }

    public function destroy(KnownError $knownError)
    {
        $knownError->delete();
        return redirect()->back();
    }
}
