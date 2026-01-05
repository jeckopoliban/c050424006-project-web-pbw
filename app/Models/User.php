<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Map to legacy `user` table from SINIDA schema.
     */
    protected $table = 'user';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'EMAIL',
        'PASSSWORD',
        'ROLE',
        'NIS',
        'NUPTK',
        'NAMA_USR',
        'USERNAME',
        'ID_REF',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'PASSSWORD',
    ];

    // Keep default identifier as primary key `ID` so session auth
    // can retrieve users correctly via provider's `retrieveById`.

    /**
     * Return the password column value.
     */
    public function getAuthPassword(): string
    {
        return (string)($this->attributes['PASSSWORD'] ?? '');
    }

    /**
     * Role helpers.
     */
    public function isAdmin(): bool
    {
        return strtoupper((string)$this->ROLE) === 'ADMIN';
    }

    public function isGuru(): bool
    {
        return strtoupper((string)$this->ROLE) === 'GURU';
    }

    public function isSiswa(): bool
    {
        return strtoupper((string)$this->ROLE) === 'SISWA';
    }
}
