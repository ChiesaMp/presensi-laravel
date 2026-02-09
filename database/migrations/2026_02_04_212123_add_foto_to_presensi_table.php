<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {   
    // Ganti 'presensis' menjadi 'presensi'
    Schema::table('presensi', function (Blueprint $table) {
        $table->string('foto_masuk')->nullable()->after('jam_masuk');
        $table->string('foto_pulang')->nullable()->after('jam_pulang');
    });
    }

    public function down()
    {
    Schema::table('presensi', function (Blueprint $table) {
        $table->dropColumn(['foto_masuk', 'foto_pulang']);
    });
    }
};
