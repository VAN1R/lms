@extends('layouts.admin')
@section('title','Tambah Kelas')
@section('page-title','Tambah Kelas')

@section('content')
<div style="max-width:480px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.kelas.store') }}">
      @csrf
      <div class="form-group">
        <label>Nama Kelas *</label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: 10A, 11B, 12C"
               class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}">
        @error('nama')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Tingkat *</label>
        <select name="tingkat" class="form-control">
          @foreach(['10','11','12'] as $t)
            <option value="{{ $t }}" {{ old('tingkat') === $t ? 'selected' : '' }}>Kelas {{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Wali Kelas</label>
        <select name="wali_kelas_id" class="form-control">
          <option value="">— Pilih guru wali kelas —</option>
          @foreach($guruList as $g)
            <option value="{{ $g->id }}" {{ old('wali_kelas_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Kapasitas Siswa</label>
        <input type="number" name="kapasitas" value="{{ old('kapasitas', 36) }}" min="1" max="50" class="form-control" style="max-width:120px">
      </div>
      <div style="display:flex;gap:10px;margin-top:18px">
        <button type="submit" class="btn btn-blue">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg> Simpan Kelas
        </button>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
