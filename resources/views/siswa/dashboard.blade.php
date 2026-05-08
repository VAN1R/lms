@extends('layouts.siswa')
@section('title', 'Beranda')
@section('page-title', 'Beranda')
@section('page-sub', 'Selamat datang')

@section('content')

{{-- GREETING --}}
<div class="greeting">
  <div class="greeting-dots"></div>
  <div class="greeting-left">
    <div class="greeting-date" id="greeting-date"></div>
    <div class="greeting-name">
      @php
        $jam  = now()->hour;
        $sapa = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
        $nm   = explode(' ', auth()->user()->name);
        $panggil = $nm[0];
      @endphp
      Selamat {{ $sapa }}, {{ $panggil }}! 👋
    </div>
    @if($stats['tugas_deadline_hari_ini'] > 0)
      <div class="greeting-hint">
        Ada <strong>{{ $stats['tugas_deadline_hari_ini'] }} tugas</strong> deadline <strong>hari ini</strong> — yuk segera dikerjakan!
      </div>
    @elseif($stats['materi_belum_baca'] > 0)
      <div class="greeting-hint">Ada <strong>{{ $stats['materi_belum_baca'] }} materi baru</strong> yang belum kamu baca.</div>
    @else
      <div class="greeting-hint">Semua tugas dan materi sudah beres 🎉 — kerja bagus!</div>
    @endif
  </div>
  <div class="greeting-right">
    <div class="goal-lbl">Kehadiran bulan ini</div>
    @php
      $totalBulanIni = \App\Models\Kehadiran::where('siswa_id', auth()->id())
        ->whereMonth('tanggal', now()->month)->count();
      $hadirBulanIni = \App\Models\Kehadiran::where('siswa_id', auth()->id())
        ->whereMonth('tanggal', now()->month)->where('status','hadir')->count();
      $pctBulan = $totalBulanIni > 0 ? round(($hadirBulanIni / $totalBulanIni) * 100) : 0;
    @endphp
    <div class="goal-track"><div class="goal-fill" style="width:{{ $pctBulan }}%"></div></div>
    <div class="goal-row">
      <div class="goal-val">{{ $pctBulan }}%</div>
      <div class="goal-max">{{ $hadirBulanIni }}/{{ $totalBulanIni }} hari</div>
    </div>
  </div>
</div>

{{-- STAT CARDS --}}
<div class="stats">
  <div class="stc c-red">
    <div class="st-top">
      <div class="st-lbl">Deadline Hari Ini</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['tugas_deadline_hari_ini'] }}</div>
    <div class="st-sub">
      @if($stats['tugas_deadline_hari_ini'] > 0)
        <span class="dn">Segera kerjakan!</span>
      @else
        Tidak ada hari ini
      @endif
    </div>
  </div>
  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Materi Baru</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6M5 11h4"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['materi_belum_baca'] }}</div>
    <div class="st-sub">Belum dibaca</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Tugas Minggu Ini</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['tugas_deadline_minggu'] }}</div>
    <div class="st-sub">Belum dikumpulkan</div>
  </div>
  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Rata-rata Nilai</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M8 2l1.8 3.6L14 6.3l-3 2.9.7 4.1L8 11.3l-3.7 1.9.7-4.1L2 6.3l4.2-.7z"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['rata_nilai'] ?: '—' }}</div>
    <div class="st-sub">Dari semua mapel</div>
  </div>
</div>

