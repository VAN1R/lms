@extends('layouts.admin')
@section('title','Tambah Jadwal')
@section('page-title','Tambah Jadwal')

@section('content')
<div style="max-width:560px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.jadwal.store') }}">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group">
          <label>Kelas *</label>
          <select name="kelas_id" class="form-control {{ $errors->has('kelas_id') ? 'is-invalid' : '' }}">
            <option value="">— Pilih kelas —</option>
            @foreach($kelasList as $k)
              <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Mata Pelajaran *</label>
          <select name="mapel_id" class="form-control {{ $errors->has('mapel_id') ? 'is-invalid' : '' }}">
            <option value="">— Pilih mapel —</option>
            @foreach($mapelList as $m)
              <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Guru Pengampu *</label>
        <select name="guru_id" class="form-control {{ $errors->has('guru_id') ? 'is-invalid' : '' }}">
          <option value="">— Pilih guru —</option>
          @foreach($guruList as $g)
            <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px">
        <div class="form-group">
          <label>Hari *</label>
          <select name="hari" class="form-control">
            @foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $h)
              <option value="{{ $h }}" {{ old('hari') === $h ? 'selected' : '' }}>{{ ucfirst($h) }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Jam Mulai *</label>
          <input type="time" name="jam_mulai" value="{{ old('jam_mulai','07:00') }}" class="form-control">
        </div>
        <div class="form-group">
          <label>Jam Selesai *</label>
          <input type="time" name="jam_selesai" value="{{ old('jam_selesai','07:45') }}" class="form-control">
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group">
          <label>Jam Ke- *</label>
          <input type="number" name="jam_ke" value="{{ old('jam_ke', 1) }}" min="1" max="12" class="form-control">
        </div>
        <div class="form-group">
          <label>Ruangan</label>
          <input type="text" name="ruangan" value="{{ old('ruangan') }}" placeholder="Contoh: Ruang A1" class="form-control">
        </div>
      </div>
      <div style="display:flex;gap:10px;margin-top:6px">
        <button type="submit" class="btn btn-blue">Simpan Jadwal</button>
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
