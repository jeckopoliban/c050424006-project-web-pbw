<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapAbsensi extends Model
{
    protected $table = 'rekap_absensi'; // Pastikan nama tabel sesuai
    protected $guarded = [];
    public $timestamps = false;
}
