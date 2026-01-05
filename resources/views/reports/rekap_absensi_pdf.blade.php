<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi</title>
    <style>
        @page { size: A4 portrait; margin: 2cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 13px; color: #000; background: #fff; }

        .center { text-align: center; }
        .kop h1 { margin: 0; font-size: 20px; font-weight: 700; letter-spacing: 0.3px; }
        .kop h2 { margin: 2px 0 0; font-size: 20px; font-weight: 700; }
        .kop .addr { margin-top: 6px; font-size: 13px; }
        .kop .addr .line { display: block; }

        .rule { border-top: 3px solid #000; margin: 14px 0 18px; }

        .waktu { font-style: italic; color: #6b7280; margin: 0 0 18px; }

        .judul { font-weight: 700; text-align: center; margin: 10px 0 12px; font-size: 16px; text-decoration: underline; text-underline-offset: 2px; }

        .intro { margin: 0 0 16px; }

        table.meta { border-collapse: collapse; margin: 0 0 18px; }
        table.meta td { padding: 2px 10px 2px 0; vertical-align: top; }
        table.meta td.label { width: 160px; }
        table.meta td.sep { width: 12px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #2b2b2b; padding: 5px 6px; }
        table.data th { background: #c6e0b4; font-weight: 700; text-transform: uppercase; }
        table.data td { font-size: 13px; }

        .right { text-align: right; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
    @php
        $generatedAt = $generatedAt ?? now('Asia/Makassar');
        $rowsCollection = $rows instanceof \Illuminate\Support\Collection ? $rows : collect($rows);

        $kelasListFromRows = $rowsCollection->pluck('NAMA_KELAS')->filter()->unique()->values();
        $kelasLabel = $kelasListFromRows->count() === 1 ? $kelasListFromRows[0] : '-';

        if (!empty($kelasFilter) && isset($kelasList)) {
            $kelas = optional($kelasList->where('ID_KELAS', $kelasFilter)->first())->NAMA_KELAS;
            if ($kelas) {
                $kelasLabel = $kelas;
            }
        }

        $guruLabel = '-';
        if (!empty($pengajar) && !empty($pengajar['nama'])) {
            $guruLabel = $pengajar['nama'];
        }

        $semesterLabel = $semesterAktif ?? '-';
        $tahunAjaranLabel = $tahunAjaranAktif ?? '-';
    @endphp

    <div class="kop center">
        <h1>KEMENTRIAN AGAMA PROVINSI KALIMANTAN</h1>
        <h2>MADRASAH ALIYAH BAIMAN</h2>
        <div class="addr">
            <span class="line">Alamat: .........................................................</span>
            <span class="line">Email: .................... Telp: ....................</span>
        </div>
    </div>

    <div class="rule"></div>

    <p class="waktu">Waktu cetak : {{ $generatedAt->locale('id')->translatedFormat('l, d F Y') }} - {{ $generatedAt->format('H:i:s') }} wita</p>

    <div class="judul">LAPORAN REKAPITULASI ABSENSI SISWA</div>

    <p class="intro">Dengan ini disampaikan hasil rekapitulasi kehadiran siswa untuk:</p>

    <table class="meta">
        <tr>
            <td class="label">Kelas</td><td class="sep">:</td><td>{{ $kelasLabel }}</td>
        </tr>
        <tr>
            <td class="label">Guru Pengampu</td><td class="sep">:</td><td>{{ $guruLabel }}</td>
        </tr>
        <tr>
            <td class="label">Semester</td><td class="sep">:</td><td>{{ $semesterLabel }}</td>
        </tr>
        <tr>
            <td class="label">Tahun Ajaran</td><td class="sep">:</td><td>{{ $tahunAjaranLabel }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>NIS</th>
                <th>NAMA</th>
                <th class="center">HADIR</th>
                <th class="center">SAKIT</th>
                <th class="center">IZIN</th>
                <th class="center">ALPA</th>
                <th class="center">PERTEMUAN</th>
                <th>LABEL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                <tr>
                    <td>{{ preg_replace('/^Tahun[ ]*/i', '', $r->NIS) }}</td>
                    <td>{{ $r->NAMA_SISWA }}</td>
                    <td class="center">{{ $r->Total_Hadir }}</td>
                    <td class="center">{{ $r->Total_Sakit }}</td>
                    <td class="center">{{ $r->Total_Izin }}</td>
                    <td class="center">{{ $r->Total_Alpa }}</td>
                    <td class="center">{{ $r->Total_Pertemuan }}</td>
                    <td class="center">{{ $r->Label_Kehadiran }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center muted">Tidak ada data absensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>