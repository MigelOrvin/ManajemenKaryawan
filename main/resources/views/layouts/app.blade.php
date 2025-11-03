<!doctype html>
<html lang="id" data-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','Dashboard')</title>

  <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}">

  <style>
    @media (prefers-reduced-motion: no-preference) {

      *,
      *::before,
      *::after {
        transition:
          background-color .5s var(--ease),
          color .5s var(--ease),
          border-color .5s var(--ease),
          box-shadow .5s var(--ease),
          filter .5s var(--ease);
      }
    }

    /* ================== THEME TOKENS ================== */
    :root {
      --radius: 16px;
      --radius-lg: 22px;
      --dur: 360ms;
      --ease: cubic-bezier(.2, .9, .2, 1);
      --shadow-1: 0 10px 30px rgba(2, 6, 23, .06);
      --shadow-2: 0 20px 60px rgba(2, 6, 23, .10);
    }

    [data-theme="light"] {
      --bg: #f6f7fb;
      --card: #ffffff;
      --muted: #6b7280;
      /* lebih kontras */
      --text: #0f172a;
      /* hitam */
      --brand: #6aa8ff;
      --brand-2: #a78bfa;
      --sidebar: #0f1115;
      --sidebar-ink: #e9eef6;
      --sidebar-muted: #9aa3b2;
      --glass: rgba(255, 255, 255, .06);
      --border: rgba(15, 23, 42, .12);
    }

    [data-theme="dark"] {
      --bg: #0b0e14;
      --card: #111520;
      --muted: #a3adc2;
      /* abu muda */
      --text: #e9eef6;
      /* putih */
      --brand: #7ab8ff;
      --brand-2: #b998ff;
      --sidebar: #080a0f;
      --sidebar-ink: #e9eef6;
      --sidebar-muted: #99a2b3;
      --glass: rgba(255, 255, 255, .05);
      --border: rgba(255, 255, 255, .14);
    }

    html,
    body {
      height: 100%
    }

    body {
      background: var(--bg);
      color: var(--text);
      -webkit-font-smoothing: antialiased
    }

    /* Animasi tema yang halus, hormati preferensi aksesibilitas */
    @media (prefers-reduced-motion: no-preference) {
      .anim-theme {
        transition:
          background-color .45s var(--ease),
          color .45s var(--ease),
          border-color .45s var(--ease),
          box-shadow .45s var(--ease),
          filter .45s var(--ease);
      }
    }

    .app {
      min-height: 100vh;
      display: flex;
      gap: 14px;
      padding: 14px
    }

    /* ================== SIDEBAR ================== */
    .sidebar {
      width: 290px;
      flex: 0 0 290px;
      position: sticky;
      top: 14px;
      height: calc(100vh - 28px);
      background: linear-gradient(180deg, var(--sidebar) 0%, #111623 100%);
      color: var(--sidebar-ink);
      padding: 18px;
      border-radius: var(--radius-lg);
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .04);
      overflow-y: auto;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: .7rem;
      font-weight: 800;
      letter-spacing: .2px;
      color: #fff;
      margin-bottom: 10px
    }

    .brand i {
      color: var(--brand)
    }

    .profile-mini {
      display: flex;
      align-items: center;
      gap: .8rem;
      padding: .9rem;
      border-radius: 16px;
      background: var(--glass);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, .06);
      margin-bottom: .4rem;
    }

    .avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--brand), var(--brand-2));
      box-shadow: 0 0 0 3px rgba(106, 168, 255, .28)
    }

    .profile-mini small {
      color: var(--sidebar-muted);
      font-weight: 600
    }

    .nav-title {
      margin: 14px 6px 8px;
      color: var(--sidebar-muted);
      font-size: .75rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 800;
    }

    .snav .nav-link {
      color: rgba(255, 255, 255, .92);
      border-radius: 14px;
      padding: .66rem .8rem .66rem 2.6rem;
      position: relative;
      overflow: hidden;
      transition: transform var(--dur) var(--ease), background var(--dur) var(--ease), color var(--dur) var(--ease);
    }

    .snav .nav-link i.bi {
      position: absolute;
      left: .9rem;
      top: 50%;
      transform: translateY(-50%);
      opacity: .9;
      font-size: 1.05rem
    }

    .snav .nav-link::before {
      content: '';
      position: absolute;
      left: .6rem;
      top: 10px;
      bottom: 10px;
      width: 3px;
      border-radius: 2px;
      background: transparent;
      transition: transform var(--dur) var(--ease), background var(--dur) var(--ease);
      transform: scaleY(.8);
    }

    .snav .nav-link:hover {
      transform: translateX(6px);
      background: rgba(255, 255, 255, .06);
      color: var(--brand)
    }

    .snav .nav-link.active {
      background: linear-gradient(90deg, rgba(106, 168, 255, .15), rgba(167, 139, 250, .10));
      color: var(--brand);
      font-weight: 600;
      transform: translateX(6px);
    }

    .snav .nav-link.active::before {
      background: var(--brand);
      transform: scaleY(1);
      box-shadow: 0 0 10px rgba(106, 168, 255, .55);
    }


    /* ================== MAIN ================== */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 14px
    }

    .topbar {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      background: var(--card);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-1);
      position: sticky;
      top: 14px;
      z-index: 30;
      border: 1px solid var(--border)
    }

    .search {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 12px;
      border-radius: 999px;
      background: linear-gradient(180deg, rgba(127, 132, 156, .08), rgba(127, 132, 156, .06));
      border: 1px solid var(--border);
      width: 320px;
      max-width: 42vw;
      color: var(--text);
    }

    .search input {
      border: 0;
      outline: 0;
      background: transparent;
      width: 100%;
      color: var(--text)
    }

    .toolbar {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 8px
    }

    /* Profile dropdown aesthetic */
    .btn-ghost {
      border-radius: 999px;
      padding: .45rem .7rem;
      border: 1px solid var(--border);
      background: linear-gradient(180deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
      display: inline-flex;
      align-items: center;
      gap: .6rem;
      color: var(--text);
    }

    .btn-ghost:hover {
      filter: brightness(1.05)
    }

    .avatar-sm {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--brand), var(--brand-2));
      box-shadow: 0 0 0 2px rgba(106, 168, 255, .28)
    }

    .dropdown-menu {
      border-radius: 16px;
      border: 1px solid var(--border);
      background: var(--card);
      box-shadow: var(--shadow-2);
      padding: 8px;
      color: var(--text);
    }

    .dropdown-item {
      border-radius: 12px;
      padding: .55rem .7rem;
      color: var(--text)
    }

    .dropdown-item:hover {
      background: rgba(127, 132, 156, .12)
    }

    .dropdown-header {
      color: var(--muted)
    }

    /* Content + transitions */
    .page {
      background: var(--card);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-1);
      padding: 16px;
      min-height: 60vh;
      border: 1px solid var(--border)
    }

    .page-enter {
      opacity: 0;
      transform: translateY(8px) scale(.995)
    }

    .page-enter-active {
      opacity: 1;
      transform: none;
      transition: transform var(--dur) var(--ease), opacity var(--dur) var(--ease)
    }

    /* Offcanvas (mobile) */
    @media (max-width:991.98px) {
      .sidebar {
        display: none
      }

      .app {
        padding: 10px
      }

      .search {
        display: none
      }
    }

    /* ======= Lock Screen (UI only) ======= */
    .lock-hero {
      background: radial-gradient(1200px 500px at 10% 10%, rgba(106, 168, 255, .15), transparent 60%),
        radial-gradient(1000px 400px at 90% 90%, rgba(167, 139, 250, .14), transparent 60%),
        var(--card);
      min-height: 60vh;
      border-radius: var(--radius-lg);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow-2);
      border: 1px solid var(--border);
      color: var(--text);
    }

    /* Utility agar warna sekunder ikut tema */
    .text-secondary {
      color: var(--muted) !important
    }
  </style>
  @stack('head')
