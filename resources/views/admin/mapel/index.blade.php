@extends('layouts.admin')
@section('title','Mata Pelajaran')
@section('page-title','Mata Pelajaran')

@section('content')
<div style="display:flex;justify-content:flex-end">
  <a href="{{ route('admin.mapel.create') }}" class="btn btn-blue btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Tambah Mapel
  </a>
</div>

<div class="panel" style="padding:0;overflow:hidden">
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Mata Pelajaran</th>
        <th>Kode</th>
        <th style="text-align:center">KKM</th>
        <th>Warna</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($mapel as $m)
        <tr>
          <td style="font-weight:600">{{ $m->nama }}</td>
          <td>
            <span style="font-size:11px;font-weight:700;padding:2px 10px;border-radius:8px;background:{{ $m->warna }}22;color:{{ $m->warna }}">
              {{ $m->kode }}
            </span>
          </td>
          <td style="text-align:center;font-family:var(--font-d);font-weight:700">{{ $m->kkm }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div style="width:20px;height:20px;border-radius:6px;background:{{ $m->warna }};flex-shrink:0"></div>
              <span style="font-size:11.5px;color:var(--text-3)">{{ $m->warna }}</span>
            </div>
          </td>
          <td>
            <span class="chip {{ $m->is_aktif ? 'chip-green' : 'chip-gray' }}">
              {{ $m->is_aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td>
            <div style="display:flex;gap:10px">
              <a href="{{ route('admin.mapel.edit', $m) }}" style="font-size:11.5px;color:var(--blue);font-weight:600;text-decoration:none">Edit</a>
              <form method="POST" action="{{ route('admin.mapel.destroy', $m) }}" onsubmit="return confirm('Nonaktifkan mapel {{ $m->nama }}?')">
                @csrf @method('DELETE')
                <button type="submit" style="font-size:11.5px;color:var(--orange);font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">
                  {{ $m->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-4)">Belum ada mata pelajaran</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
