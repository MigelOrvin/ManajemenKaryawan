<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — Manajemen Karyawan</title>

  {{-- Aset lokal (samakan dengan layout kamu) --}}
  <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}">

  <style>
    @media (prefers-reduced-motion: no-preference){
  *,*::before,*::after{
    transition:
      background-color .5s var(--ease),
      color .5s var(--ease),
      border-color .5s var(--ease),
      box-shadow .5s var(--ease),
      filter .5s var(--ease);
  }
}

    :root{
      --radius:18px; --dur:360ms; --ease:cubic-bezier(.2,.9,.2,1);
      --shadow-1:0 20px 60px rgba(2,6,23,.18);
    }
    [data-theme="light"]{
      --bg:#eef2ff;
      --card:rgba(255,255,255,.7);
      --text:#0f172a;
      --muted:#64748b;
      --acc1:#6aa8ff; --acc2:#a78bfa;
      --ring: rgba(106,168,255,.35);
    }
    [data-theme="dark"]{
      --bg:#0b0e14;
      --card:rgba(17,21,32,.72);
      --text:#e9eef6;
      --muted:#a3adc2;
      --acc1:#7ab8ff; --acc2:#b998ff;
      --ring: rgba(122,184,255,.35);
    }

    html,body{height:100%}
    body{
      margin:0; color:var(--text); background:var(--bg);
      /* Aesthetic animated background (optional GIF/MP4 -> convert ke GIF untuk offline) */
      background-image:
        radial-gradient(1000px 400px at 10% 10%, rgba(106,168,255,.20), transparent 60%),
        radial-gradient(1200px 500px at 90% 90%, rgba(167,139,250,.18), transparent 60%),
        linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,0));
      overflow:auto;
    }

    .auth-wrap{
      min-height:100vh; display:grid; place-items:center; padding:24px;
    }
    .glass{
      width:min(460px, 92vw);
      backdrop-filter: blur(16px) saturate(1.1);
      background: var(--card);
      border-radius: var(--radius);
      border: 1px solid rgba(255,255,255,.22);
      box-shadow: var(--shadow-1);
      overflow: hidden;
    }
    .brand-bar{
      display:flex; align-items:center; gap:.7rem; padding:14px 16px;
      background: linear-gradient(135deg, rgba(106,168,255,.20), rgba(167,139,250,.20));
      border-bottom: 1px solid rgba(255,255,255,.22);
    }
    .brand-logo{
      width:34px; height:34px; border-radius:50%;
      background:linear-gradient(135deg,var(--acc1),var(--acc2));
      box-shadow:0 0 0 3px var(--ring);
    }
    .brand-bar .t{
      font-weight:800; letter-spacing:.2px;
    }

    .inner{ padding:20px 18px 18px }
    .title{ font-weight:800; font-size:1.35rem; margin-bottom:6px }
    .muted{ color:var(--muted) }

    .inputx{
      background:rgba(255,255,255,.6);
      border:1px solid rgba(127,132,156,.28);
      border-radius:12px; padding:.65rem .8rem;
      outline:none; width:100%; color:var(--text);
    }
    [data-theme="dark"] .inputx{ background:rgba(255,255,255,.05) }

    .btn-wavy{
      border-radius:12px; border:1px solid rgba(127,132,156,.28);
      background:linear-gradient(135deg,var(--acc1),var(--acc2));
      color:#fff; font-weight:700; letter-spacing:.2px;
      transition: transform var(--dur) var(--ease), filter var(--dur) var(--ease);
    }
    .btn-wavy:hover{ filter:brightness(1.05); transform: translateY(-1px) }
    .hint{ font-size:.9rem; color:var(--muted) }

    .top-right{
      position:fixed; right:16px; top:16px; display:flex; gap:8px; z-index:5;
    }
    .btn-ghost{
      display:inline-flex; align-items:center; gap:.5rem;
      border-radius:999px; padding:.45rem .7rem;
      background:linear-gradient(180deg,rgba(127,132,156,.10),rgba(127,132,156,.06));
      border:1px solid rgba(127,132,156,.25);
      color:var(--text);
    }
  </style>
</head>
<body>

{{-- Theme / Profile area (kanan atas) --}}
<div class="top-right">
  <button id="themeToggle" class="btn-ghost" type="button" aria-label="Toggle theme">
    <i class="bi bi-sun-fill" id="icon-sun"></i>
    <i class="bi bi-moon-stars" id="icon-moon" style="display:none"></i>
    <span class="d-none d-md-inline">Theme</span>
  </button>
</div>

<div class="auth-wrap">
  <form class="glass" method="POST" action="{{ route('login.post') }}">
    @csrf

    <div class="brand-bar">
      <div class="brand-logo"></div>
      <div class="t">Manajemen Karyawan</div>
      <div class="ms-auto hint"><i class="bi bi-shield-lock"></i> Login</div>
    </div>

    <div class="inner">
      @if(session('error'))
        <div class="alert alert-danger py-2 px-3 mb-3">{{ session('error') }}</div>
      @elseif(session('warn'))
        <div class="alert alert-warning py-2 px-3 mb-3">{{ session('warn') }}</div>
      @elseif(session('ok'))
        <div class="alert alert-success py-2 px-3 mb-3">{{ session('ok') }}</div>
      @endif

      <div class="title">Selamat datang 👋</div>
      <div class="muted mb-3">Masuk menggunakan <strong>Nama</strong> dan <strong>Password</strong>.</div>

      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input class="inputx" name="name" value="{{ old('name') }}" autocomplete="off" required>
      </div>

      <div class="mb-2">
        <label class="form-label">Password</label>
        <div class="input-group">
          <input type="password" id="pwd" class="inputx" name="password" required>
          <button class="btn btn-ghost" type="button" onclick="togglePwd()" aria-label="Show password"><i class="bi bi-eye"></i></button>
        </div>
      </div>

      <div class="d-grid mt-3">
        <button class="btn btn-wavy py-2" type="submit">
          <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
      </div>

      <div class="d-flex justify-content-between mt-3">
        <div class="hint"><i class="bi bi-info-circle"></i> Akun awal: <b>Admin / 12345</b></div>
        <div class="hint d-none d-sm-block">Mode: <span id="modeLabel">Light</span></div>
      </div>
    </div>
  </form>
</div>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
  // ===== Theme sync (ikut layout): pakai localStorage('theme')
  const html = document.documentElement;
  const iconSun = document.getElementById('icon-sun');
  const iconMoon = document.getElementById('icon-moon');
  const modeLabel = document.getElementById('modeLabel');

  function applyTheme(t){
    html.setAttribute('data-theme', t);
    const dark = t === 'dark';
    iconSun.style.display = dark ? 'none' : '';
    iconMoon.style.display = dark ? '' : 'none';
    if (modeLabel) modeLabel.textContent = dark ? 'Dark' : 'Light';
    localStorage.setItem('theme', t);
  }
  (function initTheme(){
    const saved = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark':'light');
    applyTheme(saved);
  })();
  document.getElementById('themeToggle').addEventListener('click', ()=>{
    const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    applyTheme(next);
  });

  // Show/Hide password
  function togglePwd(){
    const i = document.getElementById('pwd');
    i.type = i.type === 'password' ? 'text' : 'password';
  }
</script>
</body>
</html>
