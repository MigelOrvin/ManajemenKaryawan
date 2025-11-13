<!doctype html>
<html lang="id" data-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Dashboard') — PT.APN</title>

  {{-- ASSET LOKAL --}}
  <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}">

  <style>
    @media (prefers-reduced-motion:no-preference) {

      html,
      body,
      .card,
      .sidebar,
      .navbar,
      .modal,
      .btn,
      .table thead th,
      .table tbody tr:hover {
        transition: background-color .4s ease, color .4s ease, border-color .4s ease, box-shadow .4s ease;
      }
    }


    :root {
      --radius: 18px;
      --dur: 360ms;
      --ease: cubic-bezier(.2, .9, .2, 1);
      --shadow-1: 0 20px 60px rgba(2, 6, 23, .12);
      --sidebar-w: 270px;
      --sidebar-w-collapsed: 84px;
      --auto-bp: 1200px;
    }

    /* === COLOR SCHEME === */
    [data-theme="light"] {
      --bg: #edf2ff;
      --card: rgba(255, 255, 255, .7);
      --text: #0f172a;
      --muted: #475569;
      --grad1: #5ca9ff;
      --grad2: #b08efc;
      --ring: rgba(92, 169, 255, .35);
      --sidebar-bg: rgba(255, 255, 255, .72);
      --sidebar-ink: #0f172a;
      --sidebar-muted: #6b7280;
      --border: rgba(15, 23, 42, .12);
      --footer-glass: rgba(127, 132, 156, .10);
      --nav-active-text: #0f172a;
      --nav-active-bg: rgba(92, 169, 255, .18);
      --nav-hover-bg: rgba(92, 169, 255, .12);
      --chip-bg: linear-gradient(180deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
    }

    [data-theme="dark"] {
      --bg: #0b0e14;
      --card: rgba(17, 21, 32, .75);
      --text: #f1f5f9;
      --muted: #a3adc2;
      --grad1: #4ba5ff9f;
      --grad2: #3b484bff;
      --ring: rgba(122, 184, 255, .35);
      --sidebar-bg: rgba(17, 21, 32, .78);
      --sidebar-ink: #e9eef6;
      --sidebar-muted: #99a2b3;
      --border: rgba(255, 255, 255, .14);
      --footer-glass: rgba(127, 132, 156, .12);
      --nav-active-text: #f1f5f9;
      --nav-active-bg: rgba(128, 234, 255, .16);
      --nav-hover-bg: rgba(128, 234, 255, .12);
      --chip-bg: linear-gradient(180deg, rgba(127, 132, 156, .14), rgba(127, 132, 156, .08));
    }

    html,
    body {
      height: 100%
    }

    * {
      box-sizing: border-box
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      position: relative;
    }

    .with-transition {
      transition: opacity var(--dur) var(--ease),
        transform var(--dur) var(--ease),
        background-color var(--dur) var(--ease),
        color var(--dur) var(--ease),
        border-color var(--dur) var(--ease),
        box-shadow var(--dur) var(--ease),
        filter var(--dur) var(--ease);
    }

    /* BG shapes */
    .bg-shape {
      position: fixed;
      border-radius: 50%;
      filter: blur(60px);
      opacity: .16;
      z-index: 0;
      pointer-events: none;
    }

    [data-theme="light"] .bg-shape:nth-child(1) {
      background: var(--grad1);
      width: 520px;
      height: 520px;
      top: -150px;
      left: -140px;
    }

    [data-theme="light"] .bg-shape:nth-child(2) {
      background: var(--grad2);
      width: 620px;
      height: 620px;
      bottom: -220px;
      right: -140px;
    }

    [data-theme="dark"] .bg-shape:nth-child(1) {
      background: var(--grad1);
      width: 480px;
      height: 480px;
      top: -110px;
      left: -90px;
      opacity: .11;
    }

    [data-theme="dark"] .bg-shape:nth-child(2) {
      background: var(--grad2);
      width: 600px;
      height: 600px;
      bottom: -180px;
      right: -110px;
      opacity: .13;
    }

    /* APP WRAPPER */
    .app {
      position: relative;
      z-index: 1;
      height: 100vh;
      display: flex;
      min-width: 0;
    }

    /* SIDEBAR */
    .sidebar {
      width: var(--sidebar-w);
      min-width: var(--sidebar-w);
      max-width: var(--sidebar-w);
      height: 100%;
      background: var(--sidebar-bg);
      backdrop-filter: blur(14px) saturate(1.12);
      border-right: 1px solid var(--border);
      box-shadow: 0 10px 30px rgba(2, 6, 23, .06);
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
      transition: width var(--dur) var(--ease), max-width var(--dur) var(--ease);
      z-index: 60;
      will-change: width;
    }

    .sidebar.collapsed,
    .sidebar.auto-collapsed {
      width: var(--sidebar-w-collapsed);
      min-width: var(--sidebar-w-collapsed);
      max-width: var(--sidebar-w-collapsed);
    }

    .toggle-btn {
      position: absolute;
      top: 50%;
      right: -15px;
      width: 44px;
      height: 44px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(8px) saturate(1.1);
      display: grid;
      place-items: center;
      cursor: pointer;
      color: var(--sidebar-ink);
      transition: all var(--dur) cubic-bezier(.4, 0, .2, 1);
      z-index: 100;
      transform: translateY(-50%);
      will-change: transform, background-color, color;
    }

    [data-theme="light"] .toggle-btn {
      background: #fff;
      border-color: #cbd5e1;
      box-shadow: 0 8px 22px rgba(2, 6, 23, .08);
    }

    .toggle-btn.with-transition:hover {
      transform: translateY(-50%) scale(1.06);
      filter: brightness(1.02);
    }

    .toggle-btn:hover {
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      box-shadow: 0 8px 22px rgba(92, 169, 255, .25);
    }

    .brand {
      padding: 16px 18px;
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--sidebar-ink);
      font-weight: 800;
      letter-spacing: .2px;
      border-bottom: 1px solid var(--border);
    }

    .brand i {
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      font-size: 1.25rem;
    }

    .sidebar.collapsed .brand,
    .sidebar.auto-collapsed .brand {
      justify-content: center;
      gap: 0;
    }

    .sidebar.collapsed .brand i,
    .sidebar.auto-collapsed .brand i {
      margin: 0;
    }

    .sidebar.collapsed .toggle-btn i,
    .sidebar.auto-collapsed .toggle-btn i {
      transform: rotate(3deg);
      transition: transform 1s cubic-bezier(.4, 0, .2, 1);
    }

    .side-accent {
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      padding: 18px 18px;
      font-weight: 800;
      letter-spacing: .25px;
      border-bottom: 1px solid rgba(255, 255, 255, .12);
      text-shadow: 0 1px 1px rgba(0, 0, 0, .25);
      max-height: 160px;
      transition: max-height var(--dur) var(--ease), opacity var(--dur) var(--ease), padding var(--dur) var(--ease), margin var(--dur) var(--ease), border-color var(--dur) var(--ease);
      will-change: max-height, opacity;
    }

    .side-widget {
      padding: 14px 16px;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
      color: var(--sidebar-ink);
      max-height: 300px;
      transition: max-height var(--dur) var(--ease), opacity var(--dur) var(--ease), padding var(--dur) var(--ease), margin var(--dur) var(--ease), border-color var(--dur) var(--ease);
      will-change: max-height, opacity;
    }

    .pill {
      padding: .35rem .6rem;
      border-radius: 999px;
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      border: none;
      color: #fff;
      font-weight: 700;
      font-size: .9rem;
    }

    .quick-stats {
      margin-top: 12px;
      display: grid;
      gap: 8px;
      grid-template-columns: 1fr;
    }

    .chip {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: .9rem 1rem;
      border-radius: 12px;
      background: var(--chip-bg);
      border: 1px solid rgba(255, 255, 255, .08);
      color: var(--sidebar-ink);
      font-size: .92rem;
      height: 36px;
    }

    .chip i {
      font-size: 1.05rem;
      opacity: .9;
      color: var(--sidebar-ink);
    }

    .chip span {
      color: var(--sidebar-muted);
      font-weight: 700;
      letter-spacing: .2px;
    }

    .chip b {
      color: var(--sidebar-ink);
      font-weight: 800;
    }

    .nav-title {
      padding: 12px 18px 6px;
      color: var(--sidebar-muted);
      font-weight: 700;
      letter-spacing: .18px;
      text-transform: uppercase;
      font-size: .78rem;
    }

    .nav {
      flex: 1;
      overflow: auto;
      padding: 10px 0 8px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: .48rem .8rem;
      margin: 0 8px;
      border-radius: 10px;
      color: var(--sidebar-ink);
      font-weight: 700;
      position: relative;
      white-space: nowrap;
      font-size: 0.9rem;
      transition: background-color var(--dur) var(--ease), transform var(--dur) var(--ease), box-shadow var(--dur) var(--ease), opacity var(--dur) var(--ease);
      will-change: background-color, transform, opacity;
    }

    .nav-link i {
      width: 36px;
      min-width: 36px;
      height: 36px;
      display: grid;
      place-items: center;
      font-size: 0.95rem;
      border-radius: 10px;
      transition: background-color var(--dur) var(--ease), color var(--dur) var(--ease), filter var(--dur) var(--ease);
    }

    .nav-link.with-transition:hover {
      background: var(--nav-hover-bg);
      transform: translateX(4px);
      box-shadow: 0 0 10px rgba(92, 169, 255, .15);
    }

    .nav-link.with-transition:hover i {
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      filter: drop-shadow(0 6px 12px rgba(92, 169, 255, .22));
    }

    .nav-link.active {
      background: var(--nav-active-bg);
      color: var(--nav-active-text);
      box-shadow: 0 0 12px rgba(92, 169, 255, .14);
    }

    .nav-link.active i {
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      filter: drop-shadow(0 6px 12px rgba(92, 169, 255, .22));
    }

    .nav-link.active::before {
      content: '';
      position: absolute;
      left: 0;
      top: 8px;
      bottom: 8px;
      width: 3px;
      border-radius: 3px;
      background: linear-gradient(180deg, var(--grad1), var(--grad2));
      box-shadow: 0 0 8px rgba(106, 168, 255, .35);
    }

    .text-label {
      transition: opacity var(--dur) var(--ease), transform var(--dur) var(--ease), width var(--dur) var(--ease);
      will-change: opacity, transform, width;
    }

    .sidebar.collapsed .text-label,
    .sidebar.auto-collapsed .text-label {
      opacity: 0;
      transform: translateX(-6px);
      width: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .sidebar.collapsed .side-accent,
    .sidebar.collapsed .side-widget,
    .sidebar.auto-collapsed .side-accent,
    .sidebar.auto-collapsed .side-widget {
      max-height: 0;
      opacity: 0;
      margin: 0;
      padding: 0;
      border: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .sidebar.collapsed .nav-link,
    .sidebar.auto-collapsed .nav-link {
      justify-content: center;
      padding: .48rem 0;
      margin: 0 6px;
    }

    .sidebar.collapsed .nav-link i,
    .sidebar.auto-collapsed .nav-link i {
      margin: 0;
      width: 36px;
      height: 36px;
    }

    .sidebar.collapsed .btn-circle,
    .sidebar.auto-collapsed .btn-circle {
      width: 36px;
      height: 36px;
      font-size: 0.85rem;
    }

    .sidebar.collapsed .nav-dropdown-toggle,
    .sidebar.auto-collapsed .nav-dropdown-toggle {
      justify-content: center;
      padding: .48rem 0;
      margin: 0 6px;
    }

    /* SIDEBAR FOOTER */
    .sidebar-footer {
      margin: 8px 10px 12px;
      padding: 10px;
      border-top: 1px solid var(--border);
      background: linear-gradient(180deg, var(--footer-glass), transparent);
      border-radius: 14px;
      transition: padding var(--dur) var(--ease), margin var(--dur) var(--ease), background var(--dur) var(--ease), border-color var(--dur) var(--ease), opacity var(--dur) var(--ease), transform var(--dur) var(--ease);
      will-change: opacity, transform;
    }

    .footer-row {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .sidebar.collapsed .sidebar-footer,
    .sidebar.auto-collapsed .sidebar-footer {
      margin: 10px 8px 12px;
      padding: 8px;
      background: transparent;
    }

    .sidebar.collapsed .footer-row,
    .sidebar.auto-collapsed .footer-row {
      flex-direction: column;
      justify-content: center;
      gap: 12px;
    }

    .btn-circle {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      border: 1px solid rgba(255, 255, 255, .12);
      background: linear-gradient(135deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
      color: var(--sidebar-ink);
      text-decoration: none;
      transition: background-color var(--dur) var(--ease), color var(--dur) var(--ease), box-shadow var(--dur) var(--ease), border-color var(--dur) var(--ease);
      will-change: background-color, color, box-shadow;
    }

    .btn-circle.with-transition:hover {
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      box-shadow: 0 8px 18px rgba(92, 169, 255, .22);
    }

    .btn-logout {
      color: #ff5a5a;
      border-color: rgba(255, 90, 90, .35);
    }

    .btn-logout.with-transition:hover {
      color: #fff;
      filter: saturate(1.1);
    }

    .toggle-theme {
      width: 100%;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: .5rem;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, .12);
      background: linear-gradient(135deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
      color: var(--sidebar-ink);
      cursor: pointer;
      transition: background-color var(--dur) var(--ease), color var(--dur) var(--ease), border-color var(--dur) var(--ease);
    }

    .toggle-theme .icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      background: linear-gradient(135deg, var(--grad1), var(--grad2));
      color: #fff;
      position: relative;
      overflow: hidden;
      transition: transform var(--dur) var(--ease);
      will-change: transform;
    }

    .toggle-theme .sun {
      transform: rotate(0deg);
      opacity: 1;
    }

    .toggle-theme .moon {
      position: absolute;
      opacity: 0;
      transform: rotate(-45deg);
    }

    [data-theme="dark"] .toggle-theme .sun {
      opacity: 0;
      transform: rotate(45deg);
    }

    [data-theme="dark"] .toggle-theme .moon {
      opacity: 1;
      transform: rotate(0deg);
    }

    .sidebar.collapsed .toggle-theme,
    .sidebar.auto-collapsed .toggle-theme {
      padding: 0;
      border: 0;
      background: transparent;
      width: auto;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto;
    }

    .sidebar.collapsed .toggle-theme .icon,
    .sidebar.auto-collapsed .toggle-theme .icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      margin: 0 auto;
    }

    .sidebar.collapsed .toggle-theme .text-label,
    .sidebar.auto-collapsed .toggle-theme .text-label {
      display: none;
    }

    /* MAIN */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      height: 100%;
    }

    .main-scroll {
      flex: 1;
      min-height: 0;
      overflow: auto;
      position: relative;
    }

    .content {
      padding: 24px;
      min-width: 0;
    }

    .content.with-transition {
      transition: opacity .35s ease, transform .35s ease;
    }

    .page-transition .content {
      opacity: 0;
      transform: translateY(12px);
    }

    /* ACCESSIBILITY */
    .nav-link:focus-visible,
    .toggle-btn:focus-visible,
    .btn-circle:focus-visible,
    .toggle-theme:focus-visible {
      outline: 2px solid var(--ring);
      outline-offset: 2px;
      box-shadow: 0 0 0 4px rgba(92, 169, 255, .15);
    }

    /* Dropdown styles removed - not used (Karyawan and Absensi are separate links now) */

    /* Finder-style overlap anim */
    @keyframes fadeScale {
      0% {
        opacity: 0;
        transform: translateY(2px) scale(.985);
      }

      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .sidebar.exp-in .brand,
    .sidebar.exp-in .side-accent,
    .sidebar.exp-in .side-widget,
    .sidebar.exp-in .nav-title,
    .sidebar.exp-in .nav-link,
    .sidebar.exp-in .sidebar-footer {
      animation: fadeScale 440ms cubic-bezier(.25, .8, .25, 1) both;
      animation-delay: 60ms;
    }

    @media (prefers-reduced-motion:reduce) {

      .with-transition,
      .content.with-transition,
      .nav-link.with-transition:hover,
      .chip.with-transition:hover {
        transition: none !important;
      }

      .page-transition .content {
        transform: none;
      }

      .sidebar.exp-in .brand,
      .sidebar.exp-in .side-accent,
      .sidebar.exp-in .side-widget,
      .sidebar.exp-in .nav-title,
      .sidebar.exp-in .nav-link,
      .sidebar.exp-in .sidebar-footer {
        animation: none !important;
      }
    }
  </style>

  <!-- GLOBAL MODAL PORTAL CSS -->
  <style>
    /* ===== GLOBAL MODAL PORTAL ===== */
    .modal-root {
      position: fixed;
      inset: 0;
      z-index: 3000;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, .18);
      backdrop-filter: blur(8px);
    }

    .modal-root.show {
      display: flex;
    }
  </style>
</head>

<body>

  <!-- Background shapes -->
  <div class="bg-shape"></div>
  <div class="bg-shape"></div>

  <div class="app">
    <!-- SIDEBAR -->
    <aside class="sidebar with-transition" id="sidebar" aria-label="Sidebar Navigasi" aria-expanded="true">
      <button class="toggle-btn with-transition" id="sidebarToggle" type="button"
        aria-label="Perkecil/Perbesar Sidebar" aria-controls="sidebar" aria-expanded="true">
        <i class="bi bi-chevron-left"></i>
      </button>

      <div class="brand">
        <i class="bi bi-stars"></i>
        <span class="text-label">Manajemen Karyawan</span>
      </div>

      <div class="side-accent">
        <div class="h6 mb-0">Manajemen PT.APN</div>
        <small class="opacity-75">Dashboard</small>
      </div>

      <div class="side-widget" id="activityWidget">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div id="greet" class="fw-bold"></div>
            <div class="small" style="color:var(--muted)" id="todayDate"></div>
          </div>
          <div class="pill" id="clockNow" aria-live="polite" aria-label="Jam saat ini">00:00</div>
        </div>
        <div class="quick-stats">
          <div class="chip with-transition"><i class="bi bi-people"></i><span>Karyawan</span><b>42</b></div>
          <div class="chip with-transition">
            <i class="bi bi-upload"></i>
            <span>Import</span>
            <b>{{ $lastImportHuman ?? 'Belum Pernah' }}</b>
          </div>

        </div>
      </div>

      <div class="nav-title"><span class="text-label">Menu</span></div>

      <nav class="nav flex-column snav" role="navigation" id="mainNav">
        <a class="nav-link with-transition {{ request()->routeIs('dashboard') ? 'active':'' }}"
          href="{{ route('dashboard') }}" data-title="Dashboard">
          <i class="bi bi-speedometer2"></i> <span class="text-label">Dashboard</span>
        </a>
        {{-- Import dipindah ke halaman Absensi (toolbar), menu khusus disembunyikan --}}

        <a class="nav-link with-transition {{ request()->routeIs('karyawan.info') ? 'active':'' }}"
          href="" data-title="Karyawan">
          <i class="bi bi-people"></i> <span class="text-label">Karyawan</span>
        </a>

        <a class="nav-link with-transition {{ request()->routeIs('absen.*') ? 'active':'' }}"
          href="{{ route('absen.index') }}" data-title="Absensi">
          <i class="bi bi-journal-check"></i> <span class="text-label">Absensi</span>
        </a>

        <a class="nav-link with-transition {{ request()->routeIs('settings') ? 'active':'' }}"
          href="{{ route('settings') }}" data-title="Settings">
          <i class="bi bi-gear"></i> <span class="text-label">Settings</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <button class="toggle-theme with-transition" id="themeToggle" type="button" title="Ganti Tema" aria-label="Ganti Tema">
          <div class="icon">
            <i class="bi bi-sun-fill sun" aria-hidden="true"></i>
            <i class="bi bi-moon-stars-fill moon" aria-hidden="true"></i>
          </div>
          <div class="text-label">
            <div class="footer-label">Ganti Tema</div>
          </div>
        </button>

        <div class="footer-row mt-2">
          <a class="btn-circle with-transition" href="#" title="Kunci Layar" aria-label="Kunci Layar">
            <i class="bi bi-lock-fill"></i>
          </a>
          <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="m-0 p-0">
            @csrf
            <button type="submit" class="btn-circle btn-logout with-transition" title="Keluar" aria-label="Keluar">
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
      <div class="main-scroll" id="mainScroll">
        <div class="content with-transition" id="pageContent">
          @yield('content')
        </div>
      </div>
    </main>
  </div>

  {{-- ASSET LOKAL --}}
  <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

  <script>
    async function refreshImportStatus() {
      try {
        const res = await fetch('/api/last-import');
        const data = await res.json();
        document.querySelector('#activityWidget .bi-upload').closest('.chip').querySelector('b').textContent = data.label;
      } catch (e) {
        console.warn('Gagal update status import', e);
      }
    }
    refreshImportStatus();
    setInterval(refreshImportStatus, 60000); 

    // === Theme Sync ===
    (function() {
      const html = document.documentElement;
      const saved = localStorage.getItem('theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      html.setAttribute('data-theme', saved);
    })();

    // === Tooltip saat sidebar COLLAPSED ===
    (function() {
      const nav = document.getElementById('mainNav');
      let tips = [];

      function enableTooltips() {
        disableTooltips();
        tips = [...nav.querySelectorAll('.nav-link')].map(el => new bootstrap.Tooltip(el, {
          title: el.dataset.title || el.textContent.trim(),
          placement: 'right'
        }));
      }

      function disableTooltips() {
        tips.forEach(t => t.dispose());
        tips = [];
      }
      window.__tooltipCtrl = {
        enableTooltips,
        disableTooltips
      };
    })();

    // === Sidebar Collapse + Auto-Collapse + Finder-style expand ===
    (function() {
      const AUTO_BP = 1200;
      const sidebar = document.getElementById('sidebar');
      const toggleBtn = document.getElementById('sidebarToggle');
      const icon = toggleBtn?.querySelector('i');

      function effectiveCollapsed() {
        return sidebar.classList.contains('collapsed') || sidebar.classList.contains('auto-collapsed');
      }

      function setAria() {
        const ec = effectiveCollapsed();
        toggleBtn?.setAttribute('aria-expanded', (!ec).toString());
        sidebar?.setAttribute('aria-expanded', (!ec).toString());
      }

      const saved = localStorage.getItem('sidebar-collapsed');
      if (saved === '1') sidebar.classList.add('collapsed');

      function syncAutoCollapse() {
        if (window.innerWidth < AUTO_BP) sidebar.classList.add('auto-collapsed');
        else sidebar.classList.remove('auto-collapsed');

        if (effectiveCollapsed()) {
          icon?.classList.replace('bi-chevron-left', 'bi-chevron-right');
          window.__tooltipCtrl?.enableTooltips();
        } else {
          icon?.classList.replace('bi-chevron-right', 'bi-chevron-left');
          window.__tooltipCtrl?.disableTooltips();
          sidebar.classList.add('exp-in');
          setTimeout(() => sidebar.classList.remove('exp-in'), 540);
        }
        setAria();
      }
      syncAutoCollapse();
      window.addEventListener('resize', syncAutoCollapse);

      toggleBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        const nowCollapsed = effectiveCollapsed();
        if (nowCollapsed) {
          icon?.classList.replace('bi-chevron-left', 'bi-chevron-right');
          localStorage.setItem('sidebar-collapsed', '1');
          window.__tooltipCtrl?.enableTooltips();
        } else {
          icon?.classList.replace('bi-chevron-right', 'bi-chevron-left');
          localStorage.removeItem('sidebar-collapsed');
          window.__tooltipCtrl?.disableTooltips();
          sidebar.classList.add('exp-in');
          setTimeout(() => sidebar.classList.remove('exp-in'), 540);
        }
        setAria();
      });
      setAria();
    })();

    // === Theme Toggle ===
    (function() {
      const btn = document.getElementById('themeToggle');
      btn?.addEventListener('click', () => {
        const html = document.documentElement;
        const now = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', now);
        localStorage.setItem('theme', now);
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        btn.querySelector('.icon')?.animate([{
          transform: 'scale(1)'
        }, {
          transform: 'scale(1.08)'
        }, {
          transform: 'scale(1)'
        }], {
          duration: 320,
          easing: 'cubic-bezier(.2,.9,.2,1)'
        });
      });
    })();

    // === Activity (greeting + tanggal + jam) ===
    (function() {
      const elClock = document.getElementById('clockNow');
      const elDate = document.getElementById('todayDate');
      const elGreet = document.getElementById('greet');

      function update() {
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        if (elClock) elClock.textContent = `${hh}:${mm}`;
        if (elDate) elDate.textContent = now.toLocaleDateString('id-ID', {
          weekday: 'long',
          year: 'numeric',
          month: 'long',
          day: 'numeric'
        });
        if (elGreet) {
          const h = now.getHours();
          elGreet.textContent = h < 12 ? 'Selamat Pagi 🌤️' : h < 17 ? 'Selamat Siang ☀️' : h < 20 ? 'Selamat Sore 🌇' : 'Selamat Malam 🌙';
        }
      }
      update();
      setInterval(update, 60_000);
    })();

    // === Smooth Page Transition OFFLINE (SPA-lite) ===
    (function() {
      const content = document.getElementById('pageContent');
      const scroller = document.getElementById('mainScroll');
      const navLinks = document.querySelectorAll('.nav-link');
      const logoutForm = document.getElementById('logoutForm');

      // Dropdown behavior removed. Nav now uses standalone links.
      function isSameOrigin(url) {
        try {
          const u = new URL(url, location.href);
          return u.origin === location.origin;
        } catch (e) {
          return false;
        }
      }

      function setActiveNav(pathname) {
        navLinks.forEach(a => {
          try {
            const aURL = new URL(a.href, location.href);
            if (aURL.pathname === pathname) a.classList.add('active');
            else a.classList.remove('active');
          } catch (e) {
            a.classList.remove('active');
          }
        });
      }

      async function loadPage(url, push = true) {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
          content.style.transform = 'translateY(16px)';
          content.style.opacity = '0';
        } else {
          content.style.opacity = '0';
        }

        const res = await fetch(url, {
          headers: {
            'X-Requested-With': 'fetch'
          }
        });
        const html = await res.text();
        theDoc = new DOMParser().parseFromString(html, 'text/html');
        const newContent = theDoc.querySelector('#pageContent') || theDoc.querySelector('.content') || theDoc.body;

        // 1) Ganti konten
        content.innerHTML = newContent.innerHTML;

        // 2) Re-run semua script halaman (data-page-script)
        const pageScripts = theDoc.querySelectorAll('script[data-page-script]');
        pageScripts.forEach((old) => {
          const s = document.createElement('script');
          if (old.type) s.type = old.type;
          if (old.src) {
            s.src = old.src;
            s.async = false;
          } else {
            s.textContent = old.textContent;
          }
          s.dataset.pageScript = old.dataset.pageScript;
          document.body.appendChild(s);
        });

        // 3) Scroll top + aktifkan nav + animasi masuk
        scroller.scrollTo({
          top: 0,
          left: 0,
          behavior: 'auto'
        });
        const dest = new URL(url, location.href);
        setActiveNav(dest.pathname);
        requestAnimationFrame(() => {
          content.style.transform = 'translateY(0)';
          content.style.opacity = '1';
        });

        // 4) History
        if (push) history.pushState({
          url: dest.href
        }, '', dest.href);

        // 5) Dispatch event init
        document.dispatchEvent(new CustomEvent('spa:page-loaded', {
          detail: {
            url: dest.href
          }
        }));
        setTimeout(() => {
          document.dispatchEvent(new CustomEvent('spa:page-loaded', {
            detail: {
              url: dest.href,
              forced: true
            }
          }));
        }, 400);
      }

      // intercept klik menu di sidebar
      document.getElementById('mainNav')?.addEventListener('click', (e) => {
        const a = e.target.closest('a.nav-link');
        if (!a) return;
        if (a.hasAttribute('download') || a.target === '_blank') return;
        const href = a.getAttribute('href');
        if (!href || href.startsWith('#')) return;
        if (!isSameOrigin(href)) return;
        e.preventDefault();
        loadPage(href, true);
      });

      // Close all dropdowns when sidebar toggle is clicked (collapsed mode)
      const sidebar = document.getElementById('sidebar');
      sidebar?.addEventListener('click', (e) => {
        if (e.target.closest('.toggle-btn')) {
          // Close all dropdowns when toggling sidebar
          setTimeout(() => {
            document.querySelectorAll('.nav-dropdown.active').forEach(d => {
              d.classList.remove('active');
            });
          }, 100);
        }
      });

      // biarkan logout POST normal
      logoutForm?.addEventListener('submit', () => {
        /* no-op */
      });

      // back/forward
      window.addEventListener('popstate', (e) => {
        const url = (e.state && e.state.url) ? e.state.url : location.href;
        loadPage(url, false);
      });
    })();

    // === Anti-flicker saat reload penuh ===
    (function() {
      window.addEventListener('beforeunload', () => {
        document.body.classList.add('page-transition');
      });
      window.addEventListener('pageshow', () => {
        document.body.classList.remove('page-transition');
      });
    })();

    /* ===== GLOBAL MODAL PORTAL (Fixed) ===== */
    (function() {
      var root = document.getElementById('modalRoot');
      if (!root) {
        root = document.createElement('div');
        root.id = 'modalRoot';
        root.className = 'modal-root';
        document.body.appendChild(root);
      }

      window.__ModalPortal = {
        mount: function(html) {
          if (html) root.innerHTML = html;
          root.classList.add('show');
          root.setAttribute('aria-hidden', 'false');

          // tutup modal bila klik di luar isi modal
          const backdrop = root.querySelector('.import-backdrop');
          if (backdrop) {
            backdrop.addEventListener('click', (e) => {
              // hanya tutup jika klik di area luar (bukan di dalam modal)
              if (e.target === backdrop) {
                window.__ModalPortal.unmount();
              }
            });
          }
        },

        unmount: function() {
          root.innerHTML = '';
          root.classList.remove('show');
          root.setAttribute('aria-hidden', 'true');
        },
        find: function(sel) {
          return root.querySelector(sel);
        },
        show: function() {
          root.classList.add('show');
          root.setAttribute('aria-hidden', 'false');
        },
        hide: function() {
          root.classList.remove('show');
          root.setAttribute('aria-hidden', 'true');
        }
      };

      // Jangan hide setiap page load — hanya ketika berpindah page lain
      document.addEventListener('spa:page-loaded', function(e) {
        if (!location.pathname.includes('/absensi')) {
          window.__ModalPortal.hide();
        }
      });
    })();

    /* ===== ATTENDANCE PORTAL (untuk detail absensi modal) ===== */
    (function() {
      var root = document.getElementById('attendanceRoot');
      if (!root) {
        root = document.createElement('div');
        root.id = 'attendanceRoot';
        root.className = 'attendance-root';
        document.body.appendChild(root);
      }

      window.__AttendancePortal = {
        mount: function(html) {
          if (html) root.innerHTML = html;
          root.classList.add('show');
          root.setAttribute('aria-hidden', 'false');

          // Tutup modal bila klik di backdrop
          const backdrop = root.querySelector('.attendance-backdrop');
          if (backdrop) {
            backdrop.addEventListener('click', (e) => {
              if (e.target === backdrop) {
                window.__AttendancePortal.unmount();
              }
            });
          }

          // Tutup dengan tombol close
          const closeBtn = root.querySelector('#attendanceCloseBtn');
          if (closeBtn) {
            closeBtn.addEventListener('click', () => {
              window.__AttendancePortal.unmount();
            });
          }
        },

        unmount: function() {
          // Clean up tooltips
          const tooltips = document.querySelectorAll('.calendar-date-tooltip');
          tooltips.forEach(t => t.remove());
          
          root.innerHTML = '';
          root.classList.remove('show');
          root.setAttribute('aria-hidden', 'true');
        },

        find: function(sel) {
          return root.querySelector(sel);
        },

        show: function() {
          root.classList.add('show');
          root.setAttribute('aria-hidden', 'false');
        },

        hide: function() {
          root.classList.remove('show');
          root.setAttribute('aria-hidden', 'true');
        }
      };

      // Hide ketika navigasi ke page lain
      document.addEventListener('spa:page-loaded', function(e) {
        if (!location.pathname.includes('/absensi')) {
          window.__AttendancePortal.hide();
        }
      });
    })();

    /* ===== PAGE SCRIPT RUNNER (initial & SPA) ===== */
    (function() {
      function rerunPageScripts(scope) {
        var container = scope || document;
        var scripts = container.querySelectorAll('#pageContent script[data-page-script]');
        scripts.forEach(function(old) {
          var s = document.createElement('script');
          if (old.type) s.type = old.type;
          if (old.src) {
            s.src = old.src;
            s.async = false;
          } else {
            s.textContent = old.textContent;
          }
          s.dataset.pageScript = old.dataset.pageScript || '';
          document.body.appendChild(s);
          old.remove();
        });
      }

      document.addEventListener('DOMContentLoaded', function() {
        rerunPageScripts();
        document.dispatchEvent(
          new CustomEvent('spa:page-loaded', {
            detail: {
              url: location.href,
              initial: true
            }
          })
        );
      });

      window.addEventListener('load', function() {
        document.dispatchEvent(
          new CustomEvent('spa:page-loaded', {
            detail: {
              url: location.href,
              initial: true,
              forced: true
            }
          })
        );
      });

      document.addEventListener('spa:page-loaded', function() {
        rerunPageScripts();
      });
    })();
  </script>

  <!-- Global portal element (should exist once) -->
  <div id="modalRoot" class="modal-root" aria-hidden="true"></div>

  @stack('scripts')
</body>

</html>