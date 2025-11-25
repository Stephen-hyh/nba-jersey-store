<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@nbastore.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'fan_rewards_points' => 10000,
            'email_verified_at' => now(),
        ]);

        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@nbastore.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'fan_rewards_points' => 5000,
            'email_verified_at' => now(),
        ]);

        // Regular Customer
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@nbastore.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'fan_rewards_points' => 2400,
            'email_verified_at' => now(),
        ]);

        // Test Customer
        User::create([
            'name' => 'Test User',
            'email' => 'test@nbastore.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'fan_rewards_points' => 0,
            'email_verified_at' => now(),
        ]);
    }
}
