<?php
use App\Http\Controllers\RekapAbsensiController;
Route::get('/rekap-absensi/pdf', [RekapAbsensiController::class, 'exportPdf'])->name('rekap.absensi.pdf');
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SesiGeneratorController;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root
Route::get('/', function(){
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Protected routes
Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master data & Pengaturan Sistem (ADMIN only)
    Route::middleware('role:ADMIN')->group(function(){
        Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{nis}', [SiswaController::class, 'show'])->name('siswa.show');
        Route::get('/siswa/{nis}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{nis}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{nis}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

        Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
        Route::get('/guru/create', [GuruController::class, 'create'])->name('guru.create');
        Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
        Route::get('/guru/{nuptk}', [GuruController::class, 'show'])->name('guru.show');
        Route::get('/guru/{nuptk}/edit', [GuruController::class, 'edit'])->name('guru.edit');
        Route::put('/guru/{nuptk}', [GuruController::class, 'update'])->name('guru.update');
        Route::delete('/guru/{nuptk}', [GuruController::class, 'destroy'])->name('guru.destroy');

        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
        Route::put('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

        Route::get('/mapel', [MataPelajaranController::class, 'index'])->name('mapel.index');
        Route::get('/mapel/create', [MataPelajaranController::class, 'create'])->name('mapel.create');
        Route::post('/mapel', [MataPelajaranController::class, 'store'])->name('mapel.store');
        Route::get('/mapel/{kode}/edit', [MataPelajaranController::class, 'edit'])->name('mapel.edit');
        Route::put('/mapel/{kode}', [MataPelajaranController::class, 'update'])->name('mapel.update');
        Route::delete('/mapel/{kode}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
        Route::delete('/jadwal/{id}/sesi/{sesi}', [JadwalController::class, 'destroySesi'])->name('jadwal.sesi.destroy');
        Route::delete('/jadwal/{id}/sesi', [JadwalController::class, 'destroyAllSesi'])->name('jadwal.sesi.destroy_all');

        // Generate sesi per jadwal (ADMIN)
        Route::post('/jadwal/generate-sesi', [SesiGeneratorController::class, 'generate'])->name('jadwal.generate_sesi');
        Route::post('/jadwal/generate-sesi-count', [SesiGeneratorController::class, 'generateByCount'])->name('jadwal.generate_sesi_count');
    });

    // Absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->middleware('role:GURU')->name('absensi.index');
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->middleware('role:GURU')->name('absensi.create');
    Route::post('/absensi', [AbsensiController::class, 'store'])->middleware('role:GURU')->name('absensi.store');
    Route::post('/absensi/batch', [AbsensiController::class, 'storeBatch'])->middleware('role:GURU')->name('absensi.store.batch');
    Route::get('/api/siswa-by-kelas', [AbsensiController::class, 'siswaByKelas'])->middleware('role:GURU')->name('api.siswa.byKelas');
    Route::get('/api/sesi-by-jadwal', [AbsensiController::class, 'sesiByJadwal'])->middleware('role:GURU')->name('api.sesi.byJadwal');
    Route::get('/api/absensi-by-sesi', [AbsensiController::class, 'absensiBySesi'])->middleware('role:GURU')->name('api.absensi.bySesi');

    // Penilaian
    Route::get('/penilaian', [PenilaianController::class, 'index'])->middleware('role:ADMIN,GURU')->name('penilaian.index');
    Route::get('/penilaian/create', [PenilaianController::class, 'create'])->middleware('role:ADMIN,GURU')->name('penilaian.create');
    Route::post('/penilaian', [PenilaianController::class, 'store'])->middleware('role:ADMIN,GURU')->name('penilaian.store');
    Route::post('/penilaian/batch', [PenilaianController::class, 'storeBatch'])->middleware('role:ADMIN,GURU')->name('penilaian.store.batch');
    Route::get('/api/nilai-by-kelas', [PenilaianController::class, 'nilaiByKelas'])->middleware('role:ADMIN,GURU')->name('api.nilai.byKelas');

    // Reports
    Route::get('/reports/rekap-absensi', [ReportController::class, 'rekapAbsensi'])->middleware('role:ADMIN,GURU,SISWA')->name('reports.rekap_absensi');
    Route::get('/reports/rekap-absensi/pdf-preview', [ReportController::class, 'rekapAbsensiPdfPreview'])->middleware('role:ADMIN,GURU')->name('reports.rekap_absensi.pdf_preview');
    Route::post('/reports/rekap-absensi/pdf', [ReportController::class, 'rekapAbsensiPdf'])->middleware('role:ADMIN,GURU')->name('reports.rekap_absensi.pdf');
    Route::get('/reports/rekap-nilai', [ReportController::class, 'rekapNilai'])->middleware('role:ADMIN,GURU,SISWA')->name('reports.rekap_nilai');
    Route::get('/reports/rekap-nilai/pdf-preview', [ReportController::class, 'rekapNilaiPdfPreview'])->middleware('role:ADMIN,GURU')->name('reports.rekap_nilai.pdf_preview');
    Route::post('/reports/rekap-nilai/pdf', [ReportController::class, 'rekapNilaiPdf'])->middleware('role:ADMIN,GURU')->name('reports.rekap_nilai.pdf');
    Route::get('/reports/transkrip-nilai', [ReportController::class, 'transkripNilai'])->middleware('role:ADMIN,GURU,SISWA')->name('reports.transkrip_nilai');
    Route::get('/reports/jadwal-lengkap', [ReportController::class, 'jadwalLengkap'])->middleware('role:ADMIN,GURU,SISWA')->name('reports.jadwal_lengkap');
    Route::get('/reports/jadwal-lengkap/pdf-preview', [ReportController::class, 'jadwalLengkapPdfPreview'])->middleware('role:ADMIN,GURU')->name('reports.jadwal_lengkap.pdf_preview');
    Route::post('/reports/jadwal-lengkap/pdf', [ReportController::class, 'jadwalLengkapPdf'])->middleware('role:ADMIN,GURU')->name('reports.jadwal_lengkap.pdf');
});
