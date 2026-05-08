@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard')
@section('page-sub', 'Selamat datang kembali')

@section('content')

{{-- GREETING BANNER --}}
<div class="greeting">
  <div class="greeting-dots"></div>
  <div class="greeting-left">
    <div class="greeting-date" id="greeting-date"></div>
    <div class="greeting-name">
      @php
        $jam = now()->hour;
        $sapa = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
        $sapaan = explode(' ', auth()->user()->name);
        $panggilans = count($sapaan) >= 2 ? $sapaan[0].' '.$sapaan[1] : $sapaan[0];
      @endphp
      Selamat {{ $sapa }},<br>{{ $panggilans }}!
    </div>
    @if($stats['perlu_dinilai'] > 0)
      <div class="greeting-hint">Ada <strong>{{ $stats['perlu_dinilai'] }} tugas</strong> yang menunggu penilaian</div>
    @else
      <div class="greeting-hint">Semua tugas sudah dinilai 🎉</div>
    @endif
  </div>
  <div class="greeting-right">
    <div class="goal-lbl">Jadwal hari ini</div>
    @forelse($jadwalHariIni->take(3) as $j)
      <div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;color:rgba(255,255,255,{{ $loop->first ? '1' : '0.6' }});margin-top:{{ $loop->first ? '4' : '8' }}px">
        <span>{{ $j->kelas->nama }} — {{ $j->mapel->kode }}</span>
        <span style="font-size:11px;color:rgba(255,255,255,0.45)">{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</span>
      </div>
    @empty
      <div style="font-size:12px;color:rgba(255,255,255,0.5);margin-top:4px">Tidak ada jadwal hari ini</div>
    @endforelse
  </div>
</div>

{{-- STAT CARDS --}}
<div class="stats">
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Perlu Dinilai</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['perlu_dinilai'] }}</div>
    <div class="st-sub">Tugas & essay masuk</div>
  </div>
  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Kelas Diampu</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M1 7h14"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['kelas_diampu'] }}</div>
    <div class="st-sub">Semester ini</div>
  </div>
  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Kehadiran Kelas</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg></div>
    </div>
    <div class="st-val">{{ round($stats['rata_kehadiran']) }}%</div>
    <div class="st-sub">Rata-rata hari ini</div>
  </div>
  <div class="stc c-purple">
    <div class="st-top">
      <div class="st-lbl">Tugas Aktif</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg></div>
    </div>
    <div class="st-val">{{ $stats['tugas_aktif'] }}</div>
    <div class="st-sub">Sedang berjalan</div>
  </div>
</div>

