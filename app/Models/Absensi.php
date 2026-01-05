<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'ID_ABSEN';
    public $timestamps = false;
    protected $fillable = ['ID_ABSEN','NIS','NUPTK','KODE_MAPEL','ID_KELAS','TGL_ABSEN','SESI','STATUS','KETERANGAN'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'NIS', 'NIS');
    }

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
