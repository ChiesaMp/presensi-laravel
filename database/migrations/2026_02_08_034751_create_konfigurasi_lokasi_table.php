<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('konfigurasi_lokasi', function (Blueprint $table) {
            $table->id();
            // Menyimpan koordinat kantor format "-6.22,106.81"
            $table->string('lokasi_kantor'); 
            // Menyimpan jarak aman dalam meter (misal: 100)
            $table->integer('radius');      
            $table->timestamps();
        });

        // Opsi tambahan: Langsung isi data default agar aplikasi tidak error saat pertama jalan
        DB::table('konfigurasi_lokasi')->insert([
            'lokasi_kantor' => '-6.200000,106.816666', // Contoh Koordinat Jakarta
            'radius' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konfigurasi_lokasi');
    }
};