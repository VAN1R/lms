@extends('layouts.siswa')
@section('title', $materi->judul)
@section('page-title', $materi->mapel->nama)
@section('page-sub', $materi->judul)

@section('content')

<div class="two-col" style="grid-template-columns:minmax(0,2fr) minmax(0,1fr)">
  <div class="lcol">
    <div class="panel">
      {{-- Header --}}
      <div style="display:flex;align-items:flex-start;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--border);margin-bottom:16px">
        @php $w = $materi->mapel->warna ?? '#3B82F6'; @endphp
        <div style="width:44px;height:44px;border-radius:12px;background:{{ $w }}22;color:{{ $w }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div style="flex:1">
          <div style="font-size:11px;color:var(--text-4);margin-bottom:3px">Bab {{ $materi->urutan }} · {{ $materi->mapel->nama }}</div>
          <div style="font-family:var(--font-d);font-size:20px;font-weight:700;color:var(--text);line-height:1.2">{{ $materi->judul }}</div>
          <div style="font-size:11.5px;color:var(--text-3);margin-top:5px">
            Oleh {{ $materi->guru->name }}
            @if($materi->published_at)
              · {{ $materi->published_at->format('d M Y') }}
            @endif
          </div>
        </div>
        <span class="chip chip-green">✓ Sudah dibaca</span>
      </div>

      {{-- Deskripsi --}}
      @if($materi->deskripsi)
        <div style="background:var(--blue-l);border:1px solid var(--blue-b);border-radius:var(--radius);padding:14px 16px;font-size:13px;color:var(--text-2);line-height:1.6;margin-bottom:16px">
          {{ $materi->deskripsi }}
        </div>
      @endif

      {{-- File lampiran --}}
      <div style="font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-4);margin-bottom:10px">
        File & Lampiran ({{ $materi->files->count() }})
      </div>

      @forelse($materi->files->sortBy('urutan') as $file)
        @php
          $tipeMap = [
            'pdf'   => ['label'=>'PDF','bg'=>'var(--red-l)','color'=>'var(--red)'],
            'video' => ['label'=>'VID','bg'=>'var(--blue-l)','color'=>'var(--blue)'],
            'docx'  => ['label'=>'DOC','bg'=>'var(--blue-l)','color'=>'var(--blue)'],
            'link'  => ['label'=>'URL','bg'=>'var(--green-l)','color'=>'var(--green)'],
            'lainnya'=>['label'=>'FILE','bg'=>'var(--surface-3)','color'=>'var(--text-3)'],
          ];
          $fi = $tipeMap[$file->tipe] ?? $tipeMap['lainnya'];
        @endphp
        <div style="display:flex;align-items:center;gap:12px;padding:12px 14px;background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius);margin-bottom:8px">
          <div style="width:36px;height:36px;border-radius:9px;background:{{ $fi['bg'] }};color:{{ $fi['color'] }};font-size:8px;font-weight:800;letter-spacing:0.08em;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            {{ $fi['label'] }}
          </div>
          <div style="flex:1">
            <div style="font-size:12.5px;font-weight:600;color:var(--text)">{{ $file->nama }}</div>
            @if($file->ukuran_kb)
              <div style="font-size:10.5px;color:var(--text-4)">{{ round($file->ukuran_kb / 1024, 1) }} MB</div>
            @endif
          </div>
          @if($file->tipe === 'link')
            <a href="{{ $file->path }}" target="_blank" class="btn btn-outline btn-sm">Buka Link</a>
          @else
            <a href="{{ asset('storage/'.$file->path) }}" target="_blank" class="btn btn-outline btn-sm">
              <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
              Unduh
            </a>
          @endif
        </div>
      @empty
        <div style="background:var(--surface-2);border:1px dashed var(--border);border-radius:var(--radius);padding:24px;text-align:center;font-size:12px;color:var(--text-4)">
          Tidak ada file yang dilampirkan untuk materi ini
        </div>
      @endforelse
    </div>

    {{-- Nav prev/next --}}
    <div style="display:flex;gap:10px">
      @if($prev)
        <a href="{{ route('siswa.materi.show', $prev) }}"
           class="btn btn-outline" style="flex:1;justify-content:center">
          ← Bab {{ $prev->urutan }}: {{ Str::limit($prev->judul, 30) }}
        </a>
      @endif
      @if($next)
        <a href="{{ route('siswa.materi.show', $next) }}"
           class="btn btn-blue" style="flex:1;justify-content:center">
          Bab {{ $next->urutan }}: {{ Str::limit($next->judul, 30) }} →
        </a>
      @endif
    </div>
  </div>

  <div class="rcol">
    {{-- Info mapel --}}
    <div class="panel">
      <div class="panel-title">Info Mata Pelajaran</div>
      <div style="display:flex;flex-direction:column;gap:10px">
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:7px 0;border-bottom:1px solid #F1F5F9">
          <span style="color:var(--text-3)">Mapel</span>
          <span style="font-weight:600">{{ $materi->mapel->nama }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:7px 0;border-bottom:1px solid #F1F5F9">
          <span style="color:var(--text-3)">Guru</span>
          <span style="font-weight:600">{{ $materi->guru->name }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:7px 0;border-bottom:1px solid #F1F5F9">
          <span style="color:var(--text-3)">Urutan</span>
          <span style="font-weight:600">Bab {{ $materi->urutan }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:12.5px;padding:7px 0">
          <span style="color:var(--text-3)">KKM</span>
          <span style="font-weight:600">{{ $materi->mapel->kkm }}</span>
        </div>
      </div>
    </div>

    {{-- Semua bab mapel ini --}}
    <div class="panel">
      <div class="panel-title">Semua Bab — {{ $materi->mapel->nama }}</div>
      @php
        $allBab = \App\Models\Materi::where('mapel_id', $materi->mapel_id)
          ->where('status','aktif')
          ->orderBy('urutan')
          ->with(['progress' => fn($q) => $q->where('siswa_id', auth()->id())])
          ->get();
      @endphp
      @foreach($allBab as $b)
        @php $active = $b->id === $materi->id; $dibaca = $b->progress->isNotEmpty(); @endphp
        <a href="{{ route('siswa.materi.show', $b) }}"
           style="display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:9px;margin-bottom:2px;text-decoration:none;background:{{ $active ? 'var(--blue-l)' : 'transparent' }};border:1px solid {{ $active ? 'var(--blue-b)' : 'transparent' }}">
          <div style="width:22px;height:22px;border-radius:6px;background:{{ $dibaca ? 'var(--green-l)' : 'var(--surface-3)' }};color:{{ $dibaca ? 'var(--green-d)' : 'var(--text-4)' }};font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            @if($dibaca) ✓ @else {{ $b->urutan }} @endif
          </div>
          <div style="flex:1;font-size:12px;font-weight:{{ $active ? '700' : '500' }};color:{{ $active ? 'var(--blue-d)' : 'var(--text-2)' }}">
            {{ Str::limit($b->judul, 36) }}
          </div>
        </a>
      @endforeach
    </div>

    <a href="{{ route('siswa.materi.index') }}" class="btn btn-outline" style="width:100%;justify-content:center">
      ← Kembali ke Daftar
    </a>
  </div>
</div>

@endsection
