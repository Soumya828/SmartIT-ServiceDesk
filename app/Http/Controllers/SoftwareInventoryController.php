<?php

namespace App\Http\Controllers;

use App\Models\RestrictedSoftware;
use App\Models\AssetSoftwareDetail;
use App\Models\SoftwareLicense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SoftwareInventoryController extends Controller
{
    public function index()
    {
        $softwareDetail = new AssetSoftwareDetail();
        $table = $softwareDetail->getTable();

        $softwareQuery = AssetSoftwareDetail::query()
            ->select('software_name', DB::raw('count(*) as installed_count'));

        // Some environments may have the publisher column on a different
        // software table (migrations may not have been run). Check both
        // the model table and the legacy `software_installations` table
        // before selecting the publisher column.
        $publisherExists = Schema::hasColumn($table, 'publisher') || Schema::hasColumn('software_installations', 'publisher');

        if ($publisherExists) {
            $softwareQuery->addSelect('publisher')->groupBy('software_name', 'publisher');
        } else {
            $softwareQuery->selectRaw('NULL as publisher')->groupBy('software_name');
        }

        $software = $softwareQuery->orderBy('software_name')->simplePaginate(15)->withQueryString();
        $licenseBySoftware = SoftwareLicense::withCount(['installations as installed_count' => fn ($query) => $query->whereNull('uninstalled_at')])->get()->keyBy('software_name');

        return view('software.index', compact('software', 'licenseBySoftware'));
    }

    public function showSoftware(string $softwareName)
    {
        $installations = AssetSoftwareDetail::with('asset.location')->where('software_name', $softwareName)->latest('installed_at')->paginate(20)->withQueryString();

        return view('software.show', compact('softwareName', 'installations'));
    }

    public function licenses()
    {
        $licenses = SoftwareLicense::withCount(['installations as installed_count' => fn ($query) => $query->whereNull('uninstalled_at')])->latest()->paginate(15);

        return view('software.licenses', compact('licenses'));
    }

    public function createLicense() { return view('software.license-form', ['license' => null]); }

    public function storeLicense(Request $request): RedirectResponse
    {
        $data = $this->validatedLicense($request);
        SoftwareLicense::create(array_merge($data, ['seats_purchased' => $data['total_licenses'], 'expires_at' => $data['expiry_date'] ?? null, 'created_by' => auth()->id(), 'updated_by' => auth()->id()]));

        return redirect()->route('software.licenses')->with('success', 'License added successfully.');
    }

    public function editLicense(SoftwareLicense $license) { return view('software.license-form', compact('license')); }

    public function updateLicense(Request $request, SoftwareLicense $license): RedirectResponse
    {
        $data = $this->validatedLicense($request);
        $license->update(array_merge($data, ['seats_purchased' => $data['total_licenses'], 'expires_at' => $data['expiry_date'] ?? null, 'updated_by' => auth()->id()]));

        return redirect()->route('software.licenses')->with('success', 'License updated successfully.');
    }

    public function restricted()
    {
        $restricted = RestrictedSoftware::latest()->get();

        return view('software.restricted', compact('restricted'));
    }

    public function storeRestricted(Request $request): RedirectResponse
    {
        $data = $request->validate(['software_name' => ['required', 'string', 'max:255', 'unique:restricted_software,software_name'], 'publisher' => ['nullable', 'string', 'max:255'], 'reason' => ['nullable', 'string']]);
        RestrictedSoftware::create(array_merge($data, ['created_by' => auth()->id(), 'updated_by' => auth()->id()]));

        return back()->with('success', 'Restricted software added.');
    }

    public function toggleRestricted(RestrictedSoftware $restrictedSoftware): RedirectResponse
    {
        $restrictedSoftware->update(['is_active' => ! $restrictedSoftware->is_active, 'updated_by' => auth()->id()]);

        return back()->with('success', 'Restricted software status updated.');
    }

    public function compliance()
    {
        $licenses = SoftwareLicense::withCount(['installations as installed_count' => fn ($query) => $query->whereNull('uninstalled_at')])->get();
        $summary = [
            'licensed' => $licenses->filter(fn ($license) => $license->installed_count <= ($license->total_licenses ?? $license->seats_purchased ?? 0))->count(),
            'over_limit' => $licenses->filter(fn ($license) => $license->installed_count > ($license->total_licenses ?? $license->seats_purchased ?? 0))->count(),
            'expired' => $licenses->where('status', 'expired')->count(),
            'restricted' => RestrictedSoftware::where('is_active', true)->count(),
        ];

        return view('software.compliance', compact('licenses', 'summary'));
    }

    private function validatedLicense(Request $request): array
    {
        return $request->validate(['software_name' => ['required', 'string', 'max:255'], 'publisher' => ['nullable', 'string', 'max:255'], 'license_key' => ['nullable', 'string', 'max:500'], 'total_licenses' => ['required', 'integer', 'min:0'], 'expiry_date' => ['nullable', 'date'], 'status' => ['required', 'in:active,expired,suspended']]);
    }
}
