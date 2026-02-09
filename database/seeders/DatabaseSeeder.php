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
    // Akun untuk ADMIN
    User::factory()->create([
        'name' => 'Admin Absensi',
        'email' => 'admin@example.com', // Kita pakai email ini sebagai penanda Admin
        'password' => bcrypt('password'), // Password: password
    ]);

    // Akun untuk KARYAWAN
    User::factory()->create([
        'name' => 'Karyawan Test',
        'email' => 'karyawan@example.com',
        'password' => bcrypt('password'),
    ]);
    }
}
