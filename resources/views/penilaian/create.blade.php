@extends('layouts.app')
@php($hideNavbar = true)
@php($fullWidth = true)
@php($bodyClass = 'siswa-page')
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
    .form-text { color: #6b7280; }
</style>

@section('content')
<div class="page-header">
    <div class="back-line"><a class="link-back" href="{{ route('dashboard') }}">Kembali ke Dashboard</a></div>
    <h1>Input Nilai</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
    <form method="POST" action="{{ route('penilaian.store.batch') }}" id="form-nilai">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Pilih Jadwal (Kelas - Mapel)</label>
                <select class="form-select" id="jadwal">
                    <option value="">-- pilih --</option>
                    @foreach($jadwal as $j)
                        <option value="{{ $j->ID_KELAS }}|{{ $j->KODE_MAPEL }}">{{ $j->kelas->NAMA_KELAS }} - {{ $j->mapel->NAMA_MAPEL }} ({{ $j->HARI }} {{ $j->JAM_MULAI }}-{{ $j->JAM_SELESAI }})</option>
                    @endforeach
                </select>
                <input type="hidden" name="KODE_MAPEL" id="KODE_MAPEL">
            </div>
            <div class="col-md-4 offset-md-4">
                <label class="form-label">Semester</label>
                @if(!empty($semesterAktif))
                    <input type="hidden" name="SEMESTER" value="{{ $semesterAktif }}">
                    <input type="text" class="form-control" value="{{ $semesterAktif }}" disabled>
                @else
                    <input type="text" class="form-control" value="Belum diatur" disabled>
                @endif
            </div>
        </div>
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="tbl-nilai">
                        <thead>
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Nama Siswa</th>
                                <th style="width:160px">Nilai Tugas</th>
                                <th style="width:160px">Nilai PTS</th>
                                <th style="width:160px">Nilai PAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="5" class="text-muted text-center">Pilih jadwal untuk memuat siswa</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('penilaian.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button id="btn-simpan" class="btn btn-primary" {{ $penilaianActive ? '' : 'disabled' }}>Simpan Nilai</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
let currentKelas = '';
let currentMapel = '';

const tbody = document.querySelector('#tbl-nilai tbody');
const jadwalSel = document.getElementById('jadwal');
const btnSimpan = document.getElementById('btn-simpan');
const kodeInput = document.getElementById('KODE_MAPEL');

jadwalSel.addEventListener('change', async function(){
    const [kelas, mapel] = this.value.split('|');
    currentKelas = kelas || '';
    currentMapel = mapel || '';
    kodeInput.value = currentMapel || '';
    tbody.innerHTML = '<tr><td colspan="5" class="text-center">Memuat...</td></tr>';
    if(!currentKelas){
        tbody.innerHTML = '<tr><td colspan="5" class="text-muted text-center">Pilih jadwal untuk memuat siswa</td></tr>';
        return;
    }
    try {
        const resp = await fetch(`{{ route('api.siswa.byKelas') }}?kelas=${encodeURIComponent(currentKelas)}`);
        const data = await resp.json();
        if(!Array.isArray(data) || data.length === 0){
            tbody.innerHTML = '<tr><td colspan="5" class="text-muted text-center">Tidak ada siswa</td></tr>';
            return;
        }
        const rows = data.map((s, i) => `
            <tr data-nis="${s.NIS}">
                <td>${i+1}</td>
                <td>${s.NAMA_SISWA}</td>
                <td><input type="number" min="0" max="100" class="form-control form-control-sm" data-tugas {{ $penilaianActive ? '' : 'disabled' }}></td>
                <td><input type="number" min="0" max="100" class="form-control form-control-sm" data-pts {{ $penilaianActive ? '' : 'disabled' }}></td>
                <td><input type="number" min="0" max="100" class="form-control form-control-sm" data-pas {{ $penilaianActive ? '' : 'disabled' }}></td>
            </tr>
        `).join('');
        tbody.innerHTML = rows;

        // Prefill existing grades for this class & mapel
        @if(!empty($semesterAktif))
        try {
            const rNilai = await fetch(`{{ route('api.nilai.byKelas') }}?kelas=${encodeURIComponent(currentKelas)}&kode=${encodeURIComponent(currentMapel)}`);
            const existing = await rNilai.json();
            const map = new Map();
            if (Array.isArray(existing)) {
                existing.forEach(e => map.set(String(e.NIS), e));
            }
            document.querySelectorAll('#tbl-nilai tbody tr').forEach(tr => {
                const nis = tr.getAttribute('data-nis');
                const cur = map.get(String(nis));
                if (!cur) return;
                if (cur.NILAI_TUGAS !== null) {
                    const el = tr.querySelector('[data-tugas]');
                    if (el) el.value = cur.NILAI_TUGAS;
                }
                if (cur.NILAI_PTS !== null) {
                    const el = tr.querySelector('[data-pts]');
                    if (el) el.value = cur.NILAI_PTS;
                }
                if (cur.NILAI_PAS !== null) {
                    const el = tr.querySelector('[data-pas]');
                    if (el) el.value = cur.NILAI_PAS;
                }
            });
        } catch (err) {
            console.warn('Gagal memuat nilai existing:', err);
        }
        @endif
    } catch(err){
        console.warn('Gagal memuat siswa:', err);
        tbody.innerHTML = '<tr><td colspan="5" class="text-muted text-center">Gagal memuat siswa</td></tr>';
    }
});

const penilaianActive = {{ $penilaianActive ? 'true' : 'false' }};

document.getElementById('form-nilai').addEventListener('submit', async function(e){
    e.preventDefault();
    if(!penilaianActive){
        alert('Periode penilaian sudah ditutup oleh admin.');
        return;
    }
    if(!currentKelas || !currentMapel){
        alert('Pilih jadwal terlebih dahulu');
        return;
    }
    const items = [];
    document.querySelectorAll('#tbl-nilai tbody tr[data-nis]').forEach(tr => {
        const nis = tr.getAttribute('data-nis');
        const tugasEl = tr.querySelector('[data-tugas]');
        const ptsEl = tr.querySelector('[data-pts]');
        const pasEl = tr.querySelector('[data-pas]');
        const tugas = tugasEl && tugasEl.value !== '' ? Number(tugasEl.value) : null;
        const pts = ptsEl && ptsEl.value !== '' ? Number(ptsEl.value) : null;
        const pas = pasEl && pasEl.value !== '' ? Number(pasEl.value) : null;
        if(tugas === null && pts === null && pas === null) return;
        items.push({ NIS: parseInt(nis), NILAI_TUGAS: tugas, NILAI_PTS: pts, NILAI_PAS: pas });
    });
    if(items.length === 0){
        alert('Isi minimal satu nilai terlebih dahulu');
        return;
    }
    btnSimpan.disabled = true;
    try {
        const resp = await fetch(`{{ route('penilaian.store.batch') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ KODE_MAPEL: currentMapel, items })
        });
        let payload = null;
        try {
            payload = await resp.json();
        } catch(e) {
            payload = null;
        }

        if (resp.ok && payload && payload.ok) {
            alert('Nilai berhasil disimpan');
        } else if (payload && payload.error) {
            alert(payload.error);
        } else {
            alert('Gagal menyimpan nilai');
        }
    } catch(err){
        alert('Terjadi kesalahan jaringan');
    }
    btnSimpan.disabled = false;
});
</script>
@endpush
