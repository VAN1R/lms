@extends('layouts.guru')
@section('title','Penilaian & Rekap')
@section('page-title','Penilaian & Rekap')
@section('page-sub','Nilai siswa per kelas')

@section('content')

<div class="stats stats-3">
  @foreach($avgPerKelas as $i => $avg)
    @php $colors = ['c-green','c-orange','c-blue']; @endphp
    <div class="stc {{ $colors[$i % 3] }}">
      <div class="st-top">
        <div class="st-lbl">Rata-rata {{ $avg['label'] }}</div>
        <div class="st-ico"><svg viewBox="0 0 16 16"><path d="M8 2l1.8 3.6L14 6.3l-3 2.9.7 4.1L8 11.3l-3.7 1.9.7-4.1L2 6.3l4.2-.7z"/></svg></div>
      </div>
      <div class="st-val">{{ $avg['avg'] ?? '—' }}</div>
      <div class="st-sub">Nilai rata-rata kelas</div>
    </div>
  @endforeach
</div>

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
  <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
    <span style="font-size:12px;color:var(--text-3);font-weight:500">Kelas:</span>
    @foreach($kelasDiampu as $gmk)
      @php
        $val = $gmk->kelas_id.'_'.$gmk->mapel_id;
        $def = $kelasDiampu->first() ? $kelasDiampu->first()->kelas_id.'_'.$kelasDiampu->first()->mapel_id : '';
      @endphp
      <a href="?kelas_mapel={{ $val }}"
         class="btn btn-sm {{ request('kelas_mapel', $def) === $val ? 'btn-green' : 'btn-outline' }}">
        {{ $gmk->kelas->nama }} — {{ $gmk->mapel->kode }}
      </a>
    @endforeach
  </div>
  @if($selectedKelasMapel)
    <a href="{{ route('export.nilai') }}?kelas_id={{ $selectedKelasMapel->kelas_id }}&mapel_id={{ $selectedKelasMapel->mapel_id }}"
       target="_blank" class="btn btn-outline btn-sm">
      <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
      Export CSV
    </a>
  @endif
</div>

