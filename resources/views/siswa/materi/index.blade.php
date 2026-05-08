@extends('layouts.siswa')
@section('title', 'Materi')
@section('page-title', 'Materi Pembelajaran')
@section('page-sub', 'Modul & bahan ajar')

@section('content')

{{-- Stat bar --}}
<div style="display:flex;align-items:center;gap:16px;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:14px 20px">
  @php
    $pct = $totalMateri > 0 ? round(($sudahBaca / $totalMateri) * 100) : 0;
  @endphp
  <div style="flex:1">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
      <div style="font-size:12px;font-weight:600;color:var(--text)">Progress membaca</div>
      <div style="font-size:11px;color:var(--text-4)">{{ $sudahBaca }} / {{ $totalMateri }} materi</div>
    </div>
    <div style="height:8px;background:var(--surface-3);border-radius:99px;overflow:hidden">
      <div style="height:8px;border-radius:99px;background:var(--blue);width:{{ $pct }}%;transition:width 0.4s ease"></div>
    </div>
  </div>
  <div style="font-family:var(--font-d);font-size:24px;font-weight:700;color:var(--blue);min-width:48px;text-align:right">{{ $pct }}%</div>
</div>

{{-- Filter --}}
<div style="display:flex;gap:6px;flex-wrap:wrap">
  <a href="?filter=semua" class="btn btn-sm {{ !request('filter') || request('filter') === 'semua' ? 'btn-blue' : 'btn-outline' }}">Semua</a>
  <a href="?filter=baru"  class="btn btn-sm {{ request('filter') === 'baru' ? 'btn-blue' : 'btn-outline' }}">Belum Dibaca</a>
  <a href="?filter=baca"  class="btn btn-sm {{ request('filter') === 'baca' ? 'btn-blue' : 'btn-outline' }}">Sudah Dibaca</a>
</div>

{{-- Grid materi --}}
@if($materi->count())
  <div class="mapel-grid">
    @foreach($materi as $m)
      @php
        $sudahBacaItem = $m->progress->isNotEmpty();
        $warna = $m->mapel->warna ?? '#3B82F6';
      @endphp
      <a href="{{ route('siswa.materi.show', $m) }}" class="mapel-card">
        <div style="height:3px;background:{{ $warna }};border-radius:3px;margin:-1px -1px 8px;width:calc(100% + 2px)"></div>
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
          <div class="mapel-icon" style="background:{{ $warna }}22;color:{{ $warna }}">
            <svg viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          </div>
          @if($sudahBacaItem)
            <span class="chip chip-green" style="font-size:9.5px">✓ Dibaca</span>
          @else
            <span class="chip chip-blue" style="font-size:9.5px">Baru</span>
          @endif
        </div>
        <div class="mapel-name">{{ $m->judul }}</div>
        <div class="mapel-guru">{{ $m->mapel->nama }}</div>
        <div style="font-size:10.5px;color:var(--text-4)">{{ $m->guru->name }}</div>
        @if($m->deskripsi)
          <div style="font-size:11px;color:var(--text-3);line-height:1.4;margin-top:2px">{{ Str::limit($m->deskripsi, 60) }}</div>
        @endif
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:8px;border-top:1px solid var(--border)">
          <span style="font-size:10.5px;color:var(--text-4)">Bab {{ $m->urutan }}</span>
          <span style="font-size:10.5px;color:var(--text-4)">{{ $m->files->count() }} file</span>
        </div>
      </a>
    @endforeach
  </div>
  <div style="display:flex;justify-content:flex-end">{{ $materi->links() }}</div>
@else
  <div class="panel">
    <div class="empty">
      <svg viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      <div>Belum ada materi yang tersedia</div>
    </div>
  </div>
@endif

@endsection
