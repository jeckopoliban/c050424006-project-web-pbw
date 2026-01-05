<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'enable_sesi' => Setting::getValue('enable_sesi', '1'),
            // Periode global upload nilai (tugas, PTS, PAS)
            'batas_upload_nilai' => Setting::getValue('batas_upload_nilai', Setting::getValue('batas_upload_pas', '')),
            'semester_aktif' => Setting::getValue('semester_aktif', ''),
            'status_semester' => Setting::getValue('status_semester', 'aktif'),
            'tahun_ajaran_aktif' => Setting::getValue('tahun_ajaran_aktif', ''),
        ];
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Jangan mengosongkan pengaturan lain saat form parsial disimpan.
        Setting::setValue(
            'enable_sesi',
            $request->input('enable_sesi', Setting::getValue('enable_sesi', '0'))
        );

        Setting::setValue(
            'batas_upload_nilai',
            $request->input('batas_upload_nilai', Setting::getValue('batas_upload_nilai', ''))
        );

        Setting::setValue(
            'semester_aktif',
            $request->input('semester_aktif', Setting::getValue('semester_aktif', ''))
        );

        Setting::setValue(
            'tahun_ajaran_aktif',
            $request->input('tahun_ajaran_aktif', Setting::getValue('tahun_ajaran_aktif', ''))
        );

        $currentStatus = Setting::getValue('status_semester', 'aktif');
        Setting::setValue('status_semester', $request->input('status_semester', $currentStatus));
        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil disimpan');
    }
}
