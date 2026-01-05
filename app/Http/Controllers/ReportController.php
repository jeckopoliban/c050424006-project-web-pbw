<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\Setting;
use App\Models\Guru;

class ReportController extends Controller
{
    public function rekapAbsensiPdfPreview()
    {
        $kelasList = \App\Models\Kelas::orderBy('NAMA_KELAS')->get();
        $labelList = ['Sangat Rajin', 'Cukup Baik', 'Kurang', 'BERMASALAH'];
        $kelasFilter = request('kelas');
        $labelFilter = request('label');
        $query = DB::table('absensi as a')
            ->join('siswa as s', 's.NIS', '=', 'a.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
            ->selectRaw("s.NIS, s.NAMA_SISWA, k.NAMA_KELAS,
                  SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) AS Total_Hadir,
                  SUM(CASE WHEN a.STATUS = 'S' THEN 1 ELSE 0 END) AS Total_Sakit,
                  SUM(CASE WHEN a.STATUS = 'I' THEN 1 ELSE 0 END) AS Total_Izin,
                  SUM(CASE WHEN a.STATUS = 'A' THEN 1 ELSE 0 END) AS Total_Alpa,
                  COUNT(*) AS Total_Pertemuan,
                  CASE
                      WHEN COUNT(*) = 0 THEN '-' 
                      WHEN (SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 90 THEN 'Sangat Rajin'
                      WHEN (SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 80 THEN 'Cukup Baik'
                      WHEN (SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 60 THEN 'Kurang'
                      ELSE 'BERMASALAH'
                  END AS Label_Kehadiran")
            ->groupBy('s.NIS', 's.NAMA_SISWA', 'k.NAMA_KELAS')
            ->orderBy('s.NIS');
        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($labelFilter) {
            $query->havingRaw('Label_Kehadiran = ?', [$labelFilter]);
        }
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('a.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->get();
        $generatedAt = now('Asia/Makassar');
        $semesterAktif = Setting::getValue('semester_aktif', '-');
        $tahunAjaranAktif = Setting::getValue('tahun_ajaran_aktif', '-');
        $pengajar = null;
        if (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $guru = Guru::find(Auth::user()->NUPTK);
            $pengajar = [
                'nama' => $guru?->NAMA_GURU ?: (Auth::user()->NAMA_USR ?? ''),
                'nuptk' => (string) Auth::user()->NUPTK,
            ];
        }

        return view('reports.rekap_absensi_pdf_preview', compact('rows', 'kelasList', 'labelList', 'kelasFilter', 'labelFilter', 'generatedAt', 'pengajar', 'semesterAktif', 'tahunAjaranAktif'));
    }
    public function rekapAbsensiPdf()
    {
        $kelasList = \App\Models\Kelas::orderBy('NAMA_KELAS')->get();
        $labelList = ['Sangat Rajin', 'Cukup Baik', 'Kurang', 'BERMASALAH'];
        $kelasFilter = request('kelas');
        $labelFilter = request('label');
        $query = DB::table('absensi as a')
            ->join('siswa as s', 's.NIS', '=', 'a.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
            ->selectRaw("s.NIS, s.NAMA_SISWA, k.NAMA_KELAS,
                  SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) AS Total_Hadir,
                  SUM(CASE WHEN a.STATUS = 'S' THEN 1 ELSE 0 END) AS Total_Sakit,
                  SUM(CASE WHEN a.STATUS = 'I' THEN 1 ELSE 0 END) AS Total_Izin,
                  SUM(CASE WHEN a.STATUS = 'A' THEN 1 ELSE 0 END) AS Total_Alpa,
                  COUNT(*) AS Total_Pertemuan,
                  CASE
                      WHEN COUNT(*) = 0 THEN '-' 
                      WHEN (SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 90 THEN 'Sangat Rajin'
                      WHEN (SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 80 THEN 'Cukup Baik'
                      WHEN (SUM(CASE WHEN a.STATUS = 'H' THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 60 THEN 'Kurang'
                      ELSE 'BERMASALAH'
                  END AS Label_Kehadiran")
            ->groupBy('s.NIS', 's.NAMA_SISWA', 'k.NAMA_KELAS')
            ->orderBy('s.NIS');
        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($labelFilter) {
            $query->havingRaw('Label_Kehadiran = ?', [$labelFilter]);
        }
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('a.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->get();
        $generatedAt = now('Asia/Makassar');
        $semesterAktif = Setting::getValue('semester_aktif', '-');
        $tahunAjaranAktif = Setting::getValue('tahun_ajaran_aktif', '-');
        $pengajar = null;
        if (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $guru = Guru::find(Auth::user()->NUPTK);
            $pengajar = [
                'nama' => $guru?->NAMA_GURU ?: (Auth::user()->NAMA_USR ?? ''),
                'nuptk' => (string) Auth::user()->NUPTK,
            ];
        }

    $pdf = \PDF::loadView('reports.rekap_absensi_pdf', compact('rows', 'kelasList', 'labelList', 'kelasFilter', 'labelFilter', 'generatedAt', 'pengajar', 'semesterAktif', 'tahunAjaranAktif'));
        return $pdf->download('rekap-absensi.pdf');
    }
    public function rekapAbsensi()
    {
        $kelasList = \App\Models\Kelas::orderBy('NAMA_KELAS')->get();
        $labelList = ['Sangat Rajin', 'Cukup Baik', 'Kurang', 'BERMASALAH'];
        $kelasFilter = request('kelas');
        $labelFilter = request('label');
        $query = DB::table('absensi as a')
            ->join('siswa as s', 's.NIS', '=', 'a.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
                ->selectRaw(
                     's.NIS, s.NAMA_SISWA, k.NAMA_KELAS,
                      SUM(CASE WHEN a.STATUS = "H" THEN 1 ELSE 0 END) AS Total_Hadir,
                      SUM(CASE WHEN a.STATUS = "S" THEN 1 ELSE 0 END) AS Total_Sakit,
                      SUM(CASE WHEN a.STATUS = "I" THEN 1 ELSE 0 END) AS Total_Izin,
                      SUM(CASE WHEN a.STATUS = "A" THEN 1 ELSE 0 END) AS Total_Alpa,
                      COUNT(*) AS Total_Pertemuan,
                      CASE
                          WHEN COUNT(*) = 0 THEN \'-\'
                          WHEN (SUM(CASE WHEN a.STATUS = "H" THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 90 THEN \'Sangat Rajin\'
                          WHEN (SUM(CASE WHEN a.STATUS = "H" THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 80 THEN \'Cukup Baik\'
                          WHEN (SUM(CASE WHEN a.STATUS = "H" THEN 1 ELSE 0 END) * 100 / COUNT(*)) >= 60 THEN \'Kurang\'
                          ELSE \'BERMASALAH\'
                      END AS Label_Kehadiran'
                )
            ->groupBy('s.NIS', 's.NAMA_SISWA', 'k.NAMA_KELAS')
            ->orderBy('s.NIS');
        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($labelFilter) {
            $query->havingRaw('Label_Kehadiran = ?', [$labelFilter]);
        }
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            // Batasi rekap kehadiran hanya untuk murid dan pertemuan yang diajar guru ini
            $query->where('a.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->simplePaginate(25);
        return view('reports.rekap_absensi', compact('rows', 'kelasList', 'labelList', 'kelasFilter', 'labelFilter'));
    }

    public function rekapNilai()
    {
        $kelasList = \App\Models\Kelas::orderBy('NAMA_KELAS')->get();
        $statusList = ['Tuntas', 'Tidak Tuntas'];
        $kelasFilter = request('kelas');
        $statusFilter = request('status');

        $query = DB::table('penilaian as p')
            ->join('siswa as s', 's.NIS', '=', 'p.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
            ->leftJoin('matapelajaran as m', 'm.KODE_MAPEL', '=', 'p.KODE_MAPEL')
            ->leftJoin('guru as g', 'g.NUPTK', '=', 'p.NUPTK')
            ->selectRaw(
                's.NIS, s.NAMA_SISWA, k.NAMA_KELAS, m.NAMA_MAPEL,
                 g.NAMA_GURU AS Pengajar, p.SEMESTER, p.TAHUN_AJARAN,
                 p.NILAI_TUGAS, p.NILAI_PTS, p.NILAI_PAS,
                 ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0) AS NILAI_AKHIR,
                 f_get_predikat(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS PREDIKAT,
                 f_cek_ketuntasan(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS STATUS_TUNTAS'
            )
            ->orderBy('s.NIS');
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            // Batasi rekap nilai hanya untuk nilai yang diinput oleh guru ini
            $query->where('p.NUPTK', Auth::user()->NUPTK);
        }
        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($statusFilter === 'Tuntas') {
            $query->havingRaw('STATUS_TUNTAS = ?', ['Tuntas']);
        } elseif ($statusFilter === 'Tidak Tuntas') {
            $query->havingRaw('STATUS_TUNTAS <> ?', ['Tuntas']);
        }
        $rows = $query->simplePaginate(25);
        return view('reports.rekap_nilai', compact('rows', 'kelasList', 'statusList', 'kelasFilter', 'statusFilter'));
    }

    public function rekapNilaiPdfPreview()
    {
        $kelasFilter = request('kelas');
        $statusFilter = request('status');

        $query = DB::table('penilaian as p')
            ->join('siswa as s', 's.NIS', '=', 'p.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
            ->leftJoin('matapelajaran as m', 'm.KODE_MAPEL', '=', 'p.KODE_MAPEL')
            ->leftJoin('guru as g', 'g.NUPTK', '=', 'p.NUPTK')
            ->selectRaw(
                's.NIS, s.NAMA_SISWA, k.NAMA_KELAS, m.NAMA_MAPEL,
                 g.NAMA_GURU AS Pengajar, p.SEMESTER, p.TAHUN_AJARAN,
                 p.NILAI_TUGAS, p.NILAI_PTS, p.NILAI_PAS,
                 ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0) AS NILAI_AKHIR,
                 f_get_predikat(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS PREDIKAT,
                 f_cek_ketuntasan(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS STATUS_TUNTAS'
            )
            ->orderBy('s.NIS');
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('p.NUPTK', Auth::user()->NUPTK);
        }
        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($statusFilter === 'Tuntas') {
            $query->havingRaw('STATUS_TUNTAS = ?', ['Tuntas']);
        } elseif ($statusFilter === 'Tidak Tuntas') {
            $query->havingRaw('STATUS_TUNTAS <> ?', ['Tuntas']);
        }
        $rows = $query->get();
        $generatedAt = now('Asia/Makassar');
        $semesterAktif = Setting::getValue('semester_aktif', '-');
        $tahunAjaranAktif = Setting::getValue('tahun_ajaran_aktif', '-');
        $pengajar = null;
        if (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $guru = Guru::find(Auth::user()->NUPTK);
            $pengajar = [
                'nama' => $guru?->NAMA_GURU ?: (Auth::user()->NAMA_USR ?? ''),
                'nuptk' => (string)Auth::user()->NUPTK,
            ];
        }

    return view('reports.rekap_nilai_pdf_preview', compact('rows', 'generatedAt', 'pengajar', 'semesterAktif', 'tahunAjaranAktif'));
    }

    public function rekapNilaiPdf()
    {
        $kelasFilter = request('kelas');
        $statusFilter = request('status');

        $query = DB::table('penilaian as p')
            ->join('siswa as s', 's.NIS', '=', 'p.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
            ->leftJoin('matapelajaran as m', 'm.KODE_MAPEL', '=', 'p.KODE_MAPEL')
            ->leftJoin('guru as g', 'g.NUPTK', '=', 'p.NUPTK')
            ->selectRaw(
                's.NIS, s.NAMA_SISWA, k.NAMA_KELAS, m.NAMA_MAPEL,
                 g.NAMA_GURU AS Pengajar, p.SEMESTER, p.TAHUN_AJARAN,
                 p.NILAI_TUGAS, p.NILAI_PTS, p.NILAI_PAS,
                 ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0) AS NILAI_AKHIR,
                 f_get_predikat(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS PREDIKAT,
                 f_cek_ketuntasan(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS STATUS_TUNTAS'
            )
            ->orderBy('s.NIS');
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('p.NUPTK', Auth::user()->NUPTK);
        }
        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($statusFilter === 'Tuntas') {
            $query->havingRaw('STATUS_TUNTAS = ?', ['Tuntas']);
        } elseif ($statusFilter === 'Tidak Tuntas') {
            $query->havingRaw('STATUS_TUNTAS <> ?', ['Tuntas']);
        }
        $rows = $query->get();
        $generatedAt = now('Asia/Makassar');
        $semesterAktif = Setting::getValue('semester_aktif', '-');
        $tahunAjaranAktif = Setting::getValue('tahun_ajaran_aktif', '-');
        $pengajar = null;
        if (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $guru = Guru::find(Auth::user()->NUPTK);
            $pengajar = [
                'nama' => $guru?->NAMA_GURU ?: (Auth::user()->NAMA_USR ?? ''),
                'nuptk' => (string)Auth::user()->NUPTK,
            ];
        }

        $pdf = \PDF::loadView('reports.rekap_nilai_pdf', compact('rows', 'generatedAt', 'pengajar', 'semesterAktif', 'tahunAjaranAktif'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('rekap-nilai.pdf');
    }

    public function transkripNilai()
    {
        $query = DB::table('penilaian as p')
            ->join('siswa as s', 's.NIS', '=', 'p.NIS')
            ->leftJoin('matapelajaran as m', 'm.KODE_MAPEL', '=', 'p.KODE_MAPEL')
            ->leftJoin('guru as g', 'g.NUPTK', '=', 'p.NUPTK')
            ->selectRaw(
                'p.SEMESTER, p.TAHUN_AJARAN, s.NIS, s.NAMA_SISWA, p.KODE_MAPEL, m.NAMA_MAPEL,
                 g.NAMA_GURU AS Pengajar, p.NILAI_TUGAS, p.NILAI_PTS, p.NILAI_PAS,
                 ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,1) AS NILAI_AKHIR,
                 f_get_predikat(ROUND((COALESCE(p.NILAI_TUGAS,0)+COALESCE(p.NILAI_PTS,0)+COALESCE(p.NILAI_PAS,0))/3,0)) AS PREDIKAT'
            )
            ->orderBy('s.NIS');
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $query->where('s.NIS', Auth::user()->NIS);
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('p.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->simplePaginate(25);
        return view('reports.transkrip_nilai', compact('rows'));
    }

    public function jadwalLengkap()
    {
        if (Auth::check() && Auth::user()->isSiswa()) {
            $nis = Auth::user()->NIS;
            $siswa = $nis ? Siswa::with('kelas')->find($nis) : null;

            $kelasId = $siswa?->ID_KELAS;
            $kelasNama = $siswa?->kelas?->NAMA_KELAS;

            $semesterAktif = Setting::getValue('semester_aktif');
            $tahunAjaranAktif = Setting::getValue('tahun_ajaran_aktif', null);
            
            // Query dasar jadwal untuk kelas siswa
            $baseQuery = DB::table('jadwal_mapel as j')
                ->join('matapelajaran as m', 'm.KODE_MAPEL', '=', 'j.KODE_MAPEL')
                ->join('guru as g', 'g.NUPTK', '=', 'j.NUPTK')
                ->select('j.HARI', 'j.JAM_MULAI', 'j.JAM_SELESAI', 'j.TAHUN_AJARAN', 'm.NAMA_MAPEL', 'g.NAMA_GURU')
                ->orderByRaw("FIELD(j.HARI, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
                ->orderBy('j.JAM_MULAI');

            if ($kelasId) {
                $baseQuery->where('j.ID_KELAS', $kelasId);
            } else {
                // Tidak ada data kelas untuk siswa; jangan tampilkan jadwal apapun
                $baseQuery->whereRaw('1=0');
            }

            // Utamakan filter tahun ajaran aktif; jika tidak ada data sama sekali, fallback ke semua tahun ajaran
            if ($tahunAjaranAktif) {
                $queryWithTa = (clone $baseQuery)->where('j.TAHUN_AJARAN', $tahunAjaranAktif);
                $rows = $queryWithTa->simplePaginate(25);

                if ($rows->isEmpty()) {
                    // Tidak ada jadwal untuk tahun ajaran aktif, tampilkan semua jadwal kelas
                    $rows = $baseQuery->simplePaginate(25);
                    // Jangan tulis label tahun ajaran di header agar tidak menyesatkan
                    $tahunAjaranAktif = null;
                }
            } else {
                $rows = $baseQuery->simplePaginate(25);
            }

            return view('reports.jadwal_lengkap', [
                'rows' => $rows,
                'isSiswaView' => true,
                'kelasNama' => $kelasNama,
                'tahunAjaranAktif' => $tahunAjaranAktif,
            ]);
        }

        $kelasList = \App\Models\Kelas::orderBy('NAMA_KELAS')->get();
        $mapelList = \App\Models\MataPelajaran::orderBy('NAMA_MAPEL')->get();
        $guruList = \App\Models\Guru::orderBy('NAMA_GURU')->get();
        $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
        $kelasFilter = request('kelas');
        $mapelFilter = request('mapel');
        $guruFilter = request('guru');
        $hariFilter = request('hari');
        $query = DB::table('jadwal_mapel as j')
            ->leftJoin('jadwal_sesi as s', function($join){
                $join->on(DB::raw('s.ID_JADWAL COLLATE utf8mb4_general_ci'), '=', DB::raw('j.ID_JADWAL COLLATE utf8mb4_general_ci'));
            })
            ->join('kelas as k','k.ID_KELAS','=','j.ID_KELAS')
            ->join('matapelajaran as m','m.KODE_MAPEL','=','j.KODE_MAPEL')
            ->join('guru as g','g.NUPTK','=','j.NUPTK')
            ->select('s.NO_SESI','s.TANGGAL','j.HARI','j.JAM_MULAI','j.JAM_SELESAI','k.NAMA_KELAS','m.NAMA_MAPEL','g.NAMA_GURU')
            ->orderBy('s.TANGGAL')
            ->orderBy('j.JAM_MULAI');
        if ($kelasFilter) {
            $query->where('j.ID_KELAS', $kelasFilter);
        }
        if ($mapelFilter) {
            $query->where('j.KODE_MAPEL', $mapelFilter);
        }
        if ($guruFilter) {
            $query->where('j.NUPTK', $guruFilter);
        }
        if ($hariFilter) {
            $query->where('j.HARI', $hariFilter);
        }
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $kelasId = optional(Siswa::find(Auth::user()->NIS))->ID_KELAS;
            if ($kelasId) {
                $query->where('j.ID_KELAS', $kelasId);
            }
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('j.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->simplePaginate(25);
        return view('reports.jadwal_lengkap', compact('rows', 'kelasList', 'mapelList', 'guruList', 'hariList', 'kelasFilter', 'mapelFilter', 'guruFilter', 'hariFilter'));
    }

    public function jadwalLengkapPdfPreview()
    {
        $kelasFilter = request('kelas');
        $mapelFilter = request('mapel');
        $guruFilter = request('guru');
        $hariFilter = request('hari');
        $query = DB::table('jadwal_mapel as j')
            ->leftJoin('jadwal_sesi as s', function ($join) {
                $join->on(DB::raw('s.ID_JADWAL COLLATE utf8mb4_general_ci'), '=', DB::raw('j.ID_JADWAL COLLATE utf8mb4_general_ci'));
            })
            ->join('kelas as k', 'k.ID_KELAS', '=', 'j.ID_KELAS')
            ->join('matapelajaran as m', 'm.KODE_MAPEL', '=', 'j.KODE_MAPEL')
            ->join('guru as g', 'g.NUPTK', '=', 'j.NUPTK')
            ->select('s.NO_SESI', 's.TANGGAL', 'j.HARI', 'j.JAM_MULAI', 'j.JAM_SELESAI', 'k.NAMA_KELAS', 'm.NAMA_MAPEL', 'g.NAMA_GURU')
            ->orderBy('s.TANGGAL')
            ->orderBy('j.JAM_MULAI');
        if ($kelasFilter) {
            $query->where('j.ID_KELAS', $kelasFilter);
        }
        if ($mapelFilter) {
            $query->where('j.KODE_MAPEL', $mapelFilter);
        }
        if ($guruFilter) {
            $query->where('j.NUPTK', $guruFilter);
        }
        if ($hariFilter) {
            $query->where('j.HARI', $hariFilter);
        }
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $kelasId = optional(Siswa::find(Auth::user()->NIS))->ID_KELAS;
            if ($kelasId) {
                $query->where('j.ID_KELAS', $kelasId);
            }
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('j.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->get();
        $kelasMap = \App\Models\Kelas::pluck('NAMA_KELAS', 'ID_KELAS');
        $mapelMap = \App\Models\MataPelajaran::pluck('NAMA_MAPEL', 'KODE_MAPEL');
        $guruMap = \App\Models\Guru::pluck('NAMA_GURU', 'NUPTK');
        $filters = [
            'kelas' => $kelasFilter ? ($kelasMap[$kelasFilter] ?? $kelasFilter) : 'Semua Kelas',
            'mapel' => $mapelFilter ? ($mapelMap[$mapelFilter] ?? $mapelFilter) : 'Semua Mapel',
            'guru' => $guruFilter ? ($guruMap[$guruFilter] ?? $guruFilter) : 'Semua Guru',
            'hari' => $hariFilter ?: 'Semua Hari',
        ];

        $generatedAt = now(config('app.timezone'));
        $semesterAktif = \App\Models\Setting::getValue('semester_aktif');
        $tahunAjaranAktif = \App\Models\Setting::getValue('tahun_ajaran_aktif');
        $isGuruView = Auth::check() && Auth::user()->isGuru();
        $guruName = null;
        if ($isGuruView && Auth::user()->NUPTK) {
            $guruModel = \App\Models\Guru::find(Auth::user()->NUPTK);
            $guruName = $guruModel?->NAMA_GURU ?: ($filters['guru'] ?? null);
        }

        return view('reports.jadwal_lengkap_pdf_preview', compact(
            'rows',
            'filters',
            'generatedAt',
            'semesterAktif',
            'tahunAjaranAktif',
            'isGuruView',
            'guruName'
        ));
    }

    public function jadwalLengkapPdf()
    {
        $kelasFilter = request('kelas');
        $mapelFilter = request('mapel');
        $guruFilter = request('guru');
        $hariFilter = request('hari');
        $query = DB::table('jadwal_mapel as j')
            ->leftJoin('jadwal_sesi as s', function ($join) {
                $join->on(DB::raw('s.ID_JADWAL COLLATE utf8mb4_general_ci'), '=', DB::raw('j.ID_JADWAL COLLATE utf8mb4_general_ci'));
            })
            ->join('kelas as k', 'k.ID_KELAS', '=', 'j.ID_KELAS')
            ->join('matapelajaran as m', 'm.KODE_MAPEL', '=', 'j.KODE_MAPEL')
            ->join('guru as g', 'g.NUPTK', '=', 'j.NUPTK')
            ->select('s.NO_SESI', 's.TANGGAL', 'j.HARI', 'j.JAM_MULAI', 'j.JAM_SELESAI', 'k.NAMA_KELAS', 'm.NAMA_MAPEL', 'g.NAMA_GURU')
            ->orderBy('s.TANGGAL')
            ->orderBy('j.JAM_MULAI');
        if ($kelasFilter) {
            $query->where('j.ID_KELAS', $kelasFilter);
        }
        if ($mapelFilter) {
            $query->where('j.KODE_MAPEL', $mapelFilter);
        }
        if ($guruFilter) {
            $query->where('j.NUPTK', $guruFilter);
        }
        if ($hariFilter) {
            $query->where('j.HARI', $hariFilter);
        }
        if (Auth::check() && Auth::user()->isSiswa() && Auth::user()->NIS) {
            $kelasId = optional(Siswa::find(Auth::user()->NIS))->ID_KELAS;
            if ($kelasId) {
                $query->where('j.ID_KELAS', $kelasId);
            }
        } elseif (Auth::check() && Auth::user()->isGuru() && Auth::user()->NUPTK) {
            $query->where('j.NUPTK', Auth::user()->NUPTK);
        }
        $rows = $query->get();
        $kelasMap = \App\Models\Kelas::pluck('NAMA_KELAS', 'ID_KELAS');
        $mapelMap = \App\Models\MataPelajaran::pluck('NAMA_MAPEL', 'KODE_MAPEL');
        $guruMap = \App\Models\Guru::pluck('NAMA_GURU', 'NUPTK');
        $filters = [
            'kelas' => $kelasFilter ? ($kelasMap[$kelasFilter] ?? $kelasFilter) : 'Semua Kelas',
            'mapel' => $mapelFilter ? ($mapelMap[$mapelFilter] ?? $mapelFilter) : 'Semua Mapel',
            'guru' => $guruFilter ? ($guruMap[$guruFilter] ?? $guruFilter) : 'Semua Guru',
            'hari' => $hariFilter ?: 'Semua Hari',
        ];

        $generatedAt = now(config('app.timezone'));
        $semesterAktif = \App\Models\Setting::getValue('semester_aktif');
        $tahunAjaranAktif = \App\Models\Setting::getValue('tahun_ajaran_aktif');
        $isGuruView = Auth::check() && Auth::user()->isGuru();
        $guruName = null;
        if ($isGuruView && Auth::user()->NUPTK) {
            $guruModel = \App\Models\Guru::find(Auth::user()->NUPTK);
            $guruName = $guruModel?->NAMA_GURU ?: ($filters['guru'] ?? null);
        }

        $pdf = \PDF::loadView('reports.jadwal_lengkap_pdf', compact(
            'rows',
            'filters',
            'generatedAt',
            'semesterAktif',
            'tahunAjaranAktif',
            'isGuruView',
            'guruName'
        ))->setPaper('a4', 'landscape');
        return $pdf->download('jadwal-lengkap.pdf');
    }
}
