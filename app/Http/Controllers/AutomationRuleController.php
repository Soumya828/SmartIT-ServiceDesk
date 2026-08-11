<?php

namespace App\Http\Controllers;

use App\Models\AutomationRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AutomationRuleController extends Controller
{
    public function index()
    {
        return view('automation-rules.index', ['rules' => AutomationRule::with('actions')->orderBy('id')->get()]);
    }

    public function toggle(Request $request, AutomationRule $automationRule): RedirectResponse
    {
        $automationRule->update(['is_active' => ! $automationRule->is_active, 'updated_by' => $request->user()?->id]);

        return back()->with('success', $automationRule->is_active ? 'Automation rule enabled.' : 'Automation rule disabled.');
    }
}
