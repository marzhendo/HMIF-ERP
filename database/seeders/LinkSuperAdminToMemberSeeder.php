<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use Illuminate\Database\Seeder;

class LinkSuperAdminToMemberSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@hmif.com')->first();

        if ($admin) {
            Member::firstOrCreate(
                ['user_id' => $admin->id],
                [
                    'nim' => '0000000000',
                    'name' => $admin->name,
                    'angkatan' => '2020', // default value
                    'status' => 'aktif',
                ]
            );
        }
    }
}
