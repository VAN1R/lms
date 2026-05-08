@extends('layouts.admin')
@section('title','Buat Pengumuman')
@section('page-title','Buat Pengumuman')

@section('content')
<div style="max-width:600px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.pengumuman.store') }}">
      @csrf
      <div class="form-group">
        <label>Judul *</label>
        <input type="text" name="judul" value="{{ old('judul') }}"
               placeholder="Judul pengumuman..."
               class="form-control {{ $errors->has('judul') ? 'is-invalid' : '' }}">
        @error('judul')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Isi Pengumuman *</label>
        <textarea name="isi" rows="5" placeholder="Tulis isi pengumuman di sini..."
                  class="form-control {{ $errors->has('isi') ? 'is-invalid' : '' }}"
                  style="resize:vertical">{{ old('isi') }}</textarea>
        @error('isi')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group">
          <label>Prioritas</label>
          <select name="prioritas" class="form-control">
            <option value="normal"  {{ old('prioritas') === 'normal'  ? 'selected' : '' }}>Normal</option>
            <option value="penting" {{ old('prioritas') === 'penting' ? 'selected' : '' }}>Penting</option>
            <option value="urgent"  {{ old('prioritas') === 'urgent'  ? 'selected' : '' }}>Urgent</option>
          </select>
        </div>
        <div class="form-group">
          <label>Target Penerima</label>
          <select name="target_role" class="form-control">
            <option value="semua" {{ old('target_role') === 'semua' ? 'selected' : '' }}>Semua (Guru & Siswa)</option>
            <option value="guru"  {{ old('target_role') === 'guru'  ? 'selected' : '' }}>Guru saja</option>
            <option value="siswa" {{ old('target_role') === 'siswa' ? 'selected' : '' }}>Siswa saja</option>
          </select>
        </div>
      </div>
      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" name="publish" class="btn btn-blue">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Terbitkan Sekarang
        </button>
        <button type="submit" class="btn btn-outline">Simpan Draft</button>
        <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
