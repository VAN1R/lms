@extends('layouts.guru')

@section('title', 'Manajemen Tugas')
@section('page-title', 'Manajemen Tugas')
@section('page-sub', 'Tugas, ulangan & ujian')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  <div style="display:flex;gap:6px">
    <a href="?status=semua"  class="btn btn-sm {{ !request('status') || request('status') === 'semua' ? 'btn-green' : 'btn-outline' }}">Semua</a>
    <a href="?status=aktif"  class="btn btn-sm {{ request('status') === 'aktif'  ? 'btn-green' : 'btn-outline' }}">Aktif</a>
    <a href="?status=draft"  class="btn btn-sm {{ request('status') === 'draft'  ? 'btn-green' : 'btn-outline' }}">Draft</a>
    <a href="?status=selesai"class="btn btn-sm {{ request('status') === 'selesai'? 'btn-green' : 'btn-outline' }}">Selesai</a>
  </div>
  <a href="{{ route('guru.tugas.create') }}" class="btn btn-green btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Buat Tugas
  </a>
</div>

{{-- Tabel daftar tugas --}}
<div class="panel" style="padding:0;overflow:hidden">
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Tugas</th>
        <th>Mapel</th>
        <th>Tipe</th>
        <th>Deadline</th>
        <th style="text-align:center">Dikumpul</th>
        <th style="text-align:center">Belum Dinilai</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($tugas as $t)
        @php
          $tipeClass = match($t->tipe) {
            'ulangan' => 'chip-orange',
            'ujian'   => 'chip-red',
            default   => 'chip-blue',
          };
          $statusClass = match($t->status) {
            'aktif'   => 'chip-green',
            'draft'   => 'chip-gray',
            'selesai' => 'chip-blue',
            default   => 'chip-gray',
          };
          $lewat = $t->deadline->isPast() && $t->status === 'aktif';
        @endphp
        <tr>
          <td>
            <div style="font-weight:600;font-size:12.5px">{{ $t->judul }}</div>
            @if($t->deskripsi)
              <div style="font-size:10.5px;color:var(--text-4)">{{ Str::limit($t->deskripsi, 50) }}</div>
            @endif
          </td>
          <td><span class="chip chip-gray">{{ $t->mapel->kode }}</span></td>
          <td><span class="chip {{ $tipeClass }}">{{ ucfirst($t->tipe) }}</span></td>
          <td>
            <div style="font-size:12px;font-weight:{{ $lewat ? '700' : '400' }};color:{{ $lewat ? 'var(--red)' : 'var(--text-2)' }}">
              {{ $t->deadline->format('d M Y') }}
            </div>
            <div style="font-size:10px;color:var(--text-4)">{{ $t->deadline->diffForHumans() }}</div>
          </td>
          <td style="text-align:center">
            <span class="grade-num" style="font-size:14px">{{ $t->total_kumpul }}</span>
          </td>
          <td style="text-align:center">
            @if($t->belum_dinilai > 0)
              <span class="chip chip-orange">{{ $t->belum_dinilai }}</span>
            @else
              <span class="chip chip-green">✓</span>
            @endif
          </td>
          <td><span class="chip {{ $statusClass }}">{{ ucfirst($t->status) }}</span></td>
          <td>
            <div style="display:flex;gap:8px;align-items:center">
              <a href="{{ route('guru.tugas.show', $t) }}" style="font-size:11px;color:var(--blue);font-weight:600;text-decoration:none">Lihat</a>
              <form method="POST" action="{{ route('guru.tugas.destroy', $t) }}" onsubmit="return confirm('Hapus tugas ini?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" style="font-size:11px;color:var(--red);font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:40px;color:var(--text-4)">
            Belum ada tugas.
            <a href="{{ route('guru.tugas.create') }}" style="color:var(--green);font-weight:600">Buat sekarang →</a>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($tugas->hasPages())
  <div style="display:flex;justify-content:flex-end">{{ $tugas->links() }}</div>
@endif

@endsection
