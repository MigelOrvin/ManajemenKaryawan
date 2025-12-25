<!doctype html>
<html lang="id" data-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — PT.APN</title>

  <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}">

  <style>
    @media (prefers-reduced-motion:no-preference) {

      *,
      *::before,
      *::after {
        transition: background-color .5s ease, color .5s ease, border-color .5s ease, box-shadow .5s ease, filter .5s ease;
      }
    }

    :root {
      --radius: 18px;
      --dur: 360ms;
      --ease: cubic-bezier(.2, .9, .2, 1);
      --shadow-1: 0 20px 60px rgba(2, 6, 23, .12);
    }


    [data-theme="light"] {
      --bg: #edf2ff;
      --card: rgba(255, 255, 255, .7);
      --text: #0f172a;
      --muted: #475569;
      --grad1: #5ca9ff;
      --grad2: #b08efc;
      --ring: rgba(92, 169, 255, .35);
    }

    [data-theme="dark"] {
      --bg: #0b0e14;
      --card: rgba(17, 21, 32, .75);
      --text: #f1f5f9;
      --muted: #a3adc2;
      --grad1: #4ba5ff9f;
      --grad2: #3b484bff;
      --ring: rgba(122, 184, 255, .35);
    }

    html,
    body {
      height: 100%
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      overflow: auto;
      position: relative;
      -webkit-font-smoothing: antialiased;
    }

    .bg-shape {
      position: fixed;
      border-radius: 50%;
      filter: blur(100px);
      opacity: .18;
      z-index: 0;
      pointer-events: none;
    }

    [data-theme="light"] .bg-shape:nth-child(1) {
      background: var(--grad1);
      width: 600px;
      height: 600px;
      top: -180px;
      left: -150px;
    }

    [data-theme="light"] .bg-shape:nth-child(2) {
      background: var(--grad2);
      width: 700px;
      height: 700px;
      bottom: -250px;
      right: -150px;
    }

    [data-theme="dark"] .bg-shape:nth-child(1) {
      background: var(--grad1);
      width: 500px;
      height: 500px;
      top: -120px;
      left: -100px;
      opacity: .12;
    }

    [data-theme="dark"] .bg-shape:nth-child(2) {
      background: var(--grad2);
      width: 650px;
      height: 650px;
      bottom: -200px;
      right: -120px;
      opacity: .14;
    }

    /* === GLASS CARD === */
    .auth-wrap {
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      position: relative;
      z-index: 1;
    }

    .glass {
      width: min(460px, 92vw);
      backdrop-filter: blur(14px) saturate(1.15);
      background: var(--card);
      border-radius: var(--radius);
      border: 1px solid rgba(255, 255, 255, .25);
      box-shadow: var(--shadow-1);
      overflow: hidden;
      animation: appear .7s var(--ease);
    }

    @keyframes appear {
      from {
        opacity: 0;
        transform: translateY(20px) scale(.98);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    .brand-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 20px;
      background: linear-gradient(135deg, rgba(92, 169, 255, .2), rgba(176, 142, 252, .18));
      border-bottom: 1px solid rgba(255, 255, 255, .18);
      font-weight: 800;
      letter-spacing: .25px;
    }

    /* === TEXT & LABELS === */
    .inner {
      padding: 24px 22px 22px;
    }

    .title {
      font-weight: 800;
      font-size: 1.4rem;
      margin-bottom: 6px;
      letter-spacing: .2px;
      line-height: 1.35;
    }

    .muted {
      color: var(--muted)
    }

    .inputx {
      background: rgba(255, 255, 255, .6);
      border: 1px solid rgba(127, 132, 156, .28);
      border-radius: 12px;
      padding: .65rem .8rem;
      width: 100%;
      color: var(--text);
      transition: border var(--dur) var(--ease), box-shadow var(--dur) var(--ease);
    }

    [data-theme="dark"] .inputx {
      background: rgba(255, 255, 255, .07);
    }

    .inputx:focus {
      border-color: var(--grad1);
      box-shadow: 0 0 0 3px var(--ring);
    }

    /* Password Toogle */
    .input-group {
      display: flex;
      align-items: center;
    }

    .btn-eye {
      border: none;
      background: transparent;
      color: var(--muted);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: .45rem;
      border-radius: 8px;
      transition: color .3s ease, transform .3s ease;
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      line-height: 1;
    }

    .btn-eye:hover {
      color: var(--grad1);
      transform: scale(1.1) translateY(-50%);
    }

    .icon-eye {
      transition: opacity .3s ease, transform .3s ease;
    }

    .icon-eye.fade-out {
      opacity: 0;
      transform: scale(.8);
    }

    .icon-eye.fade-in {
      opacity: 1;
      transform: scale(1);
    }

    /* Button Submit */
    .btn-submit {
      border-radius: 12px;
      border: none;
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      font-weight: 700;
      letter-spacing: .2px;
      padding: .7rem;
      transition: transform .35s var(--ease), filter .35s var(--ease),
        box-shadow .35s var(--ease), background-position 1.2s ease;
      background-size: 200%;
      text-shadow: 0 1px 2px rgba(0, 0, 0, .2);
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      filter: brightness(1.08);
      background-position: right center;
      box-shadow: 0 0 18px rgba(106, 168, 255, .25);
    }

    /* === HINT & ALERT === */
    .hint {
      font-size: .9rem;
      color: var(--muted)
    }

    .alert {
      opacity: 1;
      transition: opacity .6s ease;
    }

    .alert.fade-out {
      opacity: 0;
    }

    /* === THEME TOGGLE === */
    .top-right {
      position: fixed;
      right: 16px;
      top: 16px;
      display: flex;
      gap: 8px;
      z-index: 5;
    }

    .btn-ghost {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      border-radius: 999px;
      padding: .45rem .7rem;
      background: linear-gradient(180deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
      border: 1px solid rgba(127, 132, 156, .25);
      color: var(--text);
    }
  </style>
</head>

<body>

  <div class="bg-shape"></div>
  <div class="bg-shape"></div>

  <div class="top-right">
    <button id="themeToggle" class="btn-ghost" type="button">
      <i class="bi bi-sun-fill" id="icon-sun"></i>
      <i class="bi bi-moon-stars" id="icon-moon" style="display:none"></i>
      <span class="d-none d-md-inline">Theme</span>
    </button>
  </div>

  <div class="auth-wrap">
    <form class="glass" method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="brand-bar">
        <div>Manajemen PT.APN</div>
        <div class="hint"><i class="bi bi-shield-lock"></i> Login</div>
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
          <div class="position-relative">
            <input type="password" id="pwd" class="inputx" name="password" required>
            <button class="btn-eye" type="button" id="togglePwd">
              <i class="bi bi-eye icon-eye" id="eyeShow"></i>
              <i class="bi bi-eye-slash icon-eye" id="eyeHide" style="display:none"></i>
            </button>
          </div>
        </div>

        <div class="d-grid mt-3">
          <button class="btn-submit" type="submit">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
          </button>
        </div>


      </div>
    </form>
  </div>

  <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script>
    const html = document.documentElement;
    const iconSun = document.getElementById('icon-sun');
    const iconMoon = document.getElementById('icon-moon');
    const modeLabel = document.getElementById('modeLabel');

    function applyTheme(t) {
      html.setAttribute('data-theme', t);
      const dark = t === 'dark';
      iconSun.style.display = dark ? 'none' : '';
      iconMoon.style.display = dark ? '' : 'none';
      if (modeLabel) modeLabel.textContent = dark ? 'Dark' : 'Light';
      localStorage.setItem('theme', t);
    }
    (function() {
      const saved = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      applyTheme(saved);
    })();
    document.getElementById('themeToggle').addEventListener('click', () => {
      const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next);
    });

    // toggle password with fade animation
    const pwd = document.getElementById('pwd');
    const btn = document.getElementById('togglePwd');
    const eyeShow = document.getElementById('eyeShow');
    const eyeHide = document.getElementById('eyeHide');
    btn.addEventListener('click', () => {
      const show = pwd.type === 'password';
      pwd.type = show ? 'text' : 'password';
      const fadeOut = show ? eyeShow : eyeHide;
      const fadeIn = show ? eyeHide : eyeShow;
      fadeOut.classList.add('fade-out');
      fadeOut.classList.remove('fade-in');
      setTimeout(() => {
        fadeOut.style.display = 'none';
        fadeIn.style.display = '';
        fadeIn.classList.add('fade-in');
        fadeOut.classList.remove('fade-out');
      }, 200);
    });

    // auto-hide alerts
    setTimeout(() => {
      document.querySelectorAll('.alert').forEach(a => {
        a.classList.add('fade-out');
        setTimeout(() => a.remove(), 600);
      });
    }, 5000);
  </script>
</body>

</html>