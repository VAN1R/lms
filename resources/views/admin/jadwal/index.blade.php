@extends('layouts.admin')
@section('title','Jadwal Pelajaran')
@section('page-title','Jadwal Pelajaran')
@section('page-sub', $ta->nama_lengkap)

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

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  {{-- Filter kelas --}}
  <div style="display:flex;gap:6px;flex-wrap:wrap">
    @foreach($kelasList as $k)
      <a href="?kelas_id={{ $k->id }}"
         class="btn btn-sm {{ $selected?->id === $k->id ? 'btn-blue' : 'btn-outline' }}">
        {{ $k->nama }}
      </a>
    @endforeach
  </div>
  <a href="{{ route('admin.jadwal.create') }}" class="btn btn-blue btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Tambah Jadwal
  </a>
</div>

@if($selected)
<div class="panel" style="overflow-x:auto">
  <div class="panel-title" style="margin-bottom:16px">
    Jadwal Kelas {{ $selected->nama }}
    <span style="font-size:11px;color:var(--text-4);font-weight:400">
      Wali: {{ $selected->waliKelas?->name ?? '—' }}
    </span>
  </div>

  <table class="jadwal-grid">
    <thead>
      <tr>
        <th style="text-align:left;padding-left:10px;width:80px">Jam</th>
        @foreach($hari as $h)
          <th>{{ ucfirst($h) }}</th>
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
            <td>
              @if($j)
                <div class="jd-cell" style="background:{{ $c['bg'] }};border-color:{{ $c['border'] }}">
                  <div class="jd-mapel" style="color:{{ $c['text'] }}">{{ $j->mapel->nama }}</div>
                  <div class="jd-guru">{{ explode(' ', $j->guru->name)[0] }}</div>
                  @if($j->ruangan)
                    <div style="font-size:8.5px;color:var(--text-4);margin-top:1px">{{ $j->ruangan }}</div>
                  @endif
                  <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="font-size:8px;color:var(--red);background:none;border:none;cursor:pointer;padding:0;margin-top:3px;font-family:var(--font)">✕ Hapus</button>
                  </form>
                </div>
              @else
                <span style="color:var(--border);font-size:12px">—</span>
              @endif
            </td>
          @endforeach
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--text-4)">Belum ada jadwal untuk kelas ini</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@else
  <div class="panel">
    <div class="empty">
      <svg viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
      <div>Pilih kelas di atas untuk melihat jadwal</div>
    </div>
  </div>
@endif

@endsection
