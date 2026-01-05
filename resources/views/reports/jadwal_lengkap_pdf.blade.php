<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ !empty($isGuruView) && $isGuruView ? 'Jadwal Mengajar Guru' : 'Jadwal Lengkap Pelajaran' }}</title>
    <style>
        body {
            font-family: Cambria, "Times New Roman", serif;
            font-size: 12px;
            color: #000000;
            margin: 2cm;
            background: #ffffff;
        }
        .header-box {
            width: 100%;
            background: #e3f1d8;
            text-align: center;
            padding: 14px 18px 18px;
            box-sizing: border-box;
        }
        .header-title-main {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .header-title-school {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .header-title-sub {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .meta-update {
            margin-top: 8px;
            margin-bottom: 14px;
            font-family: Consolas, "Courier New", monospace;
            font-size: 10px;
            color: #666666;
            font-style: italic;
        }
        .guru-name-row {
            margin-bottom: 10px;
            font-size: 14pt;
        }
        .guru-name-label {
            font-weight: bold;
        }
        table.schedule {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.schedule th,
        table.schedule td {
            border: 1px solid #000000;
            padding: 4px 6px;
            font-size: 12pt;
        }
        table.schedule th {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <div class="header-title-main">
            {{ !empty($isGuruView) && $isGuruView ? 'JADWAL MENGAJAR GURU' : 'JADWAL LENGKAP PELAJARAN' }}
        </div>
        <div class="header-title-school">MADRASAH ALIYAH BAIMAN</div>
        <div class="header-title-sub">
            @if(!empty($semesterAktif) && !empty($tahunAjaranAktif))
                SEMESTER {{ strtoupper($semesterAktif) }} TAHUN AJARAN {{ $tahunAjaranAktif }}
            @elseif(!empty($tahunAjaranAktif))
                TAHUN AJARAN {{ $tahunAjaranAktif }}
            @else
                JADWAL PELAJARAN
            @endif
        </div>
    </div>

    @php
        $generatedAtLocalized = $generatedAt->copy()->locale('id');
    @endphp
    <p class="meta-update">
        Update tanggal : {{ $generatedAtLocalized->translatedFormat('l, d F Y') }} - {{ $generatedAtLocalized->format('H:i:s') }} Wita
    </p>

    @if(!empty($isGuruView) && $isGuruView && !empty($guruName))
        <p class="guru-name-row">
            <span class="guru-name-label">Nama Guru :</span>
            {{ $guruName }}
        </p>
    @endif

    <table class="schedule">
        <thead>
            <tr>
                <th>Sesi</th>
                <th>Tanggal</th>
                <th>Hari</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Kelas</th>
                <th>Mapel</th>
                @unless(!empty($isGuruView) && $isGuruView)
                    <th>Guru</th>
                @endunless
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                @php($tanggal = $row->TANGGAL ? \Carbon\Carbon::parse($row->TANGGAL)->locale('id')->translatedFormat('d F Y') : '-')
                <tr>
                    <td style="text-align:center;">{{ $row->NO_SESI ?? '-' }}</td>
                    <td>{{ $tanggal }}</td>
                    <td>{{ $row->HARI }}</td>
                    <td>{{ $row->JAM_MULAI }}</td>
                    <td>{{ $row->JAM_SELESAI }}</td>
                    <td>{{ $row->NAMA_KELAS }}</td>
                    <td>{{ $row->NAMA_MAPEL }}</td>
                    @unless(!empty($isGuruView) && $isGuruView)
                        <td>{{ $row->NAMA_GURU }}</td>
                    @endunless
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-right">Tidak ada jadwal dengan filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
