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
    #tbl-siswa .badge { border-radius: 999px; }
    .table td, .table th { vertical-align: middle; }
    #btn-simpan[disabled] { cursor: not-allowed; opacity: .65; }
    /* bulk action buttons (Set Hadir/Izin/Sakit/Alpa) */
    .bulk-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .btn-bulk {
        padding: 8px 18px;
        border: none;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(0,0,0,0.28);
        transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-bulk span { font-size: 12px; }
    .btn-bulk-hadir {
        background: linear-gradient(135deg, #1f7a4d, #2f8f6a);
        color: #ffffff;
    }
    .btn-bulk-izin {
        background: linear-gradient(135deg, #ffca28, #ffb300);
        color: #1a1a1a;
    }
    .btn-bulk-sakit {
        background: linear-gradient(135deg, #00acc1, #00bfa5);
        color: #ffffff;
    }
    .btn-bulk-alpa {
        background: linear-gradient(135deg, #ff5252, #ff1744);
        color: #ffffff;
    }
    .btn-bulk:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(0,0,0,0.4);
        filter: brightness(1.02);
        color: inherit;
    }
    /* H/I/S/A per-siswa buttons */
    .btn-status {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
    }
    .status-toggle-group {
        display: inline-flex;
        gap: 8px;
    }
</style>

<div class="page-header">
    <div class="back-line"><a class="link-back" href="{{ route('dashboard') }}">Kembali ke Dashboard</a></div>
    <h1>Catat Absensi</h1>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
</div>

<div class="container-master">
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Jadwal (Kelas – Mapel)</label>
                    <select class="form-select" id="jadwal">
                        <option value="">-- pilih --</option>
                        @foreach($jadwal as $j)
                            <option value="{{ $j->ID_JADWAL }}" data-kelas="{{ $j->ID_KELAS }}" data-mapel="{{ $j->KODE_MAPEL }}">{{ $j->kelas->NAMA_KELAS }} - {{ $j->mapel->NAMA_MAPEL }} ({{ $j->HARI }} {{ $j->JAM_MULAI }}-{{ $j->JAM_SELESAI }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sesi (Tanggal)</label>
                    <select class="form-select" id="sesi" disabled>
                        <option value="">-- pilih jadwal terlebih dahulu --</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div class="bulk-actions" aria-label="Bulk">
                    <button type="button" class="btn-bulk btn-bulk-hadir" data-bulk="H">Set Hadir</button>
                    <button type="button" class="btn-bulk btn-bulk-izin" data-bulk="I">Set Izin</button>
                    <button type="button" class="btn-bulk btn-bulk-sakit" data-bulk="S">Set Sakit</button>
                    <button type="button" class="btn-bulk btn-bulk-alpa" data-bulk="A">Set Alpa</button>
                </div>
                <span></span>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle" id="tbl-siswa">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Nama Siswa</th>
                        <th style="width:360px">Kehadiran</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="4" class="text-muted text-center">Pilih jadwal untuk memuat siswa</td></tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex justify-content-between">
        <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button id="btn-simpan" class="btn btn-primary" disabled>Simpan Absensi</button>
    </div>
</div>

@push('scripts')
<script>
let currentKelas = '';
let currentMapel = '';

const tbody = document.querySelector('#tbl-siswa tbody');
const jadwalSel = document.getElementById('jadwal');
const btnSimpan = document.getElementById('btn-simpan');
const sesiSel = document.getElementById('sesi');

function updateSaveButtonState(){
    const canSave = !!(jadwalSel.value && sesiSel.value && currentKelas && currentMapel);
    btnSimpan.disabled = !canSave;
}

jadwalSel.addEventListener('change', async function(){
    const idJadwal = this.value;
    const opt = this.selectedOptions[0];
    currentKelas = opt ? (opt.getAttribute('data-kelas') || '') : '';
    currentMapel = opt ? (opt.getAttribute('data-mapel') || '') : '';
    btnSimpan.disabled = true;
    sesiSel.disabled = true;
    sesiSel.innerHTML = '<option value="">Memuat sesi...</option>';
    tbody.innerHTML = '<tr><td colspan="4" class="text-center">Memuat...</td></tr>';
    if(currentKelas){
        // load sesi for selected jadwal
        const rSesi = await fetch(`{{ route('api.sesi.byJadwal') }}?id=${encodeURIComponent(idJadwal)}`);
        const listSesi = await rSesi.json();
        if(Array.isArray(listSesi) && listSesi.length){
            sesiSel.innerHTML = '<option value="">-- pilih sesi --</option>' + listSesi.map(s => {
                const dt = new Date(s.TANGGAL);
                const tglStr = isNaN(dt.getTime()) ? s.TANGGAL : dt.toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
                return `<option value="${s.TANGGAL}">${s.NO_SESI}. ${tglStr}${s.JAM_MULAI ? ' ' + s.JAM_MULAI : ''}${s.JAM_SELESAI ? '-' + s.JAM_SELESAI : ''}</option>`;
            }).join('');
            sesiSel.disabled = false;
        } else {
            sesiSel.innerHTML = '<option value="">Belum ada sesi untuk jadwal ini</option>';
        }
        const resp = await fetch(`{{ route('api.siswa.byKelas') }}?kelas=${encodeURIComponent(currentKelas)}`);
        const data = await resp.json();
        if(!Array.isArray(data) || data.length === 0){
            tbody.innerHTML = '<tr><td colspan="4" class="text-muted text-center">Tidak ada siswa</td></tr>';
            return;
        }
        const rows = data.map((s, i) => `
            <tr data-nis="${s.NIS}">
                <td>${i+1}</td>
                <td>${s.NAMA_SISWA}</td>
                <td>
                    <div class="status-toggle-group">
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-status" data-status="H">H</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-status" data-status="I">I</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-status" data-status="S">S</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-status" data-status="A">A</button>
                    </div>
                    <span class="ms-2 badge bg-secondary" data-current>Belum dipilih</span>
                </td>
                <td><input type="text" class="form-control form-control-sm" placeholder="Keterangan (opsional)" data-ket></td>
            </tr>
        `).join('');
        tbody.innerHTML = rows;
        // tunggu user memilih sesi dulu
    } else {
        tbody.innerHTML = '<tr><td colspan="4" class="text-muted text-center">Pilih jadwal untuk memuat siswa</td></tr>';
    }
    updateSaveButtonState();
});

sesiSel.addEventListener('change', function(){
    // enable save only when jadwal & sesi terpilih
    updateSaveButtonState();
    // prefill existing absensi for selected session
    const tanggal = this.value;
    const idJadwal = jadwalSel.value;
    if (!tanggal || !currentKelas || !currentMapel) return;
    (async () => {
        try {
            const r = await fetch(`{{ route('api.absensi.bySesi') }}?kelas=${encodeURIComponent(currentKelas)}&kode=${encodeURIComponent(currentMapel)}&tanggal=${encodeURIComponent(tanggal)}`);
            const existing = await r.json();
            const map = new Map();
            if (Array.isArray(existing)) {
                existing.forEach(e => map.set(String(e.NIS), { STATUS: e.STATUS, KETERANGAN: e.KETERANGAN }));
            }
            document.querySelectorAll('#tbl-siswa tbody tr').forEach(tr => {
                const nis = tr.getAttribute('data-nis');
                const cur = map.get(String(nis));
                if (!cur) return;
                const st = cur.STATUS || 'H';
                const ket = cur.KETERANGAN || '';
                const btn = tr.querySelector(`button[data-status="${st}"]`);
                if (btn) btn.click();
                const inputKet = tr.querySelector('[data-ket]');
                if (inputKet) inputKet.value = ket;
            });
        } catch (err) {
            console.warn('Gagal memuat absensi sesi:', err);
        }
    })();
});

// click handlers for status buttons
document.addEventListener('click', function(e){
    const btn = e.target.closest('button[data-status]');
    if(!btn) return;
    if(!jadwalSel.value || !sesiSel.value){
        alert('Pilih jadwal dan sesi terlebih dahulu');
        return;
    }
    const tr = btn.closest('tr');
    const status = btn.getAttribute('data-status');
    // visual state: neutral until selected, then apply status color
    tr.querySelectorAll('button[data-status]').forEach(b => {
        b.classList.remove('btn-success','btn-warning','btn-info','btn-danger','text-dark');
        b.classList.add('btn-outline-secondary');
    });
    btn.classList.remove('btn-outline-secondary');
    if(status === 'H') btn.classList.add('btn-success');
    if(status === 'I') btn.classList.add('btn-warning','text-dark');
    if(status === 'S') btn.classList.add('btn-info','text-dark');
    if(status === 'A') btn.classList.add('btn-danger');
    const badge = tr.querySelector('[data-current]');
    const label = {H:'Hadir', I:'Izin', S:'Sakit', A:'Alpa'}[status];
    badge.innerText = label;
    badge.className = 'ms-2 badge ' + ({H:'bg-success', I:'bg-warning text-dark', S:'bg-info text-dark', A:'bg-danger'})[status];
    tr.setAttribute('data-selected', status);
});

// bulk set
document.querySelectorAll('button[data-bulk]').forEach(bulkBtn => {
    bulkBtn.addEventListener('click', function(){
        if(!jadwalSel.value || !sesiSel.value){
            alert('Pilih jadwal dan sesi terlebih dahulu');
            return;
        }
        const st = this.getAttribute('data-bulk');
        document.querySelectorAll('#tbl-siswa tbody tr').forEach(tr => {
            const btn = tr.querySelector(`button[data-status="${st}"]`);
            if(btn){ btn.click(); }
        });
    });
});

// submit
btnSimpan.addEventListener('click', async function(){
    if(!currentKelas || !currentMapel){
        alert('Pilih jadwal terlebih dahulu');
        return;
    }
    const items = [];
    const tanggal = sesiSel.value || '';
    const idJadwal = jadwalSel.value || '';
    if(!tanggal){
        alert('Pilih sesi (tanggal) terlebih dahulu');
        return;
    }
    document.querySelectorAll('#tbl-siswa tbody tr').forEach(tr => {
        const nis = tr.getAttribute('data-nis');
        const st = tr.getAttribute('data-selected') || 'H';
        const ket = tr.querySelector('[data-ket]').value || '';
        if(nis){ items.push({ NIS: parseInt(nis), STATUS: st, KETERANGAN: ket }); }
    });
    this.disabled = true;
    try {
        const resp = await fetch(`{{ route('absensi.store.batch') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ ID_KELAS: currentKelas, KODE_MAPEL: currentMapel, ID_JADWAL: idJadwal, TANGGAL: tanggal, items })
        });
        const ok = await resp.json();
        if(ok && ok.ok){
            alert('Absensi tersimpan untuk sesi ini');
            this.disabled = false;
        } else {
            alert('Gagal menyimpan absensi');
            this.disabled = false;
        }
    } catch(err){
        alert('Terjadi kesalahan jaringan');
        this.disabled = false;
    }
});
</script>
@endpush
@endsection
