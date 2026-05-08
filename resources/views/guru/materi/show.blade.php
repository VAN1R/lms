@extends('layouts.guru')

@section('title', $materi->judul)
@section('page-title', 'Detail Materi')
@section('page-sub', $materi->judul)

@section('content')

<div class="two-col" style="grid-template-columns:minmax(0,1.8fr) minmax(0,1fr)">
  <div class="lcol">
    <div class="panel">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px">
        <div>
          <div style="font-size:18px;font-weight:700;color:var(--text);margin-bottom:4px">{{ $materi->judul }}</div>
          <div style="font-size:12px;color:var(--text-3)">{{ $materi->mapel->nama }}</div>
        </div>
        <span class="chip {{ $materi->status === 'aktif' ? 'chip-green' : ($materi->status === 'draft' ? 'chip-gray' : 'chip-blue') }}">
          {{ ucfirst($materi->status) }}
        </span>
      </div>

      @if($materi->deskripsi)
        <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius);padding:14px;font-size:13px;color:var(--text-2);line-height:1.6;margin-bottom:16px">
          {{ $materi->deskripsi }}
        </div>
      @endif

      {{-- File lampiran --}}
      <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-4);margin-bottom:10px">File Lampiran</div>
      @forelse($materi->files as $file)
        @php
          $ico = match($file->tipe) {
            'pdf'  => ['color'=>'var(--red)','bg'=>'var(--red-l)','label'=>'PDF'],
            'video'=> ['color'=>'var(--blue)','bg'=>'var(--blue-l)','label'=>'VIDEO'],
            'docx' => ['color'=>'var(--blue)','bg'=>'var(--blue-l)','label'=>'DOCX'],
            'link' => ['color'=>'var(--green)','bg'=>'var(--green-l)','label'=>'LINK'],
            default=> ['color'=>'var(--text-3)','bg'=>'var(--surface-3)','label'=>'FILE'],
          };
        @endphp
        <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius);margin-bottom:8px;background:var(--surface-2)">
          <div style="width:32px;height:32px;border-radius:8px;background:{{ $ico['bg'] }};color:{{ $ico['color'] }};font-size:8px;font-weight:800;letter-spacing:0.08em;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            {{ $ico['label'] }}
          </div>
          <div style="flex:1">
            <div style="font-size:12.5px;font-weight:600">{{ $file->nama }}</div>
            @if($file->ukuran_kb)
              <div style="font-size:10.5px;color:var(--text-4)">{{ round($file->ukuran_kb / 1024, 1) }} MB</div>
            @endif
          </div>
          <a href="{{ asset('storage/'.$file->path) }}" target="_blank" class="btn btn-outline btn-sm">
            <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
            Unduh
          </a>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);padding:16px 0;text-align:center;border:1px dashed var(--border);border-radius:var(--radius)">
          Belum ada file yang dilampirkan
        </div>
      @endforelse
    </div>
  </div>

  <div class="rcol">
    <div class="panel">
      <div class="panel-title">Informasi</div>
      <div style="display:flex;flex-direction:column;gap:10px">
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:8px 0;border-bottom:1px solid #F1F5F9">
          <span style="color:var(--text-3)">Dibuat</span>
          <span style="font-weight:500">{{ $materi->created_at->format('d M Y') }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:8px 0;border-bottom:1px solid #F1F5F9">
          <span style="color:var(--text-3)">Urutan</span>
          <span style="font-weight:500">Bab {{ $materi->urutan }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:8px 0;border-bottom:1px solid #F1F5F9">
          <span style="color:var(--text-3)">File</span>
          <span style="font-weight:500">{{ $materi->files->count() }} lampiran</span>
        </div>
      </div>
    </div>

    <div class="panel">
      <div class="panel-title">Target Kelas</div>
      @forelse($materi->kelas as $k)
        <div class="row-item">
          <div class="icn-box" style="background:var(--blue-l);color:var(--blue)">
            <svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M1 7h14"/></svg>
          </div>
          <span style="font-size:12.5px;font-weight:600">{{ $k->nama }}</span>
          <span style="font-size:10.5px;color:var(--text-4);margin-left:auto">{{ $k->siswa()->count() }} siswa</span>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:12px 0">Tidak ada target kelas</div>
      @endforelse
    </div>

    <div style="display:flex;flex-direction:column;gap:8px">
      <a href="{{ route('guru.materi.index') }}" class="btn btn-outline" style="justify-content:center;width:100%">
        ← Kembali ke Daftar
      </a>
      <form method="POST" action="{{ route('guru.materi.destroy', $materi) }}" onsubmit="return confirm('Hapus materi ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-red" style="width:100%;justify-content:center">
          <svg viewBox="0 0 16 16"><path d="M2 4h12M5 4V2h6v2M6 7v5M10 7v5"/><rect x="3" y="4" width="10" height="9" rx="1.5"/></svg>
          Hapus Materi
        </button>
      </form>
    </div>
  </div>
</div>

@endsection
