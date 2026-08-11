<?php

use App\Http\Controllers\Api\AgentApiController;
use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('agent')->group(function () {
    // require HTTPS, and reject remote-command parameters
    Route::post('/register', [AgentApiController::class, 'register'])
        ->middleware(['force.https', 'reject.remote.command', 'throttle:10,1'])
        ->name('api.agent.register');

    Route::middleware(['force.https', 'reject.remote.command', 'agent.auth', 'throttle:120,1'])->group(function () {
        Route::post('/heartbeat', [AgentApiController::class, 'heartbeat'])->name('api.agent.heartbeat');
        Route::post('/inventory-sync', [AgentApiController::class, 'inventorySync'])->name('api.agent.inventory-sync');
        
        // Deployment polling + status reporting (agents must be authenticated)
        Route::get('/{agentId}/deployments/poll', [\App\Http\Controllers\Api\AgentDeploymentController::class, 'poll'])->name('api.agent.deployments.poll');
        Route::post('/deployments/{targetId}/status', [\App\Http\Controllers\Api\AgentDeploymentController::class, 'reportStatus'])->name('api.agent.deployments.status');
    });
});

Route::prefix('mobile')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('api.mobile.login');

    Route::middleware(['force.https', 'api.auth', 'throttle:60,1'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.mobile.logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.mobile.dashboard');
        Route::get('/tickets', [TicketController::class, 'index'])->name('api.mobile.tickets.index');
        Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('api.mobile.tickets.show');
        Route::post('/tickets', [TicketController::class, 'store'])->name('api.mobile.tickets.store');
        Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('api.mobile.tickets.update');
        Route::get('/assets', [AssetController::class, 'index'])->name('api.mobile.assets.index');
        Route::get('/assets/{asset}', [AssetController::class, 'show'])->name('api.mobile.assets.show');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('api.mobile.notifications.index');
        Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('api.mobile.notifications.read');
        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('api.mobile.notifications.readAll');
    });
});