<div class="two-col">
  <div class="lcol">
    <div class="panel">
      <div class="panel-title">
        Rekap nilai — {{ $selectedKelasMapel ? $selectedKelasMapel->kelas->nama.' '.$selectedKelasMapel->mapel->nama : '—' }}
        <span style="font-size:11px;color:var(--text-4);font-weight:400">KKM: {{ $selectedKelasMapel?->mapel->kkm ?? '—' }}</span>
      </div>
      @if(count($rekapSiswa))
      <table class="rekap-table" style="font-size:12px">
        <thead>
          <tr>
            <th>Siswa</th>
            <th style="text-align:center">Harian</th>
            <th style="text-align:center">UTS</th>
            <th style="text-align:center">UAS</th>
            <th style="text-align:center">Rata²</th>
            <th style="text-align:center">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rekapSiswa as $r)
            @php
              $kkm = $selectedKelasMapel?->mapel->kkm ?? 75;
              $rc  = is_null($r['rata']) ? 'var(--text-4)'
                   : ($r['rata'] >= 80 ? 'var(--green)' : ($r['rata'] >= $kkm ? 'var(--orange)' : 'var(--red)'));
            @endphp
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  @php $cs=['#3B82F6','#10B981','#8B5CF6','#F59E0B','#EC4899','#EF4444']; @endphp
                  <div class="av av-sm" style="background:{{ $cs[$loop->index % count($cs)] }}">{{ $r['siswa']->initials }}</div>
                  <div style="font-weight:600">{{ $r['siswa']->name }}</div>
                </div>
              </td>
              <td style="text-align:center"><span class="grade-num">{{ $r['harian'] ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num">{{ $r['uts'] ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num">{{ $r['uas'] ?? '—' }}</span></td>
              <td style="text-align:center"><span class="grade-num" style="color:{{ $rc }}">{{ $r['rata'] ?? '—' }}</span></td>
              <td style="text-align:center">
                @if(is_null($r['rata']))<span class="chip chip-gray">Belum</span>
                @elseif($r['bawah_kkm'])<span class="chip chip-red">Remedial</span>
                @else<span class="chip chip-green">Tuntas</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @else
        <div class="empty">
          <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Belum ada data nilai. Input nilai di sebelah kanan.</div>
        </div>
      @endif
    </div>

    @php $remedial = collect($rekapSiswa)->filter(fn($r) => $r['bawah_kkm']); @endphp
    @if($remedial->count())
    <div class="panel">
      <div class="panel-title">Perlu remedial ({{ $remedial->count() }} siswa)</div>
      @foreach($remedial as $r)
        <div class="row-item">
          <div class="av av-sm" style="background:var(--red)">{{ $r['siswa']->initials }}</div>
          <div style="flex:1">
            <div style="font-size:12px;font-weight:600">{{ $r['siswa']->name }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">Rata: {{ $r['rata'] }} · Di bawah KKM</div>
          </div>
          <span class="chip chip-red">Remedial</span>
        </div>
      @endforeach
    </div>
    @endif
  </div>

  <div class="rcol">
    <div class="panel">
      <div class="panel-title">Input nilai manual</div>
      <form method="POST" action="{{ route('guru.nilai.store') }}">
        @csrf
        <div class="form-group">
          <label>Kelas — Mata Pelajaran</label>
          <select id="km-select" class="form-control" onchange="updateKelasMapel()">
            <option value="">— Pilih kelas —</option>
            @foreach($kelasDiampu as $gmk)
              <option value="{{ $gmk->kelas_id }}_{{ $gmk->mapel_id }}"
                {{ $selectedKelasMapel && $selectedKelasMapel->kelas_id == $gmk->kelas_id && $selectedKelasMapel->mapel_id == $gmk->mapel_id ? 'selected' : '' }}>
                {{ $gmk->kelas->nama }} — {{ $gmk->mapel->nama }}
              </option>
            @endforeach
          </select>
          <input type="hidden" name="kelas_id" id="kelas_id_input">
          <input type="hidden" name="mapel_id" id="mapel_id_input">
        </div>
        <div class="form-group">
          <label>Siswa</label>
          <select name="siswa_id" id="siswa-select" class="form-control">
            <option value="">— Pilih kelas dulu —</option>
          </select>
        </div>
        <div class="form-group">
          <label>Komponen</label>
          <select name="komponen" class="form-control">
            <option value="harian">Ulangan Harian</option>
            <option value="uts">UTS</option>
            <option value="uas">UAS</option>
            <option value="praktik">Praktik</option>
            <option value="sikap">Sikap</option>
          </select>
        </div>
        <div class="form-group">
          <label>Keterangan <span style="font-weight:400;color:var(--text-4)">(opsional)</span></label>
          <input type="text" name="keterangan" placeholder="UH 1, Quiz Bab 3, dll..." class="form-control">
        </div>
        <div class="form-group">
          <label>Nilai (0–100)</label>
          <input type="number" name="nilai" min="0" max="100" step="0.5"
                 class="form-control {{ $errors->has('nilai') ? 'is-invalid' : '' }}">
          @error('nilai')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-green" style="width:100%;justify-content:center">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Simpan Nilai
        </button>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
const siswaData = @json(
  $kelasDiampu->mapWithKeys(fn($g) => [
      $g->kelas_id.'_'.$g->mapel_id =>
          $g->kelas->siswa()->with('user')->get()
              ->map(fn($p) => ['id'=>$p->user_id,'nama'=>$p->user->name])->values()
  ])
);

function updateKelasMapel() {
  const val = document.getElementById('km-select').value;
  if (!val) return;
  const [k, m] = val.split('_');
  document.getElementById('kelas_id_input').value = k;
  document.getElementById('mapel_id_input').value = m;
  const sel = document.getElementById('siswa-select');
  sel.innerHTML = '<option value="">— Pilih siswa —</option>';
  (siswaData[val] || []).forEach(s => {
    sel.innerHTML += `<option value="${s.id}">${s.nama}</option>`;
  });
}
document.addEventListener('DOMContentLoaded', updateKelasMapel);
</script>
@endpush
