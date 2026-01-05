<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $guru = Guru::when($q, fn($query) => $query->where('NAMA_GURU','like',"%$q%"))
            ->orderBy('NUPTK')
            ->simplePaginate(15);

        return view('guru.index', compact('guru','q'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NUPTK' => 'required|integer',
            'NAMA_GURU' => 'required|string|max:50',
            'JK' => 'required|string|in:L,P',
            'TEMPAT_LAHIR' => 'nullable|string|max:30',
            'TGL_LAHIR' => 'nullable|date',
            'NO_HP' => 'nullable|string|max:15',
            'EMAIL' => 'nullable|email|max:50',
        ]);
        Guru::create($data);
        return redirect()->route('guru.index')->with('success','Guru ditambahkan');
    }

    public function edit(int $nuptk)
    {
        $guru = Guru::findOrFail($nuptk);
        return view('guru.edit', compact('guru'));
    }

    public function show(int $nuptk)
    {
        $guru = Guru::with(['mapel','jadwal'])->findOrFail($nuptk);
        return view('guru.show', compact('guru'));
    }

    public function update(Request $request, int $nuptk)
    {
        $data = $request->validate([
            'NAMA_GURU' => 'required|string|max:50',
            'JK' => 'required|string|in:L,P',
            'TEMPAT_LAHIR' => 'nullable|string|max:30',
            'TGL_LAHIR' => 'nullable|date',
            'NO_HP' => 'nullable|string|max:15',
            'EMAIL' => 'nullable|email|max:50',
        ]);
        $guru = Guru::findOrFail($nuptk);
        $guru->update($data);
        return redirect()->route('guru.index')->with('success','Guru diperbarui');
    }

    public function destroy(int $nuptk)
    {
        $guru = Guru::findOrFail($nuptk);
        $guru->delete();
        return redirect()->route('guru.index')->with('success','Guru dihapus');
    }
}
