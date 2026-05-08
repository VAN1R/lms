@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')
@section('page-sub', 'Perbarui data ' . $pengguna->name)

@section('content')

<div style="max-width:560px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}">
      @csrf @method('PUT')

      {{-- Role info (read only) --}}
      <div class="form-group">
        <label>Role</label>
        <div style="display:flex;align-items:center;gap:8px;padding:9px 12px;background:var(--surface-3);border:1.5px solid var(--border);border-radius:var(--radius)">
          <span class="chip {{ $pengguna->isAdmin() ? 'chip-red' : ($pengguna->isGuru() ? 'chip-green' : 'chip-blue') }}">
            {{ ucfirst($pengguna->role) }}
          </span>
          <span style="font-size:12px;color:var(--text-3)">Role tidak dapat diubah</span>
        </div>
      </div>

      <div class="form-group">
        <label>Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $pengguna->name) }}"
               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" value="{{ old('email', $pengguna->email) }}"
               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Password Baru <span style="font-weight:400;color:var(--text-4)">(kosongkan jika tidak diganti)</span></label>
        <input type="password" name="password" placeholder="Minimal 8 karakter"
               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}">
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div>

      {{-- Siswa extra --}}
      @if($pengguna->isSiswa())
        <div style="height:1px;background:var(--border);margin:16px 0"></div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:14px">Data Siswa</div>

        <div class="form-group">
          <label>NIS</label>
          <input type="text" name="nis" value="{{ old('nis', $pengguna->profilSiswa?->nis) }}"
                 class="form-control {{ $errors->has('nis') ? 'is-invalid' : '' }}">
          @error('nis')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Kelas</label>
          <select name="kelas_id" class="form-control">
            <option value="">— Pilih kelas —</option>
            @foreach($kelasList as $kelas)
              <option value="{{ $kelas->id }}" {{ old('kelas_id', $pengguna->profilSiswa?->kelas_id) == $kelas->id ? 'selected' : '' }}>
                {{ $kelas->nama }}
              </option>
            @endforeach
          </select>
        </div>
      @endif

      {{-- Guru extra --}}
      @if($pengguna->isGuru())
        <div style="height:1px;background:var(--border);margin:16px 0"></div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:14px">Data Guru</div>

        <div class="form-group">
          <label>NIP</label>
          <input type="text" name="nip" value="{{ old('nip', $pengguna->profilGuru?->nip) }}"
                 class="form-control {{ $errors->has('nip') ? 'is-invalid' : '' }}">
          @error('nip')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      @endif

      <div style="display:flex;gap:10px;margin-top:20px">
        <button type="submit" class="btn btn-blue">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Simpan Perubahan
        </button>
        <a href="{{ route('admin.pengguna.index', ['role' => $pengguna->role]) }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>

@endsection
