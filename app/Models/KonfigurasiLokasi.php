<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonfigurasiLokasi extends Model
{
    use HasFactory;

    // Memberitahu Laravel bahwa model ini menggunakan tabel konfigurasi_lokasi
    protected $table = 'konfigurasi_lokasi';

    protected $guarded = [];

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_kantor',
        'lokasi_kantor',
        'radius',
        'logo'
    ];
}