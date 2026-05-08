@extends('layouts.admin')
@section('title','Edit Mapel')
@section('page-title','Edit Mata Pelajaran')
@section('page-sub', $mapel->nama)

@section('content')
<div style="max-width:480px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.mapel.update', $mapel) }}">
      @csrf @method('PUT')
      <div class="form-group">
        <label>Nama Mata Pelajaran *</label>
        <input type="text" name="nama" value="{{ old('nama', $mapel->nama) }}" class="form-control">
      </div>
      <div class="form-group">
        <label>Kode *</label>
        <input type="text" name="kode" value="{{ old('kode', $mapel->kode) }}"
               class="form-control" style="max-width:140px;text-transform:uppercase"
               oninput="this.value=this.value.toUpperCase()">
      </div>
      <div class="form-group">
        <label>KKM</label>
        <input type="number" name="kkm" value="{{ old('kkm', $mapel->kkm) }}" min="0" max="100"
               class="form-control" style="max-width:120px">
      </div>
      <div class="form-group">
        <label>Warna</label>
        <div style="display:flex;align-items:center;gap:10px">
          <input type="color" name="warna" value="{{ old('warna', $mapel->warna) }}" id="colorPicker"
                 style="width:44px;height:36px;border-radius:8px;border:1.5px solid var(--border);cursor:pointer;padding:2px">
          <input type="text" value="{{ old('warna', $mapel->warna) }}"
                 class="form-control" style="max-width:120px;font-family:monospace" readonly>
        </div>
      </div>
      <div style="display:flex;gap:10px;margin-top:18px">
        <button type="submit" class="btn btn-blue">Simpan Perubahan</button>
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('colorPicker').addEventListener('input', function() {
  this.nextElementSibling.value = this.value;
});
</script>
@endpush
