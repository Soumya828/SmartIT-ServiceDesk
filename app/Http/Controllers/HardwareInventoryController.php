<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetChangeLog;
use App\Models\Department;
use App\Models\Location;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HardwareInventoryController extends Controller
{
    public function dashboard()
    {
        $totalDevices = Asset::whereHas('hardwareDetail')->count();
        $totalLaptops = Asset::where('asset_type', 'Laptop')->whereHas('hardwareDetail')->count();
        $totalDesktops = Asset::where('asset_type', 'Desktop')->whereHas('hardwareDetail')->count();
        $totalServers = Asset::where('asset_type', 'Server')->whereHas('hardwareDetail')->count();

        $tpmEnabled = Asset::whereHas('hardwareDetail', function ($query) {
            $query->whereJsonContains('specifications->tpm_enabled', true);
        })->count();

        $secureBootEnabled = Asset::whereHas('hardwareDetail', function ($query) {
            $query->whereJsonContains('specifications->secure_boot_enabled', true);
        })->count();

        $withoutAntivirus = Asset::whereHas('hardwareDetail', function ($query) {
            $query->where('specifications->antivirus_status', 'disabled');
        })->count();

        $needsUpgrade = Asset::whereHas('hardwareDetail', function ($query) {
            $query->where(function ($sub) {
                $sub->where('ram_mb', '<', 8192)
                    ->orWhere('storage_gb', '<', 256)
                    ->orWhereRaw("JSON_EXTRACT(specifications, '$.tpm_enabled') = false")
                    ->orWhereRaw("JSON_EXTRACT(specifications, '$.secure_boot_enabled') = false");
            });
        })->count();

        $recentAssets = Asset::with(['hardwareDetail', 'location', 'department'])
            ->whereHas('hardwareDetail')
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        return view('hardware.dashboard', compact(
            'totalDevices',
            'totalLaptops',
            'totalDesktops',
            'totalServers',
            'tpmEnabled',
            'secureBootEnabled',
            'withoutAntivirus',
            'needsUpgrade',
            'recentAssets'
        ));
    }

    public function index(Request $request)
    {
        $manufacturers = Asset::whereHas('hardwareDetail')->whereNotNull('manufacturer')->distinct()->orderBy('manufacturer')->pluck('manufacturer');
        $models = Asset::whereHas('hardwareDetail')->whereNotNull('model')->distinct()->orderBy('model')->pluck('model');
        $operatingSystems = \App\Models\AssetHardwareDetail::whereNotNull('operating_system')
            ->distinct()
            ->orderBy('operating_system')
            ->pluck('operating_system');
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        $query = Asset::with(['hardwareDetail', 'networkDetails', 'location', 'department'])
            ->whereHas('hardwareDetail');

        if ($request->filled('manufacturer')) {
            $query->where('manufacturer', $request->manufacturer);
        }

        if ($request->filled('model')) {
            $query->where('model', $request->model);
        }

        if ($request->filled('operating_system')) {
            $query->whereHas('hardwareDetail', fn ($q) => $q->where('operating_system', $request->operating_system));
        }

        if ($request->filled('ram_min')) {
            $query->whereHas('hardwareDetail', fn ($q) => $q->where('ram_mb', '>=', (int) $request->ram_min));
        }

        if ($request->filled('ram_max')) {
            $query->whereHas('hardwareDetail', fn ($q) => $q->where('ram_mb', '<=', (int) $request->ram_max));
        }

        if ($request->filled('disk_min')) {
            $query->whereHas('hardwareDetail', fn ($q) => $q->where('disk_total_gb', '>=', (int) $request->disk_min));
        }

        if ($request->filled('disk_max')) {
            $query->whereHas('hardwareDetail', fn ($q) => $q->where('disk_total_gb', '<=', (int) $request->disk_max));
        }

        if ($request->filled('tpm_status')) {
            $query->whereHas('hardwareDetail', function ($q) use ($request) {
                if ($request->tpm_status === 'enabled') {
                    $q->whereJsonContains('specifications->tpm_enabled', true);
                } elseif ($request->tpm_status === 'disabled') {
                    $q->whereRaw("JSON_EXTRACT(specifications, '$.tpm_enabled') = false");
                }
            });
        }

        if ($request->filled('compliance_status')) {
            $query->whereHas('hardwareDetail', function ($q) use ($request) {
                if ($request->compliance_status === 'Compliant') {
                    $q->whereJsonContains('specifications->tpm_enabled', true)
                        ->whereJsonContains('specifications->secure_boot_enabled', true)
                        ->where('specifications->antivirus_status', '!=', 'disabled');
                } elseif ($request->compliance_status === 'Non-Compliant') {
                    $q->where(function ($sub) {
                        $sub->whereRaw("JSON_EXTRACT(specifications, '$.tpm_enabled') = false")
                            ->orWhereRaw("JSON_EXTRACT(specifications, '$.secure_boot_enabled') = false")
                            ->orWhere('specifications->antivirus_status', 'disabled');
                    });
                } else {
                    $q->where(function ($sub) {
                        $sub->whereJsonContains('specifications->tpm_enabled', true)
                            ->orWhereJsonContains('specifications->secure_boot_enabled', true)
                            ->orWhere('specifications->antivirus_status', '!=', 'disabled');
                    });
                }
            });
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($sub) use ($search) {
                $sub->where('asset_tag', 'like', "%{$search}%")
                    ->orWhere('hostname', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        $assets = $query->orderByDesc('updated_at')->paginate(18)->withQueryString();

        return view('hardware.index', compact(
            'assets',
            'manufacturers',
            'models',
            'operatingSystems',
            'locations',
            'departments'
        ));
    }

    public function show(Asset $asset)
    {
        $asset->load(['hardwareDetail', 'networkDetails', 'location', 'department', 'changeLogs.changedBy']);
        $complianceStatus = $this->hardwareComplianceStatus($asset);

        return view('hardware.show', compact('asset', 'complianceStatus'));
    }

    public function history(Asset $asset)
    {
        $asset->load(['hardwareDetail', 'location', 'department']);
        $changeLogs = $asset->changeLogs()->latest()->paginate(12);

        return view('hardware.history', compact('asset', 'changeLogs'));
    }

    public function reports()
    {
        $hardwareByManufacturer = Asset::selectRaw('manufacturer, count(*) as total')
            ->whereHas('hardwareDetail')
            ->groupBy('manufacturer')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $hardwareByOs = Asset::join('asset_hardware_details', 'assets.id', '=', 'asset_hardware_details.asset_id')
            ->selectRaw("COALESCE(asset_hardware_details.operating_system, 'Unknown') as operating_system, count(assets.id) as total")
            ->groupBy('asset_hardware_details.operating_system')
            ->orderByDesc('total')
            ->get();

        $ramSummary = Asset::join('asset_hardware_details', 'assets.id', '=', 'asset_hardware_details.asset_id')
            ->selectRaw('count(assets.id) as devices, sum(ram_mb) as total_ram_mb, avg(ram_mb) as average_ram_mb')
            ->first();

        $storageSummary = Asset::join('asset_hardware_details', 'assets.id', '=', 'asset_hardware_details.asset_id')
            ->selectRaw('count(assets.id) as devices, sum(disk_total_gb) as total_storage_gb, avg(disk_total_gb) as average_storage_gb')
            ->first();

        $complianceCounts = Asset::whereHas('hardwareDetail', function ($query) {
            $query->whereJsonContains('specifications->tpm_enabled', true)
                ->whereJsonContains('specifications->secure_boot_enabled', true)
                ->where('specifications->antivirus_status', '!=', 'disabled');
        })->count();

        $changeSummary = AssetChangeLog::selectRaw('field, count(*) as total')
            ->groupBy('field')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $recentChanges = AssetChangeLog::with(['asset', 'changedBy'])
            ->latest()
            ->limit(8)
            ->get();

        return view('hardware.reports', compact(
            'hardwareByManufacturer',
            'hardwareByOs',
            'ramSummary',
            'storageSummary',
            'complianceCounts',
            'changeSummary',
            'recentChanges'
        ));
    }

    public function exportReports(Request $request)
    {
        $format = strtolower($request->query('format', 'csv'));
        $filename = 'hardware-inventory-' . now()->format('YmdHis');
        $query = Asset::with(['hardwareDetail', 'location', 'department'])
            ->whereHas('hardwareDetail')
            ->orderBy('asset_tag');

        if ($format === 'json') {
            return new StreamedResponse(function () use ($query) {
                $first = true;
                echo '[';
                foreach ($query->cursor() as $asset) {
                    if (! $first) {
                        echo ',';
                    }
                    echo json_encode([
                        'asset_tag' => $asset->asset_tag,
                        'hostname' => $asset->hostname,
                        'manufacturer' => $asset->manufacturer,
                        'model' => $asset->model,
                        'serial_number' => $asset->serial_number,
                        'cpu' => $asset->hardwareDetail?->cpu,
                        'ram_gb' => $asset->hardwareDetail?->ram_mb ? round($asset->hardwareDetail->ram_mb / 1024, 1) : null,
                        'storage_gb' => $asset->hardwareDetail?->disk_total_gb,
                        'operating_system' => $asset->hardwareDetail?->operating_system,
                        'location' => $asset->location?->name,
                        'department' => $asset->department?->name,
                    ]);
                    $first = false;
                }
                echo ']';
            }, 200, [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.json"',
            ]);
        }

        if ($format === 'csv') {
            return new StreamedResponse(function () use ($query) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Asset Tag', 'Hostname', 'Manufacturer', 'Model', 'Serial Number', 'CPU', 'RAM (GB)', 'Storage (GB)', 'Operating System', 'Location', 'Department']);

                foreach ($query->cursor() as $asset) {
                    fputcsv($handle, [
                        $asset->asset_tag,
                        $asset->hostname,
                        $asset->manufacturer,
                        $asset->model,
                        $asset->serial_number,
                        $asset->hardwareDetail?->cpu,
                        $asset->hardwareDetail?->ram_mb ? round($asset->hardwareDetail->ram_mb / 1024, 1) : null,
                        $asset->hardwareDetail?->disk_total_gb,
                        $asset->hardwareDetail?->operating_system,
                        $asset->location?->name,
                        $asset->department?->name,
                    ]);
                }

                fclose($handle);
            }, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
            ]);
        }

        return redirect()->route('hardware.inventory.reports')
            ->with('error', 'Unsupported export format requested.');
    }

    private function generateHardwareCsv($assets): string
    {
        $headers = [
            'Asset Tag',
            'Hostname',
            'Manufacturer',
            'Model',
            'Serial Number',
            'CPU',
            'RAM (GB)',
            'Disk Total (GB)',
            'Operating System',
            'Location',
            'Department',
        ];

        $rows = $assets->map(function ($asset) {
            return [
                $asset->asset_tag,
                $asset->hostname,
                $asset->manufacturer,
                $asset->model,
                $asset->serial_number,
                $asset->hardwareDetail?->cpu,
                $asset->hardwareDetail?->ram_mb ? round($asset->hardwareDetail->ram_mb / 1024, 1) : null,
                $asset->hardwareDetail?->disk_total_gb,
                $asset->hardwareDetail?->operating_system,
                $asset->location?->name,
                $asset->department?->name,
            ];
        });

        $csv = $this->escapeCsvRow($headers);
        foreach ($rows as $row) {
            $csv .= "\n" . $this->escapeCsvRow($row);
        }

        return $csv;
    }

    private function escapeCsvRow(array $values): string
    {
        return implode(',', array_map(function ($value) {
            $value = $value === null ? '' : (string) $value;
            $escaped = str_replace('"', '""', $value);
            return '"' . $escaped . '"';
        }, $values));
    }

    private function hardwareComplianceStatus(Asset $asset): string
    {
        $specs = $asset->hardwareDetail?->specifications ?? [];
        $tpm = data_get($specs, 'tpm_enabled');
        $secureBoot = data_get($specs, 'secure_boot_enabled');
        $antivirus = data_get($specs, 'antivirus_status');

        if ($tpm === true && $secureBoot === true && $antivirus !== 'disabled') {
            return 'compliant';
        }

        if ($tpm === false || $secureBoot === false || $antivirus === 'disabled') {
            return 'non-compliant';
        }

        return 'attention';
    }
}
