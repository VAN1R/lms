@extends('layouts.guru')
@section('title','Upload Materi')
@section('page-title','Upload Materi')
@section('page-sub','Buat modul pembelajaran baru')

@section('content')
<div style="max-width:680px">
  <div class="panel">
    <form method="POST" action="{{ route('guru.materi.store') }}" enctype="multipart/form-data">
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
        <label>Target Kelas * <span style="font-weight:400;color:var(--text-4)">(bisa lebih dari satu)</span></label>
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
        <label>Judul Materi *</label>
        <input type="text" name="judul" value="{{ old('judul') }}"
               placeholder="Contoh: Bab 5 — Turunan Fungsi"
               class="form-control {{ $errors->has('judul') ? 'is-invalid' : '' }}">
        @error('judul')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Deskripsi / Pengantar <span style="font-weight:400;color:var(--text-4)">(opsional)</span></label>
        <textarea name="deskripsi" rows="3" placeholder="Ringkasan singkat tentang materi ini..."
                  class="form-control" style="resize:vertical">{{ old('deskripsi') }}</textarea>
      </div>

      <div class="form-group">
        <label>Urutan Bab</label>
        <input type="number" name="urutan" value="{{ old('urutan', 1) }}" min="1"
               class="form-control" style="max-width:120px">
      </div>

      {{-- Drag-drop upload zone --}}
      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:10px">
        Lampirkan File
      </div>

      <div class="form-group">
        <div id="drop-zone"
             style="border:2px dashed var(--border);border-radius:var(--radius);padding:32px;text-align:center;cursor:pointer;transition:all 0.2s;background:var(--surface-2)"
             onclick="document.getElementById('file-input').click()"
             ondragover="event.preventDefault();this.style.borderColor='var(--green)';this.style.background='var(--green-l)'"
             ondragleave="this.style.borderColor='var(--border)';this.style.background='var(--surface-2)'"
             ondrop="handleDrop(event)">
          <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="var(--text-4)" stroke-width="1.3" style="margin:0 auto 10px;display:block">
            <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
          </svg>
          <div style="font-size:13.5px;font-weight:600;color:var(--text-2)">Seret & lepas file di sini</div>
          <div style="font-size:11.5px;color:var(--text-4);margin-top:4px">atau klik untuk browse</div>
          <div style="display:inline-block;margin-top:12px;font-size:11px;padding:6px 14px;border-radius:99px;background:var(--surface);border:1.5px solid var(--border);color:var(--text-3)">
            PDF · Word · Video · Zip · PowerPoint — maks 50MB
          </div>
          <input type="file" id="file-input" name="files[]" multiple
                 accept=".pdf,.doc,.docx,.mp4,.avi,.mov,.mkv,.ppt,.pptx,.zip"
                 style="display:none" onchange="showFileList(this.files)">
        </div>
        <div id="file-list" style="margin-top:10px;display:flex;flex-direction:column;gap:5px"></div>
      </div>

      <div class="form-group">
        <label>Atau Tambah Link Eksternal <span style="font-weight:400;color:var(--text-4)">(YouTube, Google Drive, dll)</span></label>
        <div style="display:flex;gap:8px">
          <input type="url" name="link_url" value="{{ old('link_url') }}"
                 placeholder="https://youtube.com/watch?v=..."
                 class="form-control" style="flex:2">
          <input type="text" name="link_nama" value="{{ old('link_nama') }}"
                 placeholder="Label / judul link"
                 class="form-control" style="flex:1">
        </div>
      </div>

      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" name="publish" class="btn btn-green">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Terbitkan Sekarang
        </button>
        <button type="submit" class="btn btn-outline">
          <svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6"/></svg>
          Simpan Draft
        </button>
        <a href="{{ route('guru.materi.index') }}" class="btn btn-outline">Batal</a>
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
    const show = !mapelId || lbl.dataset.mapel === mapelId;
    lbl.style.display = show ? 'flex' : 'none';
    if (!show) lbl.querySelector('input').checked = false;
  });
}

function showFileList(files) {
  const list = document.getElementById('file-list');
  list.innerHTML = '';
  if (!files.length) return;

  Array.from(files).forEach(f => {
    const ext  = f.name.split('.').pop().toLowerCase();
    const size = f.size > 1048576 ? (f.size/1048576).toFixed(1)+' MB' : Math.round(f.size/1024)+' KB';
    const emojiMap = { pdf:'📄', mp4:'🎥', avi:'🎥', mov:'🎥', doc:'📝', docx:'📝', zip:'📦', ppt:'📊', pptx:'📊' };
    const emoji = emojiMap[ext] || '📎';

    list.innerHTML += `
      <div style="display:flex;align-items:center;gap:9px;padding:9px 12px;background:var(--green-l);border:1px solid var(--green-b);border-radius:var(--radius);font-size:12px">
        <span style="font-size:16px">${emoji}</span>
        <span style="flex:1;font-weight:600;color:var(--green-d);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${f.name}</span>
        <span style="font-size:10.5px;color:var(--text-3);flex-shrink:0">${size}</span>
      </div>`;
  });

  // Update drop zone label
  const dz = document.getElementById('drop-zone');
  dz.style.borderColor = 'var(--green)';
  dz.style.background  = '#F0FDF4';
}

function handleDrop(e) {
  e.preventDefault();
  const zone = document.getElementById('drop-zone');
  zone.style.borderColor = 'var(--border)';
  zone.style.background  = 'var(--surface-2)';
  const input = document.getElementById('file-input');
  const dt    = new DataTransfer();
  Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
  input.files = dt.files;
  showFileList(input.files);
}

document.addEventListener('DOMContentLoaded', filterKelas);
</script>
@endpush
