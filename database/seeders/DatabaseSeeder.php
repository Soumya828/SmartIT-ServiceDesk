<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
            ]
        );

        $this->call([
            RolePermissionSeeder::class,
            DemoReferenceSeeder::class,
            DemoAutomationSeeder::class,
            DemoSampleDataSeeder::class,
        ]);

        if ($user->roles()->count() === 0) {
            $user->assignRole('Super Admin');
        }
    }
}
