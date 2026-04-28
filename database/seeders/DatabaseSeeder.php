<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test users
        User::create([
            'nama' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Petugas User',
            'email' => 'petugas@gmail.com',
            'password' => 'password123',
            'role' => 'petugas',
        ]);

        User::create([
            'nama' => 'Masyarakat User',
            'email' => 'masyarakat@gmail.com',
            'password' => 'password123',
            'role' => 'masyarakat',
        ]);
    }
}
