@extends('layouts.guru')

@section('title', $tugas->judul)
@section('page-title', 'Detail Tugas')
@section('page-sub', $tugas->judul)

@section('content')

{{-- Header info --}}
<div class="panel">
  <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px">
    <div>
      <div style="font-size:18px;font-weight:700;margin-bottom:4px">{{ $tugas->judul }}</div>
      <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <span class="chip chip-gray">{{ $tugas->mapel->nama }}</span>
        <span class="chip {{ $tugas->tipe === 'ujian' ? 'chip-red' : ($tugas->tipe === 'ulangan' ? 'chip-orange' : 'chip-blue') }}">{{ ucfirst($tugas->tipe) }}</span>
        <span style="font-size:11.5px;color:{{ $tugas->deadline->isPast() ? 'var(--red)' : 'var(--text-3)' }}">
          Deadline: {{ $tugas->deadline->format('d M Y, H:i') }}
          ({{ $tugas->deadline->diffForHumans() }})
        </span>
      </div>
      @if($tugas->deskripsi)
        <div style="font-size:13px;color:var(--text-2);margin-top:10px;line-height:1.5">{{ $tugas->deskripsi }}</div>
      @endif
    </div>
    <span class="chip {{ $tugas->status === 'aktif' ? 'chip-green' : ($tugas->status === 'draft' ? 'chip-gray' : 'chip-blue') }}">
      {{ ucfirst($tugas->status) }}
    </span>
  </div>

  {{-- Stat mini --}}
  <div style="display:flex;gap:16px;margin-top:16px;padding-top:14px;border-top:1px solid var(--border)">
    @php
      $total      = $siswaList->count();
      $sudahKumpul = $siswaList->filter(fn($s) => $s['pengumpulan'])->count();
      $sudahNilai  = $siswaList->filter(fn($s) => $s['pengumpulan']?->status === 'sudah_nilai')->count();
      $terlambat   = $siswaList->filter(fn($s) => $s['pengumpulan']?->terlambat)->count();
    @endphp
    <div style="text-align:center">
      <div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--text)">{{ $total }}</div>
      <div style="font-size:10px;color:var(--text-4)">Total Siswa</div>
    </div>
    <div style="width:1px;background:var(--border)"></div>
    <div style="text-align:center">
      <div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--green)">{{ $sudahKumpul }}</div>
      <div style="font-size:10px;color:var(--text-4)">Dikumpulkan</div>
    </div>
    <div style="width:1px;background:var(--border)"></div>
    <div style="text-align:center">
      <div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--blue)">{{ $sudahNilai }}</div>
      <div style="font-size:10px;color:var(--text-4)">Sudah Dinilai</div>
    </div>
    <div style="width:1px;background:var(--border)"></div>
    <div style="text-align:center">
      <div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--red)">{{ $total - $sudahKumpul }}</div>
      <div style="font-size:10px;color:var(--text-4)">Belum Kumpul</div>
    </div>
    @if($terlambat > 0)
    <div style="width:1px;background:var(--border)"></div>
    <div style="text-align:center">
      <div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--orange)">{{ $terlambat }}</div>
      <div style="font-size:10px;color:var(--text-4)">Terlambat</div>
    </div>
    @endif
  </div>
</div>

