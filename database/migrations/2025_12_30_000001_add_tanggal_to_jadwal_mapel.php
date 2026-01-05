<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('jadwal_mapel') && !Schema::hasColumn('jadwal_mapel', 'TANGGAL')) {
            Schema::table('jadwal_mapel', function (Blueprint $table) {
                $table->date('TANGGAL')->nullable()->after('HARI');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('jadwal_mapel') && Schema::hasColumn('jadwal_mapel', 'TANGGAL')) {
            Schema::table('jadwal_mapel', function (Blueprint $table) {
                $table->dropColumn('TANGGAL');
            });
        }
    }
};
