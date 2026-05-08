@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-sub', 'Overview sistem')

@section('content')

{{-- ── STAT CARDS ROW 1 ────────────────────────────────────────── --}}
<div>
  <div class="sec-lbl">Statistik keseluruhan</div>
  <div class="stats">

    <div class="stc c-blue">
      <div class="st-top">
        <div class="st-lbl">Total Siswa</div>
        <div class="st-ico">
          <svg viewBox="0 0 16 16"><circle cx="6" cy="5" r="2.5"/><path d="M1 13c0-2.8 2.2-5 5-5"/><circle cx="11" cy="5" r="2.5"/><path d="M15 13c0-2.8-2.2-5-5-5"/></svg>
        </div>
      </div>
      <div class="st-val">{{ $stats['total_siswa'] }}</div>
      <div class="st-sub">Terdaftar aktif</div>
    </div>

    <div class="stc c-green">
      <div class="st-top">
        <div class="st-lbl">Total Guru</div>
        <div class="st-ico">
          <svg viewBox="0 0 16 16"><circle cx="8" cy="5" r="2.5"/><path d="M3 13c0-2.8 2.2-5 5-5s5 2.2 5 5"/><path d="M12 2l2 2-2 2"/></svg>
        </div>
      </div>
      <div class="st-val">{{ $stats['total_guru'] }}</div>
      <div class="st-sub">Aktif mengajar</div>
    </div>

    <div class="stc c-orange">
      <div class="st-top">
        <div class="st-lbl">Mata Pelajaran</div>
        <div class="st-ico">
          <svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6M5 11h4"/></svg>
        </div>
      </div>
      <div class="st-val">{{ $stats['total_mapel'] }}</div>
      <div class="st-sub">{{ $ta->nama }} {{ ucfirst($ta->semester) }}</div>
    </div>

    <div class="stc c-purple">
      <div class="st-top">
        <div class="st-lbl">Total Kelas</div>
        <div class="st-ico">
          <svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M5 3V2M11 3V2M1 7h14"/></svg>
        </div>
      </div>
      <div class="st-val">{{ $stats['total_kelas'] }}</div>
      <div class="st-sub">Kelas aktif semester ini</div>
    </div>

  </div>
</div>

{{-- ── STAT CARDS ROW 2 ────────────────────────────────────────── --}}
<div class="stats" style="margin-top:-4px">

  <div class="stc c-teal">
    <div class="st-top">
      <div class="st-lbl">Kehadiran Hari Ini</div>
      <div class="st-ico">
        <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg>
      </div>
    </div>
    <div class="st-val">{{ $stats['hadir_hari_ini'] }}</div>
    <div class="st-sub">
      @if($stats['total_siswa'] > 0)
        <span class="up">{{ round(($stats['hadir_hari_ini'] / $stats['total_siswa']) * 100) }}%</span>
      @endif
      dari total siswa
    </div>
  </div>

  <div class="stc c-red">
    <div class="st-top">
      <div class="st-lbl">Alpha Hari Ini</div>
      <div class="st-ico">
        <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M10 6L6 10M6 6l4 4"/></svg>
      </div>
    </div>
    <div class="st-val">{{ $stats['alpha_hari_ini'] }}</div>
    <div class="st-sub">Tanpa keterangan</div>
  </div>

  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Tugas Aktif</div>
      <div class="st-ico">
        <svg viewBox="0 0 16 16"><path d="M4 6h8M4 9h5"/><rect x="2" y="2" width="12" height="12" rx="2"/></svg>
      </div>
    </div>
    <div class="st-val">{{ $stats['tugas_aktif'] }}</div>
    <div class="st-sub">Sedang berjalan</div>
  </div>

  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Online Sekarang</div>
      <div class="st-ico">
        <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>
      </div>
    </div>
    <div class="st-val">{{ $onlineSekarang->count() }}</div>
    <div class="st-sub">Aktif 15 menit terakhir</div>
  </div>

</div>

