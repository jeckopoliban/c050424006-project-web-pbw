@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Log Aktivitas Sistem</h3>
    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Tabel</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td>{{ $log->ID_LOG }}</td>
                    <td>{{ $log->TGL_LOG }}</td>
                    <td>
                        @if($log->user_info)
                            {{ $log->user_info->NAMA_USR }} ({{ $log->user_info->ROLE }})
                        @else
                            {{ $log->USER_ACTION }}
                        @endif
                    </td>
                    <td>{{ $log->JENIS_AKSI }}</td>
                    <td>{{ $log->NAMA_TABEL }}</td>
                    <td>{{ $log->DESKRIPSI }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $logs->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
