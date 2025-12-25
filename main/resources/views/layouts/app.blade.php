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
      border-top-right-radius: 20px;
      border-bottom-right-radius: 20px;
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
          <div class="chip with-transition"><i class="bi bi-people"></i><span>Karyawan</span><b id="sidebarTotalKaryawan">-</b></div>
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

        <a class="nav-link with-transition {{ request()->routeIs('karyawan.info') ? 'active':'' }}"
          href="{{ route('karyawan.info') }}" data-title="Karyawan">
          <i class="bi bi-people"></i> <span class="text-label">Karyawan</span>
        </a>

        <a class="nav-link with-transition {{ request()->routeIs('absen.*') ? 'active':'' }}"
          href="{{ route('absen.index') }}" data-title="Absensi">
          <i class="bi bi-journal-check"></i> <span class="text-label">Absensi</span>
        </a>
        <a class="nav-link with-transition {{ request()->routeIs('gaji.*') ? 'active':'' }}"
          href="{{ route('gaji.index') }}" data-title="Gaji">
          <i class="bi bi-cash-coin"></i> <span class="text-label">Gaji</span>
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
          <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="m-0 p-0">
            @csrf
            <button type="submit" class="btn-circle btn-logout with-transition" title="Keluar" aria-label="Keluar">
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <!-- Main Page Content Layoutnya disini -->
    <main class="main">
      <div class="main-scroll" id="mainScroll">
        <div class="content with-transition" id="pageContent">
          @yield('content')
        </div>
      </div>
    </main>
  </div>

  <!-- ASSET LOKAL -->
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
    async function refreshSidebarKaryawan() {
      try {
        const res = await fetch('{{ url('/api/karyawan/active-count') }}', {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const data = await res.json();
        const total = Number(data?.total_active || 0);
        const el = document.getElementById('sidebarTotalKaryawan');
        if (el) el.textContent = total.toString();
      } catch (e) {
        console.warn('Gagal update total karyawan', e);
      }
    }
    refreshImportStatus();
    setInterval(refreshImportStatus, 60000);
    // Muat total karyawan saat load dan berkala (setiap 2 menit)
    refreshSidebarKaryawan();
    setInterval(refreshSidebarKaryawan, 120000);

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

    //Sidebar Collapse + Auto-Collapse + Finder-style expand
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

      function detectPageKey(pathname) {
        // Map URL path to logical page key used by data-page-script
        if (pathname.includes('/absen')) return 'absensi';
        if (pathname.includes('/karyawan')) return 'karyawan';
        if (pathname === '/' || pathname.includes('/dashboard')) return 'dashboard';
        return 'other';
      }

      // Cek page biar ga double run scriptnya
      window.__pageRan = window.__pageRan || {};
      window.__loadedScriptSrcs = window.__loadedScriptSrcs || new Set();

      function runFetchedPageScripts(doc, pageKey) {
        try {
          const scripts = doc.querySelectorAll('script[data-page-script]');
          if (!scripts.length) return;
          // Tandai supaya runner tidak mencoba mengkloning @@push yang sudah ada setelah kita menjalankan yang diambil
          window.__pageRan[pageKey] = true;
          scripts.forEach(old => {
            const type = (old.getAttribute('type') || '').toLowerCase();
            const isModule = type === 'module';
            if (old.src) {
              // Antisipasi muat ulang skrip eksternal yang sama
              if (!window.__loadedScriptSrcs.has(old.src)) {
                const s = document.createElement('script');
                if (isModule) s.type = 'module';
                s.src = old.src;
                s.async = false;
                document.body.appendChild(s);
                window.__loadedScriptSrcs.add(old.src);
              }
              return;
            }
            // Inline: execute in an isolated function scope to avoid const/let re-declare errors
            const code = old.textContent || '';
            try {
              (new Function(`"use strict"; (function(){\n${code}\n})();`))();
            } catch (err) {
              console.error('Page script error:', err);
            }
          });
        } catch (e) {
          console.warn('runFetchedPageScripts error', e);
        }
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
            'X-Requested-With': 'XMLHttpRequest'
          }
        });
        const html = await res.text();
        const theDoc = new DOMParser().parseFromString(html, 'text/html');
        const newContent = theDoc.querySelector('#pageContent') || theDoc.querySelector('.content') || theDoc.body;

        //Ganti konten page
        content.innerHTML = newContent.innerHTML;

        //Scroll top + aktifkan nav + animasi masuk
        scroller.scrollTo({
          top: 0,
          left: 0,
          behavior: 'auto'
        });
        const dest = new URL(url, location.href);
        setActiveNav(dest.pathname);
        // Tandai halaman logis saat ini untuk runner skrip halaman
        const pageKey = detectPageKey(dest.pathname);
        content.dataset.currentPage = pageKey;
        requestAnimationFrame(() => {
          content.style.transform = 'translateY(0)';
          content.style.opacity = '1';
        });

        // Jalankan skrip khusus halaman yang terdapat dalam HTML yang diambil (@@push scripts, dll.)
        runFetchedPageScripts(theDoc, pageKey);

        //History page
        if (push) history.pushState({
          url: dest.href
        }, '', dest.href);

        //Dispatch event init (once + a delayed forced tick for late mounts)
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
        if (!location.pathname.includes('/absen')) {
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
          // Clean up all tooltips globally
          const tooltips = document.querySelectorAll('.calendar-date-tooltip');
          tooltips.forEach(t => {
            try {
              t.remove();
            } catch (e) {}
          });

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
          // Clean up any tooltips when hiding
          const tooltips = document.querySelectorAll('.calendar-date-tooltip');
          tooltips.forEach(t => {
            try {
              t.remove();
            } catch (e) {}
          });

          root.classList.remove('show');
          root.setAttribute('aria-hidden', 'true');
        }
      };

      // Hide ketika navigasi ke page lain
      document.addEventListener('spa:page-loaded', function(e) {
        if (!location.pathname.includes('/absen')) {
          window.__AttendancePortal.hide();
        }
      });
    })();

    /* ===== PAGE SCRIPT RUNNER (initial & SPA) ===== */
    (function() {
      const content = document.getElementById('pageContent');

      function rerunInlinePageScripts() {
        // Skip if fetched scripts already ran for this page (avoid double execution)
        var pageKey = content?.dataset?.currentPage || '';
        if (pageKey && window.__pageRan && window.__pageRan[pageKey]) return;
        // Re-run any page scripts embedded inside #pageContent (removed and re-added on nav)
        var scripts = document.querySelectorAll('#pageContent script[data-page-script]');
        scripts.forEach(function(old) {
          old.remove();
        });
      }

      // Initial run: set current page key based on URL and run inline scripts
      document.addEventListener('DOMContentLoaded', function() {
        // Initialize current page key for hard load
        (function initPageKeyFromURL() {
          var p = location.pathname;
          if (p.includes('/absen')) content.dataset.currentPage = 'absensi';
          else if (p.includes('/karyawan')) content.dataset.currentPage = 'karyawan';
          else if (p === '/' || p.includes('/dashboard')) content.dataset.currentPage = 'dashboard';
          else content.dataset.currentPage = 'other';
        })();
        rerunInlinePageScripts();
        document.dispatchEvent(new CustomEvent('spa:page-loaded', {
          detail: {
            url: location.href,
            initial: true
          }
        }));
      });

      window.addEventListener('load', function() {
        document.dispatchEvent(new CustomEvent('spa:page-loaded', {
          detail: {
            url: location.href,
            initial: true,
            forced: true
          }
        }));
      });

      // On every SPA navigation, re-run inline scripts
      document.addEventListener('spa:page-loaded', function() {
        rerunInlinePageScripts();
      });
    })();
  </script>

  <!-- Global portal element (should exist once) -->
  <div id="modalRoot" class="modal-root" aria-hidden="true"></div>

  <!-- ================================
       PINJAMAN MODAL PORTAL (GLOBAL)
  ================================ -->
  <div id="pinjamanPortal" style="display:none;">
    <div class="pinjaman-backdrop" id="pinjamanBackdrop">
      <div class="pinjaman-modal">
        <div class="pinjaman-header">
          <h5 id="pinjamanModalTitle" class="mb-0 fw-bold">Pinjaman Pegawai</h5>
          <button class="pinjaman-close" onclick="closePinjamanModal()">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="pinjaman-body">
          <input type="hidden" id="pinjamanUserId">
          <input type="hidden" id="pinjamanType">
          <label class="form-label mb-1">Jumlah (Rp)</label>
          <input type="text" id="pinjamanAmount" class="form-control" inputmode="numeric" autocomplete="off" placeholder="Masukkan jumlah...">
          <small class="text-muted d-block mt-1">Masukkan nominal yang ingin ditambah/dikurangi</small>
        </div>
        <div class="pinjaman-footer">
          <button class="btn btn-secondary" onclick="closePinjamanModal()">Batal</button>
          <button class="btn btn-primary" onclick="submitPinjaman()" id="btnSubmitPinjaman">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <style>
  /* ==========================
     PINJAMAN FULL MODAL STYLE
  =========================== */
  .pinjaman-backdrop {
    position: fixed;
    inset: 0;
    z-index: 3000;
    display: none;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
    background: rgba(0,0,0,.18);
    animation: fadeIn .25s cubic-bezier(.2,.9,.2,1);
  }
  .pinjaman-backdrop.show { display:flex; }
  .pinjaman-backdrop.hide { animation: fadeOut .25s cubic-bezier(.2,.9,.2,1) forwards; }
  @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
  @keyframes fadeOut { from{opacity:1;} to{opacity:0;} }
  .pinjaman-modal {
    width: min(420px,95vw);
    border-radius: 20px;
    background: var(--card);
    border:1px solid var(--border);
    overflow:hidden;
    animation: popIn .32s cubic-bezier(.2,.9,.2,1);
  }
  @keyframes popIn { from{opacity:0;transform:scale(.9);} to{opacity:1;transform:scale(1);} }
  @keyframes popOut { from{opacity:1;transform:scale(1);} to{opacity:0;transform:scale(.9);} }
  .pinjaman-header {
    padding:16px 18px;
    display:flex;
    justify-content:space-between;
    border-bottom:1px solid var(--border);
  }
  .pinjaman-close {
    border:1px solid var(--border);
    background:transparent;
    border-radius:12px;
    width:38px;height:38px;
    display:grid;place-items:center;
    cursor:pointer;
  }
  .pinjaman-body { padding:18px; }
  .pinjaman-footer {
    padding:14px 18px;
    border-top:1px solid var(--border);
    display:flex;
    justify-content:flex-end;
    gap:10px;
  }
  /* Dark input in modal for better contrast */
  [data-theme='dark'] .pinjaman-modal .form-control {
    background: rgba(17,21,32,.9);
    color: #e5e7eb;
    border-color: var(--border);
  }
  [data-theme='dark'] .pinjaman-modal .form-control::placeholder { color: #94a3b8; }
  </style>

  <script>
  function openPinjamanModal(userId, nama, type) {
    type = type || 'tambah'; // default tambah jika tidak ada type
    document.getElementById('pinjamanUserId').value = userId;
    document.getElementById('pinjamanType').value = type;
    document.getElementById('pinjamanAmount').value = '';
    
    const title = type === 'tambah' ? 'Tambah Pinjaman' : 'Kurangi Pinjaman';
    document.getElementById('pinjamanModalTitle').innerText = title + ' - ' + nama;
    
    const btn = document.getElementById('btnSubmitPinjaman');
    if (btn) {
      btn.className = type === 'tambah' ? 'btn btn-success' : 'btn btn-danger';
      btn.innerText = type === 'tambah' ? 'Tambah' : 'Kurangi';
    }
    
    const portal = document.getElementById('pinjamanPortal');
    const backdrop = document.getElementById('pinjamanBackdrop');
    portal.style.display = "block";
    backdrop.classList.remove("hide");
    backdrop.classList.add("show");
    
    // Focus input after animation
    setTimeout(() => {
      const amt = document.getElementById('pinjamanAmount');
      if (amt) amt.focus();
    }, 100);
  }
  function closePinjamanModal() {
    const backdrop = document.getElementById('pinjamanBackdrop');
    backdrop.classList.remove("show");
    backdrop.classList.add("hide");
    setTimeout(() => {
      document.getElementById('pinjamanPortal').style.display = "none";
      backdrop.classList.remove("hide");
    }, 260);
  }
  // Format helper: show 1.000 while keeping raw numeric for submission
  (function initPinjamanMask(){
    const amt = document.getElementById('pinjamanAmount');
    if (!amt) return;
    const nf = new Intl.NumberFormat('id-ID');
    const digitsCountLeft = (str, caret) => ((str.slice(0, caret).match(/\d/g)) || []).length;
    const formatDigits = (digits) => digits ? nf.format(Number(digits)) : '';
    const caretForDigits = (dCount, formatted) => {
      if (!formatted) return 0;
      let count = 0;
      for (let i = 0; i < formatted.length; i++) {
        if (/\d/.test(formatted[i])) count++;
        if (count >= dCount) return i + 1; // place after the dCount-th digit
      }
      return formatted.length;
    };
    const reformatKeepingCaret = () => {
      const val = amt.value || '';
      const caret = amt.selectionStart || 0;
      const dLeft = digitsCountLeft(val, caret);
      const raw = val.replace(/\D/g, '');
      const next = formatDigits(raw);
      amt.value = next;
      const newPos = caretForDigits(dLeft, next);
      try { amt.setSelectionRange(newPos, newPos); } catch(e) {}
    };
    amt.addEventListener('input', reformatKeepingCaret);
    amt.addEventListener('focus', reformatKeepingCaret);
    // Reset formatting when modal opens
    const obs = new MutationObserver(() => { if (amt.value) onInput(); });
    const portal = document.getElementById('pinjamanPortal');
    if (portal) obs.observe(portal, { attributes:true, attributeFilter:['style'] });
    
    // Enter key submit
    amt.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        submitPinjaman();
      }
    });
  })();

  async function submitPinjaman() {
    const user_id = document.getElementById('pinjamanUserId').value;
    const type = document.getElementById('pinjamanType').value || 'tambah';
    const rawStr = (document.getElementById('pinjamanAmount').value || '').replace(/[^\d]/g,'');
    const amount = parseInt(rawStr, 10) || 0;
    
    if (!user_id || !amount || amount < 1) {
      if (window.showToast) {
        showToast('Jumlah harus diisi dan lebih dari 0', 'error');
      } else {
        alert("Jumlah harus diisi dan > 0");
      }
      return;
    }

    // Kalikan dengan -1 jika type kurang
    const finalAmount = type === 'kurang' ? -amount : amount;

    try {
      const res = await fetch("{{ url('/api/pinjaman/adjust') }}", {
        method: "POST",
        credentials: 'same-origin',
        headers: {
          "Content-Type":"application/json",
          "Accept":"application/json",
          "X-CSRF-TOKEN":"{{ csrf_token() }}"
        },
        body: JSON.stringify({ user_id, amount: finalAmount })
      });

      // Jika server merespons dengan HTML (redirect ke login / error page), bantu debugging
      const ct = (res.headers.get('content-type') || '').toLowerCase();
      if (!ct.includes('application/json')) {
        const text = await res.text();
        console.error('Non-JSON response from /api/pinjaman/adjust:', res.status, text);
        if (res.status === 419 || text.toLowerCase().includes('csrf')) {
          if (window.showToast) {
            showToast('Session kadaluarsa. Silakan login ulang.', 'error');
          } else {
            alert('Session kadaluarsa atau token CSRF tidak valid. Silakan login ulang dan coba lagi.');
          }
        } else if (res.redirected || res.status === 302 || res.status === 301) {
          if (window.showToast) {
            showToast('Terjadi redirect. Pastikan Anda sudah login.', 'error');
          } else {
            alert('Terjadi redirect (mungkin ke halaman login). Pastikan Anda sudah login.');
          }
        } else {
          if (window.showToast) {
            showToast('Respon server tidak valid', 'error');
          } else {
            alert('Respon server bukan JSON. Lihat console untuk detail.');
          }
        }
        return;
      }

      const j = await res.json();
      if (!j.success) throw new Error(j.message || "Gagal menyimpan pinjaman");
      
      closePinjamanModal();
      
      const msg = type === 'tambah' 
        ? `Pinjaman ditambah Rp ${amount.toLocaleString('id-ID')}` 
        : `Pinjaman dikurangi Rp ${amount.toLocaleString('id-ID')}`;
      
      if (window.showToast) {
        showToast(msg, 'success');
        // Delay reload untuk toast visibility
        setTimeout(() => location.reload(), 1800);
      } else {
        alert(msg);
        location.reload();
      }
    } catch(e) {
      console.error('submitPinjaman error', e);
      if (window.showToast) {
        showToast('Gagal: ' + (e.message || 'Terjadi kesalahan'), 'error');
      } else {
        alert("Gagal: " + (e.message || e));
      }
    }
  }
  </script>

  <!-- GLOBAL TOAST SYSTEM -->
  <script>
    // Toast system - Global, persists across SPA navigation
    (function() {
      if (!document.getElementById('toastRoot')) {
        const root = document.createElement('div');
        root.id = 'toastRoot';
        root.style.position = 'fixed';
        root.style.zIndex = '2000';
        root.style.right = '20px';
        root.style.bottom = '20px';
        root.style.display = 'flex';
        root.style.flexDirection = 'column';
        root.style.gap = '10px';
        document.body.appendChild(root);
      }
      window.showToast = function(message, type = 'success') {
        const el = document.createElement('div');
        el.className = 'toast-card';
        el.style.padding = '12px 14px';
        el.style.borderRadius = '12px';
        el.style.boxShadow = '0 10px 24px rgba(2,6,23,.22)';
        el.style.border = '1px solid var(--border)';
        el.style.backdropFilter = 'blur(8px)';
        el.style.maxWidth = '320px';
        el.style.color = 'var(--text)';
        el.style.background = type === 'error' ? 'linear-gradient(135deg, rgba(255,75,75,.15), rgba(255,40,40,.10))' : 'linear-gradient(135deg, rgba(92,169,255,.15), rgba(92,169,255,.08))';
        el.innerHTML = `<div style="display:flex;align-items:center;gap:10px;">
          <i class="bi ${type==='error'?'bi-x-circle':'bi-check-circle'}" style="font-size:1rem;${type==='error'?'color:#ef4444':'color:#22c55e'}"></i>
          <span style="font-weight:600;">${message}</span>
        </div>`;
        const root = document.getElementById('toastRoot');
        root.appendChild(el);
        setTimeout(() => {
          el.style.transition = 'opacity .3s ease, transform .3s ease';
          el.style.opacity = '0';
          el.style.transform = 'translateY(8px)';
          setTimeout(() => el.remove(), 320);
        }, 2400);
      }
      
      // Override native alert to use toast with heuristic severity
      window.alert = function(msg) {
        try {
          const text = String(msg || '');
          const m = text.toLowerCase();
          const isError = /(gagal|error|tidak|fail|invalid|kesalahan|warning|peringatan)/.test(m);
          window.showToast(text, isError ? 'error' : 'success');
        } catch (_) {
          window.showToast(msg, 'success');
        }
      };
    })();

    // Confirm modal component - Global
    (function() {
      if (!document.getElementById('confirmBackdrop')) {
        const backdrop = document.createElement('div');
        backdrop.id = 'confirmBackdrop';
        backdrop.style.position = 'fixed';
        backdrop.style.inset = '0';
        backdrop.style.zIndex = '2050';
        backdrop.style.display = 'none';
        backdrop.style.alignItems = 'center';
        backdrop.style.justifyContent = 'center';
        backdrop.style.backdropFilter = 'blur(8px)';
        backdrop.style.background = 'rgba(0,0,0,.2)';

        const modal = document.createElement('div');
        modal.style.width = 'min(420px, 95vw)';
        modal.style.borderRadius = '16px';
        modal.style.background = 'var(--card)';
        modal.style.border = '1px solid var(--border)';
        modal.style.boxShadow = '0 20px 60px rgba(2,6,23,.18)';
        modal.style.padding = '16px';

        modal.innerHTML = `
          <div style="display:flex;align-items:flex-start;gap:12px;">
            <i class="bi bi-question-circle" style="font-size:1.25rem;color:#f59e0b;"></i>
            <div style="flex:1;">
              <div id="confirmMessage" style="font-weight:700;color:var(--text);line-height:1.5;"></div>
              <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
                <button id="confirmCancel" class="btn btn-sm btn-outline-secondary" style="min-width:80px;">Batal</button>
                <button id="confirmOk" class="btn btn-sm btn-grad" style="min-width:80px;">Lanjutkan</button>
              </div>
            </div>
          </div>`;

        backdrop.appendChild(modal);
        document.body.appendChild(backdrop);

        let resolver = null;
        window.showConfirm = function(message) {
          document.getElementById('confirmMessage').textContent = message || 'Konfirmasi tindakan ini?';
          backdrop.style.display = 'flex';
          return new Promise((resolve) => {
            resolver = resolve;
          });
        }
        const cancelBtn = document.getElementById('confirmCancel');
        const okBtn = document.getElementById('confirmOk');
        
        cancelBtn.addEventListener('click', () => {
          backdrop.style.display = 'none';
          resolver && resolver(false);
        });
        okBtn.addEventListener('click', () => {
          backdrop.style.display = 'none';
          resolver && resolver(true);
        });
        
        // Focus states for accessibility
        cancelBtn.addEventListener('focus', () => cancelBtn.style.outline = '2px solid var(--grad1)');
        okBtn.addEventListener('focus', () => okBtn.style.outline = '2px solid var(--grad1)');
        cancelBtn.addEventListener('blur', () => cancelBtn.style.outline = '');
        okBtn.addEventListener('blur', () => okBtn.style.outline = '');
        backdrop.addEventListener('click', (e) => {
          if (e.target === backdrop) {
            backdrop.style.display = 'none';
            resolver && resolver(false);
          }
        });
      }
    })();
  </script>

  @stack('scripts')
</body>

</html>