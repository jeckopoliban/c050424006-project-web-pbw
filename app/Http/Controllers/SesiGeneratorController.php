<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\JadwalMapel;
use App\Models\JadwalSesi;

class SesiGeneratorController extends Controller
{
    public function generate(Request $request)
    {
        $data = $request->validate([
            'ID_JADWAL' => 'required|string',
            'mulai' => 'required|date',
            'selesai' => 'required|date',
        ]);

        $jadwal = JadwalMapel::findOrFail($data['ID_JADWAL']);
        $dayMap = [
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
            'Minggu' => 0,
        ];
        $targetDow = $dayMap[$jadwal->HARI] ?? null;
        if ($targetDow === null) {
            return back()->withErrors(['error' => 'HARI pada jadwal tidak valid']);
        }

        $mulai = new \DateTime($data['mulai']);
        $selesai = new \DateTime($data['selesai']);
        $selesai->setTime(23,59,59);

        $no = 1;
        $curr = clone $mulai;
        // adjust to first matching weekday
        while ((int)$curr->format('w') !== $targetDow) {
            $curr->modify('+1 day');
        }

        DB::beginTransaction();
        try {
            while ($curr <= $selesai) {
                JadwalSesi::updateOrCreate(
                    ['ID_JADWAL' => $jadwal->ID_JADWAL, 'NO_SESI' => $no],
                    [
                        'TANGGAL' => $curr->format('Y-m-d'),
                        'JAM_MULAI' => $jadwal->JAM_MULAI,
                        'JAM_SELESAI' => $jadwal->JAM_SELESAI,
                    ]
                );
                $no++;
                $curr->modify('+7 days');
            }
            DB::commit();
            return back()->with('success', 'Sesi berhasil digenerate untuk jadwal '.$jadwal->ID_JADWAL);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function generateByCount(Request $request)
    {
        $data = $request->validate([
            'ID_JADWAL' => 'required|string',
            'mulai' => 'required|date',
            'jumlah' => 'required|integer|min:1|max:100',
        ]);

        $jadwal = JadwalMapel::findOrFail($data['ID_JADWAL']);
        $dayMap = [
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
            'Minggu' => 0,
        ];
        $targetDow = $dayMap[$jadwal->HARI] ?? null;
        if ($targetDow === null) {
            return back()->withErrors(['error' => 'HARI pada jadwal tidak valid']);
        }

        $mulai = new \DateTime($data['mulai']);
        // adjust to first matching weekday
        while ((int)$mulai->format('w') !== $targetDow) {
            $mulai->modify('+1 day');
        }

        DB::beginTransaction();
        try {
            for ($no = 1; $no <= (int)$data['jumlah']; $no++) {
                JadwalSesi::updateOrCreate(
                    ['ID_JADWAL' => $jadwal->ID_JADWAL, 'NO_SESI' => $no],
                    [
                        'TANGGAL' => $mulai->format('Y-m-d'),
                        'JAM_MULAI' => $jadwal->JAM_MULAI,
                        'JAM_SELESAI' => $jadwal->JAM_SELESAI,
                    ]
                );
                $mulai->modify('+7 days');
            }
            DB::commit();
            return back()->with('success', 'Berhasil generate '.$data['jumlah'].' sesi untuk jadwal '.$jadwal->ID_JADWAL);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
