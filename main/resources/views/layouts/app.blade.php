
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin — Manajemen Karyawan</title>

  <!-- Local Bootstrap & Icons -->
  <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

  <style>
    :root{
      --sidebar-bg:#121217;
      --sidebar-color:#ffffff;
      --content-bg:#f4f6f8;
      --accent:#60a5fa;
      --transition-duration: 350ms;
      --transition-ease: cubic-bezier(.2,.9,.2,1);
    }
    body{ background:var(--content-bg); color:#111; width: auto;}
    .app-shell{ min-height:100vh; display:flex; }
    .app-sidebar{
      width:260px; background:var(--sidebar-bg); color:var(--sidebar-color);
      flex:0 0 260px; padding:1.25rem; position:sticky; top:0; height:100vh;
    }
    .brand{ font-weight:700; margin-bottom:1.25rem; font-size:1.1rem; color:var(--sidebar-color); }

    /* smoother sidebar link transitions + left indicator */
    .nav-link {
      color:rgba(255,255,255,.9);
      border-radius:0.5rem;
      position:relative;
      overflow:hidden;
      transition:
        color 180ms var(--transition-ease),
        background-color 220ms var(--transition-ease),
        transform 240ms var(--transition-ease);
      padding-left:1rem;
    }
    .nav-link::before{
      content:'';
      position:absolute;
      left:0;
      top:8px;
      bottom:8px;
      width:3px;
      background:transparent;
      border-radius:2px;
      transform-origin:left center;
      transition: background var(--transition-duration) var(--transition-ease), transform var(--transition-duration) var(--transition-ease);
      transform: scaleY(0.9);
    }
    .nav-link.active, .nav-link:hover{
      background:rgba(255,255,255,.06);
      color:var(--accent);
      transform: translateX(6px);
    }
    .nav-link.active::before{ background:var(--accent); transform: scaleY(1); }

    .content-area{ flex:1; padding:1.5rem; width: 10vh;}

    /* page transition wrapper */
    .page-inner {
      will-change: transform, opacity;
      transition: transform var(--transition-duration) var(--transition-ease), opacity var(--transition-duration) var(--transition-ease);
    }
    .page-transition--enter { opacity:0; transform: translateY(8px) scale(.995); }
    .page-transition--enter-active { opacity:1; transform:none; }
    .page-transition--leave { opacity:1; transform:none; }
    .page-transition--leave-active { opacity:0; transform: translateY(-6px) scale(.995); }

    /* small screen: hide sidebar offcanvas */
    @media (max-width: 767.98px){
      .app-sidebar{ display:none; }
      .offcanvas-start .offcanvas-body{ padding:0.75rem; }
    }
  </style>
</head>
<body>
  <div class="app-shell">
    <!-- SIDEBAR (desktop) -->
    <aside class="app-sidebar d-none d-md-block">
      <div class="brand">Manajemen Karyawan</div>

      @php
        $current = request()->route()?->getName() ?? 'dashboard';
        $items = [
          ['label'=>'Dashboard','icon'=>'bi-speedometer2','href'=>route('dashboard',[],false),'key'=>'dashboard'],
          ['label'=>'Import','icon'=>'bi-file-earmark-arrow-up','href'=>route('import.form',[],false),'key'=>'import.form'],
          ['label'=>'Absen','icon'=>'bi-calendar-check','href'=>route('absen.index',[],false),'key'=>'absen.index'],
          ['label'=>'Reports','icon'=>'bi-bar-chart','href'=>route('reports',[],false),'key'=>'reports'],
        ];
      @endphp

      <nav class="nav flex-column">
        @foreach($items as $it)
          <a href="{{ $it['href'] ?? '#' }}"
             class="nav-link d-flex align-items-center gap-2 {{ $current === $it['key'] ? 'active' : '' }}">
            <i class="bi {{ $it['icon'] }}" style="font-size:1.1rem;"></i>
            <span class="flex-grow-1">{{ $it['label'] }}</span>
          </a>
        @endforeach
      </nav>
    </aside>

    <!-- Mobile: offcanvas sidebar trigger in topbar inside content -->
    <main class="content-area">
      <nav class="d-flex d-md-none mb-3">
        <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
          <i class="bi bi-list"></i>
        </button>
        <div class="ms-2 align-self-center fw-bold">Manajemen Karyawan</div>
      </nav>

      <!-- Offcanvas sidebar for small screens -->
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Menu</h5>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <nav class="nav flex-column">
            @foreach($items as $it)
              <a href="{{ $it['href'] ?? '#' }}"
                 class="nav-link d-flex align-items-center gap-2 {{ $current === $it['key'] ? 'active' : '' }}">
                <i class="bi {{ $it['icon'] }}"></i>
                <span>{{ $it['label'] }}</span>
              </a>
            @endforeach
          </nav>
        </div>
      </div>

      <!-- Content area: pages should inject into this section -->
      <!-- Wrap page content so we can animate on navigation -->
      <div class="page-inner container-fluid page-transition--enter">
        @yield('content')
      </div>
    </main>
  </div>

  <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

  <script>
    (function(){
      const DURATION = 350; // ms, keep in sync with CSS variable
      const page = document.querySelector('.page-inner');

      // Enter animation on load
      function enterAnim(el){
        if(!el) return;
        el.classList.remove('page-transition--leave', 'page-transition--leave-active');
        el.classList.add('page-transition--enter');
        requestAnimationFrame(()=> {
          el.classList.add('page-transition--enter-active');
          el.classList.remove('page-transition--enter');
        });
        setTimeout(()=> {
          el.classList.remove('page-transition--enter-active');
        }, DURATION + 20);
      }

      // Leave animation
      function leaveAnim(el){
        if(!el) return;
        el.classList.remove('page-transition--enter', 'page-transition--enter-active');
        el.classList.add('page-transition--leave');
        requestAnimationFrame(()=> {
          el.classList.add('page-transition--leave-active');
        });
      }

      // initial enter
      if(page) enterAnim(page);

      // Helper: close offcanvas if open (Bootstrap 5)
      function closeOffcanvas() {
        const off = document.querySelector('#offcanvasSidebar');
        if(!off) return;
        const oc = bootstrap.Offcanvas.getInstance(off);
        if(oc) oc.hide();
      }

      // Replace current .page-inner with new content (keeps sidebar and CSS loaded => icons stay)
      async function replaceContentFromHtml(html, pushUrl = null, replaceState = false){
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        // get new page content
        const newPage = doc.querySelector('.page-inner');
        const newTitle = doc.querySelector('title')?.textContent || document.title;

        if(!newPage){
          // fallback to full navigation if response doesn't include expected container
          if(pushUrl) window.location.href = pushUrl;
          return;
        }

        // Animate leave already happened before calling this function.
        // Replace content
        page.innerHTML = newPage.innerHTML;

        // update title
        document.title = newTitle;

        // update active sidebar link based on pathname + search
        updateActiveLinks(new URL(pushUrl || window.location.href, window.location.href));

        // run enter animation for smoothness
        enterAnim(page);

        // re-attach interceptors for newly inserted links
        attachNavInterceptors();

        // update history
        if(pushUrl){
          if(replaceState) history.replaceState({}, newTitle, pushUrl);
          else history.pushState({}, newTitle, pushUrl);
        }
      }

      // fetch and replace
      async function loadUrl(href, push=true){
        try {
          const resp = await fetch(href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
          if(!resp.ok){
            // on error, fallback to full navigation
            window.location.href = href;
            return;
          }
          const text = await resp.text();
          await replaceContentFromHtml(text, href, !push);
        } catch (err) {
          console.error('PJAX load failed, falling back', err);
          window.location.href = href;
        }
      }

      // update sidebar/offcanvas active class
      function updateActiveLinks(url){
        const path = url.pathname + url.search;
        const sidebarLinks = document.querySelectorAll('.app-sidebar a.nav-link, .offcanvas-body a.nav-link');
        sidebarLinks.forEach(a => {
          const href = a.getAttribute('href') || '#';
          try {
            const u = new URL(href, window.location.href);
            if(u.pathname + u.search === path) a.classList.add('active');
            else a.classList.remove('active');
          } catch(e){
            // ignore invalid urls (anchors, javascript:)
          }
        });
      }

      // Intercept navigation clicks to animate + PJAX
      function navClickHandler(e){
        const a = e.currentTarget;
        const href = a.getAttribute('href');
        if(!href || href.startsWith('javascript:') || a.target === '_blank') return;
        // allow anchors on same page
        if(href.startsWith('#')) return;

        const url = new URL(href, window.location.href);
        if(url.origin !== window.location.origin) return; // external

        e.preventDefault();

        // same page path -> just close offcanvas and update hash if any
        if(url.pathname + url.search === window.location.pathname + window.location.search){
          closeOffcanvas();
          // if there's a hash, let browser jump to it
          if(url.hash) location.hash = url.hash;
          return;
        }

        // start leave animation
        leaveAnim(page);

        // close mobile menu if open
        closeOffcanvas();

        // after animation, fetch and replace (start slightly earlier to feel smoother)
        setTimeout(() => {
          loadUrl(url.href, true);
        }, DURATION * 0.75);
      }

      // attach handlers to sidebar/offcanvas nav links and content links (internal)
      function attachNavInterceptors(){
        // sidebar/offcanvas links: keep using animation + PJAX
        const links = document.querySelectorAll('.app-sidebar a.nav-link, .offcanvas-body a.nav-link, .page-inner a:not([data-no-pjax])');
        links.forEach(a => {
          a.removeEventListener('click', navClickHandler);
          a.addEventListener('click', navClickHandler);
        });
      }

      // popstate handler for back/forward
      window.addEventListener('popstate', function(){
        // animate leave then fetch current location
        leaveAnim(page);
        setTimeout(()=> {
          loadUrl(location.href, false);
        }, DURATION * 0.6);
      });

      document.addEventListener('DOMContentLoaded', attachNavInterceptors);

      // also re-attach if sidebar/offcanvas content changes (mutation observer)
      const sidebar = document.querySelector('.app-sidebar'), off = document.querySelector('.offcanvas-body');
      const obsTarget = sidebar || off;
      if(obsTarget){
        new MutationObserver(attachNavInterceptors).observe(obsTarget, { childList:true, subtree:true });
      }
    })();
  </script>
</body>
</html>