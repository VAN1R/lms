@php
  $layout = match(auth()->user()->role) {
      'admin' => 'layouts.admin',
      'guru'  => 'layouts.guru',
      default => 'layouts.siswa',
  };
@endphp

@extends($layout)
@section('title','Profil Saya')
@section('page-title','Profil Saya')
@section('page-sub','Kelola informasi akun')

@section('content')

<div class="two-col" style="grid-template-columns:minmax(0,1fr) minmax(0,1.6fr)">
  <div class="rcol">

    {{-- Kartu profil --}}
    <div style="background:var(--blue);border-radius:var(--radius-xl);padding:28px;position:relative;overflow:hidden;text-align:center">
      <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.1) 1.5px,transparent 1.5px);background-size:16px 16px"></div>
      <div style="position:absolute;top:-30px;right:-30px;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,0.07)"></div>
      <div style="position:relative;z-index:1">
        @php
          $colors = ['#3B82F6','#10B981','#8B5CF6','#F59E0B','#EC4899','#EF4444'];
          $c = $colors[auth()->id() % count($colors)];
        @endphp
        <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.4);display:flex;align-items:center;justify-content:center;font-family:var(--font-d);font-size:24px;font-weight:700;color:#fff;margin:0 auto 14px">
          {{ $user->initials }}
        </div>
        <div style="font-family:var(--font-d);font-size:18px;font-weight:700;color:#fff">{{ $user->name }}</div>
        <div style="font-size:11.5px;color:rgba(255,255,255,0.7);margin-top:4px">{{ $user->email }}</div>
        <div style="margin-top:10px">
          <span style="font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:3px 12px;border-radius:99px;background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25)">
            {{ ucfirst($user->role) }}
          </span>
        </div>
      </div>
    </div>

    {{-- Info singkat --}}
    <div class="panel">
      <div class="panel-title">Informasi Akun</div>
      <div style="display:flex;flex-direction:column;gap:0">
        @if($user->isGuru())
          <div class="row-item">
            <span style="font-size:11.5px;color:var(--text-3);min-width:80px">NIP</span>
            <span style="font-size:12.5px;font-weight:600">{{ $user->profilGuru?->nip ?? '—' }}</span>
          </div>
          <div class="row-item">
            <span style="font-size:11.5px;color:var(--text-3);min-width:80px">No. HP</span>
            <span style="font-size:12.5px">{{ $user->profilGuru?->no_hp ?? '—' }}</span>
          </div>
        @elseif($user->isSiswa())
          <div class="row-item">
            <span style="font-size:11.5px;color:var(--text-3);min-width:80px">NIS</span>
            <span style="font-size:12.5px;font-weight:600">{{ $user->profilSiswa?->nis ?? '—' }}</span>
          </div>
          <div class="row-item">
            <span style="font-size:11.5px;color:var(--text-3);min-width:80px">Kelas</span>
            <span class="chip chip-blue">{{ $user->profilSiswa?->kelas?->nama ?? '—' }}</span>
          </div>
          <div class="row-item">
            <span style="font-size:11.5px;color:var(--text-3);min-width:80px">Orang Tua</span>
            <span style="font-size:12px">{{ $user->profilSiswa?->nama_ortu ?? '—' }}</span>
          </div>
        @endif
        <div class="row-item">
          <span style="font-size:11.5px;color:var(--text-3);min-width:80px">Login terakhir</span>
          <span style="font-size:12px">{{ $user->last_login_at?->diffForHumans() ?? '—' }}</span>
        </div>
        <div class="row-item">
          <span style="font-size:11.5px;color:var(--text-3);min-width:80px">Bergabung</span>
          <span style="font-size:12px">{{ $user->created_at->format('d M Y') }}</span>
        </div>
      </div>
    </div>

    {{-- Aktivitas terkini --}}
    <div class="panel">
      <div class="panel-title">Aktivitas terkini</div>
      @forelse($aktivitas as $log)
        <div class="row-item">
          <div class="icn-box" style="background:var(--blue-l);color:var(--blue)">
            <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>
          </div>
          <div style="flex:1">
            <div style="font-size:12px;font-weight:500">{{ $log->description }}</div>
            <div style="font-size:10px;color:var(--text-4)">{{ $log->created_at->diffForHumans() }}</div>
          </div>
        </div>
      @empty
        <div style="font-size:12px;color:var(--text-4);text-align:center;padding:12px 0">Belum ada aktivitas</div>
      @endforelse
    </div>

  </div>

  <div class="lcol">

    {{-- Edit profil --}}
    <div class="panel">
      <div class="panel-title">Edit Profil</div>

      <form method="POST" action="{{ route('profil.update') }}">
        @csrf @method('PUT')

        <div class="form-group">
          <label>Nama Lengkap *</label>
          <input type="text" name="name" value="{{ old('name', $user->name) }}"
                 class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
          @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}"
                 class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">
          @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        @if($user->isGuru())
          <div style="height:1px;background:var(--border);margin:14px 0"></div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);margin-bottom:12px">Data Guru</div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
              <label>NIP</label>
              <input type="text" name="nip" value="{{ old('nip', $user->profilGuru?->nip) }}" class="form-control">
            </div>
            <div class="form-group">
              <label>No. HP</label>
              <input type="text" name="no_hp" value="{{ old('no_hp', $user->profilGuru?->no_hp) }}" class="form-control" placeholder="08xx-xxxx-xxxx">
            </div>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="2" class="form-control" style="resize:vertical">{{ old('alamat', $user->profilGuru?->alamat) }}</textarea>
          </div>

        @elseif($user->isSiswa())
          <div style="height:1px;background:var(--border);margin:14px 0"></div>
          <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-4);margin-bottom:12px">Data Siswa</div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
              <label>Nama Orang Tua</label>
              <input type="text" name="nama_ortu" value="{{ old('nama_ortu', $user->profilSiswa?->nama_ortu) }}" class="form-control">
            </div>
            <div class="form-group">
              <label>No. HP Orang Tua</label>
              <input type="text" name="no_hp_ortu" value="{{ old('no_hp_ortu', $user->profilSiswa?->no_hp_ortu) }}" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="2" class="form-control" style="resize:vertical">{{ old('alamat', $user->profilSiswa?->alamat) }}</textarea>
          </div>
        @endif

        <button type="submit" class="btn btn-blue btn-sm" style="margin-top:6px">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/></svg>
          Simpan Perubahan
        </button>
      </form>
    </div>

    {{-- Ganti password --}}
    <div class="panel">
      <div class="panel-title">Ganti Password</div>

      <form method="POST" action="{{ route('profil.password') }}">
        @csrf @method('PATCH')

        <div class="form-group">
          <label>Password Lama *</label>
          <div style="position:relative">
            <input type="password" name="password_lama" id="pw-lama"
                   class="form-control {{ $errors->has('password_lama') ? 'is-invalid' : '' }}"
                   placeholder="••••••••">
            <button type="button" onclick="togglePw('pw-lama')" tabindex="-1"
                    style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-4)">
              <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5S1 8 1 8z"/><circle cx="8" cy="8" r="2"/></svg>
            </button>
          </div>
          @error('password_lama')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Password Baru * <span style="font-weight:400;color:var(--text-4)">(min. 8 karakter)</span></label>
          <div style="position:relative">
            <input type="password" name="password_baru" id="pw-baru"
                   class="form-control {{ $errors->has('password_baru') ? 'is-invalid' : '' }}"
                   placeholder="••••••••" oninput="checkStrength(this.value)">
            <button type="button" onclick="togglePw('pw-baru')" tabindex="-1"
                    style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-4)">
              <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5S1 8 1 8z"/><circle cx="8" cy="8" r="2"/></svg>
            </button>
          </div>
          {{-- Strength indicator --}}
          <div style="display:flex;gap:3px;margin-top:5px" id="strength-bars">
            <div id="sb1" style="height:4px;flex:1;border-radius:2px;background:var(--border)"></div>
            <div id="sb2" style="height:4px;flex:1;border-radius:2px;background:var(--border)"></div>
            <div id="sb3" style="height:4px;flex:1;border-radius:2px;background:var(--border)"></div>
            <div id="sb4" style="height:4px;flex:1;border-radius:2px;background:var(--border)"></div>
          </div>
          <div id="strength-label" style="font-size:10px;color:var(--text-4);margin-top:3px"></div>
          @error('password_baru')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
          <label>Konfirmasi Password Baru *</label>
          <input type="password" name="password_baru_confirmation"
                 class="form-control" placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-blue btn-sm" style="margin-top:6px">
          <svg viewBox="0 0 16 16"><rect x="3" y="7" width="10" height="7" rx="2"/><path d="M5 7V5a3 3 0 016 0v2"/></svg>
          Ubah Password
        </button>
      </form>
    </div>

  </div>
</div>

@endsection

@push('scripts')
<script>
function togglePw(id) {
  const inp = document.getElementById(id);
  inp.type  = inp.type === 'password' ? 'text' : 'password';
}

function checkStrength(val) {
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const colors = ['var(--red)','var(--orange)','var(--blue)','var(--green)'];
  const labels = ['Lemah','Cukup','Kuat','Sangat Kuat'];
  const bars   = ['sb1','sb2','sb3','sb4'];

  bars.forEach((id, i) => {
    document.getElementById(id).style.background = i < score ? colors[score - 1] : 'var(--border)';
  });

  const lbl = document.getElementById('strength-label');
  lbl.textContent  = val.length ? labels[score - 1] || '' : '';
  lbl.style.color  = score ? colors[score - 1] : 'var(--text-4)';
}
</script>
@endpush
