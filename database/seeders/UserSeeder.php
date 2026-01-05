<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Google Admin
User::create([
    'organization_id' => 1,
    'name' => 'Google Admin',
    'email' => 'google_admin@test.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
]);

// Flipkart Admin
User::create([
    'organization_id' => 2,
    'name' => 'Flipkart Admin',
    'email' => 'flipkart_admin@test.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
]);

// IWS Member
User::create([
    'organization_id' => 3,
    'name' => 'IWS Member',
    'email' => 'iws_member@test.com',
    'password' => Hash::make('password'),
    'role' => 'member',
]);

    }
}
