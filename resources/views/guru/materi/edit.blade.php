@extends('layouts.guru')
@section('title','Edit Materi')
@section('page-title','Edit Materi')
@section('page-sub', $materi->judul)

@section('content')
<div style="max-width:680px">
  <div class="panel">
    <form method="POST" action="{{ route('guru.materi.update', $materi) }}" enctype="multipart/form-data">
      @csrf @method('PUT')

      <div class="form-group">
        <label>Mata Pelajaran *</label>
        <select name="mapel_id" id="mapel-select" class="form-control" onchange="filterKelas()">
          <option value="">— Pilih mapel —</option>
          @foreach($kelasDiampu->groupBy('mapel_id') as $mapelId => $group)
            <option value="{{ $mapelId }}" {{ old('mapel_id', $materi->mapel_id) == $mapelId ? 'selected' : '' }}>
              {{ $group->first()->mapel->nama }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Target Kelas *</label>
        <div id="kelas-checkboxes" style="display:flex;flex-wrap:wrap;gap:8px;padding:10px;background:var(--surface-2);border:1.5px solid var(--border);border-radius:var(--radius)">
          @foreach($kelasDiampu as $gmk)
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:12px;padding:4px 10px;border:1px solid var(--border);border-radius:8px;background:var(--surface)"
                   data-mapel="{{ $gmk->mapel_id }}">
              <input type="checkbox" name="kelas_ids[]" value="{{ $gmk->kelas_id }}"
                     style="accent-color:var(--green)"
                     {{ in_array($gmk->kelas_id, old('kelas_ids', $materi->kelas->pluck('id')->toArray())) ? 'checked' : '' }}>
              {{ $gmk->kelas->nama }}
            </label>
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label>Judul Materi *</label>
        <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" class="form-control">
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="form-control" style="resize:vertical">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
      </div>

      <div class="form-group">
        <label>Urutan</label>
        <input type="number" name="urutan" value="{{ old('urutan', $materi->urutan) }}" min="1" class="form-control" style="max-width:120px">
      </div>

      {{-- File yang sudah ada --}}
      @if($materi->files->count())
        <div style="height:1px;background:var(--border);margin:16px 0"></div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:10px">
          File Terlampir ({{ $materi->files->count() }})
        </div>
        @foreach($materi->files as $file)
          @php
            $tipeMap = ['pdf'=>'PDF','video'=>'VID','docx'=>'DOC','link'=>'URL','lainnya'=>'FILE'];
            $colors  = ['pdf'=>'var(--red)','video'=>'var(--blue)','docx'=>'var(--blue)','link'=>'var(--green)','lainnya'=>'var(--text-3)'];
          @endphp
          <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius);margin-bottom:6px">
            <div style="width:32px;height:32px;border-radius:8px;background:{{ $colors[$file->tipe] ?? 'var(--surface-3)' }}22;color:{{ $colors[$file->tipe] ?? 'var(--text-3)' }};font-size:8px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              {{ $tipeMap[$file->tipe] ?? 'FILE' }}
            </div>
            <div style="flex:1;min-width:0">
              <div style="font-size:12px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $file->nama }}</div>
              @if($file->ukuran_kb)<div style="font-size:10.5px;color:var(--text-4)">{{ round($file->ukuran_kb/1024, 1) }} MB</div>@endif
            </div>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:11.5px;color:var(--red);font-weight:600">
              <input type="checkbox" name="hapus_file[]" value="{{ $file->id }}" style="accent-color:var(--red)">
              Hapus
            </label>
          </div>
        @endforeach
      @endif

      {{-- Upload file baru --}}
      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);margin-bottom:10px">
        Tambah File Baru
      </div>

      <div class="form-group">
        <label>Upload File <span style="font-weight:400;color:var(--text-4)">(PDF, Word, Video — maks 50MB per file)</span></label>
        <div id="drop-zone" style="border:2px dashed var(--border);border-radius:var(--radius);padding:28px;text-align:center;cursor:pointer;transition:all 0.15s;background:var(--surface-2)"
             onclick="document.getElementById('file-input').click()"
             ondragover="event.preventDefault();this.style.borderColor='var(--green)';this.style.background='var(--green-l)'"
             ondragleave="this.style.borderColor='var(--border)';this.style.background='var(--surface-2)'"
             ondrop="handleDrop(event)">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-4)" stroke-width="1.5" style="margin:0 auto 8px;display:block"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
          <div style="font-size:12.5px;font-weight:600;color:var(--text-2)">Klik atau seret file ke sini</div>
          <div style="font-size:11px;color:var(--text-4);margin-top:3px">PDF, DOC, DOCX, MP4, ZIP — maks 50MB</div>
          <input type="file" id="file-input" name="files[]" multiple
                 accept=".pdf,.doc,.docx,.mp4,.avi,.mov,.mkv,.ppt,.pptx,.zip"
                 style="display:none" onchange="showFileList(this.files)">
        </div>
        <div id="file-list" style="margin-top:8px;display:flex;flex-direction:column;gap:4px"></div>
      </div>

      <div class="form-group">
        <label>Atau Tambah Link Eksternal</label>
        <div style="display:flex;gap:8px">
          <input type="url" name="link_url" value="{{ old('link_url') }}" placeholder="https://youtube.com/watch?v=..." class="form-control" style="flex:1">
          <input type="text" name="link_nama" value="{{ old('link_nama') }}" placeholder="Nama link" class="form-control" style="flex:1">
        </div>
      </div>

      <div style="height:1px;background:var(--border);margin:16px 0"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" name="publish" class="btn btn-green">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Simpan & Terbitkan
        </button>
        <button type="submit" class="btn btn-outline">Simpan Draft</button>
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
    lbl.style.display = (!mapelId || lbl.dataset.mapel === mapelId) ? 'flex' : 'none';
    if (lbl.style.display === 'none') lbl.querySelector('input').checked = false;
  });
}

function showFileList(files) {
  const list = document.getElementById('file-list');
  list.innerHTML = '';
  Array.from(files).forEach(f => {
    const size = f.size > 1048576 ? (f.size/1048576).toFixed(1)+' MB' : (f.size/1024).toFixed(0)+' KB';
    list.innerHTML += `
      <div style="display:flex;align-items:center;gap:8px;padding:7px 10px;background:var(--green-l);border:1px solid var(--green-b);border-radius:8px;font-size:12px">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="var(--green-d)" stroke-width="1.5"><path d="M9 2H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V6"/><path d="M9 2v4h4"/></svg>
        <span style="flex:1;font-weight:500;color:var(--green-d)">${f.name}</span>
        <span style="color:var(--text-4)">${size}</span>
      </div>`;
  });
}

function handleDrop(e) {
  e.preventDefault();
  document.getElementById('drop-zone').style.borderColor = 'var(--border)';
  document.getElementById('drop-zone').style.background  = 'var(--surface-2)';
  const input = document.getElementById('file-input');
  const dt    = new DataTransfer();
  Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
  input.files = dt.files;
  showFileList(input.files);
}

document.addEventListener('DOMContentLoaded', filterKelas);
</script>
@endpush
