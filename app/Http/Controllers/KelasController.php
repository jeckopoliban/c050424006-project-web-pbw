<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('ID_KELAS')->simplePaginate(15);
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'ID_KELAS' => 'required|string|max:10',
            'NAMA_KELAS' => 'required|string|max:35',
        ]);
        Kelas::create($data);
        return redirect()->route('kelas.index')->with('success','Kelas ditambahkan');
    }

    public function edit(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.edit', compact('kelas'));
    }

    public function update(\Illuminate\Http\Request $request, string $id)
    {
        $data = $request->validate([
            'NAMA_KELAS' => 'required|string|max:35',
        ]);
        $kelas = Kelas::findOrFail($id);
        $kelas->update($data);
        return redirect()->route('kelas.index')->with('success','Kelas diperbarui');
    }

    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return redirect()->route('kelas.index')->with('success','Kelas dihapus');
    }
}
