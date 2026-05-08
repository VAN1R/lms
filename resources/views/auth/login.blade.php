<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — LearnUp LMS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#3B82F6;--blue-d:#1D4ED8;--blue-l:#EFF6FF;--blue-b:#BFDBFE;
  --green:#10B981;--green-l:#ECFDF5;
  --red:#EF4444;--red-l:#FEF2F2;--red-b:#FECACA;--red-d:#DC2626;
  --navy:#1E2875;
  --text:#0F172A;--text-2:#475569;--text-3:#64748B;--text-4:#94A3B8;
  --border:#E2E8F0;--bg:#EEF2FF;--surface:#FFFFFF;--surface-2:#F8FAFC;--surface-3:#F1F5F9;
  --radius:12px;--radius-lg:16px;
  --font:'Plus Jakarta Sans',sans-serif;
  --font-d:'Sora',sans-serif;
}

body{
  font-family:var(--font);
  background:var(--bg);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  position:relative;
  overflow:hidden;
}

/* Dot grid background */
body::before{
  content:'';
  position:fixed;
  inset:0;
  background-image:radial-gradient(#C7D2FE 1px,transparent 1px);
  background-size:22px 22px;
  pointer-events:none;
  z-index:0;
}

/* Decorative blobs */
.blob{
  position:fixed;
  border-radius:50%;
  filter:blur(70px);
  pointer-events:none;
  z-index:0;
}
.blob-1{width:400px;height:400px;background:rgba(59,130,246,0.12);top:-100px;left:-100px;}
.blob-2{width:300px;height:300px;background:rgba(16,185,129,0.08);bottom:-80px;right:-80px;}
.blob-3{width:200px;height:200px;background:rgba(139,92,246,0.07);bottom:100px;left:20%;}

.card{
  position:relative;
  z-index:1;
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:24px;
  width:420px;
  padding:40px;
  box-shadow:0 4px 6px -1px rgba(0,0,0,0.04),0 20px 60px -10px rgba(30,40,117,0.1);
}

/* Logo */
.logo-area{text-align:center;margin-bottom:32px;}
.logo-sq{
  width:52px;height:52px;border-radius:16px;
  background:var(--navy);
  display:inline-flex;align-items:center;justify-content:center;
  margin-bottom:14px;
  box-shadow:0 8px 24px rgba(30,40,117,0.25);
}
.logo-sq svg{width:26px;height:26px;stroke:#fff;fill:none;stroke-width:2.2;}
.brand-name{font-family:var(--font-d);font-size:24px;font-weight:700;color:var(--navy);}
.brand-sub{font-size:12px;color:var(--text-4);margin-top:4px;letter-spacing:0.04em;}

/* Alert error */
.alert-error{
  background:var(--red-l);
  border:1px solid var(--red-b);
  border-radius:var(--radius);
  padding:10px 14px;
  font-size:12.5px;
  color:var(--red-d);
  margin-bottom:20px;
  display:flex;
  align-items:center;
  gap:8px;
}
.alert-error svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;flex-shrink:0;}

/* Alert success */
.alert-success{
  background:var(--green-l);
  border:1px solid #A7F3D0;
  border-radius:var(--radius);
  padding:10px 14px;
  font-size:12.5px;
  color:#065F46;
  margin-bottom:20px;
}

/* Form */
.form-group{margin-bottom:18px;}
label{
  display:block;
  font-size:12px;
  font-weight:600;
  color:var(--text-2);
  margin-bottom:6px;
}
.input-wrap{position:relative;}
.input-wrap svg{
  position:absolute;left:13px;top:50%;transform:translateY(-50%);
  width:15px;height:15px;stroke:var(--text-4);fill:none;stroke-width:1.5;
  pointer-events:none;
}
input[type="email"],
input[type="password"]{
  width:100%;
  padding:11px 14px 11px 40px;
  font-size:13.5px;
  font-family:var(--font);
  color:var(--text);
  background:var(--surface-2);
  border:1.5px solid var(--border);
  border-radius:var(--radius);
  outline:none;
  transition:border-color 0.15s,background 0.15s,box-shadow 0.15s;
}
input:focus{
  border-color:var(--blue);
  background:#fff;
  box-shadow:0 0 0 3px rgba(59,130,246,0.1);
}
input.is-invalid{border-color:var(--red);background:var(--red-l);}

.form-error{font-size:11px;color:var(--red-d);margin-top:5px;}

/* Remember & Forgot */
.form-footer{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;}
.remember{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text-3);cursor:pointer;}
.remember input[type="checkbox"]{
  width:15px;height:15px;accent-color:var(--blue);cursor:pointer;
}
.forgot{font-size:12px;color:var(--blue);font-weight:600;text-decoration:none;}
.forgot:hover{text-decoration:underline;}

/* Submit button */
.btn-login{
  width:100%;
  padding:12px;
  background:var(--navy);
  color:#fff;
  font-family:var(--font);
  font-size:14px;
  font-weight:700;
  border:none;
  border-radius:var(--radius);
  cursor:pointer;
  transition:all 0.15s;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  letter-spacing:0.01em;
}
.btn-login:hover{background:#162060;box-shadow:0 8px 24px rgba(30,40,117,0.25);}
.btn-login:active{transform:scale(0.99);}
.btn-login svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;}

