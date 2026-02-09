<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Admin
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'peran' => 'admin',
        ]);

        Karyawan::create([
            'user_id' => $admin->id,
            'nomor_induk' => 'ADM-001',
            'jabatan' => 'IT Manager',
        ]);

        // 2. Buat Akun Karyawan Contoh
        $karyawan = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'password' => Hash::make('password123'),
            'peran' => 'karyawan',
        ]);

        Karyawan::create([
            'user_id' => $karyawan->id,
            'nomor_induk' => 'NIK-2024001',
            'jabatan' => 'Staff Marketing',
        ]);
    }
}
