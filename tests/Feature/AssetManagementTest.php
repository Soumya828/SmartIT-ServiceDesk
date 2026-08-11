<?php

use App\Models\Asset;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use App\Models\WarrantyRecord;
use App\Models\AssetAssignmentHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the asset list and create pages', function () {
    $this->get(route('assets.index'))->assertOk();
    $this->get(route('assets.create'))->assertOk();
});

it('creates, searches, updates, and soft deletes an asset', function () {
    $user = User::factory()->create();
    $department = Department::create(['name' => 'IT', 'code' => 'IT']);
    $location = Location::create(['name' => 'HQ', 'code' => 'HQ']);

    $payload = [
        'asset_tag' => 'AST-1001',
        'hostname' => 'DESKTOP-1001',
        'serial_number' => 'SN-1001',
        'asset_type' => 'Desktop',
        'manufacturer' => 'Dell',
        'model' => 'OptiPlex',
        'os_name' => 'Windows',
        'os_version' => '11',
        'assigned_user_id' => $user->id,
        'department_id' => $department->id,
        'location_id' => $location->id,
        'status' => 'assigned',
        'purchase_date' => '2026-01-01',
        'warranty_expiry_date' => '2028-01-01',
    ];

    $response = $this->post(route('assets.store'), $payload);
    $asset = Asset::first();

    $response->assertRedirect(route('assets.show', $asset));
    expect($asset->asset_tag)->toBe('AST-1001');
    $this->get(route('assets.index', ['search' => 'DESKTOP-1001']))->assertSee('AST-1001');
    $this->put(route('assets.update', $asset), [...$payload, 'hostname' => 'DESKTOP-UPDATED'])->assertRedirect(route('assets.show', $asset));
    expect($asset->fresh()->hostname)->toBe('DESKTOP-UPDATED');
    $this->delete(route('assets.destroy', $asset))->assertRedirect(route('assets.index'));
    expect($asset->fresh()->trashed())->toBeTrue();
});

it('records warranty and lifecycle events for an asset', function () {
    $user = User::factory()->create();
    $asset = Asset::create(['asset_tag' => 'AST-2001', 'name' => 'Laptop', 'asset_type' => 'Laptop', 'status' => 'in_stock']);

    $this->post(route('assets.warranty.store', $asset), [
        'provider' => 'Dell',
        'warranty_number' => 'W-100',
        'ends_at' => now()->addDays(20)->toDateString(),
    ])->assertRedirect();

    $this->post(route('assets.assignments.store', $asset), [
        'event_type' => 'assigned',
        'user_id' => $user->id,
        'notes' => 'Issued to support engineer',
    ])->assertRedirect();

    expect(WarrantyRecord::where('asset_id', $asset->id)->count())->toBe(1)
        ->and(AssetAssignmentHistory::where('asset_id', $asset->id)->value('event_type'))->toBe('assigned')
        ->and($asset->fresh()->status)->toBe('assigned')
        ->and($asset->fresh()->assigned_user_id)->toBe($user->id);
});
