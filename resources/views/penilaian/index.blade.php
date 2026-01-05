@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Rekap Nilai</h5>
    <a href="{{ route('penilaian.create') }}" class="btn btn-sm btn-primary">Input Nilai</a>
}</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>NIS</th><th>Nama</th><th>Kelas</th><th>Mapel</th><th>Pengajar</th><th>Semester</th><th>TA</th><th>Tugas</th><th>PTS</th><th>PAS</th><th>Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekap as $r)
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
}</div>
@endsection
