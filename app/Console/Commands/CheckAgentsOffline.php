<?php

namespace App\Console\Commands;

use App\Models\Agent;
use App\Services\AutomationService;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckAgentsOffline extends Command
{
    protected $signature = 'agents:check-offline';
    protected $description = 'Mark endpoint agents offline when they have not sent a heartbeat recently';

    public function handle(AutomationService $automationService, NotificationService $notificationService): int
    {
        $cutoff = now()->subMinutes(15);
        $offlineAgents = Agent::query()
            ->where('status', '!=', 'offline')
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at', '<', $cutoff)
            ->get();

        foreach ($offlineAgents as $agent) {
            $agent->update(['status' => 'offline']);
            $alert = $agent->alerts()->firstOrCreate(
                ['type' => 'agent_offline', 'resolved_at' => null],
                [
                    'severity' => 'warning',
                    'title' => 'Agent offline',
                    'message' => 'No heartbeat received for more than 15 minutes.',
                    'occurred_at' => now(),
                ],
            );
            $automationService->createTicketForAlert($alert);
            $notificationService->sendToUser($agent->asset?->assignedUserAccount, 'agent_offline', 'Agent offline: ' . $agent->hostname, 'No heartbeat received for more than 15 minutes.', $agent->asset ? route('assets.show', $agent->asset) : route('agents.index'));
        }

        Agent::query()
            ->where('status', 'offline')
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at', '<', now()->subHours(24))
            ->with(['alerts' => fn ($query) => $query->where('type', 'agent_offline')->whereNull('resolved_at')->latest()])
            ->get()
            ->each(function (Agent $agent) use ($automationService): void {
                if ($alert = $agent->alerts->first()) {
                    $automationService->createTicketForAlert($alert);
                }
            });

        $this->info("Marked {$offlineAgents->count()} agent(s) offline.");

        return self::SUCCESS;
    }
}
