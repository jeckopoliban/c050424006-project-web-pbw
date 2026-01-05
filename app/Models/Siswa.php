<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'NIS';
    public $timestamps = false;
    protected $fillable = ['NIS','ID_KELAS','NAMA_SISWA','JK','TEMPAT_LAHIR','TGL_LAHIR','NO_HP','EMAIL','ALAMAT'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'ID_KELAS', 'ID_KELAS');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'NIS', 'NIS');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'NIS', 'NIS');
    }
}
