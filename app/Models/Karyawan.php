<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Karyawan extends Model
{
    // Tambahkan baris ini agar Laravel tidak mencari 'karyawans'
    protected $table = 'karyawan'; 
    
    protected $fillable = ['user_id', 'nomor_induk', 'jabatan'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shift()
    {
    return $this->belongsTo(Shift::class);
    }
}