{{-- Tabel pengumpulan --}}
<div class="panel" style="padding:0;overflow:hidden">
  <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
    <div style="font-size:13px;font-weight:700">Daftar Pengumpulan</div>
    <div style="display:flex;gap:6px">
      <span class="chip chip-green">{{ $sudahNilai }} dinilai</span>
      <span class="chip chip-orange">{{ $sudahKumpul - $sudahNilai }} menunggu</span>
    </div>
  </div>
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Siswa</th>
        <th>Kelas</th>
        <th>Status</th>
        <th>Waktu Kumpul</th>
        <th style="text-align:center">Nilai</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($siswaList as $item)
        @php
          $p = $item['pengumpulan'];
          $colors=['#3B82F6','#10B981','#8B5CF6','#F59E0B','#EC4899','#EF4444'];
          $c = $colors[$loop->index % count($colors)];
        @endphp
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div class="av av-sm" style="background:{{ $c }}">{{ $item['siswa']->initials }}</div>
              <div style="font-weight:600;font-size:12.5px">{{ $item['siswa']->name }}</div>
            </div>
          </td>
          <td><span class="chip chip-blue">{{ $item['kelas']->nama }}</span></td>
          <td>
            @if(!$p)
              <span class="chip chip-gray">Belum Kumpul</span>
            @elseif($p->status === 'sudah_nilai')
              <span class="chip chip-green">Sudah Dinilai</span>
            @elseif($p->terlambat)
              <span class="chip chip-orange">Terlambat</span>
            @else
              <span class="chip chip-blue">Sudah Kumpul</span>
            @endif
          </td>
          <td style="font-size:11.5px;color:var(--text-3)">
            {{ $p?->dikumpulkan_at?->format('d M, H:i') ?? '—' }}
          </td>
          <td style="text-align:center">
            @if($p?->nilai)
              @php
                $nColor = $p->nilai >= 80 ? 'var(--green)' : ($p->nilai >= 70 ? 'var(--orange)' : 'var(--red)');
              @endphp
              <span class="grade-num" style="color:{{ $nColor }}">{{ $p->nilai }}</span>
            @else
              <span style="color:var(--text-4)">—</span>
            @endif
          </td>
          <td>
            @if($p && $p->status !== 'sudah_nilai')
              <button onclick="openNilai({{ $p->id }}, '{{ $item['siswa']->name }}', {{ $p->nilai ?? 'null' }})"
                      class="btn btn-sm btn-green" style="padding:4px 12px">
                Nilai
              </button>
            @elseif($p?->status === 'sudah_nilai')
              <button onclick="openNilai({{ $p->id }}, '{{ $item['siswa']->name }}', {{ $p->nilai }})"
                      class="btn btn-sm btn-outline" style="padding:4px 12px">
                Edit
              </button>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- Modal input nilai --}}
<div class="modal-overlay" id="nilai-modal">
  <div class="modal" style="width:400px">
    <div class="modal-title" id="modal-nama">Nilai Siswa</div>
    <button class="modal-close" onclick="closeNilai()">
      <svg viewBox="0 0 12 12"><path d="M1 1l10 10M11 1L1 11" stroke="currentColor" fill="none" stroke-width="2"/></svg>
    </button>
    <form method="POST" id="nilai-form">
      @csrf @method('PATCH')
      <div class="form-group">
        <label>Nilai (0 – {{ $tugas->nilai_maks }})</label>
        <input type="number" name="nilai" id="nilai-input" min="0" max="{{ $tugas->nilai_maks }}"
               class="form-control" placeholder="Masukkan nilai...">
      </div>
      <div class="form-group">
        <label>Feedback / Catatan</label>
        <textarea name="feedback_guru" rows="2" class="form-control" placeholder="Opsional..."></textarea>
      </div>
      <div style="display:flex;gap:8px;margin-top:4px">
        <button type="submit" class="btn btn-green">Simpan Nilai</button>
        <button type="button" onclick="closeNilai()" class="btn btn-outline">Batal</button>
      </div>
    </form>
  </div>
</div>

<div style="margin-top:4px">
  <a href="{{ route('guru.tugas.index') }}" class="btn btn-outline btn-sm">← Kembali</a>
</div>

@endsection

@push('styles')
<style>
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,0.4);backdrop-filter:blur(3px);z-index:100;display:none;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal{background:var(--surface);border-radius:var(--radius-xl);padding:28px;width:400px;max-width:calc(100vw - 40px);position:relative}
.modal-title{font-family:var(--font-d);font-size:16px;font-weight:700;color:var(--text);margin-bottom:20px}
.modal-close{position:absolute;top:18px;right:18px;width:28px;height:28px;border-radius:50%;background:var(--surface-3);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center}
</style>
@endpush

@push('scripts')
<script>
function openNilai(pengumpulanId, nama, currentNilai) {
  document.getElementById('modal-nama').textContent = 'Nilai: ' + nama;
  document.getElementById('nilai-form').action = `/guru/tugas/pengumpulan/${pengumpulanId}/nilai`;
  document.getElementById('nilai-input').value = currentNilai || '';
  document.getElementById('nilai-modal').classList.add('open');
}
function closeNilai() {
  document.getElementById('nilai-modal').classList.remove('open');
}
document.getElementById('nilai-modal').addEventListener('click', function(e) {
  if (e.target === this) closeNilai();
});
</script>
@endpush
