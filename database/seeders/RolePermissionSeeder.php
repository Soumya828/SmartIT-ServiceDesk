<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = collect([
            'dashboard.view',
            'tickets.view',
            'tickets.view-own',
            'tickets.create',
            'tickets.manage',
            'tickets.update-assigned',
            'tickets.comment',
            'tickets.comment-own',
            'tickets.resolve',
            'assets.view',
            'assets.manage',
            'software.view',
            'software.manage',
            'warranty.manage',
            'hardware.view',
            'hardware.manage',
            'reports.view',
            'automation.view',
            'automation.manage',
            'users.manage',
            'settings.manage',
            'servicecatalog.view',
            'servicecatalog.view-own',
            'servicecatalog.create',
            'servicecatalog.manage',
            'servicecatalog.approve',
            'servicecatalog.fulfill',
            'changes.view',
            'changes.manage',
            'changes.cab',
            'problems.view',
            'problems.manage',
            'agents.view',
            'agents.manage',
            'agents.health',
            'agents.alerts',
            'agents.deploy',
        ])->map(fn (string $name) => Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']));

        $roles = collect([
            'Super Admin' => $permissions,
            'IT Manager' => $permissions->whereIn('name', [
                'dashboard.view',
                'tickets.view',
                'tickets.manage',
                'assets.view',
                'assets.manage',
                'hardware.view',
                'hardware.manage',
                'reports.view',
                'automation.view',
                'automation.manage',
                'users.manage',
                'changes.view',
                'changes.manage',
                'changes.cab',
                'problems.view',
                'problems.manage',
                'agents.view',
                'agents.manage',
                'agents.health',
                'agents.alerts',
                'agents.deploy',
            ]),
            'IT Support Engineer' => $permissions->whereIn('name', [
                'tickets.view',
                'tickets.update-assigned',
                'tickets.comment',
                'tickets.resolve',
                'assets.view',
                'servicecatalog.view',
                'servicecatalog.create',
                'changes.view',
                'agents.view',
                'agents.health',
                'agents.alerts',
            ]),
            'Asset Manager' => $permissions->whereIn('name', [
                'assets.manage',
                'software.manage',
                'software.view',
                'hardware.view',
                'hardware.manage',
                'warranty.manage',
                'reports.view',
                'agents.view',
                'agents.deploy',
            ]),
            'End User' => $permissions->whereIn('name', [
                'servicecatalog.view',
                'servicecatalog.manage',
                'servicecatalog.approve',
                'changes.view',
                'tickets.view-own',
                'tickets.comment-own',
            ]),
        ])->mapWithKeys(fn ($permissionSet, $roleName) => [
            $roleName => tap(Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']), fn (Role $role) => $role->permissions()->sync($permissionSet->pluck('id')->all())),
        ]);

        $user = \App\Models\User::first();

        if ($user) {
            $user->assignRole($roles['Super Admin']);
        }
    }
}
