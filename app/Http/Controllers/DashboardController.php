<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Absensi;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary cards
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        $totalMapel = MataPelajaran::count();

        // Notifikasi guru belum input nilai pada periode penilaian akhir (global)
        $now = Carbon::now();
        $nilaiDeadline = Setting::getValue('batas_upload_nilai');
        $periodeAktifLabel = 'Penilaian';
        $periodePasPtsDibuka = $nilaiDeadline ? $now->lte(Carbon::parse($nilaiDeadline)) : false;
        $guruBelumNilai = collect();
        $jumlahGuruBelumNilai = 0;
        $detailGuruBelumNilai = collect();
        if ($periodePasPtsDibuka) {
            // Ambil semua guru yang punya jadwal aktif
            $guruJadwal = DB::table('jadwal_mapel as j')
                ->join('guru as g', 'g.NUPTK', '=', 'j.NUPTK')
                ->join('kelas as k', 'k.ID_KELAS', '=', 'j.ID_KELAS')
                ->join('matapelajaran as m', 'm.KODE_MAPEL', '=', 'j.KODE_MAPEL')
                ->select('g.NUPTK','g.NAMA_GURU','k.NAMA_KELAS','m.NAMA_MAPEL','j.KODE_MAPEL','j.ID_KELAS')
                ->get();
            $guruBelumNilaiArr = [];
            foreach ($guruJadwal as $jadwal) {
                $adaNilai = Penilaian::where('NUPTK', $jadwal->NUPTK)
                    ->where('KODE_MAPEL', $jadwal->KODE_MAPEL)
                    ->where('SEMESTER', Setting::getValue('semester_aktif'))
                    ->where('TAHUN_AJARAN', substr(Setting::getValue('semester_aktif'),0,9))
                    ->where(function($q){
                        $q->whereNotNull('NILAI_PTS')->orWhereNotNull('NILAI_PAS');
                    })->exists();
                if (!$adaNilai) {
                    $guruBelumNilaiArr[$jadwal->NUPTK]['nama'] = $jadwal->NAMA_GURU;
                    $guruBelumNilaiArr[$jadwal->NUPTK]['detail'][] = [
                        'kelas' => $jadwal->NAMA_KELAS,
                        'mapel' => $jadwal->NAMA_MAPEL
                    ];
                }
            }
            $jumlahGuruBelumNilai = count($guruBelumNilaiArr);
            $detailGuruBelumNilai = collect($guruBelumNilaiArr);
        }

        // Absensi recap (today)
        $today = now()->toDateString();
        $absensiBase = Absensi::where('TGL_ABSEN', $today);
        if (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $absensiBase->where('NUPTK', Auth::user()->NUPTK);
        }
        $hadir = (clone $absensiBase)->where('STATUS', 'H')->count();
        $izin  = (clone $absensiBase)->where('STATUS', 'I')->count();
        $sakit = (clone $absensiBase)->where('STATUS', 'S')->count();
        $alpa  = (clone $absensiBase)->where('STATUS', 'A')->count();

        // Top 5 nilai terakhir
        $nilaiTerbaru = Penilaian::orderByDesc('TGL_INPUT')
            ->limit(5)
            ->with(['siswa','mapel','guru'])
            ->get();

        // Jadwal hari ini untuk guru login
        $jadwalHariIni = collect();
        $penilaianTertunda = collect();
        $kelasDiampu = 0;
        $guruNama = null;
        $sapaan = null;
        $greetingTitle = null;
        $tanggalTerkini = now()->locale('id')->translatedFormat('l, d F Y');
        $studentAttendance = null;
        $jadwalSiswaAll = collect();
        $jadwalSiswaHariIni = collect();
        if (Auth::check() && Auth::user()->isGuru()) {
            $hari = $this->hariIndonesia(now()->format('l'));
            $nowTime = now()->format('H:i:s');

            // Jadwal hari ini
            $jadwalHariIni = DB::table('jadwal_mapel as j')
                ->join('kelas as k','k.ID_KELAS','=','j.ID_KELAS')
                ->join('matapelajaran as m','m.KODE_MAPEL','=','j.KODE_MAPEL')
                ->where('j.NUPTK', Auth::user()->NUPTK)
                ->where('j.HARI', $hari)
                ->select('j.*','k.NAMA_KELAS','m.NAMA_MAPEL')
                ->orderBy('JAM_MULAI')
                ->get();

            // Tandai status jadwal: Akan Datang, Berlangsung, Selesai
            $jadwalHariIni = $jadwalHariIni->map(function($j) use ($nowTime){
                if ($nowTime < $j->JAM_MULAI) {
                    $status = 'Akan Datang';
                } elseif ($nowTime >= $j->JAM_MULAI && $nowTime <= $j->JAM_SELESAI) {
                    $status = 'Berlangsung';
                } else {
                    $status = 'Selesai';
                }

                $j->STATUS_LABEL = $status;
                return $j;
            });

            // Kelas diampu
            $kelasDiampu = DB::table('jadwal_mapel')
                ->where('NUPTK', Auth::user()->NUPTK)
                ->distinct('ID_KELAS')
                ->count('ID_KELAS');

            // Penilaian tertunda (belum ada nilai apapun untuk kombinasi kelas-mapel guru ini)
            $penilaianTertunda = DB::table('jadwal_mapel as j')
                ->join('kelas as k','k.ID_KELAS','=','j.ID_KELAS')
                ->join('matapelajaran as m','m.KODE_MAPEL','=','j.KODE_MAPEL')
                ->leftJoin('penilaian as p', function($join){
                    $join->on('p.NUPTK','=','j.NUPTK')
                         ->on('p.KODE_MAPEL','=','j.KODE_MAPEL');
                })
                ->leftJoin('siswa as s', function($join){
                    $join->on('s.NIS','=','p.NIS')
                         ->on('s.ID_KELAS','=','j.ID_KELAS');
                })
                ->where('j.NUPTK', Auth::user()->NUPTK)
                ->groupBy('j.ID_JADWAL','k.NAMA_KELAS','m.NAMA_MAPEL')
                ->havingRaw('COUNT(s.NIS) = 0')
                ->select('j.ID_JADWAL','k.NAMA_KELAS','m.NAMA_MAPEL')
                ->limit(6)
                ->get();

            // Sapaan: Ahlan, Bapak/Ibu {Nama Guru}
            $g = Guru::find(Auth::user()->NUPTK);
            $guruNama = $g->NAMA_GURU ?? (Auth::user()->NAMA_USR ?? Auth::user()->EMAIL);
            $jk = strtoupper((string)($g->JK ?? ''));
            if ($jk === 'L') $sapaan = 'Bapak';
            elseif ($jk === 'P') $sapaan = 'Ibu';
            else $sapaan = 'Bapak/Ibu';
            $greetingTitle = "Ahlan, $sapaan $guruNama";
        }

        // Ringkasan kehadiran harian untuk siswa login
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $todayDate = now()->toDateString();
            $hariIndo = $this->hariIndonesia(now()->format('l'));
            $siswa = Siswa::find(Auth::user()->NIS);
            $kelasId = $siswa->ID_KELAS ?? null;

            if ($kelasId) {
                // Semua jadwal milik siswa (semua hari)
                $jadwalSiswaAll = DB::table('jadwal_mapel as j')
                    ->join('matapelajaran as m', 'm.KODE_MAPEL', '=', 'j.KODE_MAPEL')
                    ->where('j.ID_KELAS', $kelasId)
                    ->select('j.HARI', 'j.JAM_MULAI', 'j.JAM_SELESAI', 'm.NAMA_MAPEL')
                    ->orderByRaw("FIELD(j.HARI, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
                    ->orderBy('j.JAM_MULAI')
                    ->get();

                // Jadwal khusus hari ini (untuk analisis kehadiran & tampilan di dashboard)
                $jadwalSiswaHariIni = DB::table('jadwal_mapel as j')
                    ->join('matapelajaran as m', 'm.KODE_MAPEL', '=', 'j.KODE_MAPEL')
                    ->join('guru as g', 'g.NUPTK', '=', 'j.NUPTK')
                    ->where('j.ID_KELAS', $kelasId)
                    ->where('j.HARI', $hariIndo)
                    ->select('j.KODE_MAPEL', 'j.JAM_MULAI', 'j.JAM_SELESAI', 'm.NAMA_MAPEL', 'g.NAMA_GURU')
                    ->orderBy('j.JAM_MULAI')
                    ->get();

                $jumlahJadwal = $jadwalSiswaHariIni->count();

                if ($jumlahJadwal === 0) {
                    $studentAttendance = [
                        'state' => 'none',
                        'color' => 'neutral',
                        'message' => 'Tidak ada jadwal pelajaran hari ini.',
                    ];
                } else {
                    $absensiToday = Absensi::where('NIS', Auth::user()->NIS)
                        ->where('TGL_ABSEN', $todayDate)
                        ->get();

                    if ($absensiToday->isEmpty()) {
                        $studentAttendance = [
                            'state' => 'absent',
                            'color' => 'red',
                            'message' => 'Anda belum tercatat hadir pada jadwal hari ini.',
                        ];
                    } else {
                        $grouped = $absensiToday->groupBy('KODE_MAPEL');
                        $missed = [];

                        foreach ($jadwalSiswaHariIni as $row) {
                            $records = $grouped->get($row->KODE_MAPEL, collect());
                            $allAlpa = $records->isEmpty() || $records->every(function ($r) {
                                return $r->STATUS === 'A';
                            });
                            if ($allAlpa) {
                                $missed[] = $row->NAMA_MAPEL;
                            }
                        }

                        if (empty($missed)) {
                            $studentAttendance = [
                                'state' => 'present',
                                'color' => 'green',
                                'message' => 'Anda hadir di semua mata pelajaran hari ini.',
                            ];
                        } elseif (count($missed) === $jumlahJadwal) {
                            $studentAttendance = [
                                'state' => 'absent',
                                'color' => 'red',
                                'message' => 'Anda tidak hadir pada mata pelajaran yang dijadwalkan hari ini.',
                            ];
                        } else {
                            $preview = array_slice($missed, 0, 3);
                            $list = implode(', ', $preview);
                            $suffix = count($missed) > 3 ? ' dan lainnya' : '';
                            $studentAttendance = [
                                'state' => 'partial',
                                'color' => 'orange',
                                'message' => 'Anda tidak hadir pada mata pelajaran: ' . $list . $suffix . '.',
                            ];
                        }
                    }
                }
            }
        }

        return view('dashboard.index', compact(
            'totalSiswa','totalGuru','totalKelas','totalMapel',
            'hadir','izin','sakit','alpa',
            'nilaiTerbaru','jadwalHariIni','penilaianTertunda','kelasDiampu',
            'guruNama','sapaan','greetingTitle','tanggalTerkini',
            'periodePasPtsDibuka','periodeAktifLabel','jumlahGuruBelumNilai','detailGuruBelumNilai',
            'studentAttendance','jadwalSiswaAll','jadwalSiswaHariIni'
        ));
    }

    private function hariIndonesia(string $en): string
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
        return $map[$en] ?? $en;
    }
}
