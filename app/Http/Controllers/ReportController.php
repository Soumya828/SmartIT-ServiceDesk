<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Asset;
use App\Models\Department;
use App\Models\Location;
use App\Models\SoftwareInstallation;
use App\Models\SoftwareLicense;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', [
            'reportTypes' => $this->reportTypes(),
            'locations' => Location::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, string $type)
    {
        abort_unless(array_key_exists($type, $this->reportTypes()), 404);

        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);
        $rows = $this->rowsFor($type, $filters);

        return view('reports.show', [
            'type' => $type,
            'title' => $this->reportTypes()[$type],
            'rows' => $rows,
            'filters' => $filters,
            'locations' => Cache::remember('reports.locations', now()->addMinutes(10), fn () => Location::orderBy('name')->get()),
            'departments' => Cache::remember('reports.departments', now()->addMinutes(10), fn () => Department::orderBy('name')->get()),
        ]);
    }

    private function rowsFor(string $type, array $filters): LengthAwarePaginator
    {
        return match ($type) {
            'assets' => $this->assetRows($filters),
            'hardware' => $this->hardwareRows($filters),
            'software' => $this->softwareRows($filters),
            'tickets' => $this->ticketRows($filters),
            'sla' => $this->slaRows($filters),
            'agents' => $this->agentRows($filters),
            'warranty' => $this->warrantyRows($filters),
            'compliance' => $this->complianceRows($filters),
        };
    }

    private function assetQuery(array $filters)
    {
        $query = Asset::with(['location', 'department', 'assignedUserAccount']);
        $this->applyAssetFilters($query, $filters, 'created_at');

        return $query->latest()->paginate(50)->withQueryString();
    }

    private function assetRows(array $filters): LengthAwarePaginator
    {
        return $this->assetQuery($filters);
    }

    private function hardwareRows(array $filters): LengthAwarePaginator
    {
        $query = Asset::with(['hardwareDetail', 'location', 'department']);
        $this->applyAssetFilters($query, $filters, 'created_at');

        return $query->latest()->paginate(50)->withQueryString();
    }

    private function softwareRows(array $filters): LengthAwarePaginator
    {
        $query = SoftwareInstallation::with('asset.location', 'asset.department')->whereNull('uninstalled_at');
        $this->applyRelationFilters($query, $filters, 'asset', 'installed_at');

        return $query->latest('installed_at')->paginate(50)->withQueryString();
    }

    private function ticketRows(array $filters): LengthAwarePaginator
    {
        $query = Ticket::with(['status', 'priority', 'category', 'department', 'assignedUser']);
        $this->applyRelationFilters($query, $filters, null, 'created_at');

        return $query->latest()->paginate(50)->withQueryString();
    }

    private function slaRows(array $filters): LengthAwarePaginator
    {
        $query = Ticket::with(['priority', 'status', 'assignedUser', 'department'])->whereNotNull('sla_breached_at');
        $this->applyRelationFilters($query, $filters, null, 'sla_breached_at');

        return $query->latest('sla_breached_at')->paginate(50)->withQueryString();
    }

    private function agentRows(array $filters): LengthAwarePaginator
    {
        $query = Agent::with('asset.location', 'asset.department');
        $this->applyRelationFilters($query, $filters, 'asset', 'last_seen_at');

        return $query->orderBy('status')->latest('last_seen_at')->paginate(50)->withQueryString();
    }

    private function warrantyRows(array $filters): LengthAwarePaginator
    {
        $query = Asset::with(['location', 'department', 'assignedUserAccount'])->whereNotNull('warranty_expiry_date');
        $this->applyAssetFilters($query, $filters, 'warranty_expiry_date');

        return $query->orderBy('warranty_expiry_date')->paginate(50)->withQueryString();
    }

    private function complianceRows(array $filters): LengthAwarePaginator
    {
        $query = SoftwareLicense::withCount(['installations as installed_count' => fn ($query) => $query->whereNull('uninstalled_at')]);
        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('software_name')->paginate(50)->withQueryString();
    }

    private function applyAssetFilters($query, array $filters, string $dateColumn): void
    {
        if (! empty($filters['location_id'])) $query->where('location_id', $filters['location_id']);
        if (! empty($filters['department_id'])) $query->where('department_id', $filters['department_id']);
        if (! empty($filters['date_from'])) $query->whereDate($dateColumn, '>=', $filters['date_from']);
        if (! empty($filters['date_to'])) $query->whereDate($dateColumn, '<=', $filters['date_to']);
    }

    private function applyRelationFilters($query, array $filters, ?string $relation, string $dateColumn): void
    {
        if ($relation) {
            if (! empty($filters['location_id'])) $query->whereHas($relation, fn ($q) => $q->where('location_id', $filters['location_id']));
            if (! empty($filters['department_id'])) $query->whereHas($relation, fn ($q) => $q->where('department_id', $filters['department_id']));
        } else {
            if (! empty($filters['location_id'])) $query->whereHas('asset', fn ($q) => $q->where('location_id', $filters['location_id']));
            if (! empty($filters['department_id'])) $query->where('department_id', $filters['department_id']);
        }
        if (! empty($filters['date_from'])) $query->whereDate($dateColumn, '>=', $filters['date_from']);
        if (! empty($filters['date_to'])) $query->whereDate($dateColumn, '<=', $filters['date_to']);
    }

    private function reportTypes(): array
    {
        return ['assets' => 'Asset Inventory', 'hardware' => 'Hardware Inventory', 'software' => 'Software Inventory', 'tickets' => 'Ticket Summary', 'sla' => 'SLA Breach Report', 'agents' => 'Agent Online/Offline Report', 'warranty' => 'Warranty Expiry Report', 'compliance' => 'Software Compliance Report'];
    }
}
