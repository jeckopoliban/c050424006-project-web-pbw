<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    
    protected $primaryKey = 'ID_LOG';
    public $timestamps = false;
    protected $fillable = ['ID_LOG','TGL_LOG','USER_ACTION','JENIS_AKSI','NAMA_TABEL','DESKRIPSI'];

    // USER_ACTION bisa berupa username, NUPTK, NIS, atau ID user
        public function user()
        {
            // Tetap relasi standar ke USERNAME
            return $this->belongsTo(User::class, 'USER_ACTION', 'USERNAME');
        }

    // Accessor: ambil user berdasarkan USERNAME unik saja
    public function getUserInfoAttribute()
    {
        return User::where('USERNAME', $this->USER_ACTION)->first();
    }
}
