<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->environment('production')) {
            Model::preventLazyLoading();
            Model::preventAccessingMissingAttributes();
        }

        // Force HTTPS scheme when configured or in production
        if (config('app.force_https', env('FORCE_HTTPS', false)) || $this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
