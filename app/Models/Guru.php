<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'NUPTK';
    public $timestamps = false;
    protected $fillable = ['NUPTK','NAMA_GURU','JK','TEMPAT_LAHIR','TGL_LAHIR','NO_HP','EMAIL'];

    public function mapel()
    {
        return $this->hasMany(MataPelajaran::class, 'NUPTK', 'NUPTK');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalMapel::class, 'NUPTK', 'NUPTK');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'NUPTK', 'NUPTK');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'NUPTK', 'NUPTK');
    }
}
