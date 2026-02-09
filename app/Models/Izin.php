<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'user_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'tipe',
        'alasan',
        'lampiran',
        'status'
    ];

    // Hubungkan kembali ke User (Opsional tapi disarankan)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}