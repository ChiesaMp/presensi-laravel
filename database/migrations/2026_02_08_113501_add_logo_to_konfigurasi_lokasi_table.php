<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
    Schema::table('konfigurasi_lokasi', function (Blueprint $table) {
        // Menambahkan kolom logo setelah kolom radius
        $table->string('logo')->nullable()->after('radius');
        // Menambahkan kolom nama_kantor agar sinkron dengan form Anda
        $table->string('nama_kantor')->nullable()->after('id');
       });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('konfigurasi_lokasi', function (Blueprint $table) {
            //
        });
    }
};
