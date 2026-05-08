@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')
@section('page-sub', 'Buat akun guru atau siswa baru')

@section('content')

<div style="max-width:560px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.pengguna.store') }}">
      @csrf

      {{-- Pilih role --}}
      <div class="form-group">
        <label>Role *</label>
        <select name="role" id="role-select" class="form-control {{ $errors->has('role') ? 'is-invalid' : '' }}" onchange="toggleRoleFields()">
          <option value="">— Pilih role —</option>
          <option value="siswa" {{ old('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
          <option value="guru"  {{ old('role') === 'guru'  ? 'selected' : '' }}>Guru</option>
        </select>
        @error('role')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      {{-- Nama --}}
      <div class="form-group">
        <label>Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name') }}"
               placeholder="Contoh: Budi Santoso"
               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      {{-- Email --}}
      <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" value="{{ old('email') }}"
               placeholder="nama@learnup.sch.id"
               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      {{-- Password --}}
      <div class="form-group">
        <label>Password *</label>
        <input type="password" name="password" placeholder="Minimal 8 karakter"
               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}">
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Konfirmasi Password *</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi password"
               class="form-control">
      </div>

      {{-- Siswa fields --}}
      <div id="siswa-fields" style="display:none">
        <div style="height:1px;background:var(--border);margin:16px 0"></div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:14px">Data Siswa</div>

        <div class="form-group">
          <label>NIS (Nomor Induk Siswa)</label>
          <input type="text" name="nis" value="{{ old('nis') }}"
                 placeholder="Contoh: 20250001"
                 class="form-control {{ $errors->has('nis') ? 'is-invalid' : '' }}">
          @error('nis')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Kelas</label>
          <select name="kelas_id" class="form-control {{ $errors->has('kelas_id') ? 'is-invalid' : '' }}">
            <option value="">— Pilih kelas —</option>
            @foreach($kelasList as $kelas)
              <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                {{ $kelas->nama }} ({{ $kelas->tingkat }})
              </option>
            @endforeach
          </select>
          @error('kelas_id')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Guru fields --}}
      <div id="guru-fields" style="display:none">
        <div style="height:1px;background:var(--border);margin:16px 0"></div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:14px">Data Guru</div>

        <div class="form-group">
          <label>NIP</label>
          <input type="text" name="nip" value="{{ old('nip') }}"
                 placeholder="Nomor Induk Pegawai"
                 class="form-control {{ $errors->has('nip') ? 'is-invalid' : '' }}">
          @error('nip')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div style="display:flex;gap:10px;margin-top:20px">
        <button type="submit" class="btn btn-blue">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Simpan Pengguna
        </button>
        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
function toggleRoleFields() {
  const role = document.getElementById('role-select').value;
  document.getElementById('siswa-fields').style.display = role === 'siswa' ? 'block' : 'none';
  document.getElementById('guru-fields').style.display  = role === 'guru'  ? 'block' : 'none';
}
// Trigger on load if old input exists
document.addEventListener('DOMContentLoaded', toggleRoleFields);
</script>
@endpush
