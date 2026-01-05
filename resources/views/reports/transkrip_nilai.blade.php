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
    <div class="back-line"><a class="link-back" href="{{ route('dashboard') }}">Kembali ke Dashboard</a></div>
    <h1>Transkrip Nilai</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Semester</th><th>Tahun Ajaran</th><th>NIS</th><th>Nama</th><th>Kode</th><th>Mapel</th><th>Pengajar</th><th>Tugas</th><th>PTS</th><th>PAS</th><th>Akhir</th><th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $r)
                            <tr>
                                <td>{{ $r->SEMESTER }}</td>
                                <td>{{ $r->TAHUN_AJARAN }}</td>
                                <td>{{ $r->NIS }}</td>
                                <td>{{ $r->NAMA_SISWA }}</td>
                                <td>{{ $r->KODE_MAPEL }}</td>
                                <td>{{ $r->NAMA_MAPEL }}</td>
                                <td>{{ $r->Pengajar }}</td>
                                <td>{{ $r->NILAI_TUGAS }}</td>
                                <td>{{ $r->NILAI_PTS }}</td>
                                <td>{{ $r->NILAI_PAS }}</td>
                                <td>{{ $r->NILAI_AKHIR }}</td>
                                <td>{{ $r->PREDIKAT }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">{{ $rows->links('pagination::simple-bootstrap-5') }}</div>
    </div>
    
</div>
@endsection
