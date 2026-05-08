@extends('layouts.siswa')
@section('title', 'Kehadiran Saya')
@section('page-title', 'Kehadiran Saya')
@section('page-sub', '3 bulan terakhir')

@section('content')

{{-- Stat cards --}}
<div class="stats">
  <div class="stc c-green">
    <div class="st-top">
      <div class="st-lbl">Hadir</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg></div>
    </div>
    <div class="st-val">{{ $rekap['hadir'] }}</div>
    <div class="st-sub">Hari hadir</div>
  </div>
  <div class="stc c-orange">
    <div class="st-top">
      <div class="st-lbl">Sakit</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3M8 11v.5"/></svg></div>
    </div>
    <div class="st-val">{{ $rekap['sakit'] }}</div>
    <div class="st-sub">Dengan surat</div>
  </div>
  <div class="stc c-blue">
    <div class="st-top">
      <div class="st-lbl">Izin</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6"/></svg></div>
    </div>
    <div class="st-val">{{ $rekap['izin'] }}</div>
    <div class="st-sub">Dengan keterangan</div>
  </div>
  <div class="stc c-red">
    <div class="st-top">
      <div class="st-lbl">Alpha</div>
      <div class="st-ico"><svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M10 6L6 10M6 6l4 4"/></svg></div>
    </div>
    <div class="st-val">{{ $rekap['alpha'] }}</div>
    <div class="st-sub">Tanpa keterangan</div>
  </div>
</div>

