<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Hapus trigger jika sudah ada untuk menghindari error saat migrate ulang
        DB::unprepared('DROP TRIGGER IF EXISTS `tg_aman_hapus_mapel`;');

        // Buat trigger untuk mencegah penghapusan mapel yang masih dipakai di jadwal_mapel
        DB::unprepared(<<<SQL
CREATE TRIGGER `tg_aman_hapus_mapel` BEFORE DELETE ON `matapelajaran`
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1 FROM jadwal_mapel
        WHERE KODE_MAPEL = OLD.KODE_MAPEL
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'DILARANG: Mapel ini masih ada di Jadwal Aktif!';
    END IF;
END
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS `tg_aman_hapus_mapel`;');
    }
};
