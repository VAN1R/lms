<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') — LearnUp Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
/* ─── RESET & ROOT ─────────────────────────────────────── */
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --blue:#3B82F6;--blue-d:#1D4ED8;--blue-l:#EFF6FF;--blue-b:#BFDBFE;
  --green:#10B981;--green-l:#ECFDF5;--green-b:#A7F3D0;--green-d:#065F46;
  --orange:#F59E0B;--orange-l:#FFFBEB;--orange-b:#FCD34D;
  --pink:#EC4899;--pink-l:#FDF2F8;
  --purple:#8B5CF6;--purple-l:#F5F3FF;--purple-b:#DDD6FE;--purple-d:#5B21B6;
  --red:#EF4444;--red-l:#FEF2F2;--red-b:#FECACA;--red-d:#DC2626;
  --teal:#06B6D4;--teal-l:#ECFEFF;
  --navy:#1E2875;
  --text:#0F172A;--text-2:#475569;--text-3:#64748B;--text-4:#94A3B8;
  --border:#E2E8F0;--bg:#EEF2FF;--surface:#FFFFFF;--surface-2:#F8FAFC;--surface-3:#F1F5F9;
  --sb-w:234px;
  --radius:12px;--radius-lg:16px;--radius-xl:20px;
  --font:'Plus Jakarta Sans',sans-serif;
  --font-d:'Sora',sans-serif;
}
body{font-family:var(--font);background:var(--bg);color:var(--text);min-height:100vh;overflow:hidden}

/* ─── LAYOUT ─────────────────────────────────────────────── */
.app{display:flex;height:100vh;overflow:hidden;position:relative}
.app::before{content:'';position:absolute;inset:0;background-image:radial-gradient(#C7D2FE 1px,transparent 1px);background-size:22px 22px;pointer-events:none;z-index:0}

/* ─── SIDEBAR ─────────────────────────────────────────────── */
.sb{width:var(--sb-w);min-width:var(--sb-w);background:var(--navy);display:flex;flex-direction:column;position:relative;z-index:10;flex-shrink:0;height:100vh;overflow-y:auto}
.sb::-webkit-scrollbar{width:4px}
.sb::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.15);border-radius:4px}
.sb::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(to right,var(--blue),var(--green));z-index:1}
.sb::after{content:'';position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.03) 1px,transparent 1px);background-size:18px 18px;pointer-events:none}

