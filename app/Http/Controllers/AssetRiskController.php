<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Vulnerability;
use Illuminate\Http\Request;

class AssetRiskController extends Controller
{
    public function report(Asset $asset)
    {
        $vulns = $asset->vulnerabilities()->withPivot('status','detected_at')->get();
        $riskScore = $vulns->sum(fn($v)=> $v->risk_score ?? 0);
        return view('vulnerabilities.asset_report', compact('asset','vulns','riskScore'));
    }
}
