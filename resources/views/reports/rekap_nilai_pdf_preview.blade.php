@extends('layouts.app', ['hideNavbar' => true, 'fullWidth' => true])
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3" style="gap:12px;flex-wrap:wrap;">
        <h2 class="mb-0">Cetak Rekap Nilai</h2>
        <div class="d-flex" style="gap:8px;flex-wrap:wrap;">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('rekapNilaiFrame')?.contentWindow?.print();">
                Cetak
            </button>
            <form method="POST" action="{{ route('reports.rekap_nilai.pdf', request()->query()) }}" target="_blank">
                @csrf
                <button type="submit" class="btn btn-danger">Unduh</button>
            </form>
        </div>
    </div>
    <iframe id="rekapNilaiFrame" srcdoc="{!! str_replace('"', '&quot;', view('reports.rekap_nilai_pdf', compact('rows', 'generatedAt', 'pengajar', 'semesterAktif', 'tahunAjaranAktif'))->render()) !!}"
        style="width:100%;height:700px;border:1px solid #ccc;background:#fff;"></iframe>
</div>
@endsection
