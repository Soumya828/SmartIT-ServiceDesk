<?php

namespace App\Console\Commands;

use App\Models\Asset;
use App\Models\SoftwareLicense;
use App\Services\AutomationService;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class ScanAutomationAlerts extends Command
{
    protected $signature = 'automation:scan';
    protected $description = 'Scan assets for warranty and software compliance alerts';

    public function handle(AutomationService $automationService, NotificationService $notificationService): int
    {
        $today = now()->startOfDay();
        $warrantyLimit = now()->addDays(30)->endOfDay();
        $warrantyCount = 0;
        $softwareCount = 0;

        Asset::query()
            ->whereNotNull('warranty_expiry_date')
            ->whereBetween('warranty_expiry_date', [$today->toDateString(), $warrantyLimit->toDateString()])
            ->with('agents')
            ->get()
            ->each(function (Asset $asset) use (&$warrantyCount, $automationService, $notificationService): void {
                foreach ($asset->agents as $agent) {
                    $alert = $agent->alerts()->firstOrCreate(
                        ['type' => 'warranty_expiring', 'resolved_at' => null],
                        ['severity' => 'warning', 'title' => 'Warranty expiring soon', 'message' => 'Warranty expires on ' . Carbon::parse($asset->warranty_expiry_date)->toDateString() . '.', 'occurred_at' => now()],
                    );
                    $automationService->createTicketForAlert($alert);
                    $notificationService->sendToUser($asset->assignedUserAccount, 'warranty_expiring', 'Warranty expiring: ' . $asset->asset_tag, 'The asset warranty expires within 30 days.', route('assets.show', $asset));
                    $warrantyCount++;
                }
            });

        $licensedNames = SoftwareLicense::query()->pluck('software_name')->map(fn ($name) => strtolower($name))->all();
        if ($licensedNames) {
            Asset::query()->with(['agents', 'softwareDetails'])->get()->each(function (Asset $asset) use (&$softwareCount, $licensedNames, $automationService, $notificationService): void {
                $unauthorized = $asset->softwareDetails->filter(fn ($software) => ! in_array(strtolower($software->software_name), $licensedNames, true));
                if ($unauthorized->isEmpty()) {
                    return;
                }

                foreach ($asset->agents as $agent) {
                    $alert = $agent->alerts()->firstOrCreate(
                        ['type' => 'unauthorized_software', 'resolved_at' => null],
                        ['severity' => 'high', 'title' => 'Unauthorized software detected', 'message' => 'Unlicensed software: ' . $unauthorized->pluck('software_name')->join(', ') . '.', 'occurred_at' => now()],
                    );
                    $automationService->createTicketForAlert($alert);
                    $notificationService->sendToUser($asset->assignedUserAccount, 'unauthorized_software', 'Unauthorized software: ' . $asset->asset_tag, $alert->message, route('assets.show', $asset));
                    $softwareCount++;
                }
            });
        }

        $this->info("Created or refreshed {$warrantyCount} warranty and {$softwareCount} software alerts.");

        return self::SUCCESS;
    }
}
