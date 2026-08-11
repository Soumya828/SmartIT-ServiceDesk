<?php

namespace App\Http\Controllers;

use App\Services\MicrosoftGraphService;
use Illuminate\Http\Request;

class Microsoft365Controller extends Controller
{
    public function __construct(protected MicrosoftGraphService $graph)
    {
    }

    public function dashboard()
    {
        $users = $this->graph->users(['$top' => 50]);
        $licenses = $this->graph->licenses();
        $mailboxes = $this->graph->mailboxes(['$top' => 50]);
        $mfaStatus = $this->graph->mfaStatus();

        $summary = [
            'users' => count($users),
            'licenses' => count($licenses),
            'mailboxes' => count($mailboxes),
            'mfa_enforced' => collect($mfaStatus)->where('state', 'enforced')->count(),
            'mfa_enabled' => collect($mfaStatus)->where('state', 'enabled')->count(),
            'mfa_disabled' => collect($mfaStatus)->where('state', 'disabled')->count(),
            'expired_licenses' => collect($licenses)->filter(fn ($item) => ! empty($item['prepaidUnits']['enabled']) && $item['prepaidUnits']['enabled'] <= ($item['consumedUnits'] ?? 0))->count(),
        ];

        return view('microsoft.dashboard', compact('summary', 'users', 'licenses', 'mailboxes', 'mfaStatus'));
    }

    public function syncUsers()
    {
        $users = $this->graph->users(['$top' => 200]);

        return view('microsoft.users', compact('users'));
    }

    public function licenses()
    {
        $licenses = $this->graph->licenses();

        return view('microsoft.licenses', compact('licenses'));
    }

    public function security()
    {
        $mfaStatus = $this->graph->mfaStatus();

        return view('microsoft.security', compact('mfaStatus'));
    }
}
