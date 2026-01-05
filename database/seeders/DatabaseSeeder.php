<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed a default ADMIN user for SINIDA
        if (!User::where('EMAIL','admin@sinida.local')->exists()) {
            User::create([
                'EMAIL' => 'admin@sinida.local',
                'PASSSWORD' => Hash::make('admin123'),
                'ROLE' => 'ADMIN',
                'NAMA_USR' => 'Administrator',
                'USERNAME' => 'admin',
            ]);
        }

        // Seed a default GURU user (linked to existing GURU with NUPTK 10001)
        if (!User::where('EMAIL','ahmad@guru.id')->exists()) {
            User::create([
                'NUPTK' => 10001,
                'EMAIL' => 'ahmad@guru.id',
                'PASSSWORD' => Hash::make('guru123'),
                'ROLE' => 'GURU',
                'NAMA_USR' => 'Ahmad Fauzi',
                'USERNAME' => 'ahmad',
            ]);
        }

        // Seed a default SISWA user (linked to existing SISWA with NIS 20001)
        if (!User::where('EMAIL','andi@siswa.id')->exists()) {
            User::create([
                'NIS' => 20001,
                'EMAIL' => 'andi@siswa.id',
                'PASSSWORD' => Hash::make('siswa123'),
                'ROLE' => 'SISWA',
                'NAMA_USR' => 'Andi Saputra',
                'USERNAME' => 'andi',
            ]);
        }
    }
}
