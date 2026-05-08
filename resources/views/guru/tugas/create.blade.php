@extends('layouts.guru')

@section('title', 'Buat Tugas')
@section('page-title', 'Buat Tugas')
@section('page-sub', 'Tambah tugas, ulangan, atau ujian')

@section('content')

<div style="max-width:640px">
  <div class="panel">
    <form method="POST" action="{{ route('guru.tugas.store') }}">
      @csrf

      <div class="form-group">
        <label>Mata Pelajaran *</label>
        <select name="mapel_id" id="mapel-select" class="form-control {{ $errors->has('mapel_id') ? 'is-invalid' : '' }}" onchange="filterKelas()">
          <option value="">— Pilih mapel —</option>
          @foreach($kelasDiampu->groupBy('mapel_id') as $mapelId => $group)
            <option value="{{ $mapelId }}" {{ old('mapel_id') == $mapelId ? 'selected' : '' }}>
              {{ $group->first()->mapel->nama }}
            </option>
          @endforeach
        </select>
        @error('mapel_id')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Target Kelas *</label>
        <div id="kelas-checkboxes" style="display:flex;flex-wrap:wrap;gap:8px;padding:10px;background:var(--surface-2);border:1.5px solid var(--border);border-radius:var(--radius)">
          @foreach($kelasDiampu as $gmk)
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:12px;color:var(--text-2);padding:4px 10px;border:1px solid var(--border);border-radius:8px;background:var(--surface)"
                   data-mapel="{{ $gmk->mapel_id }}">
              <input type="checkbox" name="kelas_ids[]" value="{{ $gmk->kelas_id }}"
                     style="accent-color:var(--green)"
                     {{ in_array($gmk->kelas_id, old('kelas_ids', [])) ? 'checked' : '' }}>
              {{ $gmk->kelas->nama }}
            </label>
          @endforeach
        </div>
        @error('kelas_ids')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Judul Tugas *</label>
        <input type="text" name="judul" value="{{ old('judul') }}"
               placeholder="Contoh: UH Bab 5 — Turunan Fungsi"
               class="form-control {{ $errors->has('judul') ? 'is-invalid' : '' }}">
        @error('judul')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Deskripsi / Instruksi</label>
        <textarea name="deskripsi" rows="3" placeholder="Petunjuk pengerjaan, materi yang diujikan, dll..."
                  class="form-control" style="resize:vertical">{{ old('deskripsi') }}</textarea>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="form-group">
          <label>Tipe *</label>
          <select name="tipe" class="form-control {{ $errors->has('tipe') ? 'is-invalid' : '' }}">
            <option value="tugas"    {{ old('tipe') === 'tugas'    ? 'selected' : '' }}>Tugas</option>
            <option value="ulangan"  {{ old('tipe') === 'ulangan'  ? 'selected' : '' }}>Ulangan Harian</option>
            <option value="ujian"    {{ old('tipe') === 'ujian'    ? 'selected' : '' }}>Ujian (UTS/UAS)</option>
          </select>
          @error('tipe')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Nilai Maksimal</label>
          <input type="number" name="nilai_maks" value="{{ old('nilai_maks', 100) }}"
                 min="1" max="100" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label>Deadline *</label>
        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}"
               class="form-control {{ $errors->has('deadline') ? 'is-invalid' : '' }}">
        @error('deadline')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" name="publish" class="btn btn-green">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Aktifkan Sekarang
        </button>
        <button type="submit" class="btn btn-outline">Simpan Draft</button>
        <a href="{{ route('guru.tugas.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
function filterKelas() {
  const mapelId = document.getElementById('mapel-select').value;
  document.querySelectorAll('#kelas-checkboxes label').forEach(lbl => {
    lbl.style.display = (!mapelId || lbl.dataset.mapel === mapelId) ? 'flex' : 'none';
    if (lbl.style.display === 'none') lbl.querySelector('input').checked = false;
  });
}
document.addEventListener('DOMContentLoaded', filterKelas);
</script>
@endpush
