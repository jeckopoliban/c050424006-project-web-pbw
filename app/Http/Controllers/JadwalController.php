<?php

namespace App\Http\Controllers;

use App\Models\JadwalMapel;
use App\Models\JadwalSesi;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $jadwal = JadwalMapel::with(['guru','kelas','mapel'])
            ->when($q, function($query) use ($q) {
                $query->where('ID_JADWAL','like',"%$q%")
                      ->orWhere('HARI','like',"%$q%");
            })
            ->orderBy('HARI')
            ->orderBy('JAM_MULAI')
            ->simplePaginate(15);
        return view('jadwal.index', compact('jadwal','q'));
    }

    public function create()
    {
        $guru = \App\Models\Guru::orderBy('NAMA_GURU')->get();
        $kelas = \App\Models\Kelas::orderBy('ID_KELAS')->get();
        $mapel = \App\Models\MataPelajaran::orderBy('NAMA_MAPEL')->get();
        return view('jadwal.create', compact('guru','kelas','mapel'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ID_JADWAL' => 'required|string|max:10',
            'NUPTK' => 'required|integer',
            'KODE_MAPEL' => 'required|string|max:10',
            'ID_KELAS' => 'required|string|max:10',
            'TAHUN_AJARAN' => 'required|string|max:9',
            'HARI' => 'required|string|max:6',
            'JAM_MULAI' => ['required','regex:/^\d{2}:\d{2}(?::\d{2})?$/'],
            'JAM_SELESAI' => ['required','regex:/^\d{2}:\d{2}(?::\d{2})?$/'],
        ]);
        // Normalisasi ke HH:MM:SS agar konsisten dengan kolom TIME
        if (strlen($data['JAM_MULAI']) === 5) { $data['JAM_MULAI'] .= ':00'; }
        if (strlen($data['JAM_SELESAI']) === 5) { $data['JAM_SELESAI'] .= ':00'; }
        try {
            JadwalMapel::create($data);
            return redirect()->route('jadwal.index')->with('success','Jadwal ditambahkan');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit(string $id)
    {
        $jadwal = JadwalMapel::findOrFail($id);
        $guru = \App\Models\Guru::orderBy('NAMA_GURU')->get();
        $kelas = \App\Models\Kelas::orderBy('ID_KELAS')->get();
        $mapel = \App\Models\MataPelajaran::orderBy('NAMA_MAPEL')->get();
        $sesi = JadwalSesi::where('ID_JADWAL', $id)
            ->orderBy('NO_SESI')
            ->orderBy('TANGGAL')
            ->get();
        return view('jadwal.edit', compact('jadwal','guru','kelas','mapel','sesi'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'NUPTK' => 'required|integer',
            'KODE_MAPEL' => 'required|string|max:10',
            'ID_KELAS' => 'required|string|max:10',
            'TAHUN_AJARAN' => 'required|string|max:9',
            'HARI' => 'required|string|max:6',
            'JAM_MULAI' => ['required','regex:/^\d{2}:\d{2}(?::\d{2})?$/'],
            'JAM_SELESAI' => ['required','regex:/^\d{2}:\d{2}(?::\d{2})?$/'],
        ]);
        // Normalisasi ke HH:MM:SS
        if (strlen($data['JAM_MULAI']) === 5) { $data['JAM_MULAI'] .= ':00'; }
        if (strlen($data['JAM_SELESAI']) === 5) { $data['JAM_SELESAI'] .= ':00'; }
        $jadwal = JadwalMapel::findOrFail($id);
        try {
            $jadwal->update($data);
            return redirect()->route('jadwal.index')->with('success','Jadwal diperbarui');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalMapel::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success','Jadwal dihapus');
    }

    public function destroySesi(string $id, string $sesiId)
    {
        $sesi = JadwalSesi::where('ID_JADWAL', $id)->where('ID_SESI', $sesiId)->firstOrFail();
        $sesi->delete();
        return back()->with('success', 'Satu sesi berhasil dihapus dari jadwal '.$id);
    }

    public function destroyAllSesi(string $id)
    {
        JadwalSesi::where('ID_JADWAL', $id)->delete();
        return back()->with('success', 'Semua sesi untuk jadwal '.$id.' telah dihapus');
    }
}
