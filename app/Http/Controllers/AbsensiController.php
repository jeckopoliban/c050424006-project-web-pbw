<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalMapel;
use App\Models\JadwalSesi;
use App\Models\Siswa;

class AbsensiController extends Controller
{
    private function hariIndonesia(string $englishDay): string
    {
        $map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        return $map[$englishDay] ?? $englishDay;
    }
    public function index()
    {
        // List pertemuan terbaru
        $rekap = DB::table('v_rekap_absensi')->orderByDesc('Total_Pertemuan')->limit(20)->get();
        return view('absensi.index', compact('rekap'));
    }

    public function create()
    {
        // Guru memilih kelas & mapel dari jadwalnya
        $jadwal = collect();
        if (Auth::check()) {
            $jadwal = JadwalMapel::with(['kelas','mapel'])
                ->where('NUPTK', Auth::user()->NUPTK)
                ->orderBy('HARI')
                ->orderBy('JAM_MULAI')
                ->get();
        }
        return view('absensi.create', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NIS' => 'required|integer',
            'KODE_MAPEL' => 'required|string',
            'ID_KELAS' => 'required|string',
            'TANGGAL' => 'required|date',
            'ID_JADWAL' => 'required|string',
            'STATUS' => 'required|string|in:H,I,S,A',
            'KETERANGAN' => 'nullable|string',
        ]);

        $nis = (int)$request->input('NIS');
        $kode = $request->input('KODE_MAPEL');
        $kelas = $request->input('ID_KELAS');
        $tanggal = $request->input('TANGGAL');
        $idJadwal = $request->input('ID_JADWAL');
        $ket = $request->input('KETERANGAN');
        $status = $request->input('STATUS');
        $nuptk = Auth::user()->NUPTK ?? null;

        // Pastikan sesi valid milik guru
        $sesi = JadwalSesi::where('ID_JADWAL',$idJadwal)->where('TANGGAL',$tanggal)->first();
        if(!$sesi){
            return redirect()->route('absensi.create')->withErrors(['error' => 'Sesi tidak ditemukan untuk jadwal yang dipilih.']);
        }


        // Upsert absensi untuk tanggal sesi
        DB::table('absensi')->updateOrInsert(
            [
                'NIS' => $nis,
                'NUPTK' => $nuptk,
                'KODE_MAPEL' => $kode,
                'ID_KELAS' => $kelas,
                'TGL_ABSEN' => $tanggal,
            ],
            [
                'SESI' => ($sesi->JAM_MULAI && $sesi->JAM_SELESAI) ? ($sesi->JAM_MULAI.'-'.$sesi->JAM_SELESAI) : null,
                'STATUS' => $status,
                'KETERANGAN' => $ket,
            ]
        );

        // Log aktivitas absensi oleh user yang sedang login
        \App\Models\LogAktivitas::create([
            'TGL_LOG' => now(),
            'USER_ACTION' => auth()->user()->USERNAME, // pastikan USERNAME unik
            'JENIS_AKSI' => 'INSERT',
            'NAMA_TABEL' => 'ABSENSI',
            'DESKRIPSI' => 'Pencatatan absensi siswa oleh ' . (auth()->user()->NAMA_USR ?? '-'),
        ]);

        return redirect()->route('absensi.create')->with('success','Absensi berhasil dicatat untuk sesi');
    }

    public function storeBatch(Request $request)
    {
        $request->validate([
            'ID_KELAS' => 'required|string',
            'KODE_MAPEL' => 'required|string',
            'ID_JADWAL' => 'required|string',
            'TANGGAL' => 'required|date',
            'items' => 'required|array',
            'items.*.NIS' => 'required|integer',
            'items.*.STATUS' => 'required|string|in:H,I,S,A',
            'items.*.KETERANGAN' => 'nullable|string',
        ]);

        $kelas = $request->input('ID_KELAS');
        $kode = $request->input('KODE_MAPEL');
        $idJadwal = $request->input('ID_JADWAL');
        $tanggal = $request->input('TANGGAL');
        $nuptk = Auth::user()->NUPTK ?? null;
        $items = $request->input('items');

        // Pastikan sesi valid milik guru
        $sesi = JadwalSesi::where('ID_JADWAL',$idJadwal)->where('TANGGAL',$tanggal)->first();
        if(!$sesi){
            return response()->json(['ok' => false, 'error' => 'Sesi tidak ditemukan untuk jadwal yang dipilih.'], 422);
        }


        foreach ($items as $it) {
            DB::table('absensi')->updateOrInsert(
                [
                    'NIS' => (int)$it['NIS'],
                    'NUPTK' => $nuptk,
                    'KODE_MAPEL' => $kode,
                    'ID_KELAS' => $kelas,
                    'TGL_ABSEN' => $tanggal,
                ],
                [
                    'SESI' => ($sesi->JAM_MULAI && $sesi->JAM_SELESAI) ? ($sesi->JAM_MULAI.'-'.$sesi->JAM_SELESAI) : null,
                    'STATUS' => $it['STATUS'],
                    'KETERANGAN' => $it['KETERANGAN'] ?? null,
                ]
            );
        }
        // Log aktivitas absensi batch oleh user yang sedang login
        \App\Models\LogAktivitas::create([
            'TGL_LOG' => now(),
            'USER_ACTION' => auth()->user()->USERNAME, // pastikan USERNAME unik
            'JENIS_AKSI' => 'INSERT',
            'NAMA_TABEL' => 'ABSENSI',
            'DESKRIPSI' => 'Pencatatan absensi batch siswa oleh ' . (auth()->user()->NAMA_USR ?? '-'),
        ]);

        return response()->json(['ok' => true]);
    }

    public function siswaByKelas(Request $request)
    {
        $kelas = $request->query('kelas');
        $data = Siswa::where('ID_KELAS',$kelas)->orderBy('NAMA_SISWA')->get(['NIS','NAMA_SISWA']);
        return response()->json($data);
    }

    public function absensiBySesi(Request $request)
    {
        $kelas = $request->query('kelas');
        $kode = $request->query('kode');
        $tanggal = $request->query('tanggal');
        $nuptk = auth()->user()->NUPTK ?? null;
        if (!$kelas || !$kode || !$tanggal || !$nuptk) {
            return response()->json([]);
        }
        $rows = DB::table('absensi')
            ->where('NUPTK',$nuptk)
            ->where('ID_KELAS',$kelas)
            ->where('KODE_MAPEL',$kode)
            ->where('TGL_ABSEN',$tanggal)
            ->select('NIS','STATUS','KETERANGAN')
            ->get();
        return response()->json($rows);
    }

    public function sesiByJadwal(Request $request)
    {
        $id = $request->query('id');
        $sesi = JadwalSesi::where('ID_JADWAL',$id)->orderBy('TANGGAL')->get(['ID_SESI','NO_SESI','TANGGAL','JAM_MULAI','JAM_SELESAI']);
        return response()->json($sesi);
    }
}
