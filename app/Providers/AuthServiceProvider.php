<?php

namespace App\Providers;

use App\Models\Asset;
use App\Models\AutomationRule;
use App\Models\Ticket;
use App\Models\User;
use App\Policies\AssetPolicy;
use App\Policies\AutomationRulePolicy;
use App\Policies\ReportPolicy;
use App\Policies\SettingPolicy;
use App\Policies\SoftwareInventoryPolicy;
use App\Policies\TicketPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Asset::class => AssetPolicy::class,
        Ticket::class => TicketPolicy::class,
        AutomationRule::class => AutomationRulePolicy::class,
        User::class => UserPolicy::class,
        // Policies may be used for future authorization checks
        // Software inventory and settings access are handled by route permissions.
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        Gate::define('dashboard.view', fn ($user) => $user->hasPermissionTo('dashboard.view'));
        Gate::define('reports.view', fn ($user) => $user->hasPermissionTo('reports.view'));
        Gate::define('settings.manage', fn ($user) => $user->hasPermissionTo('settings.manage'));
    }
}
