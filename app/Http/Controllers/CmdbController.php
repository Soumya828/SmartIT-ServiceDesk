<?php

namespace App\Http\Controllers;

use App\Models\Ci;
use Illuminate\Http\Request;

class CmdbController extends Controller
{
    public function dashboard()
    {
        $ciCount = Ci::count();
        $recent = Ci::orderByDesc('created_at')->limit(6)->get();
        return view('cmdb.dashboard', compact('ciCount','recent'));
    }
}
