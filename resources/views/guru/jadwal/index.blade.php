@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')
@section('page-title', 'Jadwal Mengajar')
@section('page-sub', 'Minggu ini')

@section('content')

@push('styles')
<style>
.jadwal-grid td { min-width: 110px; }
.jd-empty { color: var(--text-4); font-size: 11px; font-style: italic; }
.hari-aktif th { background: var(--blue-l) !important; color: var(--blue-d) !important; }
</style>
@endpush

@php
  $mapelColors = [
    'MTK' => ['bg'=>'var(--blue-l)','border'=>'var(--blue-b)','text'=>'var(--blue-d)'],
    'FIS' => ['bg'=>'var(--orange-l)','border'=>'var(--orange-b)','text'=>'#92400E'],
    'KIM' => ['bg'=>'var(--purple-l)','border'=>'var(--purple-b)','text'=>'var(--purple-d)'],
    'BIO' => ['bg'=>'var(--green-l)','border'=>'var(--green-b)','text'=>'var(--green-d)'],
    'BIN' => ['bg'=>'var(--pink-l)','border'=>'#FBCFE8','text'=>'#9D174D'],
    'BIG' => ['bg'=>'var(--teal-l)','border'=>'#A5F3FC','text'=>'#0E7490'],
    'INF' => ['bg'=>'var(--blue-l)','border'=>'var(--blue-b)','text'=>'var(--blue-d)'],
  ];
  $defaultColor = ['bg'=>'var(--surface-3)','border'=>'var(--border)','text'=>'var(--text-2)'];
@endphp

{{-- Stat ringkas --}}
<div class="stats stats-3">
  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Total JP Minggu Ini</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg></div>
    </div>
    <div class="st-val">{{ collect($jadwal)->flatten()->count() }}</div>
    <div class="st-sub">Jam pelajaran</div>
  </div>
  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Kelas Berbeda</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M1 7h14"/></svg></div>
    </div>
    <div class="st-val">{{ collect($jadwal)->flatten()->pluck('kelas.nama')->unique()->count() }}</div>
    <div class="st-sub">Kelas diampu</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Hari Mengajar</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M5 3V2M11 3V2M1 7h14"/></svg></div>
    </div>
    <div class="st-val">{{ collect($jadwal)->keys()->count() }}</div>
    <div class="st-sub">Dari 6 hari tersedia</div>
  </div>
</div>

{{-- Tabel jadwal mingguan --}}
<div class="panel" style="overflow-x:auto">
  <div class="panel-title" style="margin-bottom:16px">
    Jadwal Mingguan
    <div style="display:flex;gap:6px">
      @foreach(collect($jadwal)->flatten()->pluck('mapel')->unique('id') as $mp)
        @php $c = $mapelColors[$mp->kode] ?? $defaultColor; @endphp
        <span style="font-size:9.5px;padding:2px 8px;border-radius:8px;font-weight:600;background:{{ $c['bg'] }};color:{{ $c['text'] }};border:1px solid {{ $c['border'] }}">
          {{ $mp->kode }}
        </span>
      @endforeach
    </div>
  </div>

  <table class="jadwal-grid">
    <thead>
      <tr>
        <th style="width:80px;text-align:left;padding-left:10px">Jam</th>
        @foreach($hari as $h)
          <th class="{{ $hariIniDb === $h ? 'hari-aktif' : '' }}" style="{{ $hariIniDb === $h ? 'background:var(--blue-l)!important;color:var(--blue-d)!important;' : '' }}">
            {{ ucfirst($h) }}
            @if($hariIniDb === $h)
              <span style="font-size:8px;display:block;font-weight:400;color:var(--blue);letter-spacing:0">Hari ini</span>
            @endif
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @forelse($jamList as $jam)
        <tr>
          <td style="font-size:10.5px;color:var(--text-4);font-weight:600;padding:8px 10px;white-space:nowrap">
            {{ \Carbon\Carbon::parse($jam->jam_mulai)->format('H:i') }}<br>
            <span style="font-size:9px;font-weight:400">{{ \Carbon\Carbon::parse($jam->jam_selesai)->format('H:i') }}</span>
          </td>
          @foreach($hari as $h)
            @php
              $j = isset($jadwal[$h])
                ? $jadwal[$h]->first(fn($x) => $x->jam_ke === $jam->jam_ke)
                : null;
              $c = $j ? ($mapelColors[$j->mapel->kode] ?? $defaultColor) : null;
            @endphp
            <td style="{{ $hariIniDb === $h ? 'background:#F0F7FF;' : '' }}">
              @if($j)
                <div class="jd-cell" style="background:{{ $c['bg'] }};border-color:{{ $c['border'] }}">
                  <div class="jd-mapel" style="color:{{ $c['text'] }}">{{ $j->mapel->nama }}</div>
                  <div class="jd-guru">{{ $j->kelas->nama }}</div>
                  @if($j->ruangan)
                    <div style="font-size:9px;color:var(--text-4);margin-top:2px">🏫 {{ $j->ruangan }}</div>
                  @endif
                </div>
              @else
                <span class="jd-empty">—</span>
              @endif
            </td>
          @endforeach
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-4)">Belum ada jadwal yang ditetapkan</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Jadwal hari ini (detail) --}}
@php $jadwalHariIniDetail = $jadwal[$hariIniDb] ?? collect(); @endphp
@if($jadwalHariIniDetail->count())
<div class="panel">
  <div class="panel-title">Jadwal hari ini — {{ ucfirst($hariIniDb) }}</div>
  <div style="display:flex;flex-direction:column;gap:0">
    @foreach($jadwalHariIniDetail->sortBy('jam_ke') as $j)
      @php $c = $mapelColors[$j->mapel->kode] ?? $defaultColor; @endphp
      <div class="sched-i">
        <div class="s-time">{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</div>
        <div class="s-bar" style="background:{{ $c['text'] }}"></div>
        <div class="s-body">
          <div class="s-name">{{ $j->mapel->nama }} — {{ $j->kelas->nama }}</div>
          <div class="s-meta">
            {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} –
            {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
            @if($j->ruangan) · {{ $j->ruangan }} @endif
          </div>
        </div>
        <a href="{{ route('guru.kehadiran.index', ['kelas_id' => $j->kelas_id, 'mapel_id' => $j->mapel_id]) }}"
           class="btn btn-sm btn-outline">Input Absensi</a>
      </div>
    @endforeach
  </div>
</div>
@endif

@endsection
