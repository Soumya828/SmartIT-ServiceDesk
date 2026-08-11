<?php

namespace App\Http\Controllers;

use App\Models\Ci;
use Illuminate\Http\Request;

class ImpactController extends Controller
{
    public function show(Ci $ci)
    {
        // simple impact analysis: immediate dependents and their assets
        $ci->load('relationships.related.asset');
        $dependents = $ci->relationships->map(fn($r) => $r->related);
        return view('cmdb.impact.show', compact('ci','dependents'));
    }
}
