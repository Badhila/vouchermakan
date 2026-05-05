<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        // Create Regular Admin
        User::updateOrCreate(
            ['username' => 'admin_biasa'],
            [
                'name' => 'Admin Biasa',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
