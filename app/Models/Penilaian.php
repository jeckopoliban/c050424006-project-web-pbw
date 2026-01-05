<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    public $timestamps = false;
    protected $fillable = ['KODE_MAPEL','NIS','NUPTK','SEMESTER','TAHUN_AJARAN','NILAI_TUGAS','NILAI_PTS','NILAI_PAS','TGL_INPUT'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'NIS', 'NIS');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'NUPTK', 'NUPTK');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }
}
