@extends('layouts.admin')
@section('title','Edit Kelas')
@section('page-title','Edit Kelas')
@section('page-sub', $kelas->nama)

@section('content')
<div style="max-width:480px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.kelas.update', $kelas) }}">
      @csrf @method('PUT')
      <div class="form-group">
        <label>Nama Kelas *</label>
        <input type="text" name="nama" value="{{ old('nama', $kelas->nama) }}" class="form-control">
      </div>
      <div class="form-group">
        <label>Tingkat *</label>
        <select name="tingkat" class="form-control">
          @foreach(['10','11','12'] as $t)
            <option value="{{ $t }}" {{ old('tingkat', $kelas->tingkat) === $t ? 'selected' : '' }}>Kelas {{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Wali Kelas</label>
        <select name="wali_kelas_id" class="form-control">
          <option value="">— Tidak ada —</option>
          @foreach($guruList as $g)
            <option value="{{ $g->id }}" {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Kapasitas</label>
        <input type="number" name="kapasitas" value="{{ old('kapasitas', $kelas->kapasitas) }}" min="1" max="50" class="form-control" style="max-width:120px">
      </div>
      <div style="display:flex;gap:10px;margin-top:18px">
        <button type="submit" class="btn btn-blue">Simpan Perubahan</button>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
