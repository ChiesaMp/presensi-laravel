<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
    Schema::create('hari_libur', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal')->unique(); // Supaya tidak ada tanggal merah ganda
        $table->string('keterangan');      // Nama liburnya (misal: Idul Fitri)
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hari_libur');
    }
};
