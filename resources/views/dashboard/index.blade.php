@extends('layouts.app')
@php($hideNavbar = true)
@php($fullWidth = true)
@php($bodyClass = auth()->user()->isAdmin() ? 'dashboard-admin' : 'siswa-page')
@section('content')
@if(auth()->user()->isAdmin())
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .dashboard-admin * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
    .dashboard-admin {
        min-height: 100vh;
        background:
            radial-gradient(800px circle at 10% 10%, rgba(0,255,170,0.18), transparent 40%),
            radial-gradient(700px circle at 90% 20%, rgba(120,144,156,0.25), transparent 45%),
            radial-gradient(600px circle at 30% 90%, rgba(0,200,140,0.18), transparent 45%),
            linear-gradient(160deg, #0f1f1c, #182a27, #233634);
        color: #eef5f2;
        overflow-x: hidden;
    }
    .dashboard-admin::before {
        content: "";
        position: fixed; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 3px 3px; /* subtle noise */
        pointer-events: none;
    }
    /* ===== HEADER / TOPBAR ===== */
    .dashboard-admin header { padding: 25px 30px; }
    .dashboard-admin .topbar { display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; }
    .dashboard-admin .title h1 { font-size: 32px; font-weight: 700; letter-spacing: 0.6px; }
    .dashboard-admin .title p { opacity: 0.85; margin-top: 6px; font-size: 13.5px; }
    .dashboard-admin .user-area { display: flex; align-items: center; gap: 12px; }
    .dashboard-admin .role { padding: 8px 16px; border-radius: 999px; background: rgba(255,255,255,0.15); font-size: 13px; font-weight: 500; }
    .dashboard-admin .logout {
        padding: 8px 18px; border: none; border-radius: 999px; background: linear-gradient(135deg, #ff5252, #ff1744);
        color: #fff; font-size: 13px; font-weight: 500; cursor: pointer;
        box-shadow: 0 8px 20px rgba(0,0,0,0.35); transition: transform .25s ease, box-shadow .25s ease;
    }
    .dashboard-admin .logout:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,0.45); }
    /* ===== CONTENT GLASS WRAP ===== */
    .dashboard-admin .container { padding: 40px; max-width: 1200px; margin: 20px auto 0; background: rgba(255,255,255,0.06); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-radius: 28px; box-shadow: 0 30px 80px rgba(0,0,0,0.35); }
    /* ===== STAT BOX (AMAN & FORMAL) ===== */
    .dashboard-admin .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 35px; }
    .dashboard-admin .stat-box { background: rgba(255,255,255,0.12); border-radius: 18px; padding: 22px; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
    .dashboard-admin .stat-box span { font-size: 13px; opacity: 0.85; }
    .dashboard-admin .stat-box strong { display: block; margin-top: 8px; font-size: 26px; font-weight: 600; }
    /* ===== CARDS GRID ===== */
    .dashboard-admin .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 28px; }
    /* ===== MODERN GLASS CARDS ===== */
    .dashboard-admin .card { position: relative; padding: 28px 26px 30px; border-radius: 24px; color: #fff; background: rgba(255,255,255,0.14); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow: 0 20px 50px rgba(0,0,0,0.35); overflow: hidden; cursor: pointer; transition: transform .35s ease, box-shadow .35s ease; text-decoration: none; display: block; }
    .dashboard-admin .card::before { content: ""; position: absolute; inset: 0; background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent); opacity: 0.35; pointer-events: none; }
    .dashboard-admin .card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 30px 80px rgba(0,0,0,0.6); }
    .dashboard-admin .card h3 { font-size: 20px; font-weight: 600; margin-bottom: 0; }
    /* ===== COLOR ACCENTS ===== */
    .dashboard-admin .siswa { border-left: 6px solid #42a5f5; }
    .dashboard-admin .guru { border-left: 6px solid #ab47bc; }
    .dashboard-admin .kelas { border-left: 6px solid #7e57c2; }
    .dashboard-admin .mapel { border-left: 6px solid #ffa726; }
    .dashboard-admin .jadwal { border-left: 6px solid #26c6da; }
    .dashboard-admin .absensi { border-left: 6px solid #ef5350; }
    .dashboard-admin .transkrip { border-left: 6px solid #5c6bc0; }
    .dashboard-admin .rekap { border-left: 6px solid #66bb6a; }
    .dashboard-admin .lengkap { border-left: 6px solid #8d6e63; }
    .dashboard-admin footer { margin: 30px 0 20px; text-align: center; font-size: 12.5px; opacity: 0.6; }
    /* ===== ALERT NOTIFICATION ===== */
    .dashboard-admin .alert-banner { margin-bottom: 26px; border-radius: 18px; padding: 18px 22px; background: linear-gradient(135deg, #fef7e6, #fff4d7); color: #92400e; box-shadow: 0 18px 40px rgba(0,0,0,0.3); border: 1px solid rgba(248, 196, 113, 0.7); position: relative; overflow: hidden; }
    .dashboard-admin .alert-banner::before { content: ""; position: absolute; inset: 0; background: radial-gradient(circle at top left, rgba(255,255,255,0.65), transparent 55%); opacity: 0.9; pointer-events: none; }
    .dashboard-admin .alert-inner { position: relative; display: flex; gap: 18px; align-items: flex-start; justify-content: space-between; }
    .dashboard-admin .alert-icon { width: 36px; height: 36px; border-radius: 999px; background: #f97316; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; box-shadow: 0 10px 25px rgba(249,115,22,0.6); flex-shrink: 0; }
    .dashboard-admin .alert-content { flex: 1; }
    .dashboard-admin .alert-title { font-weight: 700; font-size: 15px; margin-bottom: 4px; }
    .dashboard-admin .alert-text { font-size: 13px; margin: 0; opacity: 0.95; }
    .dashboard-admin .alert-cta { padding: 8px 18px; border-radius: 999px; border: none; background: #f97316; color: #fff; font-weight: 600; font-size: 13px; cursor: pointer; box-shadow: 0 10px 25px rgba(249,115,22,0.6); transition: transform .2s ease, box-shadow .2s ease; }
    .dashboard-admin .alert-cta:hover { transform: translateY(-1px); box-shadow: 0 16px 32px rgba(249,115,22,0.7); }
    .dashboard-admin .alert-detail { margin-top: 14px; padding-top: 10px; border-top: 1px dashed rgba(148, 81, 5, 0.4); }
    .dashboard-admin .alert-detail ul { margin: 0; padding-left: 20px; }
    .dashboard-admin .alert-detail li { margin-bottom: 6px; font-size: 13px; }
    .dashboard-admin .alert-close { margin-top: 10px; padding: 6px 16px; border-radius: 999px; border: none; background: rgba(55,65,81,0.2); color: #4b5563; font-size: 12px; font-weight: 500; cursor: pointer; }
</style>

<header>
    <div class="topbar">
        <div class="title">
            <h1>Dashboard Admin SINIDA</h1>
            <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="user-area">
            <span class="role">Administrator</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="logout">Logout</button>
            </form>
        </div>
    </div>
</header>

<div class="container">
    @if($periodePasPtsDibuka && $jumlahGuruBelumNilai > 0)
    <div class="alert-banner">
        <div class="alert-inner">
            <div class="alert-icon">!</div>
            <div class="alert-content">
                <div class="alert-title">Notifikasi {{ $periodeAktifLabel ?? 'Penilaian' }}</div>
                <p class="alert-text">{{ $jumlahGuruBelumNilai }} guru belum menginput nilai pada periode penilaian yang sedang dibuka.</p>
            </div>
            <button class="alert-cta" onclick="document.getElementById('detail-guru-nilai').style.display='block'">Lihat Detail</button>
        </div>
        <div id="detail-guru-nilai" class="alert-detail" style="display:none;">
            <ul>
            @foreach($detailGuruBelumNilai as $guru)
                <li>
                    <strong>{{ $guru['nama'] }}</strong>
                    <ul>
                        @foreach($guru['detail'] as $d)
                        <li>Kelas: {{ $d['kelas'] }}, Mapel: {{ $d['mapel'] }}</li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
            </ul>
            <button class="alert-close" onclick="document.getElementById('detail-guru-nilai').style.display='none'">Tutup</button>
        </div>
    </div>
    @endif
    <div class="stats">
        <div class="stat-box"><span>Total Siswa</span><strong>{{ $totalSiswa }}</strong></div>
        <div class="stat-box"><span>Total Guru</span><strong>{{ $totalGuru }}</strong></div>
        <div class="stat-box"><span>Mata Pelajaran</span><strong>{{ $totalMapel }}</strong></div>
        <div class="stat-box"><span>Kelas Aktif</span><strong>{{ $totalKelas }}</strong></div>
    </div>

    <section class="cards">
        <a class="card siswa" href="{{ route('siswa.index') }}"><h3>Data Siswa</h3></a>
        <a class="card guru" href="{{ route('guru.index') }}"><h3>Data Guru</h3></a>
        <a class="card kelas" href="{{ route('kelas.index') }}"><h3>Data Kelas</h3></a>
        <a class="card mapel" href="{{ route('mapel.index') }}"><h3>Data Mata Pelajaran</h3></a>
        <a class="card jadwal" href="{{ route('jadwal.index') }}"><h3>Jadwal Pelajaran</h3></a>
        <a class="card absensi" href="{{ route('reports.rekap_absensi') }}"><h3>Rekap Absensi</h3></a>
        <a class="card lengkap" href="{{ route('reports.jadwal_lengkap') }}"><h3>Jadwal Lengkap</h3></a>
        <a class="card" style="border-left:6px solid #009688" href="{{ route('settings.index') }}"><h3>Pengaturan Sistem</h3></a>

    </section>
</div>

<footer class="footer-centered">© 2025 SINIDA – Madrasah Aliyah Baiman</footer>
@endif

@if(auth()->user()->isGuru())
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .dashboard-admin * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
    .dashboard-admin {
        min-height: 100vh;
        background:
            radial-gradient(800px circle at 10% 10%, rgba(0,255,170,0.18), transparent 40%),
            radial-gradient(700px circle at 90% 20%, rgba(120,144,156,0.25), transparent 45%),
            radial-gradient(600px circle at 30% 90%, rgba(0,200,140,0.18), transparent 45%),
            linear-gradient(160deg, #0f1f1c, #182a27, #233634);
        color: #eef5f2;
        overflow-x: hidden;
    }
    .dashboard-admin::before {
        content: "";
        position: fixed; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 3px 3px; /* subtle noise */
        pointer-events: none;
    }
    .dashboard-admin header { padding: 25px 30px; }
    .dashboard-admin .topbar { display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; }
    .dashboard-admin .title h1 { font-size: 28px; font-weight: 700; letter-spacing: 0.6px; }
    .dashboard-admin .title p { opacity: 0.85; margin-top: 6px; font-size: 13.5px; }
    .dashboard-admin .user-area { display: flex; align-items: center; gap: 12px; }
    .dashboard-admin .role { padding: 8px 16px; border-radius: 999px; background: rgba(255,255,255,0.15); font-size: 13px; font-weight: 500; }
    .dashboard-admin .logout {
        padding: 8px 18px; border: none; border-radius: 999px; background: linear-gradient(135deg, #ff5252, #ff1744);
        color: #fff; font-size: 13px; font-weight: 500; cursor: pointer;
        box-shadow: 0 8px 20px rgba(0,0,0,0.35); transition: transform .25s ease, box-shadow .25s ease;
    }
    .dashboard-admin .logout:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,0.45); }
    .dashboard-admin .container { padding: 40px; max-width: 1200px; margin: 20px auto 0; background: rgba(255,255,255,0.06); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-radius: 28px; box-shadow: 0 30px 80px rgba(0,0,0,0.35); }
    .dashboard-admin .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 35px; }
    .dashboard-admin .stat-box { background: rgba(255,255,255,0.12); border-radius: 18px; padding: 22px; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
    .dashboard-admin .stat-box span { font-size: 13px; opacity: 0.85; }
    .dashboard-admin .stat-box strong { display: block; margin-top: 8px; font-size: 26px; font-weight: 600; }
    .dashboard-admin .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 28px; margin-bottom: 28px; }
    .dashboard-admin .card { position: relative; padding: 28px 26px 30px; border-radius: 24px; color: #fff; background: rgba(255,255,255,0.14); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow: 0 20px 50px rgba(0,0,0,0.35); overflow: hidden; cursor: pointer; transition: transform .35s ease, box-shadow .35s ease; text-decoration: none; display: block; }
    .dashboard-admin .card::before { content: ""; position: absolute; inset: 0; background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent); opacity: 0.35; }
    .dashboard-admin .card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 30px 80px rgba(0,0,0,0.6); }
    .dashboard-admin .card h3 { font-size: 20px; font-weight: 600; margin-bottom: 10px; }
    .dashboard-admin .card p { font-size: 13.5px; opacity: 0.95; line-height: 1.6; }
    .dashboard-admin .absensi { border-left: 6px solid #ef5350; }
    .dashboard-admin .nilai { border-left: 6px solid #42a5f5; }
    .dashboard-admin .rekap { border-left: 6px solid #66bb6a; }
    .dashboard-admin .rekap-nilai { border-left: 6px solid #5c6bc0; }
    .dashboard-admin .jadwal { border-left: 6px solid #26c6da; }
    .dashboard-admin .container .section { background: #ffffff; border-radius: 18px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); margin-bottom: 20px; }
    .dashboard-admin table { color: #1a202c; }
    .badge { display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; }
    .badge-now { background:#fff3cd; color:#8a6d3b; border:1px solid #ffeeba; }
    .badge-next { background:#e7f5ff; color:#1c7ed6; border:1px solid #a5d8ff; }
    .badge-done { background:#e9ecef; color:#495057; border:1px solid #dee2e6; }
    .badge-wait { background:#f1f5f9; color:#334155; border:1px solid #e2e8f0; }
    .footer-centered { margin: 30px 0 20px; text-align: center; font-size: 12.5px; opacity: 0.6; }
    .section-header { padding: 14px 20px; font-weight:600; color:#0e1820; }
    .section-body { padding: 0 20px 20px 20px; background:#ffffff; border-bottom-left-radius:18px; border-bottom-right-radius:18px; }
    .list-unstyled { list-style: none; padding-left: 0; margin-bottom: 0; }
    .list-unstyled li { padding: 10px 0; border-bottom: 1px solid #f1f1f1; display:flex; align-items:center; justify-content:space-between; }
    .list-unstyled li:last-child { border-bottom: none; }
    .small { font-size: 12px; opacity: .85; }
    .btn-soft { display:inline-block; padding:8px 14px; border-radius:12px; background:#0ea5a5; color:#fff; text-decoration:none; font-weight:600; box-shadow:0 10px 24px rgba(0,0,0,.22); }
    .btn-soft:hover { filter:brightness(1.05); }
    .muted { color:#6b7280; }
    .grid-two { display:grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    @media (max-width: 900px){ .grid-two{ grid-template-columns: 1fr; } }
    @media (max-width: 600px){ .dashboard-admin .cards{ grid-template-columns: 1fr; } }
    .role-pill { background: rgba(255,255,255,0.15); padding:6px 12px; border-radius:999px; font-size:12px; }
    /* Jadwal Mengajar card (clickable) */
    .schedule-card-link { text-decoration:none; color:inherit; display:block; }
    .schedule-card { position:relative; cursor:pointer; overflow:hidden; background:#ffffff; transition: transform .25s ease, box-shadow .25s ease, background .25s ease; }
    .schedule-card::after { content:"➜"; position:absolute; top:16px; right:22px; font-size:18px; opacity:0.55; color:#0f172a; transition: transform .25s ease, opacity .25s ease; }
    .schedule-card:hover { transform: translateY(-4px); box-shadow:0 24px 60px rgba(0,0,0,0.55); background:#ffffff; }
    .schedule-card:hover::after { transform: translateX(4px); opacity:0.9; }
</style>

<div class="dashboard-admin">
    <header>
        <div class="topbar">
            <div class="title">
                <h1>{{ $greetingTitle ?? 'Dashboard Guru' }}</h1>
                <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="user-area">
                <span class="role">GURU</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="logout">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="stats">
            <div class="stat-box"><span>Hadir (Hari Ini)</span><strong>{{ $hadir }}</strong></div>
            <div class="stat-box"><span>Izin (Hari Ini)</span><strong>{{ $izin }}</strong></div>
            <div class="stat-box"><span>Sakit (Hari Ini)</span><strong>{{ $sakit }}</strong></div>
            <div class="stat-box"><span>Alpa (Hari Ini)</span><strong>{{ $alpa }}</strong></div>
        </div>

        <section class="cards">
            <a class="card absensi" href="{{ route('absensi.create') }}"><h3>Catat Absensi</h3></a>
            <a class="card nilai" href="{{ route('penilaian.create') }}"><h3>Input Nilai</h3></a>
            <a class="card rekap" href="{{ route('reports.rekap_absensi') }}"><h3>Rekap Absensi</h3></a>
            <a class="card rekap-nilai" href="{{ route('reports.rekap_nilai') }}"><h3>Rekap Nilai</h3></a>
        </section>

        <div class="grid-two">
            <a href="{{ route('reports.jadwal_lengkap') }}" class="schedule-card-link">
            <div class="section schedule-card">
                <div class="section-header">Jadwal Mengajar Hari Ini</div>
                <div class="section-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Status</th><th>Mulai</th><th>Selesai</th><th>Kelas</th><th>Mapel</th></tr></thead>
                            <tbody>
                            @forelse($jadwalHariIni as $j)
                                <tr>
                                    <td>
                                        @php($lbl = $j->STATUS_LABEL ?? 'Akan Datang')
                                        @if($lbl === 'Berlangsung')
                                            <span class="badge badge-now">{{ $lbl }}</span>
                                        @elseif($lbl === 'Akan Datang')
                                            <span class="badge badge-next">{{ $lbl }}</span>
                                        @elseif($lbl === 'Selesai')
                                            <span class="badge badge-done">{{ $lbl }}</span>
                                        @else
                                            <span class="badge badge-wait">{{ $lbl }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $j->JAM_MULAI }}</td>
                                    <td>{{ $j->JAM_SELESAI }}</td>
                                    <td>{{ $j->NAMA_KELAS }}</td>
                                    <td>{{ $j->NAMA_MAPEL }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Tidak ada jadwal hari ini</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            </a>

            <div class="section">
                <div class="section-header">Status Penilaian</div>
                <div class="section-body">
                    @if($penilaianTertunda->isEmpty())
                        <div class="muted">Semua kelas-mapel sudah memiliki entri nilai awal.</div>
                    @else
                        <ul class="list-unstyled">
                            @foreach($penilaianTertunda as $t)
                                <li>
                                    <div>
                                        <div><strong>{{ $t->NAMA_MAPEL }}</strong> — {{ $t->NAMA_KELAS }}</div>
                                        <div class="small muted">Belum ada entri nilai</div>
                                    </div>
                                    <a class="btn-soft" href="{{ route('penilaian.create') }}">Input</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <footer class="footer-centered">© 2025 SINIDA – Madrasah Aliyah Baiman</footer>
    </div>
</div>
@endif

@if(auth()->user()->isSiswa())
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    .dashboard-admin * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
    .dashboard-admin {
        min-height: 100vh;
        background:
            radial-gradient(800px circle at 10% 10%, rgba(0,255,170,0.18), transparent 40%),
            radial-gradient(700px circle at 90% 20%, rgba(120,144,156,0.25), transparent 45%),
            radial-gradient(600px circle at 30% 90%, rgba(0,200,140,0.18), transparent 45%),
            linear-gradient(160deg, #0f1f1c, #182a27, #233634);
        color: #eef5f2;
        overflow-x: hidden;
    }
    .dashboard-admin::before {
        content: "";
        position: fixed; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 3px 3px;
        pointer-events: none;
    }
    .dashboard-admin header { padding: 25px 30px; }
    .dashboard-admin .topbar { display: flex; align-items: center; justify-content: space-between; max-width: 1200px; margin: 0 auto; }
    .dashboard-admin .title h1 { font-size: 28px; font-weight: 700; letter-spacing: 0.6px; }
    .dashboard-admin .user-area { display: flex; align-items: center; gap: 12px; }
    .dashboard-admin .role { padding: 8px 16px; border-radius: 999px; background: rgba(255,255,255,0.15); font-size: 13px; font-weight: 500; }
    .dashboard-admin .logout {
        padding: 8px 18px; border: none; border-radius: 999px; background: linear-gradient(135deg, #ff5252, #ff1744);
        color: #fff; font-size: 13px; font-weight: 500; cursor: pointer;
        box-shadow: 0 8px 20px rgba(0,0,0,0.35); transition: transform .25s ease, box-shadow .25s ease;
    }
    .dashboard-admin .logout:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,0.45); }
    .dashboard-admin .container { padding: 40px; max-width: 1200px; margin: 20px auto 0; background: rgba(255,255,255,0.06); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-radius: 28px; box-shadow: 0 30px 80px rgba(0,0,0,0.35); }
    .dashboard-admin .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 28px; margin-bottom: 28px; }
    .dashboard-admin .card { position: relative; padding: 28px 26px 30px; border-radius: 24px; color: #fff; background: rgba(255,255,255,0.14); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow: 0 20px 50px rgba(0,0,0,0.35); overflow: hidden; cursor: pointer; transition: transform .35s ease, box-shadow .35s ease; text-decoration: none; display: block; }
    .dashboard-admin .card::before { content: ""; position: absolute; inset: 0; background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent); opacity: 0.35; }
    .dashboard-admin .card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 30px 80px rgba(0,0,0,0.6); }
    .dashboard-admin .card h3 { font-size: 20px; font-weight: 600; margin-bottom: 0; }
    .dashboard-admin .jadwal { border-left: 6px solid #26c6da; }
    .dashboard-admin .transkrip { border-left: 6px solid #5c6bc0; }
    .dashboard-admin .container .section { background: #ffffff; border-radius: 18px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); margin-bottom: 20px; }
    .section-header { padding: 14px 20px; font-weight:600; color:#0e1820; }
    .section-body { padding: 0 20px 20px 20px; background:#ffffff; border-bottom-left-radius:18px; border-bottom-right-radius:18px; }
    .grid-two { display:grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    @media (max-width: 900px){ .grid-two{ grid-template-columns: 1fr; } }
    @media (max-width: 600px){ .dashboard-admin .cards{ grid-template-columns: 1fr; } }
    .attendance-pill { display:inline-flex; align-items:center; gap:10px; padding:12px 14px; border-radius: 999px; font-size:13px; font-weight:500; }
    .att-green { background: rgba(16,185,129,0.14); color:#14532d; border:1px solid rgba(16,185,129,0.75); }
    .att-red { background: rgba(220,38,38,0.14); color:#7f1d1d; border:1px solid rgba(248,113,113,0.8); }
    .att-orange { background: rgba(234,88,12,0.14); color:#7c2d12; border:1px solid rgba(249,115,22,0.8); }
    .att-neutral { background: rgba(148,163,184,0.18); color:#111827; border:1px solid rgba(148,163,184,0.7); }
    .att-dot { width:10px; height:10px; border-radius:999px; background:#22c55e; }
    .att-green .att-dot{ background:#22c55e; }
    .att-red .att-dot{ background:#ef4444; }
    .att-orange .att-dot{ background:#f97316; }
    .att-neutral .att-dot{ background:#9ca3af; }
    .footer-centered { margin: 30px 0 20px; text-align: center; font-size: 12.5px; opacity: 0.6; }
</style>

<div class="dashboard-admin">
    <header>
        <div class="topbar">
            <div class="title">
                <h1>Ahlan, {{ auth()->user()->NAMA_USR ?? 'Siswa' }}</h1>
                <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="user-area">
                <span class="role">SISWA</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="logout">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container">
        <section class="cards">
            <a class="card jadwal" href="{{ route('reports.jadwal_lengkap') }}"><h3>Jadwal</h3></a>
            <a class="card transkrip" href="{{ route('reports.transkrip_nilai') }}"><h3>Transkrip Nilai</h3></a>
        </section>

        <div class="grid-two">
            <div class="section">
                <div class="section-header">Status Kehadiran Hari Ini</div>
                <div class="section-body">
                    @if($studentAttendance)
                        <div class="attendance-pill att-{{ $studentAttendance['color'] ?? 'neutral' }}">
                            <span class="att-dot"></span>
                            <span>{{ $studentAttendance['message'] ?? '' }}</span>
                        </div>
                    @else
                        <div class="muted">Status kehadiran hari ini belum tersedia.</div>
                    @endif
                </div>
            </div>

            <div class="section">
                <div class="section-header">Jadwal Pelajaran Hari Ini</div>
                <div class="section-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Jam</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Pengajar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(($jadwalSiswaHariIni ?? []) as $row)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($row->JAM_MULAI)->format('H.i') }} - {{ \Carbon\Carbon::parse($row->JAM_SELESAI)->format('H.i') }}</td>
                                        <td>{{ $row->NAMA_MAPEL }}</td>
                                        <td>{{ $row->NAMA_GURU }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Tidak ada jadwal pelajaran hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer-centered">© 2025 SINIDA – Madrasah Aliyah Baiman</footer>
    </div>
</div>
@endif

{{-- Nilai Terbaru section removed per request --}}
@endsection
