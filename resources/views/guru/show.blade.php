@extends('layouts.app')
@php($hideNavbar = true)
@php($fullWidth = true)
@php($bodyClass = 'siswa-page')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
    html, body.siswa-page { overscroll-behavior-x: none; }
    body.siswa-page { min-height: 100vh; touch-action: pan-y; background:
            radial-gradient(700px circle at 20% 20%, rgba(0,255,170,0.18), transparent 40%),
            radial-gradient(600px circle at 80% 30%, rgba(120,144,156,0.25), transparent 45%),
            linear-gradient(160deg, #0f1f1c, #182a27, #233634);
            color: #2c3e50; }
    .page-header { max-width: 1200px; margin: 32px auto 24px; padding: 32px 36px; border-radius: 22px;
        background: linear-gradient(135deg, #1f7a4d, #2f8f6a, #3a7d8c); color: #ffffff; box-shadow: 0 24px 60px rgba(0,0,0,0.25); }
    .page-header h1 { font-size: 26px; margin-top: 10px; }
    .page-header p { opacity: .9; margin-top: 6px; font-size: 14px; }
    .back-line { display:flex; align-items:center; justify-content:flex-start; gap:12px; margin-bottom:8px; }
    .link-back { color:#ffffff; text-decoration:none; font-size:13px; font-weight:500; }
    .link-back::before { content:'\2190'; margin-right:8px; }
    .link-back:hover, .link-back:focus, .link-back:active { text-decoration: underline; }
    .container-master { max-width: 1200px; margin: 22px auto 56px; background: #ffffff; border-radius: 22px; padding: 30px 32px 34px; box-shadow: 0 24px 60px rgba(0,0,0,0.18); }
    .card { box-shadow: 0 12px 28px rgba(0,0,0,0.12); border-radius: 16px; }
</style>

<div class="page-header">
    <div class="back-line"><a class="link-back" href="{{ route('guru.index') }}">Kembali ke Data Guru</a></div>
    <h1>Detail Guru</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
<div class="card mb-3"><div class="card-body">
    <div class="row g-3">
        <div class="col-md-3"><strong>NUPTK</strong><div>{{ $guru->NUPTK }}</div></div>
        <div class="col-md-4"><strong>Nama</strong><div>{{ $guru->NAMA_GURU }}</div></div>
        <div class="col-md-2"><strong>JK</strong><div>{{ $guru->JK }}</div></div>
        <div class="col-md-3"><strong>Email</strong><div>{{ $guru->EMAIL }}</div></div>
        <div class="col-md-3"><strong>HP</strong><div>{{ $guru->NO_HP }}</div></div>
        <div class="col-md-3"><strong>Tempat Lahir</strong><div>{{ $guru->TEMPAT_LAHIR }}</div></div>
        <div class="col-md-3"><strong>Tgl Lahir</strong><div>{{ $guru->TGL_LAHIR }}</div></div>
    </div>
</div></div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card"><div class="card-header">Mata Pelajaran Diampu</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th>Kode</th><th>Nama Mapel</th></tr></thead>
                <tbody>
                @forelse($guru->mapel as $m)
                    <tr><td>{{ $m->KODE_MAPEL }}</td><td>{{ $m->NAMA_MAPEL }}</td></tr>
                @empty
                    <tr><td colspan="2" class="text-muted text-center">Tidak ada mapel</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header">Jadwal Mengajar</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th>Hari</th><th>Mulai</th><th>Selesai</th><th>Kelas</th><th>Mapel</th></tr></thead>
                <tbody>
                @forelse($guru->jadwal as $j)
                    <tr>
                        <td>{{ $j->HARI }}</td>
                        <td>{{ $j->JAM_MULAI }}</td>
                        <td>{{ $j->JAM_SELESAI }}</td>
                        <td>{{ optional($j->kelas)->NAMA_KELAS ?? $j->ID_KELAS }}</td>
                        <td>{{ optional($j->mapel)->NAMA_MAPEL ?? $j->KODE_MAPEL }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted text-center">Tidak ada jadwal</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</div>
</div>
@endsection
