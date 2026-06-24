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
        // Create default superadmin
        User::updateOrCreate(
            ['email' => 'kurniawan.se@gmail.com'],
            [
                'name' => 'Admin Kurniawan',
                'password' => bcrypt('admin123'),
                'role' => 'superadmin',
                'is_password_set' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create wawancara superadmin
        User::updateOrCreate(
            ['email' => 'wawancara@gmail.com'],
            [
                'name' => 'Wawancara Admin',
                'password' => bcrypt('123wawancara'),
                'role' => 'superadmin',
                'is_password_set' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
