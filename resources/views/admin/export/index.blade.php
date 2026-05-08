@extends('layouts.admin')
@section('title','Export Data')
@section('page-title','Export Data')
@section('page-sub','Unduh rekap dalam format CSV / Excel')

@section('content')

@php
  $ta        = \App\Models\TahunAjaran::aktif();
  $kelasList = \App\Models\Kelas::where('tahun_ajaran_id', $ta->id)->where('is_aktif', true)->get();
  $mapelList = \App\Models\MataPelajaran::where('is_aktif', true)->get();
@endphp

{{-- Info banner --}}
<div style="background:var(--blue-l);border:1px solid var(--blue-b);border-radius:var(--radius-lg);padding:14px 18px;display:flex;align-items:center;gap:12px">
  <svg width="20" height="20" viewBox="0 0 16 16" fill="none" stroke="var(--blue)" stroke-width="1.5" style="flex-shrink:0"><circle cx="8" cy="8" r="6"/><path d="M8 5v3M8 11v.5"/></svg>
  <div style="font-size:12.5px;color:var(--blue-d)">
    Semua file diunduh dalam format <strong>CSV</strong> yang dapat dibuka di Microsoft Excel, Google Sheets, atau LibreOffice Calc.
    Pastikan encoding dibuka sebagai <strong>UTF-8</strong>.
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">

  {{-- Export Nilai --}}
  <div class="panel">
    <div class="panel-title">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:32px;height:32px;background:var(--green-l);border-radius:9px;display:flex;align-items:center;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="var(--green)" stroke-width="1.5"><path d="M8 2l1.8 3.6L14 6.3l-3 2.9.7 4.1L8 11.3l-3.7 1.9.7-4.1L2 6.3l4.2-.7z"/></svg>
        </div>
        Export Nilai Kelas
      </div>
    </div>
    <p style="font-size:12px;color:var(--text-3);margin-bottom:14px">
      Unduh nilai harian, UTS, UAS, rata-rata, dan predikat untuk satu kelas dan satu mata pelajaran.
    </p>
    <form method="GET" action="{{ route('export.nilai') }}" target="_blank">
      <div class="form-group">
        <label>Kelas</label>
        <select name="kelas_id" class="form-control" required>
          <option value="">— Pilih kelas —</option>
          @foreach($kelasList as $k)
            <option value="{{ $k->id }}">{{ $k->nama }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Mata Pelajaran</label>
        <select name="mapel_id" class="form-control" required>
          <option value="">— Pilih mapel —</option>
          @foreach($mapelList as $m)
            <option value="{{ $m->id }}">{{ $m->nama }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn-green btn-sm" style="width:100%;justify-content:center">
        <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
        Unduh Nilai (.csv)
      </button>
    </form>
  </div>

  {{-- Export Rekap Rapor --}}
  <div class="panel">
    <div class="panel-title">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:32px;height:32px;background:var(--blue-l);border-radius:9px;display:flex;align-items:center;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="var(--blue)" stroke-width="1.5"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6M5 11h4"/></svg>
        </div>
        Rapor Sementara
      </div>
    </div>
    <p style="font-size:12px;color:var(--text-3);margin-bottom:14px">
      Unduh rekap nilai semua mata pelajaran untuk seluruh siswa dalam satu kelas (rata-rata semua mapel).
    </p>
    <form method="GET" action="#" id="rapor-form" target="_blank">
      <div class="form-group">
        <label>Kelas</label>
        <select name="kelas_id" id="rapor-kelas" class="form-control" required onchange="updateRaporUrl()">
          <option value="">— Pilih kelas —</option>
          @foreach($kelasList as $k)
            <option value="{{ $k->id }}" data-url="{{ route('export.rapor', $k) }}">{{ $k->nama }}</option>
          @endforeach
        </select>
      </div>
      <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius);padding:10px 12px;font-size:11.5px;color:var(--text-3);margin-bottom:14px">
        File berisi: NIS, Nama, rata-rata tiap mapel, rata-rata umum
      </div>
      <button type="submit" class="btn btn-blue btn-sm" style="width:100%;justify-content:center">
        <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
        Unduh Rapor (.csv)
      </button>
    </form>
  </div>

  {{-- Export Kehadiran Harian --}}
  <div class="panel">
    <div class="panel-title">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:32px;height:32px;background:var(--teal-l);border-radius:9px;display:flex;align-items:center;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="var(--teal)" stroke-width="1.5"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg>
        </div>
        Kehadiran Harian
      </div>
    </div>
    <p style="font-size:12px;color:var(--text-3);margin-bottom:14px">
      Unduh data absensi satu kelas untuk tanggal atau bulan tertentu.
    </p>
    <form method="GET" action="#" id="kehadiran-form" target="_blank">
      <div class="form-group">
        <label>Kelas</label>
        <select name="kelas_id" id="keh-kelas" class="form-control" required onchange="updateKehadiranUrl()">
          <option value="">— Pilih kelas —</option>
          @foreach($kelasList as $k)
            <option value="{{ $k->id }}" data-url="{{ route('export.kehadiran', $k) }}">{{ $k->nama }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
        <div class="form-group">
          <label>Tanggal spesifik</label>
          <input type="date" name="tanggal" value="{{ today()->toDateString() }}" class="form-control">
        </div>
        <div class="form-group">
          <label>Atau per bulan</label>
          <input type="month" name="bulan" value="{{ now()->format('Y-m') }}" class="form-control">
        </div>
      </div>
      <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center;background:var(--teal);color:#fff">
        <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
        Unduh Kehadiran (.csv)
      </button>
    </form>
  </div>

  {{-- Rekap Kehadiran Bulanan --}}
  <div class="panel">
    <div class="panel-title">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:32px;height:32px;background:var(--orange-l);border-radius:9px;display:flex;align-items:center;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="var(--orange)" stroke-width="1.5"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M1 7h14M5 3V2M11 3V2"/></svg>
        </div>
        Rekap Kehadiran Bulanan
      </div>
    </div>
    <p style="font-size:12px;color:var(--text-3);margin-bottom:14px">
      Rekap Hadir/Sakit/Izin/Alpha per siswa dalam satu bulan — cocok untuk laporan ke orang tua.
    </p>
    <form method="GET" action="#" id="rekap-form" target="_blank">
      <div class="form-group">
        <label>Kelas</label>
        <select name="kelas_id" id="rekap-kelas" class="form-control" required onchange="updateRekapUrl()">
          <option value="">— Pilih kelas —</option>
          @foreach($kelasList as $k)
            <option value="{{ $k->id }}" data-url="{{ route('export.kehadiran.rekap', $k) }}">{{ $k->nama }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Bulan</label>
        <input type="month" name="bulan" value="{{ now()->format('Y-m') }}" class="form-control">
      </div>
      <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center;background:var(--orange);color:#fff">
        <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
        Unduh Rekap (.csv)
      </button>
    </form>
  </div>

</div>

@endsection

@push('scripts')
<script>
function updateRaporUrl() {
  const opt = document.querySelector('#rapor-kelas option:checked');
  if (opt?.dataset.url) document.getElementById('rapor-form').action = opt.dataset.url;
}
function updateKehadiranUrl() {
  const opt = document.querySelector('#keh-kelas option:checked');
  if (opt?.dataset.url) document.getElementById('kehadiran-form').action = opt.dataset.url;
}
function updateRekapUrl() {
  const opt = document.querySelector('#rekap-kelas option:checked');
  if (opt?.dataset.url) document.getElementById('rekap-form').action = opt.dataset.url;
}
</script>
@endpush
