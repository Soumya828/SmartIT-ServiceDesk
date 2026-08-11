<?php

use App\Http\Controllers\AgentManagementController;
use App\Http\Controllers\AssetManagementController;
use App\Http\Controllers\CompanyManagementController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\NetworkDiscoveryController;
use App\Http\Controllers\DiscoveredDeviceController;
use App\Http\Controllers\AutomationRuleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HardwareInventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SoftwareInventoryController;
use App\Http\Controllers\TicketManagementController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AssetQrController;
use App\Http\Controllers\AssetMovementController;
use App\Http\Controllers\Microsoft365Controller;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\RootCauseController;
use App\Http\Controllers\KnownErrorController;
use App\Models\Company;
use Illuminate\Support\Facades\Route;

Route::bind('company', fn ($value) => Company::where('slug', $value)->firstOrFail());

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'set.tenant'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:dashboard.view');

    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index')
        ->middleware('permission:users.manage');
    Route::get('/users/dashboard', [UserManagementController::class, 'dashboard'])
        ->name('users.dashboard')
        ->middleware('permission:users.view|users.manage');
    Route::get('/users/create', [UserManagementController::class, 'create'])
        ->name('users.create')
        ->middleware('permission:users.manage');
    Route::post('/users', [UserManagementController::class, 'store'])
        ->name('users.store')
        ->middleware('permission:users.manage');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])
        ->name('users.show')
        ->middleware('permission:users.view|users.manage');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])
        ->name('users.edit')
        ->middleware('permission:users.manage');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])
        ->name('users.update')
        ->middleware('permission:users.manage');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy')
        ->middleware('permission:users.manage');
    Route::post('/users/import', [UserManagementController::class, 'import'])
        ->name('users.import')
        ->middleware('permission:users.manage');
    Route::get('/users/export', [UserManagementController::class, 'export'])
        ->name('users.export')
        ->middleware('permission:users.manage');

    // Roles and permissions
    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index')
        ->middleware('permission:roles.manage');
    Route::get('/roles/create', [RoleController::class, 'create'])
        ->name('roles.create')
        ->middleware('permission:roles.manage');
    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store')
        ->middleware('permission:roles.manage');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->name('roles.edit')
        ->middleware('permission:roles.manage');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->name('roles.update')
        ->middleware('permission:roles.manage');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->name('roles.destroy')
        ->middleware('permission:roles.manage');

    Route::get('/permissions', [PermissionController::class, 'index'])
        ->name('permissions.index')
        ->middleware('permission:roles.manage');

    // Tenant admin management
    Route::get('/companies', [CompanyManagementController::class, 'index'])
        ->name('companies.index')
        ->middleware('permission:companies.manage');
    Route::get('/companies/create', [CompanyManagementController::class, 'create'])
        ->name('companies.create')
        ->middleware('permission:companies.manage');
    Route::post('/companies', [CompanyManagementController::class, 'store'])
        ->name('companies.store')
        ->middleware('permission:companies.manage');
    Route::get('/companies/{company}/edit', [CompanyManagementController::class, 'edit'])
        ->name('companies.edit')
        ->middleware('permission:companies.manage');
    Route::put('/companies/{company}', [CompanyManagementController::class, 'update'])
        ->name('companies.update')
        ->middleware('permission:companies.manage');
    Route::delete('/companies/{company}', [CompanyManagementController::class, 'destroy'])
        ->name('companies.destroy')
        ->middleware('permission:companies.manage');

    Route::get('/microsoft-365', [Microsoft365Controller::class, 'dashboard'])
        ->name('microsoft.dashboard')
        ->middleware('permission:dashboard.view');
    Route::get('/microsoft-365/users', [Microsoft365Controller::class, 'syncUsers'])
        ->name('microsoft.users')
        ->middleware('permission:users.view|users.manage');
    Route::get('/microsoft-365/licenses', [Microsoft365Controller::class, 'licenses'])
        ->name('microsoft.licenses')
        ->middleware('permission:software.view|software.manage');
    Route::get('/microsoft-365/security', [Microsoft365Controller::class, 'security'])
        ->name('microsoft.security')
        ->middleware('permission:reports.view');
    Route::get('/permissions/create', [PermissionController::class, 'create'])
        ->name('permissions.create')
        ->middleware('permission:roles.manage');
    Route::post('/permissions', [PermissionController::class, 'store'])
        ->name('permissions.store')
        ->middleware('permission:roles.manage');
    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])
        ->name('permissions.edit')
        ->middleware('permission:roles.manage');
    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
        ->name('permissions.update')
        ->middleware('permission:roles.manage');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
        ->name('permissions.destroy')
        ->middleware('permission:roles.manage');

    Route::get('/assets', [AssetManagementController::class, 'index'])
        ->name('assets.index')
        ->middleware('permission:assets.view|assets.manage');
    Route::get('/assets/create', [AssetManagementController::class, 'create'])
        ->name('assets.create')
        ->middleware('permission:assets.manage');
    Route::post('/assets', [AssetManagementController::class, 'store'])
        ->name('assets.store')
        ->middleware('permission:assets.manage');
    Route::get('/assets/{asset}', [AssetManagementController::class, 'show'])
        ->name('assets.show')
        ->middleware('permission:assets.view|assets.manage');
    Route::get('/assets/{asset}/edit', [AssetManagementController::class, 'edit'])
        ->name('assets.edit')
        ->middleware('permission:assets.manage');
    Route::put('/assets/{asset}', [AssetManagementController::class, 'update'])
        ->name('assets.update')
        ->middleware('permission:assets.manage');
    Route::delete('/assets/{asset}', [AssetManagementController::class, 'destroy'])
        ->name('assets.destroy')
        ->middleware('permission:assets.manage');
    Route::post('/assets/{asset}/warranty', [AssetManagementController::class, 'storeWarranty'])
        ->name('assets.warranty.store')
        ->middleware('permission:warranty.manage');
    Route::put('/warranty-records/{warrantyRecord}', [AssetManagementController::class, 'updateWarranty'])
        ->name('warranty-records.update')
        ->middleware('permission:warranty.manage');
    Route::post('/assets/{asset}/assignments', [AssetManagementController::class, 'storeAssignment'])
        ->name('assets.assignments.store')
        ->middleware('permission:assets.manage');
    
    // Asset QR & Movement routes
    Route::get('/assets/{asset}/qr', [AssetQrController::class, 'show'])
        ->name('assets.qr.show')
        ->middleware('permission:assets.view|assets.manage');

    Route::get('/assets/qr/scan', [AssetQrController::class, 'scanner'])
        ->name('assets.qr.scan')
        ->middleware('permission:assets.view|assets.manage');

    Route::get('/assets/qr/lookup/{asset_tag}', [AssetQrController::class, 'lookup'])
        ->name('assets.qr.lookup')
        ->middleware('permission:assets.view|assets.manage');

    Route::get('/assets/qr/bulk', [AssetQrController::class, 'bulkForm'])
        ->name('assets.qr.bulk')
        ->middleware('permission:assets.manage');

    Route::post('/assets/qr/bulk-generate', [AssetQrController::class, 'bulkGenerate'])
        ->name('assets.qr.bulk.generate')
        ->middleware('permission:assets.manage');

    Route::get('/assets/qr/print', [AssetQrController::class, 'print'])
        ->name('assets.qr.print')
        ->middleware('permission:assets.manage');

    Route::get('/assets/movements', [AssetMovementController::class, 'index'])
        ->name('assets.movements.index')
        ->middleware('permission:assets.view|assets.manage');

    Route::post('/assets/{asset}/check-out', [AssetMovementController::class, 'checkOut'])
        ->name('assets.checkout')
        ->middleware('permission:assets.manage');

    Route::post('/assets/{asset}/check-in', [AssetMovementController::class, 'checkIn'])
        ->name('assets.checkin')
        ->middleware('permission:assets.manage');
    Route::get('/warranty-report', [AssetManagementController::class, 'warrantyReport'])
        ->name('warranty-report')
        ->middleware('permission:warranty.manage');

    Route::get('/tickets', [TicketManagementController::class, 'index'])
        ->name('tickets.index')
        ->middleware('permission:tickets.view|tickets.view-own');
    Route::get('/tickets/create', [TicketManagementController::class, 'create'])
        ->name('tickets.create')
        ->middleware('permission:tickets.create');
    Route::post('/tickets', [TicketManagementController::class, 'store'])
        ->name('tickets.store')
        ->middleware('permission:tickets.create');
    Route::get('/tickets/options', [TicketManagementController::class, 'manageOptions'])
        ->name('tickets.options')
        ->middleware('permission:tickets.manage');
    Route::get('/tickets/sla-report', [TicketManagementController::class, 'slaReport'])
        ->name('tickets.sla-report')
        ->middleware('permission:tickets.manage');
    Route::put('/sla-policies/{slaPolicy}', [TicketManagementController::class, 'updateSlaPolicy'])
        ->name('sla-policies.update')
        ->middleware('permission:tickets.manage');
    Route::post('/tickets/options/categories', [TicketManagementController::class, 'storeCategory'])
        ->name('tickets.categories.store')
        ->middleware('permission:tickets.manage');
    Route::post('/tickets/options/priorities', [TicketManagementController::class, 'storePriority'])
        ->name('tickets.priorities.store')
        ->middleware('permission:tickets.manage');
    Route::get('/tickets/{ticket}', [TicketManagementController::class, 'show'])
        ->name('tickets.show')
        ->middleware('permission:tickets.view|tickets.view-own');
    Route::get('/tickets/{ticket}/edit', [TicketManagementController::class, 'edit'])
        ->name('tickets.edit')
        ->middleware('permission:tickets.manage|tickets.update-assigned');
    Route::put('/tickets/{ticket}', [TicketManagementController::class, 'update'])
        ->name('tickets.update')
        ->middleware('permission:tickets.manage|tickets.update-assigned');
    Route::patch('/tickets/{ticket}/status', [TicketManagementController::class, 'updateStatus'])
        ->name('tickets.status')
        ->middleware('permission:tickets.manage|tickets.resolve');
    Route::post('/tickets/{ticket}/comments', [TicketManagementController::class, 'storeComment'])
        ->name('tickets.comments.store')
        ->middleware('permission:tickets.comment|tickets.comment-own');
    Route::patch('/tickets/{ticket}/resolution', [TicketManagementController::class, 'updateResolution'])
        ->name('tickets.resolution')
        ->middleware('permission:tickets.manage|tickets.resolve');

    Route::get('/companies/{company}/portal-settings', [CompanyManagementController::class, 'edit'])
        ->name('companies.portal.edit')
        ->middleware('permission:companies.manage');

    // Service Catalog
    Route::get('/service-catalog', [\App\Http\Controllers\ServiceCatalogController::class, 'index'])
        ->name('service-catalog.index')
        ->middleware('permission:servicecatalog.view|servicecatalog.view-own|tickets.view|tickets.view-own|dashboard.view');
    Route::get('/service-catalog/create', [\App\Http\Controllers\ServiceCatalogController::class, 'create'])
        ->name('service-catalog.create')
        ->middleware('permission:servicecatalog.create|tickets.create|dashboard.view');
    Route::post('/service-catalog', [\App\Http\Controllers\ServiceCatalogController::class, 'store'])
        ->name('service-catalog.store')
        ->middleware('permission:servicecatalog.create|tickets.create|dashboard.view');
    Route::get('/service-catalog/{serviceCatalogRequest}', [\App\Http\Controllers\ServiceCatalogController::class, 'show'])
        ->name('service-catalog.show')
        ->middleware('permission:servicecatalog.view|servicecatalog.view-own|tickets.view|tickets.view-own|dashboard.view');

    Route::get('/portal/{company}', [CustomerPortalController::class, 'landing'])
        ->name('portal.landing');
    Route::post('/portal/{company}/tickets', [CustomerPortalController::class, 'storeTicket'])
        ->name('portal.tickets.store');
    Route::post('/service-catalog/{serviceCatalogRequest}/approve', [\App\Http\Controllers\ServiceCatalogController::class, 'approve'])
        ->name('service-catalog.approve')
        ->middleware('permission:servicecatalog.approve|servicecatalog.manage|tickets.manage|dashboard.view');
    Route::post('/service-catalog/{serviceCatalogRequest}/fulfill', [\App\Http\Controllers\ServiceCatalogController::class, 'fulfill'])
        ->name('service-catalog.fulfill')
        ->middleware('permission:servicecatalog.fulfill|servicecatalog.manage|tickets.manage|dashboard.view');

    Route::get('/agents/dashboard', [AgentManagementController::class, 'dashboard'])
        ->name('agents.dashboard')
        ->middleware('permission:agents.view');

    Route::get('/agents/health', [AgentManagementController::class, 'health'])
        ->name('agents.health')
        ->middleware('permission:agents.health|agents.view');

    Route::get('/agents/alerts', [AgentManagementController::class, 'alerts'])
        ->name('agents.alerts')
        ->middleware('permission:agents.alerts|agents.view');

    Route::get('/agents/deployment', [AgentManagementController::class, 'deployment'])
        ->name('agents.deployment')
        ->middleware('permission:agents.deploy|agents.view');

    Route::get('/agents', [AgentManagementController::class, 'index'])
        ->name('agents.index')
        ->middleware('permission:agents.view');

    Route::get('/agents/{agent}', [AgentManagementController::class, 'show'])
        ->name('agents.show')
        ->middleware('permission:agents.view');

    Route::get('/software', [SoftwareInventoryController::class, 'index'])
        ->name('software.index')
        ->middleware('permission:software.view|software.manage');
    Route::get('/software/licenses', [SoftwareInventoryController::class, 'licenses'])
        ->name('software.licenses')
        ->middleware('permission:software.manage');
    Route::get('/software/licenses/create', [SoftwareInventoryController::class, 'createLicense'])
        ->name('software.licenses.create')
        ->middleware('permission:software.manage');
    Route::post('/software/licenses', [SoftwareInventoryController::class, 'storeLicense'])
        ->name('software.licenses.store')
        ->middleware('permission:software.manage');
    Route::get('/software/licenses/{license}/edit', [SoftwareInventoryController::class, 'editLicense'])
        ->name('software.licenses.edit')
        ->middleware('permission:software.manage');
    Route::put('/software/licenses/{license}', [SoftwareInventoryController::class, 'updateLicense'])
        ->name('software.licenses.update')
        ->middleware('permission:software.manage');
    Route::get('/software/restricted', [SoftwareInventoryController::class, 'restricted'])
        ->name('software.restricted')
        ->middleware('permission:software.manage');
    Route::post('/software/restricted', [SoftwareInventoryController::class, 'storeRestricted'])
        ->name('software.restricted.store')
        ->middleware('permission:software.manage');
    Route::patch('/software/restricted/{restrictedSoftware}/toggle', [SoftwareInventoryController::class, 'toggleRestricted'])
        ->name('software.restricted.toggle')
        ->middleware('permission:software.manage');
    Route::get('/software/compliance', [SoftwareInventoryController::class, 'compliance'])
        ->name('software.compliance')
        ->middleware('permission:software.manage');
    Route::get('/software/{softwareName}', [SoftwareInventoryController::class, 'showSoftware'])
        ->name('software.show')
        ->middleware('permission:software.view|software.manage');

    Route::get('/hardware', [HardwareInventoryController::class, 'index'])
        ->name('hardware.index')
        ->middleware('permission:hardware.view');

    Route::get('/hardware-inventory', [HardwareInventoryController::class, 'index'])
        ->name('hardware.inventory.index')
        ->middleware('permission:hardware.view|hardware.manage');

    Route::get('/hardware-inventory/dashboard', [HardwareInventoryController::class, 'dashboard'])
        ->name('hardware.inventory.dashboard')
        ->middleware('permission:hardware.view|hardware.manage');

    Route::get('/hardware-inventory/{asset}', [HardwareInventoryController::class, 'show'])
        ->name('hardware.inventory.show')
        ->middleware('permission:hardware.view|hardware.manage');

    Route::get('/hardware-inventory/{asset}/history', [HardwareInventoryController::class, 'history'])
        ->name('hardware.inventory.history')
        ->middleware('permission:hardware.view|hardware.manage');

    Route::get('/hardware-inventory/reports/export', [HardwareInventoryController::class, 'exportReports'])
        ->name('hardware.inventory.reports.export')
        ->middleware('permission:hardware.view|hardware.manage');

    Route::get('/hardware-inventory/reports', [HardwareInventoryController::class, 'reports'])
        ->name('hardware.inventory.reports')
        ->middleware('permission:hardware.view|hardware.manage');

    // Network discovery
    Route::get('/network', [NetworkDiscoveryController::class, 'dashboard'])
        ->name('network.dashboard')
        ->middleware('permission:network.view|hardware.view');

    Route::get('/network/discovered', [DiscoveredDeviceController::class, 'index'])
        ->name('network.discovered.index')
        ->middleware('permission:network.view|hardware.view');

    Route::get('/network/scans', [NetworkDiscoveryController::class, 'scans'])
        ->name('network.scans.index')
        ->middleware('permission:network.view|hardware.view');

    Route::post('/network/scan', [NetworkDiscoveryController::class, 'startScan'])
        ->name('network.scan.start')
        ->middleware('permission:network.manage|hardware.manage');

    Route::get('/network/ip-utilization', [NetworkDiscoveryController::class, 'ipUtilization'])
        ->name('network.ip.utilization')
        ->middleware('permission:network.view|hardware.view');

    Route::post('/network/discovered/{device}/add-to-asset', [DiscoveredDeviceController::class, 'addToAsset'])
        ->name('network.discovered.add_to_asset')
        ->middleware('permission:assets.manage');

    // CMDB (Configuration Management Database)
    Route::get('/cmdb', [\App\Http\Controllers\CmdbController::class, 'dashboard'])
        ->name('cmdb.dashboard')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/cmdb/cis', [\App\Http\Controllers\CiController::class, 'index'])
        ->name('cmdb.cis.index')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/cmdb/cis/create', [\App\Http\Controllers\CiController::class, 'create'])
        ->name('cmdb.cis.create')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::post('/cmdb/cis', [\App\Http\Controllers\CiController::class, 'store'])
        ->name('cmdb.cis.store')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::get('/cmdb/cis/{ci}', [\App\Http\Controllers\CiController::class, 'show'])
        ->name('cmdb.cis.show')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/cmdb/cis/{ci}/edit', [\App\Http\Controllers\CiController::class, 'edit'])
        ->name('cmdb.cis.edit')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::put('/cmdb/cis/{ci}', [\App\Http\Controllers\CiController::class, 'update'])
        ->name('cmdb.cis.update')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::delete('/cmdb/cis/{ci}', [\App\Http\Controllers\CiController::class, 'destroy'])
        ->name('cmdb.cis.destroy')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::post('/cmdb/cis', [\App\Http\Controllers\CiController::class, 'store'])
        ->name('cmdb.cis.store')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::get('/cmdb/relationships', [\App\Http\Controllers\RelationshipController::class, 'index'])
        ->name('cmdb.relationships.index')
        ->middleware('permission:cmdb.view|assets.view');

    Route::post('/cmdb/relationships', [\App\Http\Controllers\RelationshipController::class, 'store'])
        ->name('cmdb.relationships.store')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::delete('/cmdb/relationships/{relationship}', [\App\Http\Controllers\RelationshipController::class, 'destroy'])
        ->name('cmdb.relationships.destroy')
        ->middleware('permission:cmdb.manage|assets.manage');

    Route::get('/cmdb/relationships/map', [\App\Http\Controllers\RelationshipController::class, 'map'])
        ->name('cmdb.relationships.map')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/cmdb/relationships/graph-data', [\App\Http\Controllers\RelationshipController::class, 'graphData'])
        ->name('cmdb.relationships.graph')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/cmdb/dependencies/{ci?}', [\App\Http\Controllers\DependencyController::class, 'show'])
        ->name('cmdb.dependencies.show')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/cmdb/impact/{ci}', [\App\Http\Controllers\ImpactController::class, 'show'])
        ->name('cmdb.impact.show')
        ->middleware('permission:cmdb.view|assets.view');

    Route::get('/automation-rules', [AutomationRuleController::class, 'index'])
        ->name('automation-rules.index')
        ->middleware('permission:automation.view');
    Route::patch('/automation-rules/{automationRule}/toggle', [AutomationRuleController::class, 'toggle'])
        ->name('automation-rules.toggle')
        ->middleware('permission:automation.manage');

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index')
        ->middleware('permission:reports.view');
    Route::get('/reports/{type}', [ReportController::class, 'show'])
        ->name('reports.show')
        ->middleware('permission:reports.view');

    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index')
        ->middleware('permission:settings.manage');
    Route::put('/settings/config/{group}', [SettingController::class, 'saveSettings'])
        ->name('settings.config.save')
        ->middleware('permission:settings.manage');
    Route::post('/settings/{resource}', [SettingController::class, 'store'])
        ->name('settings.store')
        ->middleware('permission:settings.manage');
    Route::put('/settings/{resource}/{id}', [SettingController::class, 'update'])
        ->name('settings.update')
        ->middleware('permission:settings.manage');
    Route::delete('/settings/{resource}/{id}', [SettingController::class, 'destroy'])
        ->name('settings.destroy')
        ->middleware('permission:settings.manage');
    Route::patch('/settings/automation-rules/{automationRule}/toggle', [SettingController::class, 'toggleAutomation'])
        ->name('settings.automation.toggle')
        ->middleware('permission:settings.manage');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    // Knowledge Base
    Route::prefix('kb')->name('kb.')->group(function(){
        Route::get('/', [\App\Http\Controllers\KnowledgeController::class,'home'])->name('home');
        Route::get('/search', [\App\Http\Controllers\KnowledgeController::class,'search'])->name('search');

        Route::get('/categories', [\App\Http\Controllers\KbCategoryController::class,'index'])->name('categories.index');

        Route::get('/articles', [\App\Http\Controllers\KbArticleController::class,'index'])->name('articles.index');
        Route::get('/articles/{article}', [\App\Http\Controllers\KbArticleController::class,'show'])->name('articles.show');

        Route::get('/faqs', [\App\Http\Controllers\KbFaqController::class,'index'])->name('faqs.index');
    });

    // Vulnerability Management
    Route::prefix('vulnerabilities')->name('vulnerabilities.')->group(function(){
        Route::get('dashboard', [\App\Http\Controllers\VulnerabilityController::class,'dashboard'])->name('dashboard')->middleware('permission:vulnerabilities.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/', [\App\Http\Controllers\VulnerabilityController::class,'index'])->name('index')->middleware('permission:vulnerabilities.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/{vulnerability}', [\App\Http\Controllers\VulnerabilityController::class,'show'])->name('show')->middleware('permission:vulnerabilities.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::post('/import', [\App\Http\Controllers\VulnerabilityController::class,'importCve'])->name('import')->middleware('permission:vulnerabilities.manage|tickets.manage|dashboard.view');

        Route::get('/critical', [\App\Http\Controllers\VulnerabilityController::class,'index'])->name('critical')->middleware('permission:vulnerabilities.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');

        Route::get('/asset/{asset}', [\App\Http\Controllers\AssetRiskController::class,'report'])->name('asset.report')->middleware('permission:vulnerabilities.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');

        // Remediation
        Route::get('/remediation', [\App\Http\Controllers\RemediationController::class,'index'])->name('remediation.index')->middleware('permission:vulnerabilities.manage|tickets.manage|dashboard.view');
        Route::post('/{vulnerability}/remediation', [\App\Http\Controllers\RemediationController::class,'store'])->name('remediation.store')->middleware('permission:vulnerabilities.manage|tickets.manage|dashboard.view');
        Route::post('/remediation/{task}/update', [\App\Http\Controllers\RemediationController::class,'update'])->name('remediation.update')->middleware('permission:vulnerabilities.manage|tickets.manage|dashboard.view');
    });

    // Patch Management
    Route::prefix('patches')->name('patches.')->group(function(){
        Route::get('dashboard', [\App\Http\Controllers\PatchController::class,'dashboard'])->name('dashboard')->middleware('permission:patches.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/', [\App\Http\Controllers\PatchController::class,'index'])->name('index')->middleware('permission:patches.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/create', [\App\Http\Controllers\PatchController::class,'create'])->name('create')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::post('/', [\App\Http\Controllers\PatchController::class,'store'])->name('store')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::get('/{patch}', [\App\Http\Controllers\PatchController::class,'show'])->name('show')->middleware('permission:patches.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');

        // Approvals
        Route::get('/approvals', [\App\Http\Controllers\PatchApprovalController::class,'index'])->name('approvals.index')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::post('/{patch}/request-approval', [\App\Http\Controllers\PatchApprovalController::class,'requestApproval'])->name('approvals.request')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::post('/approvals/{approval}/decide', [\App\Http\Controllers\PatchApprovalController::class,'decide'])->name('approvals.decide')->middleware('permission:patches.manage|tickets.manage|dashboard.view');

        // Deployments
        Route::get('/deployments', [\App\Http\Controllers\PatchDeploymentController::class,'index'])->name('deployments.index')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::get('/deployments/create', [\App\Http\Controllers\PatchDeploymentController::class,'create'])->name('deployments.create')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::post('/deployments', [\App\Http\Controllers\PatchDeploymentController::class,'store'])->name('deployments.store')->middleware('permission:patches.manage|tickets.manage|dashboard.view');
        Route::get('/deployments/{patchDeployment}', [\App\Http\Controllers\PatchDeploymentController::class,'show'])->name('deployments.show')->middleware('permission:patches.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');

        // Reports
        Route::get('/reports/compliance', [\App\Http\Controllers\PatchReportController::class,'compliance'])->name('reports.compliance')->middleware('permission:patches.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
    });
    
    // Software Deployment
    Route::prefix('deployments')->name('deployments.')->group(function(){
        Route::get('/packages', [\App\Http\Controllers\PackageController::class,'index'])->name('packages.index')->middleware('permission:deployments.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/packages/create', [\App\Http\Controllers\PackageController::class,'create'])->name('packages.create')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');
        Route::post('/packages', [\App\Http\Controllers\PackageController::class,'store'])->name('packages.store')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');

        Route::get('/', [\App\Http\Controllers\DeploymentController::class,'index'])->name('index')->middleware('permission:deployments.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/create', [\App\Http\Controllers\DeploymentController::class,'create'])->name('create')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');
        Route::post('/', [\App\Http\Controllers\DeploymentController::class,'store'])->name('store')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');
        Route::get('/{deployment}', [\App\Http\Controllers\DeploymentController::class,'show'])->name('show')->middleware('permission:deployments.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');

        Route::get('/policies', [\App\Http\Controllers\PolicyController::class,'index'])->name('policies.index')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');
        Route::get('/policies/create', [\App\Http\Controllers\PolicyController::class,'create'])->name('policies.create')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');
        Route::post('/policies', [\App\Http\Controllers\PolicyController::class,'store'])->name('policies.store')->middleware('permission:deployments.manage|tickets.manage|dashboard.view');
    });
    // Problem Management
    Route::prefix('problems')->name('problems.')->group(function(){
        Route::get('dashboard', [ProblemController::class,'dashboard'])->name('dashboard')->middleware('permission:problems.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('/', [ProblemController::class,'index'])->name('index')->middleware('permission:problems.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('create', [ProblemController::class,'create'])->name('create')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
        Route::post('/', [ProblemController::class,'store'])->name('store')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
        Route::get('{problem}', [ProblemController::class,'show'])->name('show')->middleware('permission:problems.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
        Route::get('{problem}/edit', [ProblemController::class,'edit'])->name('edit')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
        Route::put('{problem}', [ProblemController::class,'update'])->name('update')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
        Route::delete('{problem}', [ProblemController::class,'destroy'])->name('destroy')->middleware('permission:problems.manage|tickets.manage|dashboard.view');

        Route::post('{problem}/root-causes', [RootCauseController::class,'store'])->name('root-causes.store')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
        Route::put('{problem}/root-causes/{rootCause}', [RootCauseController::class,'update'])->name('root-causes.update')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
        Route::delete('{problem}/root-causes/{rootCause}', [RootCauseController::class,'destroy'])->name('root-causes.destroy')->middleware('permission:problems.manage|tickets.manage|dashboard.view');

        Route::post('{problem}/known-errors', [KnownErrorController::class,'store'])->name('known-errors.store')->middleware('permission:problems.manage|tickets.manage|dashboard.view');
    });

    Route::get('known-errors', [KnownErrorController::class,'index'])->name('known_errors.index')->middleware('permission:problems.view|tickets.view|tickets.view-own|tickets.manage|dashboard.view');
    Route::delete('known-errors/{knownError}', [KnownErrorController::class,'destroy'])->name('known_errors.destroy')->middleware('permission:problems.manage|tickets.manage|dashboard.view');

    // Change Management (ITIL)
    Route::get('/changes', [\App\Http\Controllers\ChangeController::class, 'index'])
        ->name('changes.index')
        ->middleware('permission:changes.view|changes.manage|tickets.manage|tickets.create');

    Route::get('/changes/create', [\App\Http\Controllers\ChangeController::class, 'create'])
        ->name('changes.create')
        ->middleware('permission:changes.manage|tickets.manage|tickets.create');

    Route::post('/changes', [\App\Http\Controllers\ChangeController::class, 'store'])
        ->name('changes.store')
        ->middleware('permission:changes.manage|tickets.manage|tickets.create');

    Route::get('/changes/{change}', [\App\Http\Controllers\ChangeController::class, 'show'])
        ->name('changes.show')
        ->middleware('permission:changes.view|changes.manage|tickets.manage|tickets.create');

    Route::get('/changes/{change}/edit', [\App\Http\Controllers\ChangeController::class, 'edit'])
        ->name('changes.edit')
        ->middleware('permission:changes.manage|tickets.manage|tickets.create');

    Route::put('/changes/{change}', [\App\Http\Controllers\ChangeController::class, 'update'])
        ->name('changes.update')
        ->middleware('permission:changes.manage|tickets.manage|tickets.create');

    Route::post('/changes/{change}/submit', [\App\Http\Controllers\ChangeController::class, 'submitForApproval'])
        ->name('changes.submit')
        ->middleware('permission:changes.manage|tickets.manage|tickets.create');

    Route::post('/changes/{change}/close', [\App\Http\Controllers\ChangeController::class, 'close'])
        ->name('changes.close')
        ->middleware('permission:changes.manage|tickets.manage|tickets.create');

    Route::get('/change-calendar', [\App\Http\Controllers\ChangeController::class, 'calendar'])
        ->name('changes.calendar')
        ->middleware('permission:changes.view|changes.manage|tickets.manage|tickets.create');

    Route::get('/cab/approvals', [\App\Http\Controllers\CabController::class, 'index'])
        ->name('cab.index')
        ->middleware('permission:changes.cab|tickets.manage|tickets.create');

    Route::post('/cab/approvals/{approval}/decide', [\App\Http\Controllers\CabController::class, 'decide'])
        ->name('cab.decide')
        ->middleware('permission:changes.cab|tickets.manage|tickets.create');

    Route::get('/changes/reports', [\App\Http\Controllers\ChangeController::class, 'reports'])
        ->name('changes.reports')
        ->middleware('permission:changes.view|changes.manage|tickets.manage|tickets.create');
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');
});
