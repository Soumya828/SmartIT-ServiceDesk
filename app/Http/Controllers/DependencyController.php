<?php

namespace App\Http\Controllers;

use App\Models\Ci;
use Illuminate\Http\Request;

class DependencyController extends Controller
{
    public function show(Ci $ci = null)
    {
        if ($ci) {
            $ci->load('relationships.related');
            return view('cmdb.dependencies.show', compact('ci'));
        }
        $cis = Ci::with('relationships.related')->orderBy('ci_tag')->limit(200)->get();
        return view('cmdb.dependencies.index', compact('cis'));
    }
}
