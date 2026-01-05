<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'matapelajaran';
    protected $primaryKey = 'KODE_MAPEL';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['KODE_MAPEL','NUPTK','NAMA_MAPEL'];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'NUPTK', 'NUPTK');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }
}
