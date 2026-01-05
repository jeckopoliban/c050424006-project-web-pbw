@extends('layouts.app')
@section('content')


@php($hideNavbar = true)
<style>
  * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
  body { margin: 0; min-height: 100vh; background: radial-gradient(circle at top, #1f6f5c, #0f2f2a 70%); color: #1f2937; }
  .container { max-width: 980px; margin: 48px auto; padding: 0 16px; }
  .page-header { background: linear-gradient(135deg, #2f8f6b, #2c7a7b); border-radius: 22px; padding: 32px 40px; color: #fff; margin-bottom: 32px; }
  .page-header small { opacity: 0.9; display: block; margin-bottom: 6px; }
  .card { background: #fff; border-radius: 20px; padding: 32px 36px; box-shadow: 0 20px 50px rgba(0,0,0,0.18); }
  .card h3 { margin-top: 0; margin-bottom: 24px; }
  .form-group { margin-bottom: 18px; }
  label { font-weight: 600; display: block; margin-bottom: 6px; }
  input, select { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 14px; }
  .actions { margin-top: 26px; }
  .btn { background: #1abc9c; color: #fff; border: none; padding: 12px 26px; border-radius: 999px; font-weight: 600; cursor: pointer; box-shadow: 0 6px 16px rgba(26,188,156,0.45); }
  .btn:hover { opacity: 0.9; }
  .cards{display:grid;grid-template-columns:1fr 1fr;gap:24px;}@media(max-width:768px){.cards{grid-template-columns:1fr;}}.toggle{display:flex;align-items:center;gap:14px;}.check{font-size:22px;font-weight:bold}.check.green{color:#16a34a}.check.red{color:#dc2626}.check.gray{color:#9ca3af}
</style>
<div class="container">
  <div class="page-header">
    <small><a href="{{ route('dashboard') }}" class="back-link">&larr; Kembali ke Dashboard</a></small>
    </style>
    <style>
      .back-link {
        color: #fff;
        text-decoration: none;
        transition: text-decoration 0.2s;
      }
      .back-link:hover, .back-link:focus {
        text-decoration: underline;
      }
    </style>
    <h2>Pengaturan Sistem</h2>
    <p>MA Baiman • {{ \Carbon\Carbon::now(config('app.timezone'))->locale('id')->translatedFormat('l, d F Y') }}</p>
  </div>
  <div class="cards">
    <!-- Card Waktu Nilai -->
    <div class="card">
      <h3>Set Periode Input Penilaian</h3>
      <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="form-group">
          <label>Batas Waktu Upload Nilai (Tugas, PTS, PAS)</label>
          <input type="datetime-local" name="batas_upload_nilai" value="{{ $settings['batas_upload_nilai'] }}" />
        </div>
        <div class="actions">
          <button class="btn" type="submit">Simpan</button>
        </div>
      </form>
    </div>
    <!-- Card Semester & Absensi -->
    <div class="card">
      <h3>Semester & Absensi</h3>
      <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        <div class="form-group toggle-row">
          <label>Set Sesi Absensi</label>
          <div class="toggle">
            <select name="enable_sesi" id="absenSelect" onchange="toggleCheck()">
              <option value="1" {{ $settings['enable_sesi']=='1' ? 'selected' : '' }}>Aktif</option>
              <option value="0" {{ $settings['enable_sesi']=='0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <span id="absenCheck" class="check {{ $settings['enable_sesi']=='1' ? 'green' : 'red' }}">✔</span>
          </div>
        </div>
        <div class="form-group">
          <label>Semester Aktif</label>
          <select id="semesterInput" name="semester_aktif" onchange="enableSemesterToggle()">
            <option value="">-- Pilih Semester --</option>
            <option value="Ganjil" {{ $settings['semester_aktif']==='Ganjil' ? 'selected' : '' }}>Ganjil</option>
            <option value="Genap" {{ $settings['semester_aktif']==='Genap' ? 'selected' : '' }}>Genap</option>
          </select>
        </div>
        <div class="form-group">
          <label>Tahun Ajaran Aktif</label>
          <input type="text" name="tahun_ajaran_aktif" placeholder="contoh: 2023/2024" value="{{ $settings['tahun_ajaran_aktif'] }}" />
        </div>
        <div class="form-group toggle-row">
          <label>Aktifkan Semester</label>
          <div class="toggle">
            <select name="status_semester" id="semesterSelect" {{ empty($settings['semester_aktif']) ? 'disabled' : '' }} onchange="toggleSemesterCheck()">
              <option value="aktif" {{ (isset($settings['status_semester']) && $settings['status_semester']=='aktif') ? 'selected' : '' }}>Aktif</option>
              <option value="nonaktif" {{ (isset($settings['status_semester']) && $settings['status_semester']=='nonaktif') ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <span id="semesterCheck" class="check {{ (isset($settings['status_semester']) && $settings['status_semester']=='aktif') ? 'green' : (isset($settings['status_semester']) && $settings['status_semester']=='nonaktif' ? 'red' : 'gray') }}">✔</span>
          </div>
        </div>
        <div class="actions">
          <button class="btn" type="submit">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  function toggleCheck(){
    const select=document.getElementById('absenSelect');
    const check=document.getElementById('absenCheck');
    check.className='check ' + (select.value==='1'?'green':'red');
  }
  function enableSemesterToggle(){
    const input=document.getElementById('semesterInput');
    const select=document.getElementById('semesterSelect');
    select.disabled=input.value.trim()==='';
  }
  function toggleSemesterCheck(){
    const select=document.getElementById('semesterSelect');
    const check=document.getElementById('semesterCheck');
    check.className='check ' + (select.value==='aktif'?'green':'red');
  }
</script>
@endsection
