<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('jadwal_sesi')) {
            Schema::create('jadwal_sesi', function (Blueprint $table) {
                // Ensure consistent charset/collation with existing schema (general_ci)
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_general_ci';
                $table->increments('ID_SESI');
                $table->string('ID_JADWAL', 10)->collation('utf8mb4_general_ci');
                $table->integer('NO_SESI');
                $table->date('TANGGAL');
                $table->time('JAM_MULAI')->nullable();
                $table->time('JAM_SELESAI')->nullable();
                $table->unique(['ID_JADWAL','NO_SESI']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('jadwal_sesi')) {
            Schema::drop('jadwal_sesi');
        }
    }
};
