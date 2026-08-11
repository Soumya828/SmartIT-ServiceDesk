<?php

if (! class_exists(\Illuminate\Foundation\Application::class) && file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
}

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use App\Http\Middleware\AuthenticateAgent;
use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetTenantFromRequest;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'agent.auth' => AuthenticateAgent::class,
            'force.https' => ForceHttps::class,
            'permission' => PermissionMiddleware::class,
            'role' => RoleMiddleware::class,
            'set.tenant' => SetTenantFromRequest::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('agents:check-offline')->everyFiveMinutes();
        $schedule->command('automation:scan')->hourly();
        $schedule->command('tickets:check-sla')->everyFiveMinutes();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
