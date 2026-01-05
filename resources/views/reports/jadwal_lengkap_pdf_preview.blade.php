@extends('layouts.app', ['hideNavbar' => true, 'fullWidth' => true])
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3" style="gap:12px;flex-wrap:wrap;">
        <h2 class="mb-0">Cetak Jadwal Lengkap</h2>
        <div class="d-flex" style="gap:8px;flex-wrap:wrap;">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('jadwalPreviewFrame')?.contentWindow?.print();">
                Cetak
            </button>
            <form method="POST" action="{{ route('reports.jadwal_lengkap.pdf', request()->query()) }}" target="_blank">
                @csrf
                <button type="submit" class="btn btn-danger">Unduh</button>
            </form>
        </div>
    </div>
    <iframe id="jadwalPreviewFrame" srcdoc="{!! str_replace('"', '&quot;', view('reports.jadwal_lengkap_pdf', [
            'rows' => $rows,
            'filters' => $filters,
            'generatedAt' => $generatedAt,
            'semesterAktif' => $semesterAktif ?? null,
            'tahunAjaranAktif' => $tahunAjaranAktif ?? null,
            'isGuruView' => $isGuruView ?? false,
            'guruName' => $guruName ?? null,
        ])->render()) !!}"
            style="width:100%;height:700px;border:1px solid #ccc;background:#fff;"></iframe>
</div>
@endsection
