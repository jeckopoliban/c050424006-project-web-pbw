<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalMapel;
use App\Models\Siswa;
use App\Models\Penilaian;
use App\Models\Setting;
use Illuminate\Support\Carbon;

class PenilaianController extends Controller
{
    public function index()
    {
        $rekap = DB::table('v_rekap_nilai')->orderByDesc('NILAI_AKHIR')->limit(20)->get();
        return view('penilaian.index', compact('rekap'));
    }

    public function create()
    {
        $jadwal = collect();
        if (Auth::check()) {
            $jadwal = JadwalMapel::with(['kelas','mapel'])
                ->where('NUPTK', Auth::user()->NUPTK)
                ->orderBy('HARI')
                ->orderBy('JAM_MULAI')
                ->get();
        }
        // Satu periode global penilaian dikontrol oleh batas_upload_nilai
        $now = Carbon::now();
        $nilaiDeadline = Setting::getValue('batas_upload_nilai');
        $penilaianActive = $nilaiDeadline ? $now->lte(Carbon::parse($nilaiDeadline)) : false;

        // Untuk kompatibilitas dengan view lama
        $ptsActive = $penilaianActive;
        $pasActive = $penilaianActive;
        $semesterAktif = Setting::getValue('semester_aktif', '');
        return view('penilaian.create', compact('jadwal','ptsActive','pasActive','semesterAktif','penilaianActive'));
    }

    public function store(Request $request)
    {
        $semester = Setting::getValue('semester_aktif', '');
        if (!$semester) {
            return back()->withErrors(['SEMESTER' => 'Semester aktif belum diatur oleh admin.'])->withInput();
        }

        // Satu periode global penilaian (tugas, PTS, PAS)
        $now = Carbon::now();
        $nilaiDeadline = Setting::getValue('batas_upload_nilai');
        $penilaianActive = $nilaiDeadline ? $now->lte(Carbon::parse($nilaiDeadline)) : false;
        if (!$penilaianActive) {
            return back()->withErrors(['PERIODE' => 'Periode penilaian sudah ditutup oleh admin.'])->withInput();
        }

        // Semua komponen nilai boleh diisi sewaktu periode penilaian aktif
        $rules = [
            'NIS' => 'required|integer',
            'KODE_MAPEL' => 'required|string',
            'NILAI_TUGAS' => 'nullable|numeric|min:0|max:100',
            'NILAI_PTS' => 'nullable|numeric|min:0|max:100',
            'NILAI_PAS' => 'nullable|numeric|min:0|max:100',
        ];
        $request->validate($rules);

        $nis = (int)$request->input('NIS');
        $kode = $request->input('KODE_MAPEL');
        $tugas = (float)$request->input('NILAI_TUGAS');
        $ptsReq = $request->input('NILAI_PTS');
        $pasReq = $request->input('NILAI_PAS');
        $nuptk = Auth::user()->NUPTK ?? null;

        $pts = is_null($ptsReq) ? null : (float)$ptsReq;
        $pas = is_null($pasReq) ? null : (float)$pasReq;

        // Use stored procedure sp_input_nilai
        DB::statement('CALL sp_input_nilai(?, ?, ?, ?, ?, ?, ?)', [
            $nis, $kode, $nuptk, $semester, $tugas, $pts, $pas
        ]);

        return redirect()->route('penilaian.index')->with('success','Nilai berhasil diinput');
    }

    public function storeBatch(Request $request)
    {
        $semester = Setting::getValue('semester_aktif', '');
        if (!$semester) {
            return response()->json(['ok' => false, 'error' => 'Semester aktif belum diatur oleh admin.'], 422);
        }

        $tahunAjaran = Setting::getValue('tahun_ajaran_aktif', '2023/2024');

        // Satu periode global penilaian (tugas, PTS, PAS)
        $now = Carbon::now();
        $nilaiDeadline = Setting::getValue('batas_upload_nilai');
        $penilaianActive = $nilaiDeadline ? $now->lte(Carbon::parse($nilaiDeadline)) : false;
        if (!$penilaianActive) {
            return response()->json(['ok' => false, 'error' => 'Periode penilaian sudah ditutup oleh admin.'], 422);
        }

        // Di batch input, semua komponen nilai opsional selama dalam periode penilaian
        $rules = [
            'KODE_MAPEL' => 'required|string',
            'items' => 'required|array',
            'items.*.NIS' => 'required|integer',
            'items.*.NILAI_TUGAS' => 'nullable|numeric|min:0|max:100',
            'items.*.NILAI_PTS' => 'nullable|numeric|min:0|max:100',
            'items.*.NILAI_PAS' => 'nullable|numeric|min:0|max:100',
        ];
        $request->validate($rules);

        $kode = $request->input('KODE_MAPEL');
        $items = $request->input('items', []);
        $nuptk = Auth::user()->NUPTK ?? null;

        foreach ($items as $it) {
            $nis = (int)$it['NIS'];
            $tugas = (float)$it['NILAI_TUGAS'];
            $ptsReq = $it['NILAI_PTS'] ?? null;
            $pasReq = $it['NILAI_PAS'] ?? null;

            $pts = is_null($ptsReq) ? null : (float)$ptsReq;
            $pas = is_null($pasReq) ? null : (float)$pasReq;

            // Upsert langsung ke tabel penilaian agar tidak menambah baris baru
            // Gunakan Query Builder karena tabel tidak punya kolom primary key tunggal `id`
            DB::table('penilaian')->updateOrInsert(
                [
                    'NIS' => $nis,
                    'KODE_MAPEL' => $kode,
                    'SEMESTER' => $semester,
                    'TAHUN_AJARAN' => $tahunAjaran,
                ],
                [
                    'NUPTK' => $nuptk,
                    'NILAI_TUGAS' => $tugas,
                    'NILAI_PTS' => $pts,
                    'NILAI_PAS' => $pas,
                    'TGL_INPUT' => now()->toDateString(),
                ]
            );
        }

        return response()->json(['ok' => true]);
    }

    public function nilaiByKelas(Request $request)
    {
        $kelas = $request->query('kelas');
        $kode = $request->query('kode');
        $semester = Setting::getValue('semester_aktif', '');
        $nuptk = auth()->user()->NUPTK ?? null;

        if (!$kelas || !$kode || !$semester || !$nuptk) {
            return response()->json([]);
        }

        $rows = Penilaian::where('KODE_MAPEL', $kode)
            ->where('SEMESTER', $semester)
            ->where('NUPTK', $nuptk)
            ->whereHas('siswa', function($q) use ($kelas) {
                $q->where('ID_KELAS', $kelas);
            })
            ->get(['NIS','NILAI_TUGAS','NILAI_PTS','NILAI_PAS']);

        return response()->json($rows);
    }

    public function siswaByKelas(Request $request)
    {
        $kelas = $request->query('kelas');
        $data = Siswa::where('ID_KELAS',$kelas)->orderBy('NAMA_SISWA')->get(['NIS','NAMA_SISWA']);
        return response()->json($data);
    }
}
