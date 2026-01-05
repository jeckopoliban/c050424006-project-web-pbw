<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSesi extends Model
{
    protected $table = 'jadwal_sesi';
    protected $primaryKey = 'ID_SESI';
    public $timestamps = false;
    protected $fillable = ['ID_SESI','ID_JADWAL','NO_SESI','TANGGAL','JAM_MULAI','JAM_SELESAI'];

    public function jadwal()
    {
        return $this->belongsTo(JadwalMapel::class, 'ID_JADWAL', 'ID_JADWAL');
    }
}
