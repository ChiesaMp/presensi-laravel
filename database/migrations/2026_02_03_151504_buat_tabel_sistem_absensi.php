<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    // Menambahkan kolom 'peran' ke tabel bawaan users
    Schema::table('users', function (Blueprint $table) {
        $table->string('peran')->default('karyawan'); // admin atau karyawan
    });

    // Tabel Detail Karyawan
    Schema::create('karyawan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('nomor_induk')->unique();
        $table->string('jabatan')->default('Staff');
        $table->timestamps();
    });

    // Tabel Presensi (Absensi)
    Schema::create('presensi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->date('tanggal');
        $table->time('jam_masuk')->nullable();
        $table->time('jam_pulang')->nullable();
        $table->string('status')->default('Hadir'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
