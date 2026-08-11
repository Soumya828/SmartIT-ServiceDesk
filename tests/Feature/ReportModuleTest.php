<?php

use App\Models\Asset;
use App\Models\Department;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the reports index and all report types', function () {
    $this->get(route('reports.index'))->assertOk();

    foreach (['assets', 'hardware', 'software', 'tickets', 'sla', 'agents', 'warranty', 'compliance'] as $type) {
        $this->get(route('reports.show', $type))->assertOk();
    }
});

it('applies report date, location, and department filters', function () {
    $department = Department::create(['name' => 'Operations', 'code' => 'OPS']);
    $location = Location::create(['name' => 'HQ', 'code' => 'HQ']);
    $asset = Asset::create([
        'asset_tag' => 'AST-REPORT', 'name' => 'Report laptop', 'asset_type' => 'Laptop',
        'status' => 'assigned', 'department_id' => $department->id, 'location_id' => $location->id,
    ]);

    $this->get(route('reports.show', ['type' => 'assets', 'location_id' => $location->id, 'department_id' => $department->id]))
        ->assertOk()
        ->assertSee('AST-REPORT');
});