{{-- ── TWO COL ──────────────────────────────────────────────────── --}}
<div class="two-col">
  <div class="lcol">

    {{-- Kehadiran per kelas --}}
    <div class="panel">
      <div class="panel-title">
        Kehadiran hari ini per kelas
        <a href="{{ route('admin.kehadiran.index') }}" class="panel-action">Lihat semua →</a>
      </div>
      @forelse($kehadiranPerKelas as $k)
        @php
          $color = $k['persen'] >= 90 ? 'var(--green)' : ($k['persen'] >= 75 ? 'var(--blue)' : ($k['persen'] >= 60 ? 'var(--orange)' : 'var(--red)'));
        @endphp
        <div class="bar-row">
          <div class="bar-label">{{ $k['nama'] }}</div>
          <div class="bar-wrap">
            <div class="bar-fill" style="width:{{ $k['persen'] }}%;background:{{ $color }}"></div>
          </div>
          <div class="bar-pct" style="color:{{ $color }}">{{ $k['persen'] }}%</div>
          <div class="bar-count">{{ $k['hadir'] }}/{{ $k['total'] }}</div>
        </div>
      @empty
        <div class="empty">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Belum ada data kehadiran hari ini</div>
        </div>
      @endforelse
    </div>

    {{-- Aktivitas terkini --}}
    <div class="panel">
      <div class="panel-title">
        Aktivitas terkini
        <span class="panel-action">Lihat log →</span>
      </div>
      @forelse($aktivitas as $log)
        <div class="act-item">
          <div class="icn-box" style="background:var(--blue-l);color:var(--blue)">
            <svg viewBox="0 0 16 16"><circle cx="8" cy="6" r="3"/><path d="M3 14c0-2.8 2.2-5 5-5s5 2.2 5 5"/></svg>
          </div>
          <div class="act-body">
            <div class="act-title">{{ $log->description }}</div>
            <div class="act-meta">{{ $log->user?->name ?? 'Sistem' }}</div>
          </div>
          <div class="act-time">{{ $log->created_at->diffForHumans(null, true) }}</div>
        </div>
      @empty
        <div class="empty">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Belum ada aktivitas</div>
        </div>
      @endforelse
    </div>

  </div>
  <div class="rcol">

    {{-- Aksi cepat --}}
    <div class="panel">
      <div class="panel-title">Aksi cepat</div>
      <div class="qa-grid">
        <a href="{{ route('admin.pengguna.create') }}" class="qa">
          <div class="qa-ico" style="background:var(--blue-l);color:var(--blue)">
            <svg viewBox="0 0 16 16"><circle cx="8" cy="6" r="3"/><path d="M3 14c0-2.8 2.2-5 5-5s5 2.2 5 5"/><path d="M13 3l2 2-2 2"/></svg>
          </div>
          <div>
            <div class="qa-lbl">Tambah User</div>
            <div class="qa-sub">Siswa / Guru</div>
          </div>
        </a>
        <a href="{{ route('admin.kelas.create') }}" class="qa">
          <div class="qa-ico" style="background:var(--green-l);color:var(--green)">
            <svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M5 3V2M11 3V2M1 7h14"/></svg>
          </div>
          <div>
            <div class="qa-lbl">Buat Kelas</div>
            <div class="qa-sub">Tahun ajaran</div>
          </div>
        </a>
        <a href="{{ route('admin.pengumuman.create') }}" class="qa">
          <div class="qa-ico" style="background:var(--orange-l);color:var(--orange)">
            <svg viewBox="0 0 16 16"><path d="M8 2a5 5 0 00-5 5v2l-1 2h12l-1-2V7a5 5 0 00-5-5z"/><path d="M6.5 13a1.5 1.5 0 003 0"/></svg>
          </div>
          <div>
            <div class="qa-lbl">Pengumuman</div>
            <div class="qa-sub">Kirim ke semua</div>
          </div>
        </a>
        <a href="{{ route('admin.mapel.index') }}" class="qa">
          <div class="qa-ico" style="background:var(--purple-l);color:var(--purple)">
            <svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6M5 11h4"/></svg>
          </div>
          <div>
            <div class="qa-lbl">Kelola Mapel</div>
            <div class="qa-sub">Mata pelajaran</div>
          </div>
        </a>
      </div>
    </div>

    {{-- Online sekarang --}}
    <div class="panel">
      <div class="panel-title">
        Online sekarang
        <span class="panel-action">{{ $onlineSekarang->count() }} pengguna</span>
      </div>
      @forelse($onlineSekarang->take(5) as $u)
        @php
          $colors = ['#3B82F6','#10B981','#8B5CF6','#F59E0B','#EC4899'];
          $c = $colors[$loop->index % count($colors)];
        @endphp
        <div class="row-item">
          <div class="av av-sm" style="background:{{ $c }}">{{ $u->initials }}</div>
          <div style="flex:1">
            <div style="font-size:12px;font-weight:500">{{ $u->name }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">
              {{ ucfirst($u->role) }}
              @if($u->isSiswa() && $u->profilSiswa?->kelas)
                · {{ $u->profilSiswa->kelas->nama }}
              @endif
            </div>
          </div>
          <div style="width:7px;height:7px;border-radius:50%;background:var(--green)"></div>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:16px 0">
          Tidak ada pengguna online
        </div>
      @endforelse
    </div>

    {{-- Pengumuman terbaru --}}
    <div class="panel">
      <div class="panel-title">
        Pengumuman terbaru
        <a href="{{ route('admin.pengumuman.index') }}" class="panel-action">Kelola →</a>
      </div>
      @forelse($pengumuman as $ann)
        @php
          $dotColor = match($ann->prioritas) {
            'urgent'  => 'var(--red)',
            'penting' => 'var(--orange)',
            default   => 'var(--blue)',
          };
          $chipClass = match($ann->prioritas) {
            'urgent'  => 'chip-red',
            'penting' => 'chip-orange',
            default   => 'chip-blue',
          };
          $chipLabel = match($ann->prioritas) {
            'urgent'  => 'Urgent',
            'penting' => 'Penting',
            default   => ucfirst($ann->target_role),
          };
        @endphp
        <div class="ann-item">
          <div class="ann-dot" style="background:{{ $dotColor }}"></div>
          <div style="flex:1">
            <div style="font-size:12px;font-weight:500">{{ $ann->judul }}</div>
            <div style="font-size:10.5px;color:var(--text-4);margin-top:2px">
              {{ $ann->published_at->format('d M') }}
              @if($ann->target_role !== 'semua') · {{ ucfirst($ann->target_role) }} @endif
            </div>
          </div>
          <span class="chip {{ $chipClass }}">{{ $chipLabel }}</span>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:16px 0">
          Belum ada pengumuman
        </div>
      @endforelse
    </div>

  </div>
</div>

@endsection