.sb-head{padding:24px 20px 18px;position:relative;z-index:1}
.sb-head::after{content:'';position:absolute;bottom:0;left:20px;right:20px;height:1px;background:rgba(255,255,255,0.09)}
.logo-row{display:flex;align-items:center;gap:11px}
.logo-sq{width:38px;height:38px;border-radius:11px;background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.logo-sq svg{width:20px;height:20px;stroke:#fff;fill:none;stroke-width:2.2}
.brand-name{font-family:var(--font-d);font-size:18px;font-weight:700;color:#fff}
.brand-tag{font-size:9.5px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(255,255,255,0.38);margin-top:2px}

.sb-profile{padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.08);display:flex;align-items:center;gap:10px;position:relative;z-index:1}
.uavt{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0;background:var(--red)}
.u-name{font-size:12.5px;font-weight:600;color:#fff}
.u-role-txt{font-size:10px;color:rgba(255,255,255,0.42);margin-top:1px}
.role-badge{display:inline-block;margin-top:3px;font-size:9px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;padding:1px 7px;border-radius:6px;background:rgba(239,68,68,0.25);color:#FCA5A5;border:1px solid rgba(239,68,68,0.3)}

.sb-nav{flex:1;padding:14px 11px 0;position:relative;z-index:1}
.ng{margin-bottom:16px}
.ng-lbl{font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.25);padding:0 9px;margin-bottom:4px;display:flex;align-items:center;gap:7px}
.ng-lbl::after{content:'';flex:1;height:1px;background:rgba(255,255,255,0.07)}
.ni{display:flex;align-items:center;gap:8px;padding:8px 9px;border-radius:9px;font-size:12px;color:rgba(255,255,255,0.42);text-decoration:none;margin-bottom:1px;position:relative;transition:all 0.14s;user-select:none}
.ni:hover{color:rgba(255,255,255,0.75);background:rgba(255,255,255,0.07)}
.ni.on{color:#fff;font-weight:600;background:rgba(59,130,246,0.32)}
.ni.on::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:3px;height:20px;background:var(--blue);border-radius:0 3px 3px 0}
.ni svg{width:14px;height:14px;flex-shrink:0;opacity:0.45;stroke:currentColor;fill:none;stroke-width:1.5}
.ni.on svg{opacity:1}
.ni-pill{margin-left:auto;background:rgba(59,130,246,0.28);color:#93C5FD;font-size:9px;padding:1px 6px;border-radius:8px;font-weight:600}
.ni-red{margin-left:auto;background:rgba(239,68,68,0.25);color:#FCA5A5;font-size:9px;padding:1px 6px;border-radius:8px;font-weight:600}

.sb-bottom{padding:14px 11px;position:relative;z-index:1}
.sb-widget{background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.09);border-radius:13px;padding:12px 13px;margin-bottom:10px}
.sw-lbl{font-size:9px;letter-spacing:0.14em;text-transform:uppercase;color:rgba(255,255,255,0.3);margin-bottom:7px}
.sw-row{display:flex;align-items:center;justify-content:space-between}
.sw-item{text-align:center}
.sw-num{font-family:var(--font-d);font-size:20px;font-weight:700;line-height:1}
.sw-unit{font-size:9.5px;color:rgba(255,255,255,0.35);margin-top:2px}
.sw-div{width:1px;height:30px;background:rgba(255,255,255,0.1)}

.logout-btn{display:flex;align-items:center;gap:8px;padding:9px 9px;border-radius:9px;font-size:12px;color:rgba(255,255,255,0.4);cursor:pointer;text-decoration:none;transition:all 0.14s;border:none;background:transparent;width:100%;font-family:var(--font)}
.logout-btn:hover{color:rgba(255,255,255,0.75);background:rgba(255,255,255,0.07)}
.logout-btn svg{width:14px;height:14px;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:1.5}

/* ─── MAIN ─────────────────────────────────────────────────── */
.main{flex:1;min-width:0;display:flex;flex-direction:column;overflow:hidden;position:relative;z-index:1}

.topbar{display:flex;align-items:center;justify-content:space-between;padding:0 24px;height:54px;background:var(--surface);border-bottom:1px solid var(--border);flex-shrink:0;z-index:5}
.pg-ttl{font-family:var(--font-d);font-size:17px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:8px}
.pg-sub{font-size:11.5px;font-weight:400;color:var(--text-4);margin-left:2px}
.tb-r{display:flex;align-items:center;gap:8px}
.tb-date{font-size:11.5px;color:var(--text-3);background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:5px 10px}
.ibt{width:32px;height:32px;border-radius:50%;background:var(--surface-3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;flex-shrink:0}
.ibt svg{width:14px;height:14px;stroke:var(--text-3);fill:none;stroke-width:1.5}
.npip{position:absolute;top:5px;right:5px;width:6px;height:6px;border-radius:50%;background:var(--red);border:1.5px solid #fff}
.user-btn{display:flex;align-items:center;gap:6px;border-radius:20px;padding:5px 12px;font-size:11px;font-weight:600;cursor:pointer;border:1px solid;background:var(--red-l);color:var(--red-d);border-color:var(--red-b)}
.user-btn svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:2}

/* PAGE SCROLL */
.page-wrap{flex:1;overflow-y:auto}
.page-wrap::-webkit-scrollbar{width:5px}
.page-wrap::-webkit-scrollbar-thumb{background:#CBD5E1;border-radius:4px}

/* ─── CONTENT COMMON ────────────────────────────────────────── */
.cx{padding:20px 24px 32px;display:flex;flex-direction:column;gap:18px}
.sec-lbl{font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-4);font-weight:600;margin-bottom:11px;display:flex;align-items:center;gap:8px}
.sec-lbl::after{content:'';flex:1;height:1px;background:var(--border)}

/* STAT CARDS */
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px}
.stats-3{grid-template-columns:repeat(3,minmax(0,1fr))}
.stats-2{grid-template-columns:repeat(2,minmax(0,1fr))}
.stc{border-radius:var(--radius-lg);padding:15px 17px;background:var(--surface);border:1px solid var(--border);position:relative;overflow:hidden}
.stc::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:var(--radius-lg) var(--radius-lg) 0 0}
.stc.c-blue::before{background:var(--blue)}
.stc.c-green::before{background:var(--green)}
.stc.c-orange::before{background:var(--orange)}
.stc.c-purple::before{background:var(--purple)}
.stc.c-red::before{background:var(--red)}
.stc.c-teal::before{background:var(--teal)}
.stc.c-pink::before{background:var(--pink)}
.st-top{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px}
.st-lbl{font-size:10px;color:var(--text-3);font-weight:500}
.st-ico{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.st-ico svg{width:15px;height:15px;fill:none;stroke:currentColor;stroke-width:1.5}
.stc.c-blue .st-ico{background:var(--blue-l);color:var(--blue)}
.stc.c-green .st-ico{background:var(--green-l);color:var(--green)}
.stc.c-orange .st-ico{background:var(--orange-l);color:var(--orange)}
.stc.c-purple .st-ico{background:var(--purple-l);color:var(--purple)}
.stc.c-red .st-ico{background:var(--red-l);color:var(--red)}
.stc.c-teal .st-ico{background:var(--teal-l);color:var(--teal)}
.stc.c-pink .st-ico{background:var(--pink-l);color:var(--pink)}
.st-val{font-family:var(--font-d);font-size:30px;font-weight:700;line-height:1;color:var(--text)}
.st-sub{font-size:10.5px;color:var(--text-4);margin-top:5px;display:flex;align-items:center;gap:4px}
.up{color:var(--green);font-weight:600;font-size:10px}
.dn{color:var(--red);font-weight:600;font-size:10px}

/* PANEL */
.panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:16px 18px}
.panel-title{font-size:13px;font-weight:700;color:var(--text);margin-bottom:14px;display:flex;align-items:center;justify-content:space-between}
.panel-action{font-size:11px;font-weight:600;color:var(--blue);cursor:pointer;text-decoration:none}
.panel-action:hover{text-decoration:underline}

/* TWO COL */
.two-col{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:14px;align-items:start}
.two-col-eq{grid-template-columns:1fr 1fr}
.lcol,.rcol{display:flex;flex-direction:column;gap:14px}

/* ROW ITEM */
.row-item{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #F1F5F9}
.row-item:last-child{border-bottom:none}

/* BAR */
.bar-row{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #F1F5F9}
.bar-row:last-child{border-bottom:none}
.bar-label{font-size:12px;font-weight:600;color:var(--text);min-width:36px}
.bar-wrap{flex:1;height:8px;background:var(--surface-3);border-radius:99px;overflow:hidden}
.bar-fill{height:8px;border-radius:99px}
.bar-pct{font-size:11px;font-weight:600;min-width:34px;text-align:right}
.bar-count{font-size:10.5px;color:var(--text-4);min-width:42px;text-align:right}

/* AVATAR */
.av{border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff;flex-shrink:0}
.av-sm{width:30px;height:30px;font-size:10px}
.av-md{width:36px;height:36px;font-size:12px}
.av-lg{width:44px;height:44px;font-size:14px}

/* CHIP */
.chip{font-size:10px;padding:3px 9px;border-radius:9px;flex-shrink:0;font-weight:500}
.chip-green{background:var(--green-l);color:var(--green-d);border:1px solid var(--green-b)}
.chip-blue{background:var(--blue-l);color:var(--blue-d);border:1px solid var(--blue-b)}
.chip-orange{background:var(--orange-l);color:#92400E;border:1px solid var(--orange-b)}
.chip-red{background:var(--red-l);color:var(--red-d);border:1px solid var(--red-b)}
.chip-gray{background:var(--surface-3);color:var(--text-4);border:1px solid var(--border)}
.chip-purple{background:var(--purple-l);color:var(--purple-d);border:1px solid var(--purple-b)}

/* BTN */
.btn{display:inline-flex;align-items:center;gap:7px;border:none;border-radius:20px;padding:9px 20px;font-size:12.5px;font-weight:600;font-family:var(--font);cursor:pointer;transition:opacity 0.15s;text-decoration:none}
.btn:hover{opacity:0.88}
.btn svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:2.2}
.btn-blue{background:var(--blue);color:#fff}
.btn-green{background:var(--green);color:#fff}
.btn-red{background:var(--red);color:#fff}
.btn-outline{background:var(--surface);color:var(--text-2);border:1.5px solid var(--border)}
.btn-sm{padding:6px 14px;font-size:11.5px}

/* ICON BOX */
.icn-box{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.icn-box svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:1.5}

/* QUICK ACTION */
.qa-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.qa{display:flex;align-items:center;gap:9px;padding:11px 13px;border-radius:var(--radius);border:1.5px solid var(--border);cursor:pointer;transition:all 0.13s;background:var(--surface-2);text-decoration:none}
.qa:hover{background:var(--blue-l);border-color:var(--blue-b)}
.qa-ico{width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.qa-ico svg{width:13px;height:13px;fill:none;stroke:currentColor;stroke-width:1.5}
.qa-lbl{font-size:11.5px;font-weight:600;color:var(--text-2)}
.qa-sub{font-size:10px;color:var(--text-4);margin-top:1px}

/* ANNOUNCEMENT */
.ann-item{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid #F1F5F9}
.ann-item:last-child{border-bottom:none}
.ann-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-top:4px}

/* ACTIVITY */
.act-item{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid #F1F5F9}
.act-item:last-child{border-bottom:none}
.act-body{flex:1;min-width:0}
.act-title{font-size:12px;font-weight:500;color:var(--text);line-height:1.3}
.act-meta{font-size:10.5px;color:var(--text-4);margin-top:2px}
.act-time{font-size:10px;color:#CBD5E1;flex-shrink:0;margin-top:2px}

/* REKAP TABLE */
.rekap-table{width:100%;border-collapse:collapse;font-size:12.5px}
.rekap-table th{text-align:left;padding:8px 12px;font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-4);font-weight:600;border-bottom:1px solid var(--border);background:var(--surface-2)}
.rekap-table td{padding:10px 12px;border-bottom:1px solid #F1F5F9;color:var(--text-2);vertical-align:middle}
.rekap-table tr:last-child td{border-bottom:none}
.rekap-table tr:hover td{background:#FAFBFF}

/* FLASH */
.flash{padding:11px 15px;border-radius:var(--radius);font-size:12.5px;font-weight:500;margin-bottom:16px;display:flex;align-items:center;gap:8px}
.flash svg{width:14px;height:14px;flex-shrink:0;stroke:currentColor;fill:none;stroke-width:2}
.flash-success{background:var(--green-l);color:var(--green-d);border:1px solid var(--green-b)}
.flash-error{background:var(--red-l);color:var(--red-d);border:1px solid var(--red-b)}

/* MODAL OVERLAY */
.modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,0.4);backdrop-filter:blur(3px);z-index:100;display:none;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal{background:var(--surface);border-radius:var(--radius-xl);padding:28px;width:480px;max-width:calc(100vw - 40px);max-height:90vh;overflow-y:auto;position:relative}
.modal-title{font-family:var(--font-d);font-size:16px;font-weight:700;color:var(--text);margin-bottom:20px}
.modal-close{position:absolute;top:18px;right:18px;width:28px;height:28px;border-radius:50%;background:var(--surface-3);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center}
.modal-close svg{width:12px;height:12px;stroke:var(--text-3);fill:none;stroke-width:2}

/* FORM elements */
.form-group{margin-bottom:14px}
.form-group label{display:block;font-size:11.5px;font-weight:600;color:var(--text-2);margin-bottom:5px}
.form-control{width:100%;padding:9px 12px;font-size:13px;font-family:var(--font);color:var(--text);background:var(--surface-2);border:1.5px solid var(--border);border-radius:var(--radius);outline:none;transition:border-color 0.15s,box-shadow 0.15s}
.form-control:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(59,130,246,0.1);background:#fff}
.form-control.is-invalid{border-color:var(--red)}
.form-error{font-size:11px;color:var(--red-d);margin-top:4px}
select.form-control{cursor:pointer}

/* EMPTY STATE */
.empty{text-align:center;padding:40px 20px;color:var(--text-4)}
.empty svg{width:40px;height:40px;margin:0 auto 12px;display:block;opacity:0.3}
</style>
@stack('styles')
</head>
<body>
<div class="app">

<!-- ═══════════════ SIDEBAR ═══════════════ -->
<aside class="sb">
  <div class="sb-head">
    <div class="logo-row">
      <div class="logo-sq">
        <svg viewBox="0 0 24 24"><path d="M12 3L4 7v5c0 4.4 3.4 8.5 8 9.5 4.6-1 8-5.1 8-9.5V7L12 3z"/><path d="M9 12l2 2 4-4"/></svg>
      </div>
      <div>
        <div class="brand-name">LearnUp</div>
        <div class="brand-tag">Admin Panel</div>
      </div>
    </div>
  </div>

  <div class="sb-profile">
    <div class="av av-md uavt">{{ auth()->user()->initials }}</div>
    <div>
      <div class="u-name">{{ auth()->user()->name }}</div>
      <div class="u-role-txt">Administrator</div>
      <div class="role-badge">Admin</div>
    </div>
  </div>

  <div class="sb-nav">
    <!-- Utama -->
    <div class="ng">
      <div class="ng-lbl">Utama</div>
      <a href="{{ route('admin.dashboard') }}" class="ni {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16" fill="currentColor" stroke="none"><rect x="1" y="1" width="6" height="6" rx="1.5"/><rect x="9" y="1" width="6" height="6" rx="1.5"/><rect x="1" y="9" width="6" height="6" rx="1.5"/><rect x="9" y="9" width="6" height="6" rx="1.5"/></svg>
        Dashboard
      </a>
      <a href="{{ route('admin.pengguna.index') }}" class="ni {{ request()->routeIs('admin.pengguna.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><circle cx="6" cy="5" r="2.5"/><path d="M1 13c0-2.8 2.2-5 5-5"/><circle cx="11" cy="5" r="2.5"/><path d="M15 13c0-2.8-2.2-5-5-5"/></svg>
        Manajemen Pengguna
        <span class="ni-pill">{{ \App\Models\User::whereIn('role',['guru','siswa'])->count() }}</span>
      </a>
      <a href="{{ route('admin.kelas.index') }}" class="ni {{ request()->routeIs('admin.kelas.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><rect x="1" y="3" width="14" height="10" rx="2"/><path d="M5 3V2M11 3V2M1 7h14"/></svg>
        Kelas & Tahun Ajaran
      </a>
      <a href="{{ route('admin.mapel.index') }}" class="ni {{ request()->routeIs('admin.mapel.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><rect x="2" y="2" width="12" height="12" rx="2"/><path d="M5 8h6M5 5h6M5 11h4"/></svg>
        Mata Pelajaran
      </a>
      <a href="{{ route('admin.jadwal.index') }}" class="ni {{ request()->routeIs('admin.jadwal.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>
        Jadwal Pelajaran
      </a>
    </div>

    <!-- Monitoring -->
    <div class="ng">
      <div class="ng-lbl">Monitoring</div>
      <a href="{{ route('admin.kehadiran.index') }}" class="ni {{ request()->routeIs('admin.kehadiran.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg>
        Kehadiran
        @php $alpha = \App\Models\Kehadiran::where('tanggal',today())->where('status','alpha')->count(); @endphp
        @if($alpha > 0)<span class="ni-red">{{ $alpha }}</span>@endif
      </a>
      <a href="{{ route('admin.nilai.index') }}" class="ni {{ request()->routeIs('admin.nilai.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><path d="M8 2l1.8 3.6L14 6.3l-3 2.9.7 4.1L8 11.3l-3.7 1.9.7-4.1L2 6.3l4.2-.7z"/></svg>
        Nilai & Rapor
      </a>
      <a href="{{ route('admin.pengumuman.index') }}" class="ni {{ request()->routeIs('admin.pengumuman.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><path d="M8 2a5 5 0 00-5 5v2l-1 2h12l-1-2V7a5 5 0 00-5-5z"/><path d="M6.5 13a1.5 1.5 0 003 0"/></svg>
        Pengumuman
      </a>
      <a href="{{ route('admin.export.index') }}" class="ni {{ request()->routeIs('admin.export.*') ? 'on' : '' }}">
        <svg viewBox="0 0 16 16"><path d="M8 3v8M5 8l3 3 3-3"/><path d="M2 13h12"/></svg>
        Export Data
      </a>
    </div>
  </div>

  <!-- Sidebar bottom widget + logout -->
  <div class="sb-bottom">
    <div class="sb-widget">
      <div class="sw-lbl">Aktif hari ini</div>
      <div class="sw-row">
        <div class="sw-item">
          <div class="sw-num" style="color:#60A5FA">{{ \App\Models\User::where('role','siswa')->where('is_active',true)->count() }}</div>
          <div class="sw-unit">Siswa</div>
        </div>
        <div class="sw-div"></div>
        <div class="sw-item">
          <div class="sw-num" style="color:#34D399">{{ \App\Models\User::where('role','guru')->where('is_active',true)->count() }}</div>
          <div class="sw-unit">Guru</div>
        </div>
        <div class="sw-div"></div>
        <div class="sw-item">
          <div class="sw-num" style="color:#FBBF24">{{ \App\Models\Kelas::where('is_aktif',true)->count() }}</div>
          <div class="sw-unit">Kelas</div>
        </div>
      </div>
    </div>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="logout-btn">
        <svg viewBox="0 0 16 16"><path d="M6 14H3a1 1 0 01-1-1V3a1 1 0 011-1h3"/><path d="M10 11l4-4-4-4M14 8H6"/></svg>
        Keluar
      </button>
    </form>
  </div>
</aside>

<!-- ═══════════════ MAIN ═══════════════ -->
<div class="main">
  <!-- Topbar -->
  <div class="topbar">
    <div class="pg-ttl">
      @yield('page-title', 'Dashboard')
      @hasSection('page-sub')
        <span class="pg-sub">@yield('page-sub')</span>
      @endif
    </div>
    <div class="tb-r">
      <div class="tb-date" id="topbar-date"></div>
      <div class="ibt">
        <svg viewBox="0 0 16 16"><path d="M8 2a5 5 0 00-5 5v2l-1 2h12l-1-2V7a5 5 0 00-5-5z"/><path d="M6.5 13a1.5 1.5 0 003 0"/></svg>
      </div>
      <a href="{{ route('profil.show') }}" class="user-btn" style="text-decoration:none">
        <svg viewBox="0 0 16 16"><circle cx="8" cy="6" r="3"/><path d="M3 14c0-2.8 2.2-5 5-5s5 2.2 5 5"/></svg>
        {{ auth()->user()->name }}
      </a>
    </div>
  </div>

  <!-- Page content -->
  <div class="page-wrap">
    <div class="cx">
      {{-- Flash messages --}}
      @if(session('success'))
        <div class="flash flash-success">
          <svg viewBox="0 0 16 16"><path d="M3 8l4 4 6-6"/><circle cx="8" cy="8" r="6"/></svg>
          {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="flash flash-error">
          <svg viewBox="0 0 16 16"><circle cx="8" cy="8" r="6"/><path d="M8 5v3M8 11v.5"/></svg>
          {{ session('error') }}
        </div>
      @endif

      @yield('content')
    </div>
  </div>
</div>

</div><!-- end .app -->

<script>
// Live date in topbar
(function(){
  const el = document.getElementById('topbar-date');
  const days  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
  const now = new Date();
  el.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
})();
</script>
@stack('scripts')
</body>
</html>