/* Demo hint */
.demo-hint{
  margin-top:24px;
  padding:14px;
  background:var(--surface-2);
  border:1px solid var(--border);
  border-radius:var(--radius);
  font-size:11px;
  color:var(--text-3);
  line-height:1.6;
}
.demo-hint strong{color:var(--text-2);}
.demo-accounts{margin-top:8px;display:flex;flex-direction:column;gap:4px;}
.demo-row{display:flex;align-items:center;gap:8px;}
.demo-badge{
  font-size:9px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;
  padding:1px 7px;border-radius:6px;flex-shrink:0;
}
.d-admin{background:rgba(239,68,68,0.12);color:#DC2626;}
.d-guru{background:rgba(16,185,129,0.12);color:#065F46;}
.d-siswa{background:rgba(59,130,246,0.12);color:#1D4ED8;}
.demo-email{font-family:monospace;font-size:10.5px;color:var(--text-2);}

/* Bottom bar (gradient accent) */
.card::after{
  content:'';
  position:absolute;
  bottom:0;left:0;right:0;height:3px;
  background:linear-gradient(to right,var(--blue),var(--green));
  border-radius:0 0 24px 24px;
}

/* Show password toggle */
.toggle-pw{
  position:absolute;right:13px;top:50%;transform:translateY(-50%);
  width:16px;height:16px;stroke:var(--text-4);fill:none;stroke-width:1.5;
  cursor:pointer;
}
.toggle-pw:hover{stroke:var(--text-2);}
</style>
</head>
<body>
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<div class="card">
  <!-- Logo -->
  <div class="logo-area">
    <div class="logo-sq">
      <svg viewBox="0 0 24 24">
        <path d="M12 3L4 7v5c0 4.4 3.4 8.5 8 9.5 4.6-1 8-5.1 8-9.5V7L12 3z"/>
        <path d="M9 12l2 2 4-4"/>
      </svg>
    </div>
    <div class="brand-name">LearnUp</div>
    <div class="brand-sub">Learning Management System</div>
  </div>

  {{-- Flash success (misal setelah logout) --}}
  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  {{-- Error umum --}}
  @if($errors->any())
    <div class="alert-error">
      <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3M8 11v.5"/></svg>
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('login.post') }}">
    @csrf

    <!-- Email -->
    <div class="form-group">
      <label for="email">Email</label>
      <div class="input-wrap">
        <svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M1 6l7 4 7-4"/></svg>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="nama@learnup.sch.id"
          autocomplete="email"
          class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
          required
        >
      </div>
      @error('email')
        <div class="form-error">{{ $message }}</div>
      @enderror
    </div>

    <!-- Password -->
    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrap">
        <svg viewBox="0 0 16 16"><rect x="3" y="7" width="10" height="7" rx="2"/><path d="M5 7V5a3 3 0 016 0v2"/></svg>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="••••••••"
          autocomplete="current-password"
          class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
          required
        >
        <svg class="toggle-pw" viewBox="0 0 16 16" id="eye-icon" onclick="togglePw()" title="Tampilkan password">
          <path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5S1 8 1 8z"/>
          <circle cx="8" cy="8" r="2"/>
        </svg>
      </div>
    </div>

    <!-- Remember & Forgot -->
    <div class="form-footer">
      <label class="remember">
        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        Ingat saya
      </label>
      <a href="#" class="forgot">Lupa password?</a>
    </div>

    <button type="submit" class="btn-login">
      <svg viewBox="0 0 16 16"><path d="M10 3l5 5-5 5M15 8H5"/><path d="M3 14H2a1 1 0 01-1-1V3a1 1 0 011-1h1"/></svg>
      Masuk ke LearnUp
    </button>
  </form>

  <!-- Demo accounts hint -->
  <div class="demo-hint">
    <strong>Akun demo tersedia:</strong>
    <div class="demo-accounts">
      <div class="demo-row">
        <span class="demo-badge d-admin">Admin</span>
        <span class="demo-email">admin@learnup.sch.id</span>
      </div>
      <div class="demo-row">
        <span class="demo-badge d-guru">Guru</span>
        <span class="demo-email">wahyu@learnup.sch.id</span>
      </div>
      <div class="demo-row">
        <span class="demo-badge d-siswa">Siswa</span>
        <span class="demo-email">ahmad.fauzi@siswa.learnup.sch.id</span>
      </div>
      <div style="margin-top:2px;color:var(--text-4)">Password: <span style="font-family:monospace;color:var(--text-2)">password</span></div>
    </div>
  </div>
</div>

<script>
function togglePw() {
  const inp = document.getElementById('password');
  const ico = document.getElementById('eye-icon');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.innerHTML = '<path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5S1 8 1 8z"/><circle cx="8" cy="8" r="2"/><line x1="2" y1="2" x2="14" y2="14"/>';
  } else {
    inp.type = 'password';
    ico.innerHTML = '<path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5S1 8 1 8z"/><circle cx="8" cy="8" r="2"/>';
  }
}
</script>
</body>
</html>
