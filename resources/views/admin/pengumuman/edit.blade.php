@extends('layouts.admin')
@section('title','Edit Pengumuman')
@section('page-title','Edit Pengumuman')
@section('page-sub', $pengumuman->judul)

@section('content')
<div style="max-width:600px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}">
      @csrf @method('PUT')
      <div class="form-group">
        <label>Judul *</label>
        <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul) }}" class="form-control">
      </div>
      <div class="form-group">
        <label>Isi Pengumuman *</label>
        <textarea name="isi" rows="5" class="form-control" style="resize:vertical">{{ old('isi', $pengumuman->isi) }}</textarea>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group">
          <label>Prioritas</label>
          <select name="prioritas" class="form-control">
            @foreach(['normal','penting','urgent'] as $p)
              <option value="{{ $p }}" {{ old('prioritas', $pengumuman->prioritas) === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Target Penerima</label>
          <select name="target_role" class="form-control">
            @foreach(['semua'=>'Semua','guru'=>'Guru saja','siswa'=>'Siswa saja'] as $v => $l)
              <option value="{{ $v }}" {{ old('target_role', $pengumuman->target_role) === $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" name="publish" class="btn btn-blue">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          {{ $pengumuman->published_at ? 'Simpan Perubahan' : 'Terbitkan' }}
        </button>
        <button type="submit" class="btn btn-outline">Simpan Draft</button>
        <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
