<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Asset;
use App\Models\Ticket;
use App\Services\TicketAssistantService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = Cache::remember('dashboard.metrics', now()->addSeconds(30), function () {
            $statusCounts = Ticket::join('ticket_statuses', 'tickets.status_id', '=', 'ticket_statuses.id')
                ->select('ticket_statuses.name', 'ticket_statuses.is_closed', DB::raw('count(*) as total'))
                ->groupBy('ticket_statuses.name', 'ticket_statuses.is_closed')
                ->get();

            return [
                'total_assets' => Asset::count(),
                'asset_value' => $this->estimateAssetValue(),
                'open_tickets' => $statusCounts->where('is_closed', false)->sum('total'),
                'sla_compliance' => $this->calculateSlaCompliance(),
                'mttr_display' => $this->calculateMttrDisplay(),
                'warranty_expiring' => Asset::whereNotNull('warranty_expiry_date')->whereBetween('warranty_expiry_date', [now()->toDateString(), now()->addDays(90)->toDateString()])->count(),
                'compliance_score' => $this->calculateComplianceScore(),
                'security_score' => $this->calculateSecurityScore(),
                'online_agents' => Agent::where('status', 'online')->count(),
                'offline_agents' => Agent::where('status', 'offline')->count(),
                'pending_tickets' => $statusCounts->whereIn('name', ['Pending', 'On Hold'])->sum('total'),
                'resolved_tickets' => $statusCounts->where('name', 'Resolved')->sum('total'),
                'sla_breached' => Ticket::whereHas('slaLogs', fn ($query) => $query->where('event', 'breached'))->count(),
                'unauthorized_software' => 0,
                'low_disk_space' => Agent::whereHas('alerts', fn ($query) => $query->where('type', 'low_disk')->whereNull('resolved_at'))->count(),
            ];
        });

        $ticketTrend = Cache::remember('dashboard.ticketTrend', now()->addMinutes(5), fn () => $this->ticketTrendData());

        $statusSummary = Cache::remember('dashboard.statusSummary', now()->addSeconds(30), function () {
            return Ticket::query()
                ->join('ticket_statuses', 'tickets.status_id', '=', 'ticket_statuses.id')
                ->select('ticket_statuses.name', DB::raw('count(*) as total'))
                ->groupBy('ticket_statuses.id', 'ticket_statuses.name')
                ->orderByDesc('total')
                ->get();
        });

        $assetsByLocation = Cache::remember('dashboard.assetsByLocation', now()->addMinutes(5), function () {
            return Asset::query()
                ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
                ->selectRaw("coalesce(locations.name, 'Unassigned') as name, count(assets.id) as total")
                ->groupBy('locations.id', 'locations.name')
                ->orderByDesc('total')
                ->limit(5)
                ->get();
        });

        $assetsByOs = Cache::remember('dashboard.assetsByOs', now()->addMinutes(5), fn () => Asset::query()
            ->join('asset_hardware_details', 'assets.id', '=', 'asset_hardware_details.asset_id')
            ->selectRaw("coalesce(asset_hardware_details.operating_system, 'Unknown') as name, count(assets.id) as total")
            ->groupBy('asset_hardware_details.operating_system')
            ->orderByDesc('total')
            ->limit(5)
            ->get());

        $assistantInsights = Cache::remember('dashboard.assistantInsights', now()->addMinutes(1), fn () => app(TicketAssistantService::class)->dashboardInsights());

        return view('dashboard.index', compact('metrics', 'statusSummary', 'assetsByLocation', 'assetsByOs', 'assistantInsights', 'ticketTrend'));
    }

    private function estimateAssetValue(): int
    {
        $valueMap = [
            'Laptop' => 1200,
            'Desktop' => 1000,
            'Server' => 5000,
            'Network Gear' => 2500,
            'Mobile Device' => 800,
            'Printer' => 600,
            'Virtual Machine' => 1500,
        ];

        return Asset::selectRaw('asset_type, count(*) as total')
            ->groupBy('asset_type')
            ->get()
            ->sum(function ($row) use ($valueMap) {
                return ($valueMap[$row->asset_type] ?? 900) * $row->total;
            });
    }

    private function calculateSlaCompliance(): float
    {
        $slaTicketCount = Ticket::whereNotNull('response_due_at')
            ->orWhereNotNull('resolution_due_at')
            ->count();

        $slaBreached = Ticket::whereHas('slaLogs', fn ($query) => $query->where('event', 'breached'))->count();

        return $slaTicketCount ? round(100 - ($slaBreached / $slaTicketCount * 100), 1) : 100.0;
    }

    private function calculateMttrDisplay(): string
    {
        $averageHours = Ticket::whereNotNull('resolved_at')
            ->whereColumn('resolved_at', '>', 'created_at')
            ->avg(DB::raw('TIMESTAMPDIFF(HOUR, created_at, resolved_at)'));

        if (! $averageHours) {
            return 'N/A';
        }

        return $averageHours >= 24
            ? round($averageHours / 24, 1) . ' days'
            : round($averageHours, 1) . ' hrs';
    }

    private function calculateComplianceScore(): int
    {
        $hardwareTotal = Asset::whereHas('hardwareDetail')->count();

        if (! $hardwareTotal) {
            return 100;
        }

        $compliantAssets = Asset::whereHas('hardwareDetail', function ($query) {
            $query->whereJsonContains('specifications->tpm_enabled', true)
                ->whereJsonContains('specifications->secure_boot_enabled', true)
                ->where('specifications->antivirus_status', '!=', 'disabled');
        })->count();

        return (int) round($compliantAssets / $hardwareTotal * 100);
    }

    private function calculateSecurityScore(): int
    {
        $hardwareTotal = Asset::whereHas('hardwareDetail')->count();

        if (! $hardwareTotal) {
            return 100;
        }

        $secureDevices = Asset::whereHas('hardwareDetail', function ($query) {
            $query->whereJsonContains('specifications->tpm_enabled', true)
                ->whereJsonContains('specifications->secure_boot_enabled', true);
        })->count();

        return (int) round($secureDevices / $hardwareTotal * 100);
    }

    private function ticketTrendData(): array
    {
        $labels = [];
        $opened = [];
        $resolved = [];

        for ($monthsAgo = 5; $monthsAgo >= 0; $monthsAgo--) {
            $start = Carbon::now()->copy()->subMonths($monthsAgo)->startOfMonth();
            $end = Carbon::now()->copy()->subMonths($monthsAgo)->endOfMonth();

            $labels[] = $start->format('M');
            $opened[] = Ticket::whereBetween('created_at', [$start, $end])->count();
            $resolved[] = Ticket::whereBetween('resolved_at', [$start, $end])->count();
        }

        return [
            'labels' => $labels,
            'opened' => $opened,
            'resolved' => $resolved,
            'max' => max(1, max(max($opened), max($resolved))),
        ];
    }
}
