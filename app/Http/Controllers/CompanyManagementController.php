<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyManagementController extends Controller
{
    public function index()
    {
        $companies = Company::orderBy('name')->paginate(20);

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:companies,slug'],
            'domain' => ['nullable', 'string', 'max:255', 'unique:companies,domain'],
            'brand_color' => ['nullable', 'string', 'max:20'],
            'logo_url' => ['nullable', 'url'],
            'portal_url' => ['nullable', 'url'],
            'support_email' => ['nullable', 'email'],
            'is_active' => ['boolean'],
        ]);

        Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:companies,slug,' . $company->id],
            'domain' => ['nullable', 'string', 'max:255', 'unique:companies,domain,' . $company->id],
            'brand_color' => ['nullable', 'string', 'max:20'],
            'logo_url' => ['nullable', 'url'],
            'portal_url' => ['nullable', 'url'],
            'support_email' => ['nullable', 'email'],
            'is_active' => ['boolean'],
        ]);

        $company->update($data);

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Company removed successfully.');
    }
}
