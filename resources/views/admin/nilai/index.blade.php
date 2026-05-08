@extends('layouts.admin')
@section('title','Rekap Nilai')
@section('page-title','Rekap Nilai & Rapor')
@section('page-sub', $ta->nama_lengkap)

@section('content')

@php
  $kelasList = \App\Models\Kelas::where('tahun_ajaran_id', $ta->id)->where('is_aktif',true)->get();
  $selected  = request('kelas_id') ? \App\Models\Kelas::find(request('kelas_id')) : $kelasList->first();
  $mapelList = $selected ? \App\Models\GuruMapelKelas::where('kelas_id', $selected->id)
      ->where('tahun_ajaran_id', $ta->id)->with(['mapel','guru'])->get()->unique('mapel_id') : collect();
@endphp

{{-- Pilih kelas --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  <div style="display:flex;gap:6px;flex-wrap:wrap">
    @foreach($kelasList as $k)
      <a href="?kelas_id={{ $k->id }}"
         class="btn btn-sm {{ $selected?->id === $k->id ? 'btn-blue' : 'btn-outline' }}">
        {{ $k->nama }}
      </a>
    @endforeach
  </div>
  @if($selected)
    <a href="{{ route('export.rapor', $selected) }}" target="_blank" class="btn btn-outline btn-sm">
      <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
      Export Rapor (.csv)
    </a>
  @endif
</div>

@if($selected)
  {{-- Loop per mapel --}}
  @foreach($mapelList as $gmk)
    @php
      $siswaList = \App\Models\ProfilSiswa::where('kelas_id', $selected->id)->with('user')->get();
    @endphp
    <div class="panel" style="padding:0;overflow:hidden">
      <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
        <div style="display:flex;align-items:center;gap:10px">
          <div style="width:28px;height:28px;border-radius:8px;background:{{ $gmk->mapel->warna }}22;color:{{ $gmk->mapel->warna }};font-size:9px;font-weight:700;display:flex;align-items:center;justify-content:center">
            {{ $gmk->mapel->kode }}
          </div>
          <div>
            <div style="font-size:13px;font-weight:700">{{ $gmk->mapel->nama }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">{{ $gmk->guru->name }} · KKM {{ $gmk->mapel->kkm }}</div>
          </div>
        </div>
        <a href="{{ route('export.nilai') }}?kelas_id={{ $selected->id }}&mapel_id={{ $gmk->mapel_id }}" target="_blank"
           class="btn btn-outline btn-sm">Export</a>
      </div>

      <table class="rekap-table" style="font-size:12px">
        <thead>
          <tr>
            <th>Siswa</th>
            <th style="text-align:center">Harian</th>
            <th style="text-align:center">UTS</th>
            <th style="text-align:center">UAS</th>
            <th style="text-align:center">Rata²</th>
            <th style="text-align:center">Predikat</th>
            <th style="text-align:center">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($siswaList as $ps)
            @php
              $nilai  = \App\Models\Nilai::where('siswa_id',$ps->user_id)
                  ->where('mapel_id',$gmk->mapel_id)->where('tahun_ajaran_id',$ta->id)->get();
              $harian = $nilai->where('komponen','harian')->avg('nilai');
              $uts    = $nilai->where('komponen','uts')->first()?->nilai;
              $uas    = $nilai->where('komponen','uas')->first()?->nilai;
              $rata   = $nilai->count() ? round($nilai->avg('nilai'),1) : null;
              $kkm    = $gmk->mapel->kkm;
              $nc     = is_null($rata) ? 'var(--text-4)' : ($rata >= 80 ? 'var(--green)' : ($rata >= $kkm ? 'var(--orange)' : 'var(--red)'));
              $pred   = $rata ? \App\Models\NilaiAkhir::hitungPredikat($rata) : '—';
            @endphp
            <tr>
              <td style="font-weight:600">{{ $ps->user->name }}</td>
              <td style="text-align:center"><span class="grade-num">{{ $harian ? round($harian,1) : '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num">{{ $uts ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num">{{ $uas ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num" style="color:{{ $nc }}">{{ $rata ?? '—' }}</span></td>
              <td style="text-align:center">
                <span style="font-family:var(--font-d);font-size:16px;font-weight:700;color:{{ $nc }}">{{ $pred }}</span>
              </td>
              <td style="text-align:center">
                @if(is_null($rata))
                  <span class="chip chip-gray">—</span>
                @elseif($rata >= $kkm)
                  <span class="chip chip-green">Tuntas</span>
                @else
                  <span class="chip chip-red">Remedial</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endforeach
@else
  <div class="panel">
    <div class="empty">
      <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      <div>Pilih kelas di atas untuk melihat rekap nilai</div>
    </div>
  </div>
@endif

@endsection
