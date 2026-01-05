<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai</title>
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
        $mapelList = $rows->pluck('NAMA_MAPEL')->filter()->unique()->values();
        $kelasList = $rows->pluck('NAMA_KELAS')->filter()->unique()->values();
        $semesterList = $rows->pluck('SEMESTER')->filter()->unique()->values();
        $tahunAjaranList = $rows->pluck('TAHUN_AJARAN')->filter()->unique()->values();
        $pengajarFromRows = $rows->pluck('Pengajar')->filter()->unique()->values();

        $mapelLabel = $mapelList->count() === 1 ? $mapelList[0] : '-';
        $kelasLabel = $kelasList->count() === 1 ? $kelasList[0] : '-';
        $semesterLabel = $semesterList->count() === 1 ? $semesterList[0] : '-';
        $tahunAjaranLabel = $tahunAjaranList->count() === 1 ? $tahunAjaranList[0] : '-';

        if (!empty($semesterAktif ?? null)) {
            $semesterLabel = $semesterAktif;
        }
        if (!empty($tahunAjaranAktif ?? null)) {
            $tahunAjaranLabel = $tahunAjaranAktif;
        }

        $guruLabel = '-';
        if (!empty($pengajar) && !empty($pengajar['nama'])) {
            $guruLabel = $pengajar['nama'];
        } elseif ($pengajarFromRows->count() === 1) {
            $guruLabel = $pengajarFromRows[0];
        }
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

    <div class="judul">LAPORAN REKAPITULASI NILAI SISWA</div>

    <p class="intro">Dengan ini disampaikan hasil rekapitulasi nilai siswa untuk:</p>

    <table class="meta">
        <tr>
            <td class="label">Mata Pelajaran</td><td class="sep">:</td><td>{{ $mapelLabel }}</td>
        </tr>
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
                <th class="center">TGS</th>
                <th class="center">PTS</th>
                <th class="center">PAS</th>
                <th class="center">AKHIR</th>
                <th>GRADE</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                @php
                    $akhir = null;
                    if (is_numeric($r->NILAI_TUGAS) || is_numeric($r->NILAI_PTS) || is_numeric($r->NILAI_PAS)) {
                        $akhir = (float)($r->NILAI_TUGAS ?? 0) + (float)($r->NILAI_PTS ?? 0) + (float)($r->NILAI_PAS ?? 0);
                        $akhir = $akhir / 3;
                    }
                @endphp
                <tr>
                    <td>{{ $r->NIS }}</td>
                    <td>{{ $r->NAMA_SISWA }}</td>
                    <td class="center">{{ $r->NILAI_TUGAS }}</td>
                    <td class="center">{{ $r->NILAI_PTS }}</td>
                    <td class="center">{{ $r->NILAI_PAS }}</td>
                    <td class="center">{{ $akhir === null ? '-' : number_format($akhir, 1, '.', '') }}</td>
                    <td class="center">{{ $r->PREDIKAT }}</td>
                    <td class="center">{{ strtoupper((string)$r->STATUS_TUNTAS) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center muted">Tidak ada data nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