{{-- TWO COLUMN --}}
<div class="two-col">
  <div class="lcol">

    {{-- Tugas aktif --}}
    <div class="panel">
      <div class="panel-title">
        Tugas & deadline
        <a href="{{ route('siswa.tugas.index') }}" class="panel-action">Lihat semua →</a>
      </div>
      @forelse($tugasAktif as $t)
        @php
          $p        = $t->pengumpulan->first();
          $sudah    = $p && in_array($p->status, ['sudah_kumpul','sudah_nilai']);
          $hari     = $t->deadline->diffInDays(now(), false);
          $isToday  = $t->deadline->isToday();
          $lewat    = $t->deadline->isPast() && !$sudah;
          $icoBg    = $sudah ? 'var(--green-l)' : ($isToday || $lewat ? 'var(--red-l)' : 'var(--orange-l)');
          $icoColor = $sudah ? 'var(--green)' : ($isToday || $lewat ? 'var(--red)' : 'var(--orange)');
        @endphp
        <div class="tugas-item">
          <div class="icn-box" style="background:{{ $icoBg }};color:{{ $icoColor }}">
            @if($sudah)
              <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
            @else
              <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>
            @endif
          </div>
          <div style="flex:1">
            <div class="tugas-title">{{ $t->judul }}</div>
            <div class="tugas-meta">
              {{ $t->mapel->nama }}
              @if($sudah)
                · <span style="color:var(--green);font-weight:600">Sudah dikumpulkan</span>
                @if($p->nilai) · Nilai: <strong>{{ $p->nilai }}</strong>@endif
              @elseif($lewat)
                · <span class="deadline-warn">Sudah lewat deadline!</span>
              @elseif($isToday)
                · <span class="deadline-warn">Deadline hari ini {{ $t->deadline->format('H:i') }}!</span>
              @else
                · <span class="deadline-warn">{{ abs($hari) }} hari lagi</span>
              @endif
            </div>
          </div>
          @if(!$sudah)
            <button onclick="openKumpul({{ $t->id }}, '{{ addslashes($t->judul) }}')"
                    class="btn btn-sm {{ $isToday || $lewat ? 'btn-blue' : 'btn-outline' }}">
              {{ $lewat ? 'Kumpul Terlambat' : 'Kumpulkan' }}
            </button>
          @else
            <span class="chip chip-green">Selesai</span>
          @endif
        </div>
      @empty
        <div class="empty">
          <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Tidak ada tugas aktif 🎉</div>
        </div>
      @endforelse
    </div>

    {{-- Nilai terkini --}}
    <div class="panel">
      <div class="panel-title">
        Nilai terkini
        <a href="{{ route('siswa.nilai.index') }}" class="panel-action">Semua nilai →</a>
      </div>
      @forelse($nilaiTerkini as $n)
        @php
          $nc = $n->nilai >= 80 ? 'var(--green)' : ($n->nilai >= 70 ? 'var(--orange)' : 'var(--red)');
        @endphp
        <div class="row-item">
          <div style="flex:1">
            <div style="font-size:12.5px;font-weight:600">{{ $n->mapel->nama }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">{{ $n->keterangan ?? ucfirst($n->komponen) }} · {{ $n->created_at->format('d M') }}</div>
          </div>
          <span class="grade-num" style="color:{{ $nc }}">{{ $n->nilai }}</span>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:16px 0">Belum ada nilai</div>
      @endforelse
    </div>

  </div>
  <div class="rcol">

    {{-- Jadwal hari ini --}}
    <div class="panel">
      <div class="panel-title">
        Jadwal hari ini
        <a href="{{ route('siswa.jadwal.index') }}" class="panel-action">Lengkap →</a>
      </div>
      @php
        $mapelColors = ['#3B82F6','#F59E0B','#8B5CF6','#10B981','#EC4899','#06B6D4'];
        $now = now();
      @endphp
      @forelse($jadwalHariIni as $j)
        @php
          $mulai   = \Carbon\Carbon::parse($j->jam_mulai);
          $selesai = \Carbon\Carbon::parse($j->jam_selesai);
          $sedang  = $now->between($mulai, $selesai);
          $lewat   = $now->gt($selesai);
          $c       = $mapelColors[$loop->index % count($mapelColors)];
          $tagBg   = $sedang ? 'var(--orange-l)' : ($lewat ? 'var(--green-l)' : 'var(--surface-3)');
          $tagColor= $sedang ? '#92400E' : ($lewat ? 'var(--green-d)' : 'var(--text-4)');
          $tagBorder=$sedang ? 'var(--orange-b)' : ($lewat ? 'var(--green-b)' : 'var(--border)');
          $tagLabel= $sedang ? 'Sekarang' : ($lewat ? 'Selesai' : 'Belum');
        @endphp
        <div class="sched-i">
          <div class="s-time">{{ $mulai->format('H:i') }}</div>
          <div class="s-bar" style="background:{{ $c }}"></div>
          <div class="s-body">
            <div class="s-name">{{ $j->mapel->nama }}</div>
            <div class="s-meta">{{ $j->guru->name }} · {{ $j->ruangan ?? 'R. Kelas' }}</div>
          </div>
          <span class="s-tag" style="background:{{ $tagBg }};color:{{ $tagColor }};border:1px solid {{ $tagBorder }}">
            {{ $tagLabel }}
          </span>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:20px 0">Tidak ada jadwal hari ini</div>
      @endforelse
    </div>

    {{-- Materi terbaru --}}
    <div class="panel">
      <div class="panel-title">
        Materi terbaru
        <a href="{{ route('siswa.materi.index') }}" class="panel-action">Lihat semua →</a>
      </div>
      @forelse($materiBaru as $m)
        @php
          $sudahBaca = $m->progress->isNotEmpty();
          $dot = $m->mapel->warna ?? '#3B82F6';
        @endphp
        <div class="ann-item">
          <div class="ann-dot" style="background:{{ $dot }}"></div>
          <div style="flex:1">
            <a href="{{ route('siswa.materi.show', $m) }}" style="font-size:12px;font-weight:600;color:var(--text);text-decoration:none">
              {{ $m->judul }}
            </a>
            <div style="font-size:10.5px;color:var(--text-4);margin-top:2px">
              {{ $m->mapel->nama }} · {{ $m->guru->name }} · {{ $m->published_at?->diffForHumans() }}
            </div>
          </div>
          @if(!$sudahBaca)
            <span class="chip chip-blue" style="font-size:9.5px">Baru</span>
          @endif
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:12px 0">Tidak ada materi baru</div>
      @endforelse
    </div>

    {{-- Pengumuman --}}
    <div class="panel">
      <div class="panel-title">Pengumuman</div>
      @forelse($pengumuman as $ann)
        @php
          $dot = match($ann->prioritas) { 'urgent' => 'var(--red)', 'penting' => 'var(--orange)', default => 'var(--blue)' };
        @endphp
        <div class="ann-item">
          <div class="ann-dot" style="background:{{ $dot }}"></div>
          <div>
            <div style="font-size:12px;font-weight:500">{{ $ann->judul }}</div>
            <div style="font-size:10.5px;color:var(--text-4);margin-top:2px">{{ $ann->published_at->format('d M Y') }}</div>
          </div>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:12px 0">Tidak ada pengumuman</div>
      @endforelse
    </div>

  </div>
</div>

{{-- MODAL KUMPUL TUGAS --}}
<div id="kumpul-modal" style="position:fixed;inset:0;background:rgba(15,23,42,0.4);backdrop-filter:blur(3px);z-index:100;display:none;align-items:center;justify-content:center">
  <div style="background:var(--surface);border-radius:var(--radius-xl);padding:28px;width:440px;max-width:calc(100vw - 32px);position:relative">
    <div style="font-family:var(--font-d);font-size:16px;font-weight:700;margin-bottom:4px" id="modal-judul">Kumpulkan Tugas</div>
    <div style="font-size:12px;color:var(--text-4);margin-bottom:20px">Konfirmasi pengumpulan tugas</div>
    <form id="kumpul-form" method="POST">
      @csrf
      <div style="margin-bottom:14px">
        <label style="display:block;font-size:11.5px;font-weight:600;color:var(--text-2);margin-bottom:5px">
          Catatan <span style="font-weight:400;color:var(--text-4)">(opsional)</span>
        </label>
        <textarea name="catatan_siswa" rows="3" placeholder="Tulis catatan atau keterangan untuk guru..."
                  class="form-control" style="resize:vertical"></textarea>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-blue">
          <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
          Kumpulkan Sekarang
        </button>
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
(function(){
  const el=document.getElementById('greeting-date');
  const d=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const m=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const n=new Date();
  el.textContent=`${d[n.getDay()]}, ${n.getDate()} ${m[n.getMonth()]} ${n.getFullYear()}`;
})();

function openKumpul(tugasId, judul) {
  document.getElementById('modal-judul').textContent = 'Kumpulkan: ' + judul;
  document.getElementById('kumpul-form').action = `/siswa/tugas/${tugasId}/kumpul`;
  document.getElementById('kumpul-modal').style.display = 'flex';
}
function closeKumpul() {
  document.getElementById('kumpul-modal').style.display = 'none';
}
document.getElementById('kumpul-modal').addEventListener('click', function(e){
  if (e.target === this) closeKumpul();
});
</script>
@endpush
