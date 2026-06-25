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
        // User::factory(10)->create();

        $this->call(RoleSeeder::class);

        $superadmin = User::firstOrCreate(
            ['email' => 'admin@hmif.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        );
        $superadmin->assignRole('superadmin');
    }
}
