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
</style>

<div class="page-header">
    <div class="back-line"><a class="link-back" href="{{ route('siswa.index') }}">Kembali ke Data Siswa</a></div>
    <h1>Edit Siswa</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('siswa.update',$siswa->NIS) }}">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-3"><label class="form-label">NIS</label><input class="form-control" value="{{ $siswa->NIS }}" disabled></div>
    <div class="col-md-3"><label class="form-label">Kelas</label>
        <select class="form-select" name="ID_KELAS" required>
            @foreach($kelas as $k)
            <option value="{{ $k->ID_KELAS }}" @selected($k->ID_KELAS==$siswa->ID_KELAS)>{{ $k->NAMA_KELAS }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="NAMA_SISWA" value="{{ $siswa->NAMA_SISWA }}" required></div>
    <div class="col-md-2"><label class="form-label">JK</label>
        <select class="form-select" name="JK" required>
            <option value="L" @selected($siswa->JK=='L')>L</option><option value="P" @selected($siswa->JK=='P')>P</option>
        </select>
    </div>
    <div class="col-md-4"><label class="form-label">Tempat Lahir</label><input class="form-control" name="TEMPAT_LAHIR" value="{{ $siswa->TEMPAT_LAHIR }}"></div>
    <div class="col-md-3"><label class="form-label">Tgl Lahir</label><input type="date" class="form-control" name="TGL_LAHIR" value="{{ $siswa->TGL_LAHIR }}"></div>
    <div class="col-md-3"><label class="form-label">HP</label><input class="form-control" name="NO_HP" value="{{ $siswa->NO_HP }}"></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="EMAIL" value="{{ $siswa->EMAIL }}"></div>
    <div class="col-md-6"><label class="form-label">Alamat</label><input class="form-control" name="ALAMAT" value="{{ $siswa->ALAMAT }}"></div>
</div>
<div class="mt-3">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
</form>
</div></div>
</div>
@endsection
