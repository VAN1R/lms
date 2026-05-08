@extends('layouts.admin')
@section('title','Detail Kehadiran')
@section('page-title','Detail Kehadiran')
@section('page-sub', 'Kelas '.$kelas->nama.' — '.\Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('D MMMM Y'))

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  <div style="display:flex;gap:8px;align-items:center">
    <a href="{{ route('admin.kehadiran.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
    <form method="GET">
      <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" style="font-size:12px;padding:6px 10px;width:auto" onchange="this.form.submit()">
    </form>
  </div>
  <a href="{{ route('admin.kehadiran.show', $kelas).'?tanggal='.$tanggal.'&export=1' }}"
     class="btn btn-outline btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
    Export
  </a>
</div>

<div class="panel" style="padding:0;overflow:hidden">
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Siswa</th>
        <th>NIS</th>
        <th>Mapel</th>
        <th style="text-align:center">Status</th>
        <th>Keterangan</th>
        <th>Dicatat oleh</th>
      </tr>
    </thead>
    <tbody>
      @forelse($kehadiran as $k)
        @php
          $chip = match($k->status) {
            'hadir' => 'chip-green',
            'sakit' => 'chip-orange',
            'izin'  => 'chip-blue',
            'alpha' => 'chip-red',
            default => 'chip-gray',
          };
        @endphp
        <tr>
          <td style="font-weight:600">{{ $k->siswa->name }}</td>
          <td style="font-size:11.5px;color:var(--text-3)">{{ $k->siswa->profilSiswa?->nis ?? '—' }}</td>
          <td>{{ $k->mapel?->nama ?? '—' }}</td>
          <td style="text-align:center">
            <span class="chip {{ $chip }}">{{ ucfirst($k->status) }}</span>
          </td>
          <td style="font-size:12px;color:var(--text-3)">{{ $k->keterangan ?? '—' }}</td>
          <td style="font-size:11.5px;color:var(--text-4)">{{ $k->dicatatOleh?->name ?? '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-4)">Belum ada data kehadiran untuk tanggal ini</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
