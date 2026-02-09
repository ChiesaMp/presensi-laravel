<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // 1. Hubungkan ke nama tabel yang ada di phpMyAdmin Anda
    protected $table = 'konfigurasi_lokasi';

    // 2. Tentukan primary key jika bukan 'id' (tapi di foto Anda sudah 'id')
    protected $primaryKey = 'id';

    // 3. Tambahkan 'lokasi_kantor' ke fillable jika kolom tersebut digunakan untuk menyimpan lat,long gabungan
    protected $fillable = [
        'nama_kantor',
        'logo',
        'latitude',
        'longitude',
        'radius',
        'lokasi_kantor', // Sesuai kolom di phpMyAdmin Anda
    ];

    // Jika di tabel Anda tidak ada kolom created_at dan updated_at, set ini ke false
    // Tapi di phpMyAdmin Anda terlihat ada kolom tersebut, jadi biarkan true.
    public $timestamps = true;
}