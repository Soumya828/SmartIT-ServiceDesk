<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InitialTenantSeeder extends Seeder
{
    public function run(): void
    {
        // Sample company
        $company = Company::firstOrCreate([
            'slug' => 'sample-company',
        ], [
            'name' => 'Sample Company',
            'domain' => 'sample.local',
            'brand_color' => '#0ea5e9',
            'logo_url' => null,
            'portal_url' => null,
            'support_email' => 'support@sample.local',
            'is_active' => true,
        ]);

        // Permissions & role
        $perm = Permission::firstOrCreate(['name' => 'companies.manage', 'guard_name' => 'web']);
        $role = Role::firstOrCreate(['name' => 'MSP Administrator', 'guard_name' => 'web']);

        if (! $role->permissions()->where('name', 'companies.manage')->exists()) {
            $role->permissions()->attach($perm->id);
        }

        // MSP admin user (global)
        $user = User::firstOrCreate([
            'email' => 'admin@msp.local',
        ], [
            'name' => 'MSP Admin',
            'password' => Hash::make('ChangeMe123!'),
            'is_active' => true,
            'company_id' => null,
        ]);

        $user->assignRole($role);

        // A sample tenant user for the created company
        $tenantUser = User::firstOrCreate([
            'email' => 'user@sample.local',
        ], [
            'name' => 'Sample User',
            'password' => Hash::make('ChangeMe123!'),
            'is_active' => true,
            'company_id' => $company->id,
        ]);

        // Give tenant user a basic end-user role if exists
        $endRole = Role::firstOrCreate(['name' => 'End User', 'guard_name' => 'web']);
        $tenantUser->assignRole($endRole);
    }
}