</head>

<body class="anim-theme">
  <div class="app">
    <!-- ================== SIDEBAR ================== -->
    <aside class="sidebar anim-theme d-none d-lg-block">
      <div class="brand"><i class="bi bi-stars"></i><span>Manajemen Karyawan</span></div>

      <div class="profile-mini mb-1 anim-theme">
        <div class="avatar"></div>
        <div>
          <div class="fw-bold">Hi, {{ session('admin_name') ?? 'User' }}</div>
          <small>Online • Now</small>
        </div>
      </div>

      <div class="nav-title">Menu</div>
      <nav class="nav flex-column snav">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active':'' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link {{ request()->routeIs('import.*') ? 'active':'' }}" href="{{ route('import.form') }}"><i class="bi bi-file-earmark-arrow-up"></i> Import</a>
        <a class="nav-link {{ request()->routeIs('absen.index') ? 'active':'' }}" href="{{ route('absen.index') }}"><i class="bi bi-people"></i> Karyawan</a>
        <a class="nav-link {{ request()->routeIs('reports') ? 'active':'' }}" href="{{ route('reports') }}"><i class="bi bi-bar-chart"></i> Laporan</a>

      </nav>

      <div class="mt-3 small" style="color:var(--sidebar-muted)">© {{ date('Y') }} • v{{ app()->version() }}</div>
    </aside>

    <!-- ================== MAIN ================== -->
    <section class="main">
      {{-- TOPBAR --}}
      <div class="topbar anim-theme">
        {{-- Mobile: sidebar button --}}
        <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#ocSidebar">
          <i class="bi bi-list"></i>
        </button>

        {{-- Search --}}
        <div class="search anim-theme d-none d-md-flex">
          <i class="bi bi-search" style="opacity:.8"></i>
          <input type="text" placeholder="Cari apa saja…">
          <kbd class="text-secondary">/</kbd>
        </div>

        <div class="toolbar">
          {{-- Theme toggle --}}
          <button id="themeToggle" class="btn btn-ghost anim-theme" type="button" aria-label="Toggle theme">
            <i class="bi bi-sun-fill" id="icon-sun"></i>
            <i class="bi bi-moon-stars" id="icon-moon" style="display:none"></i>
            <span class="d-none d-xl-inline">Theme</span>
          </button>

          {{-- Profile dropdown (kanan atas) --}}
          <div class="dropdown">
            <button class="btn btn-ghost anim-theme dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="avatar-sm"></div>
              <span class="fw-semibold d-none d-md-inline">{{ session('admin_name') ?? 'Profile' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end anim-theme">
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#lockModal"><i class="bi bi-lock"></i> Lock Screen</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li>
                <a class="dropdown-item text-danger" href="#" id="btnLogout">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </a>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
              </li>
            </ul>
          </div>
        </div>
      </div>

      {{-- PAGE (container untuk PJAX) --}}
      <div id="pageRoot" class="page page-enter anim-theme">
        @yield('content')
      </div>
    </section>
  </div>

  {{-- ============== OFFCANVAS (MOBILE SIDEBAR) ============== --}}
  <div class="offcanvas offcanvas-start" tabindex="-1" id="ocSidebar">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Menu</h5>
      <button class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="avatar-sm"></div>
        <div>
          <div class="fw-bold">{{ session('admin_name') ?? 'User' }}</div>
          <small class="text-secondary">Online</small>
        </div>
      </div>
      <hr>
      <nav class="nav flex-column">
        <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
        <a class="nav-link" href="{{ route('import.form') }}"><i class="bi bi-file-earmark-arrow-up me-1"></i> Import</a>
        <a class="nav-link" href="{{ route('absen.index') }}"><i class="bi bi-people me-1"></i> Karyawan</a>
        <a class="nav-link" href="{{ route('reports') }}"><i class="bi bi-bar-chart me-1"></i> Laporan</a>
        <a class="nav-link" href="#"><i class="bi bi-gear me-1"></i> Pengaturan</a>
      </nav>
    </div>
  </div>

  {{-- ============== LOCK MODAL (UI ONLY) ============== --}}
  <div class="modal fade" id="lockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content border-0 anim-theme">
        <div class="modal-body p-0">
          <div class="lock-hero anim-theme">
            <div class="text-center" style="max-width:440px">
              <div class="display-6 mb-2"><i class="bi bi-shield-lock"></i> Screen Locked</div>
              <p class="text-secondary mb-4">UI saja. Nanti bisa dihubungkan ke route Lock/reauth.</p>
              <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-key"></i></span>
                <input type="password" class="form-control" placeholder="Masukkan password (dummy)" />
              </div>
              <button class="btn btn-primary px-4" data-bs-dismiss="modal"><i class="bi bi-unlock"></i> Unlock</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script>
    (function() {
      const html = document.documentElement;
      const page = document.getElementById('pageRoot');
      const themeBtn = document.getElementById('themeToggle');
      const iconSun = document.getElementById('icon-sun');
      const iconMoon = document.getElementById('icon-moon');
      const logoutBtn = document.getElementById('btnLogout');

      /* ===== theme persist ===== */
      function applyTheme(t) {
        html.setAttribute('data-theme', t);
        const dark = t === 'dark';
        iconSun.style.display = dark ? 'none' : '';
        iconMoon.style.display = dark ? '' : 'none';
        localStorage.setItem('theme', t);
      }
      const saved = localStorage.getItem('theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      applyTheme(saved);
      themeBtn.addEventListener('click', () => applyTheme(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'));

      /* ===== logout submit ===== */
      logoutBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        document.getElementById('logoutForm').submit();
      });




      /* ===== mini PJAX: fade/slide antar halaman ===== */
      async function loadUrl(href) {
        try {
          const resp = await fetch(href, {
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });
          if (!resp.ok) return location.assign(href);
          const htmlText = await resp.text();
          const doc = new DOMParser().parseFromString(htmlText, 'text/html');
          const newPage = doc.querySelector('#pageRoot');
          if (!newPage) {
            location.assign(href);
            return;
          }

          // leave animation
          page.classList.remove('page-enter', 'page-enter-active');
          page.style.willChange = 'opacity, transform';
          page.style.transition = 'transform var(--dur) var(--ease), opacity var(--dur) var(--ease)';
          page.style.opacity = '0';
          page.style.transform = 'translateY(-8px) scale(.995)';

          setTimeout(() => {
            page.innerHTML = newPage.innerHTML;
            document.title = doc.querySelector('title')?.textContent ?? document.title;

            // enter
            requestAnimationFrame(() => {
              page.style.opacity = '1';
              page.style.transform = 'none';
              setTimeout(() => {
                page.style.willChange = '';
                page.style.transition = '';
              }, 420);
            });
            history.pushState({}, document.title, href);
            attachNav(); // re-bind
            updateActiveLink();
          }, 220);
        } catch (e) {
          location.assign(href);
        }
      }


      function intercept(e) {
        const a = e.currentTarget;
        const href = a.getAttribute('href') || '#';
        if (!href || href.startsWith('#') || a.target === '_blank') return;
        e.preventDefault();
        loadUrl(href);
        const oc = document.getElementById('ocSidebar');
        if (oc) {
          bootstrap.Offcanvas.getInstance(oc)?.hide();
        }
      }

      function attachNav() {
        document.querySelectorAll('.snav .nav-link, .offcanvas-body .nav-link').forEach(a => {
          a.removeEventListener('click', intercept);
          a.addEventListener('click', intercept);
        });
      }

      function updateActiveLink() {
        const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
        document.querySelectorAll('.snav .nav-link, .offcanvas-body .nav-link').forEach(a => {
          a.classList.remove('active');
          const raw = a.getAttribute('href');
          if (!raw) return;
          // ambil pathname dari link (handle absolute/relative)
          const linkPath = new URL(raw, location.href).pathname.replace(/\/+$/, '') || '/';
          if (currentPath === linkPath) {
            a.classList.add('active');
            a.setAttribute('aria-current', 'page'); // aksesibilitas
          } else {
            a.removeAttribute('aria-current');
          }
        });
      }


      attachNav();
      updateActiveLink();
      window.addEventListener('popstate', () => loadUrl(location.href));




      // initial page enter
      requestAnimationFrame(() => {
        page.classList.add('page-enter-active');
      });
    })();
  </script>
  @stack('scripts')
</body>

</html>