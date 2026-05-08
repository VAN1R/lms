@extends('layouts.siswa')
@section('title', 'Nilai')
@section('page-title', 'Nilai & Progress Belajar')
@section('page-sub', 'Semua mata pelajaran')

@section('content')

{{-- Ringkasan atas --}}
<div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:16px 20px;display:flex;align-items:center;gap:24px">
  <div style="text-align:center">
    <div style="font-family:var(--font-d);font-size:36px;font-weight:700;color:{{ ($rataKeseluruhan??0) >= 80 ? 'var(--green)' : (($rataKeseluruhan??0) >= 70 ? 'var(--orange)' : 'var(--red)') }}">
      {{ $rataKeseluruhan ? round($rataKeseluruhan, 1) : '—' }}
    </div>
    <div style="font-size:10.5px;color:var(--text-4)">Rata-rata keseluruhan</div>
  </div>
  <div style="width:1px;background:var(--border);height:48px"></div>
  <div style="flex:1;display:flex;flex-wrap:wrap;gap:12px 24px">
    @php
      $tuntas     = collect($nilaiPerMapel)->filter(fn($n) => $n['rata'] && !$n['bawah_kkm'])->count();
      $remedial   = collect($nilaiPerMapel)->filter(fn($n) => $n['bawah_kkm'])->count();
      $belumAda   = collect($nilaiPerMapel)->filter(fn($n) => is_null($n['rata']))->count();
    @endphp
    <div><div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--green)">{{ $tuntas }}</div><div style="font-size:10px;color:var(--text-4)">Tuntas</div></div>
    @if($remedial > 0)
    <div><div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--red)">{{ $remedial }}</div><div style="font-size:10px;color:var(--text-4)">Perlu remedial</div></div>
    @endif
    <div><div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--text-4)">{{ count($nilaiPerMapel) }}</div><div style="font-size:10px;color:var(--text-4)">Total mapel</div></div>
    <div><div style="font-family:var(--font-d);font-size:22px;font-weight:700;color:var(--blue)">{{ $ta->nama }}</div><div style="font-size:10px;color:var(--text-4)">{{ ucfirst($ta->semester) }}</div></div>
  </div>
</div>

{{-- Grid kartu per mapel --}}
<div class="mapel-grid">
  @foreach($nilaiPerMapel as $n)
    @php
      $rata  = $n['rata'];
      $warna = $n['mapel']->warna ?? '#3B82F6';
      $nc    = is_null($rata) ? '#94A3B8' : ($rata >= 80 ? '#10B981' : ($rata >= $n['mapel']->kkm ? '#F59E0B' : '#EF4444'));
      $pct   = is_null($rata) ? 0 : min(100, $rata);
    @endphp
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden">
      <div style="height:4px;background:{{ $warna }}"></div>
      <div style="padding:14px 15px">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:10px">
          <div>
            <div style="font-size:13.5px;font-weight:700;color:var(--text)">{{ $n['mapel']->nama }}</div>
            <div style="font-size:10.5px;color:var(--text-4);margin-top:2px">{{ $n['guru']->name }}</div>
          </div>
          <div style="text-align:right">
            <div style="font-family:var(--font-d);font-size:28px;font-weight:700;color:{{ $nc }};line-height:1">
              {{ $rata ?? '—' }}
            </div>
            <div style="font-size:9px;color:var(--text-4)">KKM {{ $n['mapel']->kkm }}</div>
          </div>
        </div>

        {{-- Progress bar rata-rata --}}
        <div style="margin-bottom:12px">
          <div style="display:flex;justify-content:space-between;font-size:10.5px;color:var(--text-3);margin-bottom:4px">
            <span>Rata-rata</span>
            <span style="font-weight:600;color:{{ $nc }}">{{ $rata ?? '—' }}</span>
          </div>
          <div class="prog-wrap"><div class="prog-fill" style="width:{{ $pct }}%;background:{{ $nc }}"></div></div>
        </div>

        {{-- Detail per komponen --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;margin-bottom:10px">
          @foreach(['harian'=>'Harian','uts'=>'UTS','uas'=>'UAS'] as $key => $label)
            @php $val = $n[$key]; $vc = is_null($val) ? 'var(--text-4)' : ($val >= 80 ? 'var(--green)' : ($val >= 70 ? 'var(--orange)' : 'var(--red)')); @endphp
            <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:8px;padding:7px 8px;text-align:center">
              <div style="font-size:9px;color:var(--text-4);margin-bottom:2px">{{ $label }}</div>
              <div style="font-family:var(--font-d);font-size:16px;font-weight:700;color:{{ $vc }}">{{ $val ?? '—' }}</div>
            </div>
          @endforeach
        </div>

        {{-- Status --}}
        @if($n['bawah_kkm'])
          <div style="background:var(--red-l);border:1px solid var(--red-b);border-radius:8px;padding:7px 10px;font-size:11px;color:var(--red-d);font-weight:500">
            ⚠ Di bawah KKM — Perlu remedial
          </div>
        @elseif(!is_null($rata))
          <div style="background:var(--green-l);border:1px solid var(--green-b);border-radius:8px;padding:7px 10px;font-size:11px;color:var(--green-d);font-weight:500">
            ✓ Tuntas — Di atas KKM
          </div>
        @else
          <div style="background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:7px 10px;font-size:11px;color:var(--text-4)">
            Belum ada nilai
          </div>
        @endif
      </div>
    </div>
  @endforeach
</div>

{{-- Tabel riwayat nilai --}}
<div class="panel">
  <div class="panel-title">Riwayat nilai per komponen</div>
  <table class="rekap-table">
    <thead>
      <tr>
        <th>Mata Pelajaran</th>
        <th>Komponen</th>
        <th>Keterangan</th>
        <th style="text-align:center">Nilai</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      @php
        $riwayat = \App\Models\Nilai::where('siswa_id', auth()->id())
          ->with('mapel')
          ->latest()
          ->take(20)
          ->get();
      @endphp
      @forelse($riwayat as $r)
        @php $nc = $r->nilai >= 80 ? 'var(--green)' : ($r->nilai >= 70 ? 'var(--orange)' : 'var(--red)'); @endphp
        <tr>
          <td style="font-weight:600">{{ $r->mapel->nama }}</td>
          <td><span class="chip chip-gray">{{ ucfirst($r->komponen) }}</span></td>
          <td style="font-size:12px;color:var(--text-3)">{{ $r->keterangan ?? '—' }}</td>
          <td style="text-align:center"><span class="grade-num" style="color:{{ $nc }}">{{ $r->nilai }}</span></td>
          <td style="font-size:11.5px;color:var(--text-4)">{{ $r->created_at->format('d M Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--text-4)">Belum ada data nilai</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
