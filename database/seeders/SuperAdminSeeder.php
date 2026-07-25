<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@stokvelwealthpartners.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('1676287273'),
                'is_superadmin' => true,
                'onboarding_completed' => true,
                'onboarded_at' => now(),
                'email_verified_at' => now(),
                'random_id' => 'user_admin_01',
            ]
        );
    }
}
