@extends('layouts.admin')
@section('title','Pengumuman')
@section('page-title','Pengumuman')

@section('content')

<div style="display:flex;justify-content:flex-end">
  <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-blue btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Buat Pengumuman
  </a>
</div>

<div class="panel" style="padding:0;overflow:hidden">
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Prioritas</th>
        <th>Target</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pengumuman as $p)
        @php
          $pClass = match($p->prioritas) { 'urgent'=>'chip-red', 'penting'=>'chip-orange', default=>'chip-blue' };
        @endphp
        <tr>
          <td>
            <div style="font-weight:600;font-size:12.5px">{{ $p->judul }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">{{ Str::limit($p->isi, 60) }}</div>
          </td>
          <td><span class="chip {{ $pClass }}">{{ ucfirst($p->prioritas) }}</span></td>
          <td><span class="chip chip-gray">{{ ucfirst($p->target_role) }}</span></td>
          <td style="font-size:11.5px;color:var(--text-3)">{{ $p->created_at->format('d M Y') }}</td>
          <td>
            @if($p->published_at)
              <span class="chip chip-green">Diterbitkan</span>
            @else
              <span class="chip chip-gray">Draft</span>
            @endif
          </td>
          <td>
            <div style="display:flex;gap:10px">
              <a href="{{ route('admin.pengumuman.edit', $p) }}" style="font-size:11.5px;color:var(--blue);font-weight:600;text-decoration:none">Edit</a>
              <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="font-size:11.5px;color:var(--red);font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-4)">Belum ada pengumuman</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($pengumuman->hasPages())
  <div style="display:flex;justify-content:flex-end">{{ $pengumuman->links() }}</div>
@endif

@endsection
