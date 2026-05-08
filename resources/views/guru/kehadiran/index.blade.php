@extends('layouts.guru')

@section('title', 'Input Kehadiran')
@section('page-title', 'Input Kehadiran')
@section('page-sub', 'Catat absensi siswa')

@section('content')

<div class="two-col" style="grid-template-columns:minmax(0,1fr) minmax(0,1.4fr)">
  {{-- Kiri: Pilih kelas --}}
  <div class="rcol">
    <div class="panel">
      <div class="panel-title">Kelas yang diampu</div>
      @forelse($kelasDiampu as $gmk)
        @php
          $key      = $gmk->kelas_id . '_' . $gmk->mapel_id;
          $sudah    = isset($sudahDiisi[$key]);
          $jumlah   = $sudahDiisi[$key]?->count() ?? 0;
        @endphp
        <div class="row-item">
          <div class="icn-box" style="background:{{ $sudah ? 'var(--green-l)' : 'var(--blue-l)' }};color:{{ $sudah ? 'var(--green)' : 'var(--blue)' }}">
            <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg>
          </div>
          <div style="flex:1">
            <div style="font-size:12.5px;font-weight:600">{{ $gmk->kelas->nama }} — {{ $gmk->mapel->nama }}</div>
            <div style="font-size:10.5px;color:var(--text-4)">
              @if($sudah)
                <span style="color:var(--green-d);font-weight:600">✓ Sudah dicatat ({{ $jumlah }} siswa)</span>
              @else
                {{ $gmk->kelas->siswa()->count() }} siswa · Belum dicatat
              @endif
            </div>
          </div>
          <a href="?kelas_id={{ $gmk->kelas_id }}&mapel_id={{ $gmk->mapel_id }}"
             class="btn btn-sm {{ request('kelas_id') == $gmk->kelas_id && request('mapel_id') == $gmk->mapel_id ? 'btn-green' : 'btn-outline' }}">
            {{ request('kelas_id') == $gmk->kelas_id && request('mapel_id') == $gmk->mapel_id ? 'Dipilih' : 'Input' }}
          </a>
        </div>
      @empty
        <div class="empty">
          <svg viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
          <div>Tidak ada kelas yang diampu</div>
        </div>
      @endforelse
    </div>
  </div>

  {{-- Kanan: Form absensi --}}
  <div class="lcol">
    @if(request('kelas_id') && request('mapel_id'))
      @php
        $selectedGmk = $kelasDiampu->where('kelas_id', request('kelas_id'))->where('mapel_id', request('mapel_id'))->first();
        $siswaList   = $selectedGmk?->kelas->siswa()->with('user')->get() ?? collect();
        $key         = request('kelas_id') . '_' . request('mapel_id');
        $existing    = isset($sudahDiisi[$key]) ? $sudahDiisi[$key]->keyBy('siswa_id') : collect();
      @endphp

      @if($selectedGmk)
      <div class="panel">
        <div class="panel-title">
          Absensi {{ $selectedGmk->kelas->nama }} — {{ $selectedGmk->mapel->nama }}
          <span style="font-size:11px;color:var(--text-4);font-weight:400" id="tanggal-hari-ini"></span>
        </div>

        <form method="POST" action="{{ route('guru.kehadiran.store') }}">
          @csrf
          <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
          <input type="hidden" name="mapel_id" value="{{ request('mapel_id') }}">
          <input type="hidden" name="tanggal" value="{{ today()->toDateString() }}" id="tanggal-input">

          {{-- Tombol pilih semua --}}
          <div style="display:flex;gap:6px;margin-bottom:12px;flex-wrap:wrap">
            <button type="button" onclick="setAllStatus('hadir')" class="btn btn-outline btn-sm" style="border-color:var(--green-b);color:var(--green-d)">✓ Semua Hadir</button>
            <button type="button" onclick="setAllStatus('alpha')" class="btn btn-outline btn-sm" style="border-color:var(--red-b);color:var(--red-d)">✗ Semua Alpha</button>
          </div>

          <table style="width:100%;border-collapse:collapse;font-size:12.5px">
            <thead>
              <tr style="border-bottom:1px solid var(--border)">
                <th style="text-align:left;padding:7px 10px;font-size:10px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);background:var(--surface-2);font-weight:600">Siswa</th>
                <th style="text-align:center;padding:7px 8px;font-size:10px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);background:var(--surface-2);font-weight:600">Hadir</th>
                <th style="text-align:center;padding:7px 8px;font-size:10px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);background:var(--surface-2);font-weight:600">Sakit</th>
                <th style="text-align:center;padding:7px 8px;font-size:10px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);background:var(--surface-2);font-weight:600">Izin</th>
                <th style="text-align:center;padding:7px 8px;font-size:10px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);background:var(--surface-2);font-weight:600">Alpha</th>
              </tr>
            </thead>
            <tbody>
              @foreach($siswaList as $profil)
                @php $existingStatus = $existing->get($profil->user_id)?->status ?? 'hadir'; @endphp
                <tr style="border-bottom:1px solid #F1F5F9" class="absen-row">
                  <td style="padding:9px 10px">
                    <input type="hidden" name="kehadiran[{{ $loop->index }}][siswa_id]" value="{{ $profil->user_id }}">
                    <div style="font-weight:600;font-size:12.5px">{{ $profil->user->name }}</div>
                  </td>
                  @foreach(['hadir','sakit','izin','alpha'] as $status)
                  <td style="text-align:center;padding:9px 8px">
                    <input type="radio"
                           name="kehadiran[{{ $loop->parent->index }}][status]"
                           value="{{ $status }}"
                           class="status-radio"
                           data-row="{{ $loop->parent->index }}"
                           {{ $existingStatus === $status ? 'checked' : '' }}
                           style="width:16px;height:16px;accent-color:{{ $status === 'hadir' ? 'var(--green)' : ($status === 'alpha' ? 'var(--red)' : ($status === 'sakit' ? 'var(--orange)' : 'var(--blue)')) }};cursor:pointer">
                  </td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>

          <div style="display:flex;gap:8px;margin-top:16px;align-items:center">
            <button type="submit" class="btn btn-green">
              <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
              Simpan Absensi
            </button>
            <span style="font-size:11px;color:var(--text-4)">{{ $siswaList->count() }} siswa</span>
          </div>
        </form>
      </div>
      @endif
    @else
      <div class="panel">
        <div class="empty">
          <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div>Pilih kelas di sebelah kiri untuk mulai input absensi</div>
        </div>
      </div>
    @endif
  </div>
</div>

@endsection

@push('scripts')
<script>
// Set tanggal
document.getElementById('tanggal-hari-ini').textContent = new Date().toLocaleDateString('id-ID', {weekday:'long',day:'numeric',month:'long',year:'numeric'});

// Set all status
function setAllStatus(status) {
  document.querySelectorAll('.absen-row').forEach(row => {
    const radio = row.querySelector(`input[value="${status}"]`);
    if (radio) radio.checked = true;
  });
}

// Row highlight on selection
document.querySelectorAll('.status-radio').forEach(radio => {
  radio.addEventListener('change', function() {
    const row = this.closest('tr');
    row.style.background = this.value === 'hadir' ? 'var(--green-l)'
      : this.value === 'alpha' ? 'var(--red-l)'
      : this.value === 'sakit' ? 'var(--orange-l)'
      : 'var(--blue-l)';
  });
  // Init color
  if (radio.checked) radio.dispatchEvent(new Event('change'));
});
</script>
@endpush
