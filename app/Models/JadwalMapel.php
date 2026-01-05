<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalMapel extends Model
{
    protected $table = 'jadwal_mapel';
    protected $primaryKey = 'ID_JADWAL';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['ID_JADWAL','NUPTK','KODE_MAPEL','ID_KELAS','TAHUN_AJARAN','HARI','JAM_MULAI','JAM_SELESAI'];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'NUPTK', 'NUPTK');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'ID_KELAS', 'ID_KELAS');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }
}
