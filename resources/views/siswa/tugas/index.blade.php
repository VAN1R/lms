@extends('layouts.siswa')
@section('title', 'Tugas')
@section('page-title', 'Tugas & Penugasan')
@section('page-sub', 'Semester ini')

@section('content')

{{-- Stats --}}
<div class="stats">
  <div class="stc c-red">
    <div class="st-top">
      <div class="st-lbl">Deadline Hari Ini</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['deadline_hari_ini'] }}</div>
    <div class="st-sub">@if($stats['deadline_hari_ini'] > 0)<span class="dn">Segera kerjakan!</span>@else Tidak ada@endif</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Belum Dikumpul</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['belum_kumpul'] }}</div>
    <div class="st-sub">Perlu perhatian</div>
  </div>
  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Sudah Dikumpul</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['sudah_kumpul'] }}</div>
    <div class="st-sub">Semester ini</div>
  </div>
  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Rata-rata Nilai</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M8 2l1.8 3.6L14 6.3l-3 2.9.7 4.1L8 11.3l-3.7 1.9.7-4.1L2 6.3l4.2-.7z"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['rata_nilai'] ? round($stats['rata_nilai']) : '—' }}</div>
    <div class="st-sub">Dari tugas dinilai</div>
  </div>
</div>

<div class="two-col">
  <div class="lcol">
    {{-- Tugas aktif --}}
    <div class="panel">
      <div class="panel-title">Tugas aktif & deadline</div>
      @forelse($tugasAktif as $t)
        @php
          $p       = $t->pengumpulan->first();
          $sudah   = $p && in_array($p->status,['sudah_kumpul','sudah_nilai']);
          $isToday = $t->deadline->isToday();
          $lewat   = $t->deadline->isPast() && !$sudah;
          $sisa    = abs($t->deadline->diffInDays(now()));
          $icoBg   = $sudah ? 'var(--green-l)' : ($isToday||$lewat ? 'var(--red-l)' : 'var(--orange-l)');
          $icoCol  = $sudah ? 'var(--green)' : ($isToday||$lewat ? 'var(--red)' : 'var(--orange)');
        @endphp
        <div class="tugas-item">
          <div class="icn-box" style="background:{{ $icoBg }};color:{{ $icoCol }}">
            @if($sudah)<svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
            @else<svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>@endif
          </div>
          <div style="flex:1">
            <div class="tugas-title">{{ $t->judul }}</div>
            <div class="tugas-meta">
              {{ $t->mapel->nama }}
              @if($sudah)
                · <span style="color:var(--green);font-weight:600">✓ Sudah dikumpulkan</span>
                @if($p->nilai) · Nilai: <strong style="color:var(--green)">{{ $p->nilai }}</strong>@endif
              @elseif($lewat)
                · <span class="deadline-warn">Lewat deadline!</span>
              @elseif($isToday)
                · <span class="deadline-warn">Deadline hari ini {{ $t->deadline->format('H:i') }}!</span>
              @else
                · {{ $t->deadline->format('d M Y') }} · <span class="deadline-warn">{{ $sisa }} hari lagi</span>
              @endif
            </div>
            {{-- Progress bar deadline --}}
            @if(!$sudah)
              @php
                $total   = max(1, $t->created_at->diffInDays($t->deadline));
                $elapsed = min($total, $t->created_at->diffInDays(now()));
                $pctBar  = min(100, round(($elapsed/$total)*100));
                $barCol  = $pctBar < 50 ? 'var(--green)' : ($pctBar < 80 ? 'var(--orange)' : 'var(--red)');
              @endphp
              <div style="margin-top:5px;max-width:240px">
                <div class="prog-wrap" style="height:4px"><div class="prog-fill" style="width:{{ $pctBar }}%;background:{{ $barCol }}"></div></div>
              </div>
            @endif
          </div>
          @if(!$sudah)
            <button onclick="openKumpul({{ $t->id }}, '{{ addslashes($t->judul) }}')"
                    class="btn btn-sm {{ $isToday||$lewat ? 'btn-blue' : 'btn-outline' }}">
              Kumpulkan
            </button>
          @else
            @if($p->nilai)
              <span class="grade-num" style="color:{{ $p->nilai >= 80 ? 'var(--green)' : ($p->nilai >= 70 ? 'var(--orange)' : 'var(--red)') }}">{{ $p->nilai }}</span>
            @else
              <span class="chip chip-blue">Menunggu nilai</span>
            @endif
          @endif
        </div>
      @empty
        <div class="empty">
          <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Tidak ada tugas aktif 🎉</div>
        </div>
      @endforelse
    </div>
  </div>
  <div class="rcol">
    {{-- Tugas selesai --}}
    <div class="panel">
      <div class="panel-title">Riwayat & nilai</div>
      @forelse($tugasSelesai as $p)
        @php
          $nc = $p->nilai ? ($p->nilai >= 80 ? 'var(--green)' : ($p->nilai >= 70 ? 'var(--orange)' : 'var(--red)')) : 'var(--text-4)';
        @endphp
        <div class="row-item">
          <div style="flex:1">
            <div style="font-size:12px;font-weight:600">{{ $p->tugas->judul }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">
              {{ $p->tugas->mapel->nama }}
              @if($p->terlambat)<span style="color:var(--orange)"> · Terlambat</span>@endif
              · {{ $p->dikumpulkan_at?->format('d M') }}
            </div>
          </div>
          @if($p->nilai)
            <span class="grade-num" style="color:{{ $nc }}">{{ $p->nilai }}</span>
          @else
            <span class="chip chip-gray">Belum dinilai</span>
          @endif
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:16px 0">Belum ada riwayat pengumpulan</div>
      @endforelse
    </div>

    {{-- Statistik pengumpulan --}}
    @if($stats['sudah_kumpul'] > 0)
    <div class="panel">
      <div class="panel-title">Statistik pengumpulan</div>
      @php
        $tepat    = $tugasSelesai->where('terlambat', false)->count();
        $terlambat= $tugasSelesai->where('terlambat', true)->count();
        $total    = $tepat + $terlambat;
        $pctTepat = $total > 0 ? round(($tepat/$total)*100) : 0;
        $circ     = round(239 * (1 - $pctTepat/100));
      @endphp
      <div style="text-align:center;padding:10px 0">
        <svg width="100" height="100" viewBox="0 0 100 100">
          <circle cx="50" cy="50" r="38" fill="none" stroke="var(--border)" stroke-width="10"/>
          <circle cx="50" cy="50" r="38" fill="none" stroke="var(--green)" stroke-width="10"
            stroke-linecap="round" stroke-dasharray="239" stroke-dashoffset="{{ $circ }}"
            transform="rotate(-90 50 50)"/>
          <text x="50" y="46" text-anchor="middle" font-family="Sora,sans-serif" font-size="18" font-weight="700" fill="var(--text)">{{ $pctTepat }}%</text>
          <text x="50" y="60" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-size="8" fill="var(--text-4)" letter-spacing="0.08em">TEPAT WAKTU</text>
        </svg>
      </div>
      <div style="display:flex;justify-content:space-around;text-align:center">
        <div>
          <div style="font-family:var(--font-d);font-size:20px;font-weight:700;color:var(--green)">{{ $tepat }}</div>
          <div style="font-size:10px;color:var(--text-4)">Tepat waktu</div>
        </div>
        <div>
          <div style="font-family:var(--font-d);font-size:20px;font-weight:700;color:var(--orange)">{{ $terlambat }}</div>
          <div style="font-size:10px;color:var(--text-4)">Terlambat</div>
        </div>
      </div>
    </div>
    @endif
  </div>
</div>

{{-- MODAL --}}
<div id="kumpul-modal" style="position:fixed;inset:0;background:rgba(15,23,42,0.4);backdrop-filter:blur(3px);z-index:100;display:none;align-items:center;justify-content:center">
  <div style="background:var(--surface);border-radius:var(--radius-xl);padding:28px;width:440px;max-width:calc(100vw - 32px);position:relative">
    <div style="font-family:var(--font-d);font-size:16px;font-weight:700;margin-bottom:4px" id="modal-judul">Kumpulkan Tugas</div>
    <form id="kumpul-form" method="POST">
      @csrf
      <div style="margin:16px 0 14px">
        <label style="display:block;font-size:11.5px;font-weight:600;color:var(--text-2);margin-bottom:5px">Catatan <span style="font-weight:400;color:var(--text-4)">(opsional)</span></label>
        <textarea name="catatan_siswa" rows="3" placeholder="Tulis catatan untuk guru..." class="form-control" style="resize:vertical"></textarea>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-blue"><svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>Kumpulkan</button>
        <button type="button" onclick="closeKumpul()" class="btn btn-outline">Batal</button>
      </div>
    </form>
    <button onclick="closeKumpul()" style="position:absolute;top:16px;right:16px;width:28px;height:28px;border-radius:50%;background:var(--surface-3);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center">
      <svg width="12" height="12" viewBox="0 0 12 12"><path d="M1 1l10 10M11 1L1 11" stroke="var(--text-3)" fill="none" stroke-width="2"/></svg>
    </button>
  </div>
</div>

@endsection

@push('scripts')
<script>
function openKumpul(id, judul) {
  document.getElementById('modal-judul').textContent = 'Kumpulkan: ' + judul;
  document.getElementById('kumpul-form').action = `/siswa/tugas/${id}/kumpul`;
  document.getElementById('kumpul-modal').style.display = 'flex';
}
function closeKumpul() { document.getElementById('kumpul-modal').style.display = 'none'; }
document.getElementById('kumpul-modal').addEventListener('click', e => { if(e.target === document.getElementById('kumpul-modal')) closeKumpul(); });
</script>
@endpush
