<?php

namespace App\Http\Middleware;

use App\Models\Company;
use App\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetTenantFromRequest
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = null;

        $companyRoute = $request->route('company');
        if ($companyRoute instanceof Company) {
            $tenant = $companyRoute;
        }

        if (! $tenant && is_string($companyRoute)) {
            $tenant = Company::where('slug', $companyRoute)->first();
        }

        if (! $tenant && Auth::check()) {
            $tenant = Auth::user()->company;
        }

        if ($tenant) {
            app(TenantService::class)->setTenant($tenant);
        }

        return $next($request);
    }
}
