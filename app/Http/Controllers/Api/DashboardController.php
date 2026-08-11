<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $user = auth()->user();

        $openTickets = Ticket::where(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                ->orWhere('assigned_to', $user->id);
        })->whereHas('status', fn ($query) => $query->where('is_closed', false))->count();

        $slaBreached = Ticket::where(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                ->orWhere('assigned_to', $user->id);
        })->whereHas('slaLogs', fn ($query) => $query->where('event', 'breached'))->count();

        $assets = Asset::where('assigned_to', $user->id)->count();
        $warrantyExpiring = Asset::where('assigned_to', $user->id)
            ->whereNotNull('warranty_expiry_date')
            ->whereBetween('warranty_expiry_date', [now()->toDateString(), now()->addDays(90)->toDateString()])
            ->count();

        return response()->json([
            'data' => [
                'open_tickets' => $openTickets,
                'sla_breached' => $slaBreached,
                'assigned_assets' => $assets,
                'warranty_expiring' => $warrantyExpiring,
            ],
        ]);
    }
}
