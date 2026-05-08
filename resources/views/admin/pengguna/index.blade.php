@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('page-sub', 'Kelola akun guru & siswa')

@section('content')

{{-- Toolbar --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  {{-- Tab filter role --}}
  <div style="display:flex;gap:6px">
    <a href="{{ route('admin.pengguna.index', ['role'=>'siswa']) }}"
       class="btn btn-sm {{ $role === 'siswa' ? 'btn-blue' : 'btn-outline' }}">
      Siswa
      <span class="chip {{ $role === 'siswa' ? '' : 'chip-gray' }}" style="{{ $role === 'siswa' ? 'background:rgba(255,255,255,0.2);color:#fff' : '' }}">
        {{ \App\Models\User::where('role','siswa')->count() }}
      </span>
    </a>
    <a href="{{ route('admin.pengguna.index', ['role'=>'guru']) }}"
       class="btn btn-sm {{ $role === 'guru' ? 'btn-blue' : 'btn-outline' }}">
      Guru
      <span class="chip {{ $role === 'guru' ? '' : 'chip-gray' }}" style="{{ $role === 'guru' ? 'background:rgba(255,255,255,0.2);color:#fff' : '' }}">
        {{ \App\Models\User::where('role','guru')->count() }}
      </span>
    </a>
  </div>
  <a href="{{ route('admin.pengguna.create') }}" class="btn btn-blue btn-sm">
    <svg viewBox="0 0 16 16"><path d="M8 3v10M3 8h10"/></svg>
    Tambah {{ ucfirst($role) }}
  </a>
</div>

{{-- Table --}}
<div class="panel" style="padding:0;overflow:hidden">
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Email</th>
        @if($role === 'siswa')
          <th>NIS</th>
          <th>Kelas</th>
        @else
          <th>NIP</th>
        @endif
        <th>Status</th>
        <th>Bergabung</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
        @php
          $colors = ['#3B82F6','#10B981','#8B5CF6','#F59E0B','#EC4899','#EF4444','#06B6D4'];
          $c = $colors[$user->id % count($colors)];
        @endphp
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:9px">
              <div class="av av-sm" style="background:{{ $c }}">{{ $user->initials }}</div>
              <div style="font-weight:600;font-size:12.5px">{{ $user->name }}</div>
            </div>
          </td>
          <td style="color:var(--text-3);font-size:12px">{{ $user->email }}</td>
          @if($role === 'siswa')
            <td style="font-size:12px">{{ $user->profilSiswa?->nis ?? '—' }}</td>
            <td>
              @if($user->profilSiswa?->kelas)
                <span class="chip chip-blue">{{ $user->profilSiswa->kelas->nama }}</span>
              @else
                <span style="color:var(--text-4);font-size:12px">Belum ada kelas</span>
              @endif
            </td>
          @else
            <td style="font-size:12px">{{ $user->profilGuru?->nip ?? '—' }}</td>
          @endif
          <td>
            @if($user->is_active)
              <span class="chip chip-green">Aktif</span>
            @else
              <span class="chip chip-red">Nonaktif</span>
            @endif
          </td>
          <td style="font-size:11.5px;color:var(--text-3)">{{ $user->created_at->format('d M Y') }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <a href="{{ route('admin.pengguna.edit', $user) }}"
                 style="font-size:11px;color:var(--blue);font-weight:600;text-decoration:none">Edit</a>

              <form method="POST" action="{{ route('admin.pengguna.toggle-aktif', $user) }}" style="display:inline">
                @csrf
                <button type="submit"
                        style="font-size:11px;color:{{ $user->is_active ? 'var(--orange)' : 'var(--green)' }};font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">
                  {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
              </form>

              <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}" style="display:inline"
                    onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                @csrf @method('DELETE')
                <button type="submit"
                        style="font-size:11px;color:var(--red);font-weight:600;background:none;border:none;cursor:pointer;font-family:var(--font);padding:0">
                  Hapus
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" style="text-align:center;padding:40px;color:var(--text-4)">
            Belum ada data {{ $role }}.
            <a href="{{ route('admin.pengguna.create') }}" style="color:var(--blue);font-weight:600">Tambah sekarang →</a>
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Pagination --}}
@if($users->hasPages())
  <div style="display:flex;justify-content:flex-end">
    {{ $users->links() }}
  </div>
@endif

@endsection
