<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RekapAbsensi;

class RekapAbsensiController extends Controller
{
    public function exportPdf(Request $request)
    {
        $kelasFilter = $request->kelas;
        $labelFilter = $request->label;

        $query = \DB::table('absensi as a')
            ->join('siswa as s', 's.NIS', '=', 'a.NIS')
            ->leftJoin('kelas as k', 'k.ID_KELAS', '=', 's.ID_KELAS')
            ->selectRaw("
                s.NIS, s.NAMA_SISWA, k.NAMA_KELAS,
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
                END AS Label_Kehadiran
            ")
            ->groupBy('s.NIS', 's.NAMA_SISWA', 'k.NAMA_KELAS')
            ->orderBy('s.NIS');

        if ($kelasFilter) {
            $query->where('k.ID_KELAS', $kelasFilter);
        }
        if ($labelFilter) {
            $query->havingRaw('Label_Kehadiran = ?', [$labelFilter]);
        }

        $rows = $query->get();

        $pdf = Pdf::loadView('reports.rekap_absensi_pdf', [
            'rows' => $rows,
            'kelasFilter' => $kelasFilter,
            'labelFilter' => $labelFilter
        ])->setPaper('A4', 'landscape');

        return $pdf->download('rekap-absensi.pdf');
    }
}
