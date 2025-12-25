@extends('layouts.app')
@section('title','Daftar Karyawan')

@section('content')

<style>
 
  .karyawan-scope {
    color: var(--text);
    --chip-glass: rgba(255, 255, 255, .15);
    --chip-border: rgba(255, 255, 255, .22);
    --chip-dark-glass: rgba(20, 23, 34, .45);
    --chip-dark-border: rgba(255, 255, 255, .08);
  }

 
  .glass-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 16px 18px;
    box-shadow: 0 10px 32px rgba(2, 6, 23, .18);
    backdrop-filter: blur(12px);
  }

  
  .toolbar {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: 0 10px 32px rgba(2, 6, 23, .12);
  }

  /* Inputs */
  .karyawan-scope .form-control,
  .karyawan-scope .form-select {
    background: rgba(255, 255, 255, .65);
    color: var(--text);
    border-color: var(--border);
    border-radius: 14px;
  }

  [data-theme="dark"] .karyawan-scope .form-control,
  [data-theme="dark"] .karyawan-scope .form-select {
    background: rgba(17, 21, 32, .9);
    color: var(--text);
  }

  .input-group-text {
    border-radius: 14px 0 0 14px;
    background: transparent;
    border-color: var(--border);
    color: var(--text);
  }

  /* Placeholder styling */
  .karyawan-scope .form-control::placeholder {
    color: var(--muted);
    opacity: 0.7;
  }

  [data-theme="light"] .karyawan-scope .form-control::placeholder {
    color: #64748b;
  }

  [data-theme="dark"] .karyawan-scope .form-control::placeholder {
    color: #94a3b8;
  }

  /* Auto focus state */
  .karyawan-scope .form-control:focus,
  .karyawan-scope .form-select:focus {
    outline: 2px solid var(--ring);
    box-shadow: 0 0 0 6px rgba(92, 169, 255, .15);
  }


  .chip {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: .8rem 1.1rem;
    border-radius: 16px;
    font-weight: 600;
    backdrop-filter: blur(10px);
    border: 1px solid var(--chip-border);
    background: var(--chip-glass);
    transition: .25s cubic-bezier(.2, .9, .2, 1);
  }

  [data-theme="dark"] .chip {
    background: var(--chip-dark-glass);
    border-color: var(--chip-dark-border);
  }

  .chip i {
    font-size: 1rem;
    opacity: .85;
  }

  .chip b {
    font-weight: 800;
    letter-spacing: .3px;
  }

  .chip:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 10px 28px rgba(92, 169, 255, .18);
  }

  /* Active chip */
  .chip.active {
    background: linear-gradient(135deg, var(--grad1), var(--grad2));
    border-color: transparent;
    color: #fff;
    box-shadow: 0 12px 36px rgba(92, 169, 255, .32);
  }

  .chip.clickable {
    cursor: pointer;
  }


  .karyawan-scope .table {
    color: var(--text);
  }

  [data-theme="dark"] .karyawan-scope .table {
    color: #f1f5f9;
    --bs-table-color: #f1f5f9;
    --bs-table-bg: transparent;
    --bs-table-border-color: rgba(255, 255, 255, .14);
  }

  .table thead th {
    font-weight: 700;
    padding: 14px 10px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
  }

  [data-theme="light"] .table thead th {
    background: rgba(255, 255, 255, .35);
    color: #0f172a;
  }

  [data-theme="dark"] .table thead th {
    background: rgba(20, 20, 30, .55);
    color: #f1f5f9;
  }

  .table tbody td {
    color: var(--text);
  }

  [data-theme="light"] .table tbody td {
    color: #0f172a;
  }

  [data-theme="dark"] .table tbody td {
    color: #e2e8f0 !important;
  }

  [data-theme="dark"] .table tbody td.text-secondary,
  [data-theme="dark"] .table tbody .text-secondary {
    color: #94a3b8 !important;
  }

  [data-theme="dark"] .table tbody .small {
    color: #cbd5e1 !important;
  }

  [data-theme="dark"] .table tbody .fw-bold,
  [data-theme="dark"] .table tbody div {
    color: #f1f5f9 !important;
  }

  .table-hover tbody tr:hover {
    background: rgba(127, 132, 156, .08);
    transition: .2s;
  }

  /* Locked / Ended employee */
  .karyawan-locked {
    background: linear-gradient(90deg, rgba(255, 80, 80, .07), rgba(255, 150, 150, .04));
    border-left: 5px solid rgba(255, 60, 60, .35);
  }

  [data-theme="dark"] .karyawan-locked {
    border-left: 5px solid rgba(255, 60, 60, .55);
    background: linear-gradient(90deg, rgba(255, 80, 80, .12), rgba(255, 40, 40, .07));
  }


  .btn-grad {
    background: linear-gradient(135deg, var(--grad1), var(--grad2));
    color: #fff;
    font-weight: 700;
    border-radius: 14px;
    padding: .55rem .9rem;
    border: 0;
    box-shadow: 0 10px 24px rgba(92, 169, 255, .22);
    transition: .2s;
  }

  .btn-grad:hover {
    filter: brightness(1.04);
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(92, 169, 255, .28);
  }


  @media (prefers-reduced-motion: no-preference) {
    .karyawan-scope .shimmer {
      animation: shimmerMove 1.2s linear infinite;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .karyawan-scope .shimmer {
      animation: none;
      background: rgba(200, 200, 200, .12);
    }
  }

  .shimmer {
    height: 12px;
    border-radius: 8px;
    background: linear-gradient(90deg,
        rgba(200, 200, 200, 0.12) 25%,
        rgba(200, 200, 200, 0.30) 37%,
        rgba(200, 200, 200, 0.12) 63%);
    background-size: 400% 100%;
  }

  [data-theme="dark"] .shimmer {
    background: linear-gradient(90deg,
        rgba(255, 255, 255, 0.05) 25%,
        rgba(255, 255, 255, 0.15) 37%,
        rgba(255, 255, 255, 0.05) 63%);
    background-size: 400% 100%;
  }

  @keyframes shimmerMove {
    0% {
      background-position: -400px 0;
    }

    100% {
      background-position: 400px 0;
    }
  }

  /* ===== Contrast & Accessibility Tweaks (consistent with Payroll) ===== */
  /* Stronger dark-mode modal backdrop for clarity */
  [data-theme="dark"] .pinjaman-backdrop { background: rgba(0,0,0,.5); }

  /* Focus visibility for keyboard users */
  .karyawan-scope .btn:focus-visible,
  .karyawan-scope button:focus-visible,
  .karyawan-scope .form-select:focus,
  .karyawan-scope input[type="text"]:focus,
  .karyawan-scope input[type="number"]:focus,
  .karyawan-scope input[type="date"]:focus {
    outline: 2px solid var(--grad1);
    outline-offset: 2px;
  }

  /* Enhanced pinjaman column contrast */
  [data-theme="dark"] .table tbody td span.fw-bold {
    color: #e2e8f0 !important;
  }
  
  [data-theme="light"] .table tbody td span.fw-bold {
    color: #1e293b !important;
  }
  
  /* Pinjaman button alignment */
  .pinjaman-controls {
    display: grid;
    grid-template-columns: 36px 1fr 36px;
    gap: 8px;
    align-items: center;
    justify-items: center;
  }
  
  .pinjaman-controls .btn-minus {
    justify-self: start;
  }
  
  .pinjaman-controls .btn-plus {
    justify-self: end;
  }

  /* Button outline contrast improvements */
  [data-theme="dark"] .btn-outline-primary {
    border-color: #60a5fa;
    color: #60a5fa;
  }
  
  [data-theme="dark"] .btn-outline-primary:hover {
    background: #60a5fa;
    color: #0f172a;
  }

  [data-theme="dark"] .btn-outline-danger {
    border-color: #f87171;
    color: #f87171;
  }
  
  [data-theme="dark"] .btn-outline-danger:hover {
    background: #f87171;
    color: #fff;
  }

  [data-theme="dark"] .btn-outline-success {
    border-color: #4ade80;
    color: #4ade80;
  }
  
  [data-theme="dark"] .btn-outline-success:hover {
    background: #4ade80;
    color: #0f172a;
  }

  /* Icon contrast in chips and inputs */
  [data-theme="dark"] .input-group-text i,
  [data-theme="dark"] .chip i {
    opacity: 1;
    color: #94a3b8;
  }

  [data-theme="light"] .input-group-text i,
  [data-theme="light"] .chip i {
    opacity: .85;
    color: #475569;
  }
</style>


<div class="karyawan-scope">


  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="fw-bold mb-0">👥 Daftar Karyawan</h4>
      <small class="hc-muted">Kelola status, divisi, dan kondisi aktif/tidak.</small>
    </div>
  </div>



  <div class="toolbar mb-3">
    <div class="row g-2">

      <!-- Status Filter -->
      <div class="col-12 col-md-4">
        <label class="small hc-muted mb-1">Status</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person-check"></i></span>
          <select id="filterStatus" class="form-select">
            <option value="">Semua Status</option>
            <option value="aktif" {{ (request()->query('status') ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak-aktif" {{ (request()->query('status') ?? '') === 'tidak-aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            <option value="diberhentikan" {{ (request()->query('status') ?? '') === 'diberhentikan' ? 'selected' : '' }}>Diberhentikan</option>
          </select>
        </div>
      </div>

      <!-- Search -->
      <div class="col-12 col-md-5">
        <label class="small hc-muted mb-1">Cari Nama</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input id="filterSearch" type="text" class="form-control" placeholder="Nama..." value="{{ request()->query('q') }}">
        </div>
      </div>

    </div>
  </div>



  <div class="glass-card mb-3">
    <div class="d-flex flex-wrap gap-2">

      <div class="chip clickable total-chip" data-divisi="">
        <i class="bi bi-people"></i>
        <span>Semua Karyawan</span>
        <b>{{ array_sum($divisionCounts ?? []) }}</b>
      </div>

      @foreach($divisionCounts ?? [] as $divisi => $count)
      <div class="chip division-chip clickable" data-divisi="{{ $divisi }}">
        <i class="bi bi-building"></i>
        <span>{{ $divisi }}</span>
        <b>{{ $count }}</b>
      </div>
      @endforeach

    </div>
  </div>


  <div class="glass-card">
    <div class="table-responsive">

      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Departemen</th>
            <th>Status</th>
            <th>Terakhir Kerja</th>
            <th class="text-center">Pinjaman</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>

        <tbody id="karyawanTable">
          @php 
            $searchTerm = trim(request()->query('q','')); 
            $latestDate = $latestAbsenDate ? \Carbon\Carbon::parse($latestAbsenDate) : null;
          @endphp
          @if(!empty($karyawans) && count($karyawans) > 0)
          @foreach($karyawans as $k)
          @php
          $isTerminated = (bool)($k->status_lock_admin ?? false);
          $isWorking = (bool)($k->masih_kerja ?? false);
          $lastWork = $k->terakhir_kerja;
          $daysSinceWork = null;
          
          if ($lastWork && $latestDate) {
              $lastWorkDate = \Carbon\Carbon::parse($lastWork);
              $daysSinceWork = $lastWorkDate->diffInDays($latestDate);
          }
          @endphp
          <tr class="align-middle {{ $isTerminated ? 'karyawan-locked' : '' }}">
            <td>
              <div class="fw-bold">{{ $k->nama ?? '-' }}</div>
              <small class="text-secondary">ID: {{ $k->user_id }}</small>
            </td>
            <td class="text-secondary">{{ $k->departemen ?? '-' }}</td>
            <td>
              @if($isTerminated)
                <span class="badge bg-danger">Diberhentikan</span>
                <small class="d-block text-muted mt-1">(Lock Admin)</small>
              @elseif($isWorking)
                <span class="badge bg-success">Aktif Bekerja</span>
                @if($daysSinceWork !== null)
                  <small class="d-block text-muted mt-1">{{ $daysSinceWork }} hari yang lalu</small>
                @endif
              @else
                <span class="badge bg-warning text-dark">Tidak Aktif</span>
                @if($daysSinceWork !== null)
                  <small class="d-block text-muted mt-1">{{ $daysSinceWork }} hari tidak hadir</small>
                @endif
              @endif
            </td>
            <td>
              @if($lastWork)
                <div class="small fw-semibold">{{ \Carbon\Carbon::parse($lastWork)->format('d M Y') }}</div>
                @if($latestDate)
                  <small class="text-muted">
                    (Latest: {{ $latestDate->format('d M Y') }})
                  </small>
                @endif
              @else
                <span class="text-muted">Belum ada data</span>
              @endif
            </td>
            <td class="text-center">
              @php
                $totalPinj = (int)($pinjamanTotals[$k->user_id] ?? 0);
                // Format tanpa desimal: Rp 1.000 bukan Rp 1.000,00
                $formatted = 'Rp ' . number_format($totalPinj, 0, ',', '.');
              @endphp
              <div class="pinjaman-controls">
                <button type="button" 
                        class="btn btn-sm btn-outline-danger btn-minus" 
                        onclick="openPinjamanModal('{{ $k->user_id }}', '{{ $k->nama }}', 'kurang')"
                        title="Kurangi Pinjaman">
                  <i class="bi bi-dash"></i>
                </button>
                <span class="fw-bold" data-uid="{{ $k->user_id }}">{{ $formatted }}</span>
                <button type="button" 
                        class="btn btn-sm btn-outline-success btn-plus" 
                        onclick="openPinjamanModal('{{ $k->user_id }}', '{{ $k->nama }}', 'tambah')"
                        title="Tambah Pinjaman">
                  <i class="bi bi-plus"></i>
                </button>
              </div>
            </td>
            <td class="text-end">
              <div class="d-flex justify-content-end gap-2">
                @if(!$isTerminated)
                <form method="POST" action="{{ route('karyawan.toggleLock') }}" class="frm-lock" data-confirm="Yakin ingin memberhentikan karyawan ini?">
                  @csrf
                  <input type="hidden" name="user_id" value="{{ $k->user_id }}" />
                  <input type="hidden" name="action" value="lock" />
                  <button type="submit" class="btn btn-sm btn-outline-danger">Berhentikan</button>
                </form>
                @else
                <form method="POST" action="{{ route('karyawan.toggleLock') }}" class="frm-unlock" data-confirm="Kembalikan karyawan ke status aktif?">
                  @csrf
                  <input type="hidden" name="user_id" value="{{ $k->user_id }}" />
                  <input type="hidden" name="action" value="unlock" />
                  <button type="submit" class="btn btn-sm btn-outline-success">Aktifkan</button>
                </form>
                @endif
              </div>
    </div>


  </div>
  </td>
  </tr>
  @endforeach
  @else
  <tr>
    <td colspan="5" class="text-center py-4">
      @if($searchTerm !== '')
      <span class="fw-semibold">Tidak ada pegawai bernama "{{ $searchTerm }}"</span>
      @else
      <span class="fw-semibold">Data karyawan tidak tersedia.</span>
      @endif
    </td>
  </tr>
  @endif
  </tbody>

  </table>

</div>
</div>

</div>


<script data-page-script="karyawan">
// Load Filter

  (function() {
    const tableBody = document.getElementById('karyawanTable');
    const filterStatus = document.getElementById('filterStatus');
    const filterSearch = document.getElementById('filterSearch');
    const chips = document.querySelectorAll('.chip.clickable');
    let currentDivisiFilter = ''; // Track current divisi filter from chips

    // Chips buat divisi atau total - bisa diklik untuk filter
    chips.forEach(c => c.addEventListener('click', () => {
      currentDivisiFilter = c.dataset.divisi || '';
      updateActiveChip();
      triggerLoad();
    }));

    function updateActiveChip() {
      chips.forEach(ch => {
        if ((ch.dataset.divisi || '') === currentDivisiFilter) {
          ch.classList.add('active');
        } else {
          ch.classList.remove('active');
        }
      });
    }

    if (filterStatus) filterStatus.addEventListener('change', triggerLoad);
    if (filterSearch) filterSearch.addEventListener('input', debounce(triggerLoad, 600));

    function debounce(fn, delay) {
      let timer;
      return function(...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
      }
    }

    function renderShimmer() {
      if (!tableBody) return;
      tableBody.innerHTML = `
      ${Array.from({length:6}).map(() => `
        <tr>
          <td><div class="shimmer" style="width:140px;"></div></td>
          <td><div class="shimmer" style="width:110px;"></div></td>
          <td><div class="shimmer" style="width:90px;"></div></td>
          <td><div class="shimmer" style="width:100px;"></div></td>
          <td><div class="shimmer" style="width:60px;margin-left:auto;"></div></td>
        </tr>
      `).join('')}
    `;
    }

    async function triggerLoad() {
      try {
        renderShimmer();

        const params = new URLSearchParams({
          status: (filterStatus && filterStatus.value) || '',
          divisi: currentDivisiFilter || '',
          q: (filterSearch && filterSearch.value) || ''
        });

        const res = await fetch(`{{ route('karyawan.info') }}?${params}`, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const html = await res.text();

        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        const newBody = doc.querySelector('#karyawanTable');
        if (newBody && tableBody) tableBody.innerHTML = newBody.innerHTML;
        else throw new Error('Invalid response');
      } catch (e) {
        if (!tableBody) return;
        tableBody.innerHTML = `
        <tr>
          <td colspan="5" class="text-center text-danger py-3">
            Gagal memuat data. Coba lagi.
          </td>
        </tr>`;
        showToast('Gagal memuat data karyawan', 'error');
      }
    }

    // Sync chip active state on first render
    updateActiveChip();

    // Intercept lock/unlock forms to use UI confirm
    document.querySelectorAll('form.frm-lock, form.frm-unlock').forEach(form => {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = form.getAttribute('data-confirm') || 'Konfirmasi tindakan ini?';
        const ok = await (window.showConfirm ? window.showConfirm(msg) : Promise.resolve(confirm(msg)));
        if (ok) form.submit();
      });
    });
  })();
</script>

@endsection

<div id="flashData"
     data-success="{{ session('success') }}"
     data-error="{{ session('error') ?? session('danger') }}"
     style="display:none"></div>
<script>
  (function(){
    const node = document.getElementById('flashData');
    const flashSuccess = node ? node.getAttribute('data-success') : '';
    const flashError = node ? node.getAttribute('data-error') : '';
    const ensureToast = () => {
      if (!window.showToast) return setTimeout(ensureToast, 50);
      if (flashSuccess) { showToast(flashSuccess, 'success'); }
      if (flashError) { showToast(flashError, 'error'); }
    };
    ensureToast();
  })();
</script>