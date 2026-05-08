@extends('layouts.admin')
@section('title','Tambah Mapel')
@section('page-title','Tambah Mata Pelajaran')

@section('content')
<div style="max-width:480px">
  <div class="panel">
    <form method="POST" action="{{ route('admin.mapel.store') }}">
      @csrf
      <div class="form-group">
        <label>Nama Mata Pelajaran *</label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Matematika"
               class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}">
        @error('nama')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Kode *</label>
        <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: MTK"
               class="form-control" style="max-width:140px;text-transform:uppercase"
               oninput="this.value=this.value.toUpperCase()">
        @error('kode')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>KKM (Kriteria Ketuntasan Minimal)</label>
        <input type="number" name="kkm" value="{{ old('kkm', 75) }}" min="0" max="100"
               class="form-control" style="max-width:120px">
      </div>
      <div class="form-group">
        <label>Warna (untuk tampilan UI)</label>
        <div style="display:flex;align-items:center;gap:10px">
          <input type="color" name="warna" value="{{ old('warna', '#3B82F6') }}" id="colorPicker"
                 style="width:44px;height:36px;border-radius:8px;border:1.5px solid var(--border);cursor:pointer;padding:2px">
          <input type="text" id="colorHex" value="{{ old('warna', '#3B82F6') }}"
                 class="form-control" style="max-width:120px;font-family:monospace"
                 oninput="document.getElementById('colorPicker').value=this.value"
                 readonly>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            @foreach(['#3B82F6','#10B981','#F59E0B','#8B5CF6','#EF4444','#EC4899','#06B6D4'] as $warna)
              <div onclick="setColor('{{ $warna }}')"
                   style="width:24px;height:24px;border-radius:6px;background:{{ $warna }};cursor:pointer;transition:transform 0.1s"
                   onmouseover="this.style.transform='scale(1.2)'"
                   onmouseout="this.style.transform='scale(1)'"></div>
            @endforeach
          </div>
        </div>
      </div>
      <div style="display:flex;gap:10px;margin-top:18px">
        <button type="submit" class="btn btn-blue">Simpan Mapel</button>
        <a href="{{ route('admin.mapel.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('colorPicker').addEventListener('input', function() {
  document.getElementById('colorHex').value = this.value;
  document.querySelector('input[name="warna"]').value = this.value;
});
function setColor(hex) {
  document.getElementById('colorPicker').value = hex;
  document.getElementById('colorHex').value = hex;
}
</script>
@endpush