{{-- TWO COLUMN --}}
<div class="two-col">
  <div class="lcol">

    {{-- Tugas perlu dinilai --}}
    <div class="panel">
      <div class="panel-title">
        Tugas perlu dinilai
        <a href="{{ route('guru.tugas.index') }}" class="panel-action">Nilai sekarang →</a>
      </div>
      @forelse($tugasPerluDinilai as $t)
        @php
          $colors = ['c-orange','c-blue','c-purple','c-green'];
          $ic = $colors[$loop->index % count($colors)];
        @endphp
        <a href="{{ route('guru.tugas.show', $t) }}" class="tugas-item">
          <div class="icn-box" style="background:var(--orange-l);color:var(--orange)">
            <svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6"/></svg>
          </div>
          <div style="flex:1">
            <div class="tugas-title">{{ $t->judul }}</div>
            <div class="tugas-meta">
              <span class="deadline-warn">{{ $t->belum_dinilai }} belum dinilai</span>
              · Deadline {{ $t->deadline->diffForHumans() }}
            </div>
          </div>
          <span class="chip chip-orange">{{ ucfirst($t->tipe) }}</span>
        </a>
      @empty
        <div class="empty">
          <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Semua tugas sudah dinilai!</div>
        </div>
      @endforelse
    </div>

    {{-- Rekap nilai --}}
    @if($kelasRekap && count($rekapSiswa))
    <div class="panel">
      <div class="panel-title">
        Rekap nilai {{ $kelasRekap->kelas->nama }} — {{ $kelasRekap->mapel->nama }}
        <a href="{{ route('guru.nilai.index') }}" class="panel-action">Lengkap →</a>
      </div>
      <table class="rekap-table">
        <thead>
          <tr>
            <th>Siswa</th>
            <th style="text-align:center">Harian</th>
            <th style="text-align:center">UTS</th>
            <th style="text-align:center">UAS</th>
            <th style="text-align:center">Rata²</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rekapSiswa as $r)
            @php
              $rataColor = is_null($r['rata']) ? 'var(--text-4)'
                : ($r['rata'] >= 80 ? 'var(--green)' : ($r['rata'] >= $kelasRekap->mapel->kkm ? 'var(--orange)' : 'var(--red)'));
            @endphp
            <tr>
              <td><div style="font-weight:600;font-size:12px">{{ $r['siswa']->name }}</div></td>
              <td style="text-align:center"><span class="grade-num">{{ $r['harian'] ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num">{{ $r['uts'] ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num">{{ $r['uas'] ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num" style="color:{{ $rataColor }}">{{ $r['rata'] ?? '—' }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif

  </div>
  <div class="rcol">

    {{-- Jadwal hari ini detail --}}
    <div class="panel">
      <div class="panel-title">Jadwal mengajar hari ini</div>
      @php
        $mapelColors = ['#3B82F6','#F59E0B','#8B5CF6','#10B981','#EC4899','#06B6D4'];
      @endphp
      @forelse($jadwalHariIni as $j)
        <div class="sched-i">
          <div class="s-time">{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</div>
          <div class="s-bar" style="background:{{ $mapelColors[$loop->index % count($mapelColors)] }}"></div>
          <div class="s-body">
            <div class="s-name">{{ $j->mapel->nama }} — {{ $j->kelas->nama }}</div>
            <div class="s-meta">Ruang {{ $j->ruangan ?? '-' }}</div>
          </div>
          <span class="s-tag" style="background:var(--surface-3);color:var(--text-3);border:1px solid var(--border)">
            {{ \Carbon\Carbon::parse($j->jam_mulai)->diffInMinutes(\Carbon\Carbon::parse($j->jam_selesai)) }} mnt
          </span>
        </div>
      @empty
        <div class="empty" style="padding:20px 0">
          <svg viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          <div>Tidak ada jadwal hari ini</div>
        </div>
      @endforelse
    </div>

    {{-- Kehadiran kelas hari ini --}}
    <div class="panel">
      <div class="panel-title">
        Absensi kelas hari ini
        <a href="{{ route('guru.kehadiran.index') }}" class="panel-action">Input →</a>
      </div>
      @forelse($kehadiranKelas as $k)
        @php
          $bc = $k['persen'] >= 90 ? 'var(--green)' : ($k['persen'] >= 75 ? 'var(--blue)' : ($k['persen'] >= 60 ? 'var(--orange)' : 'var(--red)'));
        @endphp
        <div class="bar-row">
          <div class="bar-label" style="font-size:11px">{{ $k['nama'] }}</div>
          <div class="bar-wrap"><div class="bar-fill" style="width:{{ $k['persen'] }}%;background:{{ $bc }}"></div></div>
          <div class="bar-pct" style="color:{{ $bc }};font-size:11px">{{ $k['persen'] }}%</div>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:12px 0">Belum ada data</div>
      @endforelse
      <a href="{{ route('guru.kehadiran.index') }}" class="btn btn-outline btn-sm" style="margin-top:12px;width:100%;justify-content:center">
        Input Absensi Sekarang
      </a>
    </div>

    {{-- Pengumuman --}}
    <div class="panel">
      <div class="panel-title">Pengumuman terbaru</div>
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

@endsection

@push('scripts')
<script>
(function(){
  const el = document.getElementById('greeting-date');
  const d=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const m=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const n=new Date();
  el.textContent=`${d[n.getDay()]}, ${n.getDate()} ${m[n.getMonth()]} ${n.getFullYear()}`;
})();
</script>
@endpush
