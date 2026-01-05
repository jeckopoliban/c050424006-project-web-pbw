<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'ID_KELAS';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['ID_KELAS','NAMA_KELAS'];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'ID_KELAS', 'ID_KELAS');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'ID_KELAS', 'ID_KELAS');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalMapel::class, 'ID_KELAS', 'ID_KELAS');
    }
}
