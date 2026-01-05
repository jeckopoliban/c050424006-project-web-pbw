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
    /* Removed page header bar for guru dashboard */
    .container-master { max-width: 1200px; margin: 22px auto 56px; background: #ffffff; border-radius: 22px; padding: 30px 32px 34px; box-shadow: 0 24px 60px rgba(0,0,0,0.18); }
    .filter-bar { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 20px; }
    .filter-bar h2 { margin: 0; font-size: 20px; font-weight: 600; color: #1f2937; }
    .filter-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: flex-start; }
    .filter-left { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .filter-right { margin-left: auto; }
    .filter-actions input, .filter-actions select { padding: 9px 14px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; }
    .btn { padding: 8px 14px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 500; }
    .btn-primary { background: linear-gradient(135deg, #1f7a4d, #2e9b64); color: #fff; box-shadow: 0 6px 18px rgba(31,122,77,0.35); }
    .btn-outline { background: #ffffff; border: 1px solid #cfe6da; color: #1f7a4d; }
    .btn-reset { background: #eef2f6; color: #374151; }
    table { width: 100%; border-collapse: collapse; font-size: 13.5px; border-radius: 12px; overflow: hidden; }
    thead { background: #f8fafc; text-transform: uppercase; font-size: 12px; letter-spacing: .04em; }
    th, td { padding: 14px 12px; border-bottom: 1px solid #e5e9f0; text-align: left; }
    th { font-weight: 600; color: #34495e; }
    tbody tr:hover { background: #f8fafc; }
    .aksi a, .aksi form button { margin-right: 6px; padding: 6px 12px; font-size: 12px; border-radius: 999px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); text-decoration: none; display: inline-block; }
    .btn-detail { background: #00bcd4; color: #fff; }
    .btn-edit { background: #f1c40f; color: #fff; }
    .btn-hapus { background: #e74c3c; color: #fff; }
    .pagination-wrap nav[role="navigation"] { margin-top: 12px; }
    .pagination-wrap nav[role="navigation"] svg { width: 18px; height: 18px; display: inline-block; vertical-align: middle; }
    .pagination-wrap nav[role="navigation"] a,
    .pagination-wrap nav[role="navigation"] span { padding: 6px 10px; border-radius: 10px; border: 1px solid #e5e9f0; background: #f8fafc; color: #374151; font-size: 12px; text-decoration: none; margin-right: 6px; }
    .pagination-wrap nav[role="navigation"] a:hover { background: #eef2f6; }
</style>

<div style="max-width:1200px;margin:32px auto 24px;">
    <div style="background:linear-gradient(90deg,#319966,#3b868e);border-radius:28px;padding:32px 38px 24px 38px;box-shadow:0 18px 48px rgba(0,0,0,0.18);color:#fff;">
        <div style="font-size:16px;font-weight:600;margin-bottom:18px;">
            <a href="{{ route('dashboard') }}" style="color:#fff;text-decoration:none;">&larr; Kembali ke Dashboard</a>
        </div>
        <div style="font-size:32px;font-weight:700;line-height:1.1;margin-bottom:10px;">Data Guru</div>
        <div style="font-size:17px;opacity:0.95;">Manajemen data guru MA Baiman</div>
    </div>
</div>

<div class="container-master">
    <div class="filter-bar">
        <h2>Daftar Guru</h2>
        <form class="filter-actions" method="GET" action="{{ route('guru.index') }}">
            <div class="filter-left">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama" />
                <button class="btn btn-outline" type="submit">Filter</button>
                <a class="btn btn-reset" href="{{ route('guru.index') }}">Reset</a>
            </div>
            <div class="filter-right">
                <a class="btn btn-primary" href="{{ route('guru.create') }}">+ Tambah Guru</a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>NUPTK</th>
                <th>Nama</th>
                <th>JK</th>
                <th>Email</th>
                <th>HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guru as $g)
                <tr>
                    <td>{{ $g->NUPTK }}</td>
                    <td>{{ $g->NAMA_GURU }}</td>
                    <td>{{ $g->JK }}</td>
                    <td>{{ $g->EMAIL }}</td>
                    <td>{{ $g->NO_HP }}</td>
                    <td class="aksi">
                        <a class="btn-detail" href="{{ route('guru.show',$g->NUPTK) }}">Detail</a>
                        <a class="btn-edit" href="{{ route('guru.edit',$g->NUPTK) }}">Edit</a>
                        <form method="POST" action="{{ route('guru.destroy',$g->NUPTK) }}" class="d-inline" onsubmit="return confirm('Hapus guru ini?')">
                            @csrf @method('DELETE')
                            <button class="btn-hapus" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrap">{{ $guru->links('pagination::simple-bootstrap-5') }}</div>
</div>
@endsection
