<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('jadwal_shift', function (Blueprint $table) {
        $table->id();
        // Relasi ke karyawan
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        // Relasi ke master shift yang kamu buat sebelumnya (Pagi/Malam)
        $table->foreignId('shift_id')->nullable()->constrained('shifts')->onDelete('set null');
        
        $table->date('tanggal');
        
        // Status ini yang menentukan apakah dia masuk atau libur ganti
        $table->enum('status', ['MASUK', 'OFF'])->default('MASUK');
        
        $table->string('keterangan')->nullable(); // Contoh: "Tukar shift" atau "Libur Ganti"
        $table->timestamps();

        // Agar satu karyawan tidak punya 2 jadwal di hari yang sama
        $table->unique(['user_id', 'tanggal']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_shift');
    }
};
