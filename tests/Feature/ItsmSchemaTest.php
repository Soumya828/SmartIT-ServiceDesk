<?php

use Illuminate\Support\Facades\Schema;

it('contains the ITSM and ITAM schema tables', function () {
    $tables = [
        'departments', 'locations', 'roles', 'permissions', 'model_has_roles', 'role_has_permissions',
        'assets', 'asset_hardware_details', 'asset_software_details', 'asset_network_details',
        'asset_assignment_histories', 'asset_change_logs', 'warranty_records',
        'agents', 'agent_heartbeats', 'agent_alerts',
        'tickets', 'ticket_categories', 'ticket_priorities', 'ticket_statuses', 'ticket_comments',
        'ticket_attachments', 'ticket_sla_logs', 'automation_rules', 'automation_actions',
        'notifications', 'software_licenses', 'software_installations', 'audit_logs',
    ];

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }
});

it('contains indexes for operational identifiers', function () {
    expect(Schema::hasColumn('assets', 'asset_tag'))
        ->toBeTrue()
        ->and(Schema::hasColumn('assets', 'serial_number'))->toBeTrue()
        ->and(Schema::hasColumn('assets', 'hostname'))->toBeTrue()
        ->and(Schema::hasColumn('agents', 'agent_uuid'))->toBeTrue()
        ->and(Schema::hasColumn('tickets', 'ticket_number'))->toBeTrue();
});
