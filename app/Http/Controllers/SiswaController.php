<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $siswa = Siswa::with('kelas')
            ->when($q, fn($query) => $query->where('NAMA_SISWA','like',"%$q%"))
            ->orderBy('NIS')
            ->simplePaginate(15);

        return view('siswa.index', compact('siswa','q'));
    }

    public function show(int $nis)
    {
        $siswa = Siswa::with('kelas')->findOrFail($nis);
        return view('siswa.show', compact('siswa'));
    }

    public function create()
    {
        $kelas = \App\Models\Kelas::orderBy('ID_KELAS')->get();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NIS' => 'required|integer',
            'ID_KELAS' => 'required|string',
            'NAMA_SISWA' => 'required|string|max:50',
            'JK' => 'required|string|in:L,P',
            'TEMPAT_LAHIR' => 'nullable|string|max:30',
            'TGL_LAHIR' => 'nullable|date',
            'NO_HP' => 'nullable|string|max:15',
            'EMAIL' => 'nullable|email|max:50',
            'ALAMAT' => 'nullable|string|max:60',
        ]);
        Siswa::create($data);
        return redirect()->route('siswa.index')->with('success','Siswa ditambahkan');
    }

    public function edit(int $nis)
    {
        $siswa = Siswa::findOrFail($nis);
        $kelas = \App\Models\Kelas::orderBy('ID_KELAS')->get();
        return view('siswa.edit', compact('siswa','kelas'));
    }

    public function update(Request $request, int $nis)
    {
        $data = $request->validate([
            'ID_KELAS' => 'required|string',
            'NAMA_SISWA' => 'required|string|max:50',
            'JK' => 'required|string|in:L,P',
            'TEMPAT_LAHIR' => 'nullable|string|max:30',
            'TGL_LAHIR' => 'nullable|date',
            'NO_HP' => 'nullable|string|max:15',
            'EMAIL' => 'nullable|email|max:50',
            'ALAMAT' => 'nullable|string|max:60',
        ]);
        $siswa = Siswa::findOrFail($nis);
        $siswa->update($data);
        return redirect()->route('siswa.index')->with('success','Siswa diperbarui');
    }

    public function destroy(int $nis)
    {
        $siswa = Siswa::findOrFail($nis);
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success','Siswa dihapus');
    }
}
