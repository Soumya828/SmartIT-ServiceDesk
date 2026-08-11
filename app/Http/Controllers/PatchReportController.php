<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patch;

class PatchReportController extends Controller
{
    public function compliance()
    {
        $total = \DB::table('patch_device')->count();
        $applied = \DB::table('patch_device')->where('status','applied')->count();
        $compliance = $total ? round(100 * $applied / $total, 1) : 100;
        $missing = \DB::table('patch_device')->where('status','missing')->count();
        $critical = Patch::where('severity','critical')->count();
        return view('patches.reports.compliance', compact('total','applied','compliance','missing','critical'));
    }
}
