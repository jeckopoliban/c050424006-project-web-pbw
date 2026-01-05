@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Rekap Absensi</h5>
    <a href="{{ route('absensi.create') }}" class="btn btn-sm btn-primary">Catat Absensi</a>
}</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>NIS</th><th>Nama</th><th>Kelas</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th><th>Pertemuan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekap as $r)
                        <tr>
                            <td>{{ $r->NIS }}</td>
                            <td>{{ $r->NAMA_SISWA }}</td>
                            <td>{{ $r->NAMA_KELAS }}</td>
                            <td>{{ $r->Total_Hadir }}</td>
                            <td>{{ $r->Total_Sakit }}</td>
                            <td>{{ $r->Total_Izin }}</td>
                            <td>{{ $r->Total_Alpa }}</td>
                            <td>{{ $r->Total_Pertemuan }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
}</div>
@endsection
