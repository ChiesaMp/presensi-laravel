<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanAbsen extends Model
{
    protected $fillable = [
        'user_id',
        'tanggal', 
        'jam_masuk', 
        'jam_pulang', 
        'jenis', 
        'alasan', 
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
