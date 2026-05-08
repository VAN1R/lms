@extends('layouts.admin')
@section('title','Kehadiran')
@section('page-title','Rekap Kehadiran')
@section('page-sub', 'Hari ini — '.now()->locale('id')->isoFormat('dddd, D MMMM Y'))

@section('content')

{{-- Summary stat cards --}}
<div class="stats">
  @php
    $totalHadir  = collect($rekapHariIni)->sum('hadir');
    $totalAlpha  = collect($rekapHariIni)->sum('alpha');
    $totalSakit  = collect($rekapHariIni)->sum('sakit');
    $totalIzin   = collect($rekapHariIni)->sum('izin');
    $totalSiswa  = collect($rekapHariIni)->sum('total');
  @endphp
  <div class="stc c-green">
    <div class="st-top"><div class="st-lbl">Total Hadir</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg></div>
    </div>
    <div class="st-val">{{ $totalHadir }}</div>
    <div class="st-sub">{{ $totalSiswa > 0 ? round(($totalHadir/$totalSiswa)*100) : 0 }}% dari total siswa</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top"><div class="st-lbl">Sakit</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3M8 11v.5"/></svg></div>
    </div>
    <div class="st-val">{{ $totalSakit }}</div>
    <div class="st-sub">Dengan surat sakit</div>
  </div>
  <div class="stc c-blue">
    <div class="st-top"><div class="st-lbl">Izin</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6"/></svg></div>
    </div>
    <div class="st-val">{{ $totalIzin }}</div>
    <div class="st-sub">Dengan keterangan</div>
  </div>
  <div class="stc c-red">
    <div class="st-top"><div class="st-lbl">Alpha</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M10 6L6 10M6 6l4 4"/></svg></div>
    </div>
    <div class="st-val">{{ $totalAlpha }}</div>
    <div class="st-sub"><span class="dn">Tanpa keterangan</span></div>
  </div>
</div>

{{-- Per kelas --}}
<div class="panel" style="padding:0;overflow:hidden">
  <div style="padding:14px 18px;border-bottom:1px solid var(--border);font-size:13px;font-weight:700">
    Detail per Kelas
  </div>
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Kelas</th>
        <th>Total Siswa</th>
        <th style="text-align:center">Hadir</th>
        <th style="text-align:center">Sakit</th>
        <th style="text-align:center">Izin</th>
        <th style="text-align:center">Alpha</th>
        <th>Kehadiran</th>
        <th>Detail</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rekapHariIni as $r)
        @php
          $bc = $r['persen'] >= 90 ? 'var(--green)' : ($r['persen'] >= 75 ? 'var(--blue)' : ($r['persen'] >= 60 ? 'var(--orange)' : 'var(--red)'));
        @endphp
        <tr>
          <td style="font-weight:700;font-size:14px">{{ $r['kelas']->nama }}</td>
          <td style="font-weight:600">{{ $r['total'] }}</td>
          <td style="text-align:center"><span style="font-weight:700;color:var(--green)">{{ $r['hadir'] }}</span></td>
          <td style="text-align:center"><span style="font-weight:700;color:var(--orange)">{{ $r['sakit'] }}</span></td>
          <td style="text-align:center"><span style="font-weight:700;color:var(--blue)">{{ $r['izin'] }}</span></td>
          <td style="text-align:center"><span style="font-weight:700;color:var(--red)">{{ $r['alpha'] }}</span></td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div style="flex:1;height:8px;background:var(--surface-3);border-radius:99px;overflow:hidden">
                <div style="height:8px;border-radius:99px;background:{{ $bc }};width:{{ $r['persen'] }}%"></div>
              </div>
              <span style="font-size:11px;font-weight:700;color:{{ $bc }};min-width:34px">{{ $r['persen'] }}%</span>
            </div>
          </td>
          <td>
            <a href="{{ route('admin.kehadiran.show', $r['kelas']) }}" style="font-size:11.5px;color:var(--blue);font-weight:600;text-decoration:none">
              Lihat Detail →
            </a>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--text-4)">Belum ada data kehadiran hari ini</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
