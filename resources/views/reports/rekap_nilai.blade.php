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
    .btn-export-pdf {
        padding: 8px 18px; border: none; border-radius: 999px;
        background: linear-gradient(135deg, #ff5252, #ff1744);
        color: #fff; font-size: 13px; font-weight: 500;
        box-shadow: 0 8px 20px rgba(0,0,0,0.35);
        transition: transform .25s ease, box-shadow .25s ease;
        text-decoration: none;
    }
    .btn-export-pdf:hover { transform: translateY(-1px); box-shadow: 0 12px 26px rgba(0,0,0,0.45); color:#fff; }
</style>

<div class="page-header">
    <div class="back-line"><a class="link-back" href="{{ route('dashboard') }}">Kembali ke Dashboard</a></div>
    <h1>Laporan Rekap Nilai</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
    <form method="GET" class="mb-3" style="display:flex;gap:16px;align-items:flex-end;">
        <div style="min-width:200px;">
            <label for="kelas">Kelas</label>
            <select name="kelas" id="kelas" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->ID_KELAS }}" @if(isset($kelasFilter) && $kelasFilter==$kelas->ID_KELAS) selected @endif>{{ $kelas->NAMA_KELAS }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:180px;">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="">Semua</option>
                @foreach($statusList as $status)
                    <option value="{{ $status }}" @if(isset($statusFilter) && $statusFilter==$status) selected @endif>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <button type="submit" class="btn btn-success">Filter</button>
        </div>
        @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isGuru()))
            <div style="margin-left:auto;display:flex;align-items:center;">
                <a href="{{ route('reports.rekap_nilai.pdf_preview', request()->query()) }}"
                   class="btn-export-pdf" target="_blank">Ekspor PDF</a>
            </div>
        @endif
    </form>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>NIS</th><th>Nama</th><th>Kelas</th><th>Mapel</th><th>Pengajar</th><th>Semester</th><th>TA</th><th>Tugas</th><th>PTS</th><th>PAS</th><th>Akhir</th><th>Predikat</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $r)
                            <tr>
                                <td>{{ $r->NIS }}</td>
                                <td>{{ $r->NAMA_SISWA }}</td>
                                <td>{{ $r->NAMA_KELAS }}</td>
                                <td>{{ $r->NAMA_MAPEL }}</td>
                                <td>{{ $r->Pengajar }}</td>
                                <td>{{ $r->SEMESTER }}</td>
                                <td>{{ $r->TAHUN_AJARAN }}</td>
                                <td>{{ $r->NILAI_TUGAS }}</td>
                                <td>{{ $r->NILAI_PTS }}</td>
                                <td>{{ $r->NILAI_PAS }}</td>
                                <td>{{ $r->NILAI_AKHIR }}</td>
                                <td>{{ $r->PREDIKAT }}</td>
                                <td>{{ $r->STATUS_TUNTAS }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">{{ $rows->appends(request()->query())->links('pagination::simple-bootstrap-5') }}</div>
    </div>
    
</div>
@endsection
