@extends('layouts.guru')

@section('title', 'Materi Pembelajaran')
@section('page-title', 'Materi Pembelajaran')
@section('page-sub', 'Modul & bahan ajar')

@section('content')

{{-- Toolbar --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  <div style="display:flex;gap:6px">
    <a href="?filter=semua" class="btn btn-sm {{ !request('filter') || request('filter') === 'semua' ? 'btn-green' : 'btn-outline' }}">Semua</a>
    <a href="?filter=aktif"  class="btn btn-sm {{ request('filter') === 'aktif' ? 'btn-green' : 'btn-outline' }}">Aktif</a>
    <a href="?filter=draft"  class="btn btn-sm {{ request('filter') === 'draft' ? 'btn-green' : 'btn-outline' }}">Draft</a>
  </div>
  <a href="{{ route('guru.materi.create') }}" class="btn btn-green btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Upload Materi
  </a>
</div>

{{-- Stat cards --}}
<div class="stats stats-3">
  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Total Materi</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6M5 11h4"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['total'] }}</div>
    <div class="st-sub">Semua modul</div>
  </div>
  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Aktif / Diterbitkan</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['aktif'] }}</div>
    <div class="st-sub">Siswa dapat melihat</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Draft</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M3 8h10M8 3v10"/><circle cx="8" cy="8" r="6"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['draft'] }}</div>
    <div class="st-sub">Belum diterbitkan</div>
  </div>
</div>

{{-- Daftar materi --}}
@if($materi->count())
  <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px">
    @foreach($materi as $m)
      @php
        $statusClass = match($m->status) {
          'aktif'   => 'chip-green',
          'draft'   => 'chip-gray',
          'selesai' => 'chip-blue',
          default   => 'chip-gray',
        };
        $mapelColor = $m->mapel->warna ?? '#3B82F6';
      @endphp
      <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;display:flex;flex-direction:column">
        {{-- Top accent --}}
        <div style="height:4px;background:{{ $mapelColor }}"></div>
        <div style="padding:15px;flex:1;display:flex;flex-direction:column;gap:8px">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
            <div style="flex:1">
              <div style="font-size:13px;font-weight:700;color:var(--text);line-height:1.3;margin-bottom:3px">{{ $m->judul }}</div>
              <div style="font-size:10.5px;color:var(--text-4)">{{ $m->mapel->nama }}</div>
            </div>
            <span class="chip {{ $statusClass }}">{{ ucfirst($m->status) }}</span>
          </div>
          @if($m->deskripsi)
            <div style="font-size:11.5px;color:var(--text-3);line-height:1.5">{{ Str::limit($m->deskripsi, 80) }}</div>
          @endif
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            @foreach($m->kelas->take(3) as $k)
              <span class="chip chip-blue" style="font-size:9.5px">{{ $k->nama }}</span>
            @endforeach
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:8px;border-top:1px solid var(--border)">
            <span style="font-size:10.5px;color:var(--text-4)">{{ $m->created_at->format('d M Y') }}</span>
            <div style="display:flex;gap:10px">
              <a href="{{ route('guru.materi.show', $m) }}" style="font-size:11.5px;color:var(--blue);font-weight:600;text-decoration:none">Lihat</a>
              <form method="POST" action="{{ route('guru.materi.destroy', $m) }}" onsubmit="return confirm('Hapus materi ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="font-size:11.5px;color:var(--red);font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div style="display:flex;justify-content:flex-end">{{ $materi->links() }}</div>
@else
  <div class="panel">
    <div class="empty">
      <svg viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      <div>Belum ada materi. Mulai upload sekarang!</div>
      <a href="{{ route('guru.materi.create') }}" class="btn btn-green btn-sm" style="margin-top:12px">+ Upload Materi</a>
    </div>
  </div>
@endif

@endsection