<div class="two-col">
  <div class="lcol">

    {{-- Riwayat 14 hari --}}
    <div class="panel">
      <div class="panel-title">Riwayat 14 hari terakhir</div>
      <div style="display:flex;gap:4px;flex-wrap:wrap">
        @foreach($riwayatHarian as $r)
          @php
            $bg = match($r['status']) {
              'hadir' => 'var(--green)',
              'sakit' => 'var(--orange)',
              'izin'  => 'var(--blue)',
              'alpha' => 'var(--red)',
              default => 'var(--surface-3)',
            };
            $txt = match($r['status']) {
              'hadir' => '✓',
              'sakit' => 'S',
              'izin'  => 'I',
              'alpha' => 'A',
              default => '-',
            };
            $isToday = $r['tgl']->isToday();
          @endphp
          <div style="display:flex;flex-direction:column;align-items:center;gap:3px">
            <div style="width:32px;height:32px;border-radius:8px;background:{{ $bg }};display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;{{ $isToday ? 'box-shadow:0 0 0 2px var(--navy),0 0 0 4px '.$bg.';' : '' }}">
              {{ $txt }}
            </div>
            <div style="font-size:8.5px;color:var(--text-4)">{{ $r['tgl']->format('d') }}</div>
          </div>
        @endforeach
      </div>
      {{-- Legend --}}
      <div style="display:flex;gap:12px;margin-top:14px;flex-wrap:wrap">
        @foreach(['hadir'=>['var(--green)','Hadir'],'sakit'=>['var(--orange)','Sakit'],'izin'=>['var(--blue)','Izin'],'alpha'=>['var(--red)','Alpha']] as $k=>[$c,$l])
          <div style="display:flex;align-items:center;gap:4px;font-size:10.5px;color:var(--text-3)">
            <div style="width:10px;height:10px;border-radius:3px;background:{{ $c }}"></div>{{ $l }}
          </div>
        @endforeach
        <div style="display:flex;align-items:center;gap:4px;font-size:10.5px;color:var(--text-3)">
          <div style="width:10px;height:10px;border-radius:3px;background:var(--surface-3);border:1px solid var(--border)"></div>Libur / Belum ada
        </div>
      </div>
    </div>

    {{-- Per mapel --}}
    <div class="panel">
      <div class="panel-title">Kehadiran per mata pelajaran</div>
      @forelse($perMapel as $pm)
        @php
          $bc = $pm['persen'] >= 90 ? 'var(--green)' : ($pm['persen'] >= 75 ? 'var(--blue)' : ($pm['persen'] >= 60 ? 'var(--orange)' : 'var(--red)'));
        @endphp
        <div class="bar-row">
          <div class="bar-label">{{ $pm['mapel']?->nama ?? '?' }}</div>
          <div style="display:flex;align-items:center;gap:8px;flex:1">
            <div class="bar-wrap" style="flex:1"><div class="bar-fill" style="width:{{ $pm['persen'] }}%;background:{{ $bc }}"></div></div>
            <div class="bar-pct" style="color:{{ $bc }}">{{ $pm['persen'] }}%</div>
          </div>
          <div style="font-size:10.5px;color:var(--text-4);min-width:50px;text-align:right">{{ $pm['hadir'] }}/{{ $pm['total'] }}</div>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:20px 0">Belum ada data per mapel</div>
      @endforelse
    </div>

  </div>
  <div class="rcol">

    {{-- Donut kehadiran --}}
    <div class="panel">
      <div class="panel-title">Persentase kehadiran</div>
      @php
        $circ = $total > 0 ? round(251 * (1 - $persen / 100)) : 251;
        $donutColor = $persen >= 90 ? 'var(--green)' : ($persen >= 75 ? 'var(--blue)' : ($persen >= 60 ? 'var(--orange)' : 'var(--red)'));
      @endphp
      <div style="text-align:center;padding:8px 0">
        <svg width="130" height="130" viewBox="0 0 130 130">
          <circle cx="65" cy="65" r="40" fill="none" stroke="var(--border)" stroke-width="12"/>
          <circle cx="65" cy="65" r="40" fill="none" stroke="{{ $donutColor }}" stroke-width="12"
            stroke-linecap="round" stroke-dasharray="251" stroke-dashoffset="{{ $circ }}"
            transform="rotate(-90 65 65)"/>
          <text x="65" y="60" text-anchor="middle" font-family="Sora,sans-serif" font-size="22" font-weight="700" fill="var(--text)">{{ $persen }}%</text>
          <text x="65" y="75" text-anchor="middle" font-family="Plus Jakarta Sans,sans-serif" font-size="9" fill="var(--text-4)" letter-spacing="0.06em">KEHADIRAN</text>
        </svg>
      </div>
      <div style="display:flex;justify-content:space-around;text-align:center;margin-top:4px">
        @foreach(['hadir'=>['var(--green)','Hadir'],'sakit'=>['var(--orange)','Sakit'],'izin'=>['var(--blue)','Izin'],'alpha'=>['var(--red)','Alpha']] as $k=>[$c,$l])
          <div>
            <div style="font-family:var(--font-d);font-size:18px;font-weight:700;color:{{ $c }}">{{ $rekap[$k] }}</div>
            <div style="font-size:9.5px;color:var(--text-4)">{{ $l }}</div>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Riwayat lengkap --}}
    <div class="panel">
      <div class="panel-title">Riwayat terkini</div>
      @forelse($kehadiran->take(12) as $k)
        @php
          $kc = match($k->status) {
            'hadir' => ['bg'=>'var(--green-l)','text'=>'var(--green-d)','label'=>'Hadir'],
            'sakit' => ['bg'=>'var(--orange-l)','text'=>'#92400E','label'=>'Sakit'],
            'izin'  => ['bg'=>'var(--blue-l)','text'=>'var(--blue-d)','label'=>'Izin'],
            'alpha' => ['bg'=>'var(--red-l)','text'=>'var(--red-d)','label'=>'Alpha'],
          };
        @endphp
        <div class="row-item">
          <div style="flex:1">
            <div style="font-size:12px;font-weight:600">{{ $k->tanggal->format('d M Y') }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">{{ $k->mapel?->nama ?? 'Umum' }}</div>
          </div>
          <span style="font-size:10.5px;padding:3px 9px;border-radius:9px;font-weight:500;background:{{ $kc['bg'] }};color:{{ $kc['text'] }}">
            {{ $kc['label'] }}
          </span>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:16px 0">Belum ada data kehadiran</div>
      @endforelse
    </div>

  </div>
</div>

@endsection
