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
    .filter-bar { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 20px; }
    .filter-bar h2 { margin: 0; font-size: 20px; font-weight: 600; color: #1f2937; }
    .filter-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: flex-start; }
    .filter-left { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .filter-right { margin-left: auto; }
    .filter-actions input { padding: 9px 14px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; }
    .btn { padding: 8px 14px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 500; }
    .btn-primary { background: linear-gradient(135deg, #1f7a4d, #2e9b64); color: #fff; box-shadow: 0 6px 18px rgba(31,122,77,0.35); }
    table { width: 100%; border-collapse: collapse; font-size: 13.5px; border-radius: 12px; overflow: hidden; }
    thead { background: #f8fafc; text-transform: uppercase; font-size: 12px; letter-spacing: .04em; }
    th, td { padding: 14px 12px; border-bottom: 1px solid #e5e9f0; text-align: left; }
    th { font-weight: 600; color: #34495e; }
    tbody tr:hover { background: #f8fafc; }
    .aksi a, .aksi form button { margin-right: 6px; padding: 6px 12px; font-size: 12px; border-radius: 999px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); text-decoration: none; display: inline-block; }
    .btn-edit { background: #f1c40f; color: #fff; }
    .btn-hapus { background: #e74c3c; color: #fff; }
    .pagination-wrap nav[role="navigation"] { margin-top: 12px; }
    .pagination-wrap nav[role="navigation"] svg { width: 18px; height: 18px; display: inline-block; vertical-align: middle; }
    .pagination-wrap nav[role="navigation"] a,
    .pagination-wrap nav[role="navigation"] span { padding: 6px 10px; border-radius: 10px; border: 1px solid #e5e9f0; background: #f8fafc; color: #374151; font-size: 12px; text-decoration: none; margin-right: 6px; }
    .pagination-wrap nav[role="navigation"] a:hover { background: #eef2f6; }
    .alert-box { padding: 10px 14px; border-radius: 10px; margin-bottom: 18px; font-size: 13px; }
    .alert-success { background: #ecfdf3; border: 1px solid #4ade80; color: #166534; }
    .alert-error { background: #fef2f2; border: 1px solid #fca5a5; color: #b91c1c; }
    .generator-box { margin-top: 20px; padding: 16px 18px; border-radius: 16px; background: #f9fafb; border: 1px solid #e5e7eb; }
    .generator-box h3 { font-size: 16px; margin-bottom: 4px; color: #111827; }
    .generator-box p { font-size: 12px; margin-bottom: 12px; color: #6b7280; }
    .generator-forms { display: flex; flex-wrap: wrap; gap: 16px; }
    .generator-form { flex: 1 1 260px; background: #ffffff; border-radius: 12px; padding: 12px 14px; border: 1px solid #e5e7eb; max-width: 360px; }
    .generator-form label { display:block; font-size:12px; margin-bottom:4px; color:#374151; }
    .generator-form select,
    .generator-form input { width:100%; padding:7px 10px; border-radius:8px; border:1px solid #d1d5db; font-size:12px; margin-bottom:8px; }
    .generator-form button { width:100%; margin-top:4px; }
</style>

<div class="page-header">
    <div class="back-line"><a class="link-back" href="{{ route('dashboard') }}">Kembali ke Dashboard</a></div>
    <h1>Jadwal Kelas</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
    @if(session('success'))
        <div class="alert-box alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-box alert-error">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="filter-bar">
        <h2>Daftar Jadwal</h2>
        <form class="filter-actions" method="GET" action="{{ route('jadwal.index') }}">
            <div class="filter-left">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari ID/Hari" />
                <button class="btn btn-outline" type="submit">Filter</button>
                <a class="btn btn-reset" href="{{ route('jadwal.index') }}">Reset</a>
            </div>
            <div class="filter-right">
                <a class="btn btn-primary" href="{{ route('jadwal.create') }}">+ Tambah Jadwal</a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Hari</th><th>Mulai</th><th>Selesai</th><th>Kelas</th><th>Mapel</th><th>Guru</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwal as $j)
                <tr>
                    <td>{{ $j->ID_JADWAL }}</td>
                    <td>{{ $j->HARI }}</td>
                    <td>{{ $j->JAM_MULAI }}</td>
                    <td>{{ $j->JAM_SELESAI }}</td>
                    <td>{{ $j->kelas->NAMA_KELAS ?? '-' }}</td>
                    <td>{{ $j->mapel->NAMA_MAPEL ?? $j->KODE_MAPEL }}</td>
                    <td>{{ $j->guru->NAMA_GURU ?? '-' }}</td>
                    <td class="aksi">
                        <a class="btn-edit" href="{{ route('jadwal.edit',$j->ID_JADWAL) }}">Edit</a>
                        <form method="POST" action="{{ route('jadwal.destroy',$j->ID_JADWAL) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn-hapus" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrap">{{ $jadwal->links('pagination::simple-bootstrap-5') }}</div>

    @if($jadwal->count())
    <div class="generator-box">
        <h3>Generator Sesi Otomatis</h3>
        <p>Pilih jadwal kemudian tentukan tanggal mulai dan jumlah sesi. Sistem akan membuat atau memperbarui sesi secara otomatis (tiap pertemuan mingguan) sesuai hari dan jam pada jadwal.</p>
        <div class="generator-forms">
            <form method="POST" action="{{ route('jadwal.generate_sesi_count') }}" class="generator-form">
                @csrf
                <label for="gen-jadwal-count">Jadwal</label>
                <select id="gen-jadwal-count" name="ID_JADWAL" required>
                    @foreach($jadwal as $j)
                        <option value="{{ $j->ID_JADWAL }}">{{ $j->ID_JADWAL }} • {{ $j->kelas->NAMA_KELAS ?? '-' }} • {{ $j->mapel->NAMA_MAPEL ?? $j->KODE_MAPEL }}</option>
                    @endforeach
                </select>
                <label for="gen-mulai-count">Tanggal Mulai</label>
                <input id="gen-mulai-count" type="date" name="mulai" value="{{ old('mulai') }}" required>
                <label for="gen-jumlah">Jumlah Sesi</label>
                <input id="gen-jumlah" type="number" name="jumlah" min="1" max="100" value="{{ old('jumlah', 10) }}" required>
                <button type="submit" class="btn btn-primary">Generate Sesi</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
