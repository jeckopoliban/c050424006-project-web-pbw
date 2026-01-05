<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $mapel = MataPelajaran::with('guru')
            ->when($q, fn($query) => $query->where('NAMA_MAPEL','like',"%$q%"))
            ->orderBy('KODE_MAPEL')
            ->simplePaginate(15);
        return view('mapel.index', compact('mapel','q'));
    }

    public function create()
    {
        $guru = \App\Models\Guru::orderBy('NAMA_GURU')->get();
        return view('mapel.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'KODE_MAPEL' => 'required|string|max:10',
            'NAMA_MAPEL' => 'required|string|max:35',
            'NUPTK' => 'nullable|integer',
        ]);
        MataPelajaran::create($data);
        return redirect()->route('mapel.index')->with('success','Mapel ditambahkan');
    }

    public function edit(string $kode)
    {
        $mapel = MataPelajaran::findOrFail($kode);
        $guru = \App\Models\Guru::orderBy('NAMA_GURU')->get();
        return view('mapel.edit', compact('mapel','guru'));
    }

    public function update(Request $request, string $kode)
    {
        $data = $request->validate([
            'NAMA_MAPEL' => 'required|string|max:35',
            'NUPTK' => 'nullable|integer',
        ]);
        $mapel = MataPelajaran::findOrFail($kode);
        $mapel->update($data);
        return redirect()->route('mapel.index')->with('success','Mapel diperbarui');
    }

    public function destroy(string $kode)
    {
        $mapel = MataPelajaran::findOrFail($kode);
        try {
            // Cegah hapus jika masih dipakai di jadwal
            if ($mapel->jadwal()->exists()) {
                return back()->withErrors([
                    'error' => 'Mapel ini masih dipakai di jadwal aktif dan tidak boleh dihapus.',
                ]);
            }

            $mapel->delete();
            return redirect()->route('mapel.index')->with('success','Mapel dihapus');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
