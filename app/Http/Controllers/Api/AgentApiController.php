<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Asset;
use App\Models\RestrictedSoftware;
use App\Services\AutomationService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class AgentApiController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'agent_uuid' => ['required', 'string', 'max:255'],
            'hostname' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'os_name' => ['nullable', 'string', 'max:255'],
            'os_version' => ['nullable', 'string', 'max:255'],
            'mac_address' => ['nullable', 'string', 'max:255'],
            'ip_address' => ['nullable', 'ip'],
        ]);

        // Prevent rapid duplicate registrations from same agent_uuid or IP
        $cacheKey = 'agent:register:' . ($data['agent_uuid'] ?? $request->ip());
        if (\Illuminate\Support\Facades\Cache::has($cacheKey)) {
            return response()->json(['status' => 'error', 'message' => 'Registration rate limit exceeded.'], 429);
        }
        \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->addSeconds(60));

        // Secure token generation with uniqueness check
        $attempts = 0;
        do {
            $plainToken = base64_encode(random_bytes(48));
            $tokenHash = hash_hmac('sha256', $plainToken, config('app.key'));
            $attempts++;
        } while (\App\Models\Agent::where('api_token_hash', $tokenHash)->exists() && $attempts < 5);

        $result = DB::transaction(function () use ($data, $tokenHash) {
            $agent = Agent::withTrashed()
                ->where('agent_uuid', $data['agent_uuid'])
                ->when($data['serial_number'] ?? null, fn ($query, $serial) => $query->orWhereHas('asset', fn ($assetQuery) => $assetQuery->where('serial_number', $serial)))
                ->first();

            $asset = $agent ? Asset::withTrashed()->find($agent->asset_id) : null;

            if (! $asset && ! empty($data['serial_number'])) {
                $asset = Asset::withTrashed()->where('serial_number', $data['serial_number'])->first();
            }

            if (! $asset) {
                $asset = Asset::create([
                    'asset_tag' => $this->nextAssetTag(),
                    'name' => $data['hostname'],
                    'asset_type' => 'Endpoint',
                    'serial_number' => $data['serial_number'] ?? null,
                    'hostname' => $data['hostname'],
                    'os_name' => $data['os_name'] ?? null,
                    'os_version' => $data['os_version'] ?? null,
                    'status' => 'assigned',
                    'last_seen_at' => now(),
                ]);
            } else {
                $asset->restore();
                $asset->update([
                    'name' => $data['hostname'],
                    'serial_number' => $data['serial_number'] ?? $asset->serial_number,
                    'hostname' => $data['hostname'],
                    'os_name' => $data['os_name'] ?? $asset->os_name,
                    'os_version' => $data['os_version'] ?? $asset->os_version,
                    'last_seen_at' => now(),
                ]);
            }

            if ($agent) {
                $agent->restore();
            } else {
                $agent = new Agent(['agent_uuid' => $data['agent_uuid']]);
            }
            $agent->fill([
                'asset_id' => $asset->id,
                'hostname' => $data['hostname'],
                'platform' => $data['os_name'] ?? null,
                'status' => 'online',
                'last_seen_at' => now(),
                'api_token_hash' => $tokenHash,
                'metadata' => array_filter(['mac_address' => $data['mac_address'] ?? null, 'ip_address' => $data['ip_address'] ?? null]),
            ])->save();

            if ($data['mac_address'] ?? null) {
                $asset->networkDetails()->updateOrCreate([], ['mac_address' => $data['mac_address'], 'ip_address' => $data['ip_address'] ?? null]);
            }

            return compact('agent', 'asset');
        });

        return response()->json(['status' => 'success', 'agent_token' => $plainToken, 'asset_id' => $result['asset']->id]);
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $agent = $request->attributes->get('agent');
        $data = $request->validate([
            'agent_uuid' => ['required', 'string', 'max:255'],
            'cpu_usage' => ['nullable', 'numeric', 'between:0,100'],
            'memory_usage' => ['nullable', 'numeric', 'between:0,100'],
            'memory_used_mb' => ['nullable', 'integer', 'min:0'],
            'disk_free_mb' => ['nullable', 'integer', 'min:0'],
            'disk_free_percent' => ['nullable', 'numeric', 'between:0,100'],
            'antivirus_status' => ['nullable', 'string', 'in:enabled,disabled,unknown'],
        ]);

        if (! hash_equals((string) $agent->agent_uuid, (string) $data['agent_uuid'])) {
            return response()->json(['status' => 'error', 'message' => 'Agent identity does not match bearer token.'], 403);
        }

        $now = now();
        DB::transaction(function () use ($agent, $data, $request, $now) {
            $agent->update(['status' => 'online', 'last_seen_at' => $now]);
            $agent->asset?->update(['last_seen_at' => $now]);
            $agent->heartbeats()->create(array_merge($data, ['recorded_at' => $now, 'ip_address' => $request->ip()]));

            if (($data['disk_free_percent'] ?? 100) < 10) {
                $alert = $this->createOpenAlert($agent, 'low_disk', 'warning', 'Low disk space', 'Disk free space is below 10 percent.');
                app(NotificationService::class)->sendToUser($agent->asset?->assignedUserAccount, 'low_disk', 'Low disk space: ' . $agent->hostname, 'Disk free space is below 10 percent.', route('assets.show', $agent->asset));
                app(AutomationService::class)->createTicketForAlert($alert);
            }

            if (($data['antivirus_status'] ?? 'unknown') === 'disabled') {
                $alert = $this->createOpenAlert($agent, 'security', 'critical', 'Antivirus disabled', 'The endpoint reports that antivirus protection is disabled.');
                app(NotificationService::class)->sendToUser($agent->asset?->assignedUserAccount, 'antivirus_disabled', 'Antivirus disabled: ' . $agent->hostname, 'The endpoint reports that antivirus protection is disabled.', route('assets.show', $agent->asset));
                app(AutomationService::class)->createTicketForAlert($alert);
            }
        });

        return response()->json(['status' => 'success', 'message' => 'Heartbeat recorded.', 'last_seen_at' => $agent->fresh()->last_seen_at]);
    }

    public function inventorySync(Request $request): JsonResponse
    {
        $agent = $request->attributes->get('agent');
        $data = $request->validate([
            'agent_uuid' => ['required', 'string', 'max:255'],
            'hostname' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'hardware' => ['required', 'array'],
            'hardware.cpu' => ['nullable', 'string', 'max:255'],
            'hardware.ram_gb' => ['nullable', 'numeric', 'min:0'],
            'hardware.disk_total_gb' => ['nullable', 'integer', 'min:0'],
            'hardware.disk_free_gb' => ['nullable', 'integer', 'min:0'],
            'hardware.manufacturer' => ['nullable', 'string', 'max:255'],
            'hardware.model' => ['nullable', 'string', 'max:255'],
            'network' => ['nullable', 'array'],
            'network.ip_address' => ['nullable', 'ip'],
            'network.mac_address' => ['nullable', 'string', 'max:255'],
            'network.gateway' => ['nullable', 'string', 'max:255'],
            'software' => ['present', 'array', 'max:500'],
            'software.*.name' => ['required', 'string', 'max:255'],
            'software.*.version' => ['nullable', 'string', 'max:255'],
            'software.*.publisher' => ['nullable', 'string', 'max:255'],
        ]);

        if (! hash_equals((string) $agent->agent_uuid, (string) $data['agent_uuid'])) {
            return response()->json(['status' => 'error', 'message' => 'Agent identity does not match bearer token.'], 403);
        }

        try {
            $result = DB::transaction(function () use ($agent, $data) {
                $asset = Asset::withTrashed()->findOrFail($agent->asset_id);
                $asset->restore();

                $assetChanges = array_filter([
                    'hostname' => $data['hostname'],
                    'serial_number' => $data['serial_number'] ?? $asset->serial_number,
                    'manufacturer' => $data['hardware']['manufacturer'] ?? $asset->manufacturer,
                    'model' => $data['hardware']['model'] ?? $asset->model,
                    'last_seen_at' => now(),
                ], static fn ($value) => $value !== null);
                $asset->update($assetChanges);

                $hardwarePayload = [
                    'cpu' => $data['hardware']['cpu'] ?? null,
                    'ram_mb' => isset($data['hardware']['ram_gb']) ? (int) round($data['hardware']['ram_gb'] * 1024) : null,
                    'disk_total_gb' => $data['hardware']['disk_total_gb'] ?? null,
                    'disk_free_gb' => $data['hardware']['disk_free_gb'] ?? null,
                    'storage_gb' => $data['hardware']['disk_total_gb'] ?? null,
                ];
                $hardware = $asset->hardwareDetail()->firstOrNew();
                $oldHardware = $hardware->exists ? $hardware->only(array_keys($hardwarePayload)) : [];
                $hardware->fill($hardwarePayload)->save();

                $networkPayload = [
                    'ip_address' => $data['network']['ip_address'] ?? null,
                    'mac_address' => $data['network']['mac_address'] ?? null,
                    'gateway' => $data['network']['gateway'] ?? null,
                ];
                $network = $asset->networkDetails()->firstOrNew();
                $network->fill($networkPayload)->save();

                $oldSoftware = $asset->softwareDetails()->get(['software_name', 'version', 'publisher'])->map(fn ($item) => $item->toArray())->sortBy('software_name')->values()->all();
                $newSoftware = collect($data['software'])->map(fn ($item) => [
                    'software_name' => $item['name'],
                    'version' => $item['version'] ?? null,
                    'publisher' => $item['publisher'] ?? null,
                    'installed_at' => now(),
                ])->values();
                $asset->softwareDetails()->delete();
                $asset->softwareDetails()->createMany($newSoftware->all());

                $restrictedNames = RestrictedSoftware::where('is_active', true)->pluck('software_name')->map(fn ($name) => strtolower($name))->all();
                $restrictedInstalled = $newSoftware->filter(fn ($software) => in_array(strtolower($software['software_name']), $restrictedNames, true));
                if ($restrictedInstalled->isNotEmpty()) {
                    $alert = $agent->alerts()->firstOrCreate(
                        ['type' => 'unauthorized_software', 'resolved_at' => null],
                        ['severity' => 'high', 'title' => 'Restricted software detected', 'message' => 'Restricted software: ' . $restrictedInstalled->pluck('software_name')->join(', ') . '.', 'occurred_at' => now()],
                    );
                    app(AutomationService::class)->createTicketForAlert($alert);
                }

                $this->recordChanges($asset, 'hardware', $oldHardware, $hardware->only(array_keys($hardwarePayload)));
                $this->recordChanges($asset, 'software_inventory', $oldSoftware, $newSoftware->map(fn ($item) => collect($item)->except('installed_at')->all())->sortBy('software_name')->values()->all());

                $agent->update(['status' => 'online', 'last_seen_at' => now()]);

                return ['asset' => $asset, 'hardware_changed' => $oldHardware !== $hardware->only(array_keys($hardwarePayload)), 'software_changed' => $oldSoftware !== $newSoftware->map(fn ($item) => collect($item)->except('installed_at')->all())->sortBy('software_name')->values()->all()];
            });

            return response()->json(['status' => 'success', 'message' => 'Inventory synchronized successfully.', 'asset_id' => $result['asset']->id, 'hardware_changed' => $result['hardware_changed'], 'software_changed' => $result['software_changed'], 'last_seen_at' => $agent->fresh()->last_seen_at]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['status' => 'error', 'message' => 'Inventory synchronization failed.'], 500);
        }
    }

    private function recordChanges(Asset $asset, string $field, mixed $oldValue, mixed $newValue): void
    {
        if ($oldValue !== $newValue) {
            $asset->changeLogs()->create(['field' => $field, 'old_value' => json_encode($oldValue), 'new_value' => json_encode($newValue)]);
        }
    }

    private function createOpenAlert(Agent $agent, string $type, string $severity, string $title, string $message)
    {
        return $agent->alerts()->firstOrCreate(
            ['type' => $type, 'resolved_at' => null],
            ['severity' => $severity, 'title' => $title, 'message' => $message, 'occurred_at' => now()],
        );
    }

    private function nextAssetTag(): string
    {
        return 'AST-' . str_pad((string) ((Asset::withTrashed()->max('id') ?? 0) + 1), 5, '0', STR_PAD_LEFT);
    }
}
