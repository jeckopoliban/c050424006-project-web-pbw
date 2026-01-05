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
        Schema::table('penilaian', function (Blueprint $table) {
            // Satu baris nilai per siswa-mapel-semester-tahun_ajaran
            $table->unique(['NIS', 'KODE_MAPEL', 'SEMESTER', 'TAHUN_AJARAN'], 'penilaian_nilai_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian', function (Blueprint $table) {
            $table->dropUnique('penilaian_nilai_unique');
        });
    }
};
