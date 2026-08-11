<?php

use App\Models\Department;
use App\Models\SystemSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the settings master data workspace', function () {
    $this->get(route('settings.index'))->assertOk()->assertSee('Departments')->assertSee('Email settings');
});

it('creates, updates, and deletes a department through settings', function () {
    $response = $this->post(route('settings.store', 'departments'), ['name' => 'Finance', 'code' => 'FIN', 'is_active' => 1]);
    $response->assertRedirect();
    $department = Department::where('code', 'FIN')->firstOrFail();

    $this->put(route('settings.update', ['departments', $department->id]), ['name' => 'Finance IT', 'code' => 'FIN', 'is_active' => 1])->assertRedirect();
    expect($department->fresh()->name)->toBe('Finance IT');
    $this->delete(route('settings.destroy', ['departments', $department->id]))->assertRedirect();
    expect($department->fresh()->trashed())->toBeTrue();
});

it('saves email and system settings', function () {
    $this->put(route('settings.config.save', 'email'), ['mail_from_name' => 'SmartIT', 'mail_from_address' => 'it@example.com', 'mail_host' => 'smtp.example.com', 'mail_port' => 2525])->assertRedirect();
    $this->put(route('settings.config.save', 'system'), ['app_name' => 'SmartIT Desk', 'timezone' => 'UTC', 'date_format' => 'd M Y'])->assertRedirect();

    expect(SystemSetting::where('key', 'mail_from_address')->value('value'))->toBe('it@example.com')
        ->and(SystemSetting::where('key', 'app_name')->value('value'))->toBe('SmartIT Desk');
});
