<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahan opsional untuk testing

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi'; 

    protected $fillable = [
        'user_id', 
        'tanggal', 
        'jam_masuk', 
        'jam_pulang', 
        'foto_masuk',  // WAJIB DITAMBAH
        'foto_pulang', // WAJIB DITAMBAH
        'status'
    ];

    /**
     * Relasi ke model User (Pemilik data presensi)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}