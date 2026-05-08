@extends('layouts.admin')
@section('title','Kelas')
@section('page-title','Kelas & Tahun Ajaran')
@section('page-sub', $ta->nama_lengkap)

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  <div style="font-size:12.5px;color:var(--text-3)">
    <span style="font-weight:600;color:var(--text)">{{ $kelas->count() }}</span> kelas aktif
    · Kapasitas total <span style="font-weight:600">{{ $kelas->sum('kapasitas') }}</span> siswa
  </div>
  <a href="{{ route('admin.kelas.create') }}" class="btn btn-blue btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Tambah Kelas
  </a>
</div>

{{-- Grid per tingkat --}}
@foreach(['10','11','12'] as $tingkat)
  @php $kelasTingkat = $kelas->where('tingkat', $tingkat); @endphp
  @if($kelasTingkat->count())
  <div>
    <div class="sec-lbl">Kelas Tingkat {{ $tingkat }}</div>
    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px">
      @foreach($kelasTingkat as $k)
        @php
          $pct = $k->kapasitas > 0 ? round(($k->siswa_count / $k->kapasitas) * 100) : 0;
          $bc  = $pct >= 90 ? 'var(--red)' : ($pct >= 70 ? 'var(--orange)' : 'var(--green)');
        @endphp
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:16px;position:relative;overflow:hidden">
          <div style="position:absolute;top:0;left:0;right:0;height:3px;background:var(--blue)"></div>
          <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px">
            <div>
              <div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--text)">{{ $k->nama }}</div>
              <div style="font-size:11px;color:var(--text-4);margin-top:2px">Wali: {{ $k->waliKelas?->name ?? '—' }}</div>
            </div>
            <div style="font-family:var(--font-d);font-size:28px;font-weight:700;color:{{ $bc }}">{{ $k->siswa_count }}</div>
          </div>
          {{-- Kapasitas bar --}}
          <div style="margin-bottom:12px">
            <div style="display:flex;justify-content:space-between;font-size:10.5px;color:var(--text-3);margin-bottom:4px">
              <span>Kapasitas terisi</span>
              <span style="font-weight:600">{{ $k->siswa_count }}/{{ $k->kapasitas }}</span>
            </div>
            <div style="height:6px;background:var(--surface-3);border-radius:99px;overflow:hidden">
              <div style="height:6px;border-radius:99px;background:{{ $bc }};width:{{ $pct }}%"></div>
            </div>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between">
            <span class="chip {{ $k->is_aktif ? 'chip-green' : 'chip-gray' }}">
              {{ $k->is_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
            <div style="display:flex;gap:10px">
              <a href="{{ route('admin.kelas.edit', $k) }}" style="font-size:11.5px;color:var(--blue);font-weight:600;text-decoration:none">Edit</a>
              <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" onsubmit="return confirm('Hapus kelas {{ $k->nama }}?')">
                @csrf @method('DELETE')
                <button type="submit" style="font-size:11.5px;color:var(--red);font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif
@endforeach

@endsection
