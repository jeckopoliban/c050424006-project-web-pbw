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
    <div class="back-line"><a class="link-back" href="{{ route('jadwal.index') }}">Kembali ke Jadwal</a></div>
    <h1>Edit Jadwal</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('jadwal.update',$jadwal->ID_JADWAL) }}">@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-3"><label class="form-label">ID Jadwal</label><input class="form-control" value="{{ $jadwal->ID_JADWAL }}" disabled></div>
    <div class="col-md-3"><label class="form-label">Hari</label><input class="form-control" name="HARI" value="{{ $jadwal->HARI }}" required></div>
    <div class="col-md-3"><label class="form-label">Mulai</label><input type="time" class="form-control" name="JAM_MULAI" value="{{ $jadwal->JAM_MULAI }}" step="60" required></div>
    <div class="col-md-3"><label class="form-label">Selesai</label><input type="time" class="form-control" name="JAM_SELESAI" value="{{ $jadwal->JAM_SELESAI }}" step="60" required></div>
    <div class="col-md-4"><label class="form-label">Tahun Ajaran</label><input class="form-control" name="TAHUN_AJARAN" value="{{ $jadwal->TAHUN_AJARAN }}" required></div>
    <div class="col-md-4"><label class="form-label">Kelas</label>
        <select class="form-select" name="ID_KELAS" required>
            @foreach($kelas as $k)
            <option value="{{ $k->ID_KELAS }}" @selected($jadwal->ID_KELAS==$k->ID_KELAS)>{{ $k->NAMA_KELAS }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><label class="form-label">Mata Pelajaran</label>
        <select class="form-select" name="KODE_MAPEL" required>
            @foreach($mapel as $m)
            <option value="{{ $m->KODE_MAPEL }}" @selected($jadwal->KODE_MAPEL==$m->KODE_MAPEL)>{{ $m->NAMA_MAPEL }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6"><label class="form-label">Guru</label>
        <select class="form-select" name="NUPTK" required>
            @foreach($guru as $g)
            <option value="{{ $g->NUPTK }}" @selected($jadwal->NUPTK==$g->NUPTK)>{{ $g->NAMA_GURU }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Batal</a></div>
</form>
</div></div>
@if(isset($sesi) && $sesi->count())
<div class="card mt-4"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Sesi Jadwal (Hasil Generator)</h5>
        <form method="POST" action="{{ route('jadwal.sesi.destroy_all', $jadwal->ID_JADWAL) }}" onsubmit="return confirm('Hapus semua sesi untuk jadwal ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Semua Sesi</button>
        </form>
    </div>
    <p class="text-muted" style="font-size:13px;">Gunakan daftar ini untuk menghapus sesi tertentu atau mengosongkan semua sesi yang sudah digenerate.</p>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>No Sesi</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th style="width:80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sesi as $row)
                    <tr>
                        <td>{{ $row->NO_SESI }}</td>
                        <td>{{ $row->TANGGAL ? \Carbon\Carbon::parse($row->TANGGAL)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                        <td>{{ $row->JAM_MULAI }} - {{ $row->JAM_SELESAI }}</td>
                        <td>
                            <form method="POST" action="{{ route('jadwal.sesi.destroy', [$jadwal->ID_JADWAL, $row->ID_SESI]) }}" onsubmit="return confirm('Hapus sesi nomor {{ $row->NO_SESI }}?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div></div>
@endif
</div>
@endsection
