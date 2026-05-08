@extends('layouts.siswa')
@section('title', 'Jadwal')
@section('page-title', 'Jadwal Pelajaran')
@section('page-sub', auth()->user()->profilSiswa?->kelas?->nama ?? '')

@section('content')

@php
  $mapelColors = [
    'MTK'=>['bg'=>'var(--blue-l)','border'=>'var(--blue-b)','text'=>'var(--blue-d)'],
    'FIS'=>['bg'=>'var(--orange-l)','border'=>'var(--orange-b)','text'=>'#92400E'],
    'KIM'=>['bg'=>'var(--purple-l)','border'=>'var(--purple-b)','text'=>'var(--purple-d)'],
    'BIO'=>['bg'=>'var(--green-l)','border'=>'var(--green-b)','text'=>'var(--green-d)'],
    'BIN'=>['bg'=>'var(--pink-l)','border'=>'#FBCFE8','text'=>'#9D174D'],
    'BIG'=>['bg'=>'var(--teal-l)','border'=>'#A5F3FC','text'=>'#0E7490'],
    'INF'=>['bg'=>'var(--blue-l)','border'=>'var(--blue-b)','text'=>'var(--blue-d)'],
  ];
  $def = ['bg'=>'var(--surface-3)','border'=>'var(--border)','text'=>'var(--text-2)'];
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
      <div class="st-lbl">Mata Pelajaran</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6"/></svg></div>
    </div>
    <div class="st-val">{{ collect($jadwal)->flatten()->pluck('mapel_id')->unique()->count() }}</div>
    <div class="st-sub">Mapel berbeda</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Hari Sekolah</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M1 7h14"/></svg></div>
    </div>
    <div class="st-val">{{ collect($jadwal)->keys()->count() }}</div>
    <div class="st-sub">Dari 6 hari</div>
  </div>
</div>

{{-- Grid mingguan --}}
<div class="panel" style="overflow-x:auto">
  <div class="panel-title" style="margin-bottom:16px">Jadwal Mingguan</div>
  <table class="jadwal-grid">
    <thead>
      <tr>
        <th style="text-align:left;padding-left:10px;width:80px">Jam</th>
        @foreach($hari as $h)
          <th style="{{ $hariIniDb === $h ? 'background:var(--blue-l)!important;color:var(--blue-d)!important;' : '' }}">
            {{ ucfirst($h) }}
            @if($hariIniDb === $h)<span style="font-size:8px;display:block;color:var(--blue);font-weight:400">Hari ini</span>@endif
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
              $j = isset($jadwal[$h]) ? $jadwal[$h]->first(fn($x) => $x->jam_ke === $jam->jam_ke) : null;
              $c = $j ? ($mapelColors[$j->mapel->kode] ?? $def) : null;
            @endphp
            <td style="{{ $hariIniDb === $h ? 'background:#F0F7FF;' : '' }}">
              @if($j)
                <div class="jd-cell" style="background:{{ $c['bg'] }};border-color:{{ $c['border'] }}">
                  <div class="jd-mapel" style="color:{{ $c['text'] }}">{{ $j->mapel->nama }}</div>
                  <div class="jd-guru" style="color:{{ $c['text'] }};opacity:0.7">{{ explode(' ', $j->guru->name)[0] }}</div>
                  @if($j->ruangan)
                    <div style="font-size:8.5px;opacity:0.6;margin-top:2px">{{ $j->ruangan }}</div>
                  @endif
                </div>
              @else
                <span style="color:var(--border);font-size:12px">—</span>
              @endif
            </td>
          @endforeach
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-4)">Jadwal belum tersedia</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Jadwal hari ini --}}
@if($jadwalHariIni->count())
<div class="panel">
  <div class="panel-title">Hari ini — {{ ucfirst($hariIniDb) }}</div>
  @php $now = now(); @endphp
  @foreach($jadwalHariIni as $j)
    @php
      $mulai   = \Carbon\Carbon::parse($j->jam_mulai);
      $selesai = \Carbon\Carbon::parse($j->jam_selesai);
      $sedang  = $now->between($mulai, $selesai);
      $lewat   = $now->gt($selesai);
      $c       = $mapelColors[$j->mapel->kode] ?? $def;
      $tagBg   = $sedang ? 'var(--orange-l)' : ($lewat ? 'var(--green-l)' : 'var(--surface-3)');
      $tagCol  = $sedang ? '#92400E' : ($lewat ? 'var(--green-d)' : 'var(--text-4)');
      $tagBd   = $sedang ? 'var(--orange-b)' : ($lewat ? 'var(--green-b)' : 'var(--border)');
      $tag     = $sedang ? '▶ Sedang berlangsung' : ($lewat ? '✓ Selesai' : 'Belum mulai');
    @endphp
    <div class="sched-i">
      <div class="s-time" style="color:{{ $sedang ? 'var(--orange)' : 'var(--text-4)' }};font-weight:{{ $sedang ? '700' : '500' }}">
        {{ $mulai->format('H:i') }}
      </div>
      <div class="s-bar" style="background:{{ $c['text'] }}"></div>
      <div class="s-body">
        <div class="s-name" style="font-weight:{{ $sedang ? '700' : '500' }}">{{ $j->mapel->nama }}</div>
        <div class="s-meta">{{ $j->guru->name }} · {{ $j->ruangan ?? 'R. Kelas' }}</div>
      </div>
      <span class="s-tag" style="background:{{ $tagBg }};color:{{ $tagCol }};border:1px solid {{ $tagBd }}">
        {{ $tag }}
      </span>
    </div>
  @endforeach
</div>
@endif

@endsection
