<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentAlert;
use App\Models\AgentHeartbeat;
use App\Models\Department;
use App\Models\Location;
use Illuminate\Http\Request;

class AgentManagementController extends Controller
{
    public function dashboard()
    {
        $totalAgents = Agent::count();
        $onlineAgents = Agent::where('status', 'online')->count();
        $offlineAgents = Agent::where('status', 'offline')->count();
        $healthyAgents = Agent::where('last_seen_at', '>=', now()->subMinutes(15))->count();
        $warningAgents = Agent::whereBetween('last_seen_at', [now()->subMinutes(60), now()->subMinutes(15)])->count();
        $offlineHealthAgents = Agent::where('last_seen_at', '<', now()->subMinutes(60))->count();
        $unhealthyAgents = $warningAgents + $offlineHealthAgents;
        $last24HourCheckIns = AgentHeartbeat::where('recorded_at', '>=', now()->subDay())->distinct('agent_id')->count('agent_id');
        $pendingRegistration = Agent::where('status', 'pending')->orWhereNull('asset_id')->count();
        $windowsAgents = Agent::where('platform', 'Windows')->count();
        $linuxAgents = Agent::where('platform', 'Linux')->count();
        $macAgents = Agent::where('platform', 'macOS')->count();

        $recentAgents = Agent::with('asset.location', 'asset.department')
            ->orderByDesc('last_seen_at')
            ->limit(6)
            ->get();

        return view('agents.dashboard', compact(
            'totalAgents',
            'onlineAgents',
            'offlineAgents',
            'unhealthyAgents',
            'last24HourCheckIns',
            'pendingRegistration',
            'windowsAgents',
            'linuxAgents',
            'macAgents',
            'healthyAgents',
            'warningAgents',
            'offlineHealthAgents',
            'recentAgents'
        ));
    }

    public function index(Request $request)
    {
        $statuses = ['online', 'warning', 'offline', 'inactive', 'pending'];
        $platforms = ['Windows', 'Linux', 'macOS'];
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        $query = Agent::with('asset.location', 'asset.department', 'asset.assignedUserAccount');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }

        if ($request->filled('location_id')) {
            $query->whereHas('asset.location', fn ($q) => $q->where('id', $request->location_id));
        }

        if ($request->filled('department_id')) {
            $query->whereHas('asset.department', fn ($q) => $q->where('id', $request->department_id));
        }

        if ($request->filled('version')) {
            $query->where('version', 'like', '%' . $request->version . '%');
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($sub) use ($search) {
                $sub->where('hostname', 'like', "%{$search}%")
                    ->orWhere('agent_uuid', 'like', "%{$search}%")
                    ->orWhereHas('asset', fn ($q) => $q->where('asset_tag', 'like', "%{$search}%")->orWhere('serial_number', 'like', "%{$search}%"))
                    ->orWhereHas('asset.assignedUserAccount', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        $agents = $query->orderByDesc('last_seen_at')->paginate(14)->withQueryString();

        return view('agents.index', compact('agents', 'statuses', 'platforms', 'locations', 'departments'));
    }

    public function show(Agent $agent)
    {
        $agent->load('asset.location', 'asset.department', 'asset.assignedUserAccount', 'asset.hardwareDetail', 'asset.networkDetails', 'alerts');

        $network = $agent->asset?->networkDetails?->first();
        $latestHeartbeat = AgentHeartbeat::where('agent_id', $agent->id)->orderByDesc('recorded_at')->first();
        $healthStatus = $this->buildHealthStatus($agent, $latestHeartbeat);

        $agentAlerts = $agent->alerts()->latest('occurred_at')->limit(6)->get();

        return view('agents.show', compact('agent', 'network', 'latestHeartbeat', 'healthStatus', 'agentAlerts'));
    }

    public function health()
    {
        $healthyAgents = Agent::where('last_seen_at', '>=', now()->subMinutes(15))->count();
        $warningAgents = Agent::whereBetween('last_seen_at', [now()->subMinutes(60), now()->subMinutes(15)])->count();
        $offlineAgents = Agent::where('last_seen_at', '<', now()->subMinutes(60))->count();

        $recentHealth = Agent::with('asset')
            ->orderByDesc('last_seen_at')
            ->limit(10)
            ->get()
            ->map(function (Agent $agent) {
                $agent->health_state = $this->healthState($agent);
                return $agent;
            });

        return view('agents.health', compact('healthyAgents', 'warningAgents', 'offlineAgents', 'recentHealth'));
    }

    public function alerts(Request $request)
    {
        $query = AgentAlert::with('agent.asset');

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('status')) {
            if ($request->status === 'Open') {
                $query->whereNull('resolved_at');
            } elseif ($request->status === 'Resolved') {
                $query->whereNotNull('resolved_at');
            }
        }

        if ($request->filled('q')) {
            $query->where(function ($sub) use ($request) {
                $search = $request->q;
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('agent', fn ($q) => $q->where('hostname', 'like', "%{$search}%"));
            });
        }

        $alerts = $query->orderByDesc('occurred_at')->paginate(15)->withQueryString();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $statuses = ['Open', 'Resolved'];

        return view('agents.alerts', compact('alerts', 'severities', 'statuses'));
    }

    public function deployment()
    {
        return view('agents.deployment');
    }

    private function healthState(Agent $agent): string
    {
        if ($agent->last_seen_at >= now()->subMinutes(15)) {
            return 'healthy';
        }

        if ($agent->last_seen_at >= now()->subMinutes(60)) {
            return 'warning';
        }

        return 'offline';
    }

    private function buildHealthStatus(Agent $agent, ?AgentHeartbeat $heartbeat): array
    {
        $connectionStatus = $this->healthState($agent);

        return [
            'heartbeat' => $heartbeat?->recorded_at?->format('d M Y, H:i') ?? 'Never',
            'last_check_in' => $agent->last_seen_at?->format('d M Y, H:i') ?? 'Never',
            'last_sync' => $heartbeat?->recorded_at?->format('d M Y, H:i') ?? 'Never',
            'connection_status' => ucfirst($connectionStatus),
        ];
    }
}
