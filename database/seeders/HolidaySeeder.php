<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run()
    {
        \App\Models\Holiday::insert([
            ['tanggal' => '2026-01-01', 'keterangan' => 'Tahun Baru 2026'],
            ['tanggal' => '2026-03-31', 'keterangan' => 'Idul Fitri 1447 H'],
            ['tanggal' => '2026-08-17', 'keterangan' => 'Hari Kemerdekaan RI'],
            // Tambahkan tanggal merah lainnya di sini
        ]);
    }
}
