@extends('layouts.app')
@section('title','Absensi')

@section('content')
<style>
  .absensi-scope { color: var(--text); }
  .glass-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: 0 10px 30px rgba(2,6,23,.06); }
  .toolbar { padding: 16px 18px; background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); }
  .btn-grad { border: 0; color: #fff; font-weight: 700; border-radius: 12px; padding: .6rem .9rem; background: linear-gradient(135deg, var(--grad1), var(--grad2)); box-shadow: 0 10px 24px rgba(92,169,255,.22); }
  .btn-grad:hover { filter: brightness(1.03); box-shadow: 0 12px 26px rgba(92,169,255,.28); }

  /* text/ikon kontras */
  [data-theme="light"] .absensi-scope .hc-muted { color:#475569 !important; }
  [data-theme="dark"]  .absensi-scope .hc-muted { color:#cbd5e1 !important; }
  [data-theme="light"] .absensi-scope .hc-caption { color:#0f172a !important; }
  [data-theme="dark"]  .absensi-scope .hc-caption { color:#e2e8f0 !important; }
  [data-theme="light"] .absensi-scope .hc-subtle { color:#334155 !important; }
  [data-theme="dark"]  .absensi-scope .hc-subtle { color:#e5e7eb !important; }
  [data-theme="light"] .absensi-scope i.bi { color:#0f172a; }
  [data-theme="dark"]  .absensi-scope i.bi { color:#e2e8f0; }
  [data-theme="light"] .absensi-scope .icon-muted { color:#475569 !important; }
  [data-theme="dark"]  .absensi-scope .icon-muted { color:#cbd5e1 !important; }

  /* inputs */
  .absensi-scope .form-control,.absensi-scope .form-select { background: rgba(255,255,255,.65); border-color: var(--border); color: var(--text); }
  [data-theme="dark"] .absensi-scope .form-control,[data-theme="dark"] .absensi-scope .form-select { background: rgba(17,21,32,.92); }
  .absensi-scope .form-control::placeholder { opacity:.9; }
  [data-theme="light"] .absensi-scope .form-control::placeholder { color:#64748b; }
  [data-theme="dark"]  .absensi-scope .form-control::placeholder { color:#cbd5e1; }
  .absensi-scope .input-group-text{ background: transparent; border-color: var(--border); }
  [data-theme="light"] .absensi-scope .input-group-text i { color:#334155; }
  [data-theme="dark"]  .absensi-scope .input-group-text i { color:#e5e7eb; }

  /* chips */
  .chip { display:flex; align-items:center; justify-content:space-between; gap:12px; padding: .9rem 1rem; border-radius: 14px; background: linear-gradient(180deg, rgba(127,132,156,.10), rgba(127,132,156,.06)); border: 1px solid var(--border); backdrop-filter: blur(8px); }
  .chip .chip-title{ font-weight:700; }
  .chip .chip-value{ font-weight:800; }
  [data-theme="light"] .absensi-scope .chip .chip-title { color:#334155; }
  [data-theme="dark"]  .absensi-scope .chip .chip-title { color:#e2e8f0; }
  [data-theme="light"] .absensi-scope .chip i { color:#0f172a; }
  [data-theme="dark"]  .absensi-scope .chip i { color:#f1f5f9; }

  /* progress */
  .pr-wrap { height: 8px; background: rgba(127,132,156,.18); border-radius: 999px; overflow: hidden; }
  .pr-bar { height: 100%; transition: width .35s cubic-bezier(.2,.9,.2,1); }
  .pr-ok { background: linear-gradient(135deg, #22c55e, #0ea5e9); }
  .pr-mid{ background: linear-gradient(135deg, #f59e0b, #f97316); }
  .pr-low{ background: linear-gradient(135deg, #ef4444, #f43f5e); }

  /* TABLE: kontras penuh */
  .absensi-scope .table thead th { border-bottom: 1px solid var(--border); font-weight: 700; }
  [data-theme="light"] .absensi-scope .table thead th { color:#0f172a; background: rgba(255,255,255,.35); }
  [data-theme="dark"]  .absensi-scope .table thead th { color:#e2e8f0; background: rgba(17,21,32,.55); }
  .absensi-scope .table > :not(caption) > * > * { background-color: transparent; }
  .absensi-scope .table-hover tbody tr:hover { background: rgba(127,132,156,.10); }

  /* >>> FIX utama: warna isi tabel */
  .absensi-scope .table {
    --bs-table-color: #0f172a;
    --bs-table-striped-color: #0f172a;
    --bs-table-hover-color: #0f172a;
    --bs-table-bg: transparent;
    --bs-table-striped-bg: rgba(127,132,156,.06);
    --bs-table-hover-bg: rgba(127,132,156,.10);
    color: var(--bs-table-color);
  }
  [data-theme="dark"] .absensi-scope .table {
    --bs-table-color: #e5e7eb;
    --bs-table-striped-color: #e5e7eb;
    --bs-table-hover-color: #e5e7eb;
    --bs-table-bg: transparent;
    --bs-table-striped-bg: rgba(255,255,255,.06);
    --bs-table-hover-bg: rgba(255,255,255,.10);
    --bs-border-color: var(--border);
    color: var(--bs-table-color) !important;
  }
  [data-theme="dark"] .absensi-scope .table thead th,
  [data-theme="dark"] .absensi-scope .table tbody td,
  [data-theme="dark"] .absensi-scope .table tfoot td,
  [data-theme="dark"] .absensi-scope .table tfoot th { color: var(--bs-table-color) !important; }
  [data-theme="dark"] .absensi-scope .table .small,
  [data-theme="dark"] .absensi-scope .table i.bi { color: var(--bs-table-color) !important; }
  [data-theme="dark"] .absensi-scope .badge.text-bg-warning { color: #0b0e14 !important; }

  /* shimmer */
  .shimmer { position: relative; overflow: hidden; background: rgba(127,132,156,.18); border-radius: 8px; height: 12px; }
  .shimmer::after{ content:''; position:absolute; inset:0; transform:translateX(-100%); background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent); animation: shimmer 1.2s infinite; }
  @keyframes shimmer { 100% { transform: translateX(100%); } }

  /* captions */
  [data-theme="light"] .absensi-scope .caption-strong { color:#0f172a !important; }
  [data-theme="dark"]  .absensi-scope .caption-strong { color:#e2e8f0 !important; }

  /* focus */
  .absensi-scope .btn:focus-visible,
  .absensi-scope .form-control:focus-visible,
  .absensi-scope .form-select:focus-visible { outline: 2px solid var(--ring); outline-offset: 2px; box-shadow: 0 0 0 4px rgba(92,169,255,.15); }

  /* grid */
  @media (max-width: 768px) { .chips-grid { grid-template-columns: 1fr 1fr; } }
  @media (min-width: 769px) { .chips-grid { grid-template-columns: repeat(4, 1fr); } }
</style>


<div class="absensi-scope">
  <div id="absenRoot"
    data-def-year="{{ (int)($defYear ?? date('Y')) }}"
    data-def-month="{{ (int)($defMonth ?? date('n')) }}">
  </div>

  <!-- ===== Header + Toolbar (Finder-style) ===== -->
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-0 fw-bold">📊 Panel Absensi</h4>
      <small id="captionRange" class="caption-strong"></small>
    </div>

    <!-- Import (toolbar kanan atas) -->
    <form id="importForm" action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" class="m-0 p-0">
      @csrf
      <input type="file" name="file" id="importFile" class="d-none" accept=".xlsx,.xls,.csv,.txt">
      <button type="button" class="btn btn-grad with-transition" id="btnImport" title="Import data">
        <i class="bi bi-file-earmark-arrow-up"></i> <span class="d-none d-md-inline">Import</span>
      </button>
    </form>
  </div>

  <!-- ===== Filter Toolbar ===== -->
  <div class="toolbar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <label class="form-label small mb-1 hc-subtle">Rentang Tanggal</label>
        <div class="d-flex gap-2">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar-date icon-muted"></i></span>
            <input id="dateFrom" type="date" class="form-control" placeholder="Dari">
          </div>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar-date icon-muted"></i></span>
            <input id="dateTo" type="date" class="form-control" placeholder="Sampai">
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label small mb-1 hc-subtle">Divisi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-buildings icon-muted"></i></span>
          <select id="selDivisi" class="form-select">
            <option value="">Semua Divisi</option>
            @foreach($divisiList ?? [] as $d)
              @if(!empty($d))
                <option value="{{ $d }}">{{ $d }}</option>
              @endif
            @endforeach
          </select>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label small mb-1 hc-subtle">Cari Pegawai</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search icon-muted"></i></span>
          <input id="q" type="text" class="form-control" placeholder="Nama / user_id… (Enter untuk cari)">
        </div>
      </div>
      <div class="col-12 col-md-1">
        <button id="btnReset" class="btn btn-outline-secondary w-100" type="button" title="Reset ke default">
          <i class="bi bi-arrow-counterclockwise"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- ===== Summary Chips ===== -->
  <div class="glass-card p-3 mb-3">
    <div class="chips-grid d-grid gap-2">
      <div class="chip">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-person-check"></i><span class="chip-title">Hadir</span>
        </div>
        <div class="chip-value" id="vHadir">0</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-person-x"></i><span class="chip-title">Tidak Hadir</span>
        </div>
        <div class="chip-value" id="vTidak">0</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-activity"></i><span class="chip-title">% Kehadiran</span>
        </div>
        <div class="chip-value" id="vPersen">0%</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-people"></i><span class="chip-title">Pegawai</span>
        </div>
        <div class="chip-value" id="vPegawai">0</div>
      </div>
    </div>
  </div>

  <!-- ===== Tabel Data ===== -->
  <div class="glass-card p-2">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Departemen</th>
            <th>Hari Kerja</th>
            <th>Tidak Hadir</th>
            <th>% Kehadiran</th>
            <th class="text-center">⚠️ Anomali</th>
          </tr>
        </thead>
        <tbody id="gridBody">
          <!-- shimmer awal -->
          @for($i=0;$i<6;$i++)
          <tr>
            <td><div class="shimmer" style="width:160px;"></div></td>
            <td><div class="shimmer" style="width:120px;"></div></td>
            <td><div class="shimmer" style="width:64px;"></div></td>
            <td><div class="shimmer" style="width:64px;"></div></td>
            <td><div class="shimmer" style="width:180px; height: 10px;"></div></td>
            <td class="text-center"><div class="shimmer" style="width:70px;"></div></td>
          </tr>
          @endfor
        </tbody>
      </table>
    </div>
  </div>

  <div class="small hc-muted mt-2">
    📅 Tanggal tampil contoh: <em class="caption-strong">Senin, 04 November 2025</em>.
  </div>
</div>
@endsection


@push('scripts')
<script>
/* ========= Absensi Page Premium Script (High Contrast) =========
   Kompatibel SPA-lite: re-init saat event 'spa:page-loaded'
*/
(function(){
  "use strict";

  const $  = (s, r=document) => r.querySelector(s);
  const pad2 = n => String(n).padStart(2,'0');
  const fmtLong = d => d ? new Date(d+'T00:00:00').toLocaleDateString('id-ID',{
    weekday:'long', day:'2-digit', month:'long', year:'numeric'
  }) : '';

  function esc(x){ return (x ?? '').toString().replace(/[&<>"']/g, m=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m])); }
  const safeNum = n => Number.isFinite(+n) ? +n : 0;

  async function getJSON(url){
    const r = await fetch(url, { headers: {'X-Requested-With':'fetch'} });
    if(!r.ok) throw new Error('HTTP '+r.status);
    const t = await r.text();
    try { return JSON.parse(t); } catch { console.error('⚠️ Bukan JSON:', t.slice(0,200)); return null; }
  }

  function progressClass(p){
    if (p >= 85) return 'pr-ok';
    if (p >= 60) return 'pr-mid';
    return 'pr-low';
  }

  function renderRow(row){
    const nama  = esc(row.nama ?? row.user_id ?? '-');
    const dept  = esc(row.departemen ?? '-');
    const kerja = safeNum(row.hari_kerja);
    const absen = safeNum(row.tidak_hadir);
    let persen  = safeNum(row.persen_kehadiran);
    if (persen < 0) persen = 0; if (persen > 100) persen = 100;
    const pc    = progressClass(persen);
    const warn  = +row.anomali_satu_absen === 1 ? `<span class="badge rounded-pill text-bg-warning">1× absen</span>` : `<span class="hc-muted">—</span>`;

    return `<tr>
      <td class="fw-semibold">${nama}</td>
      <td>${dept}</td>
      <td>${kerja}</td>
      <td>${absen}</td>
      <td>
        <div class="d-flex align-items-center gap-2">
          <div class="pr-wrap flex-grow-1"><div class="pr-bar ${pc}" style="width:${persen}%"></div></div>
          <span class="small fw-semibold">${persen}%</span>
        </div>
      </td>
      <td class="text-center">${warn}</td>
    </tr>`;
  }

  function setShimmer(){
    const gb = $('#gridBody');
    if(!gb) return;
    gb.innerHTML = Array.from({length:6}).map(()=>`
      <tr>
        <td><div class="shimmer" style="width:160px;"></div></td>
        <td><div class="shimmer" style="width:120px;"></div></td>
        <td><div class="shimmer" style="width:64px;"></div></td>
        <td><div class="shimmer" style="width:64px;"></div></td>
        <td><div class="shimmer" style="width:180px; height: 10px;"></div></td>
        <td class="text-center"><div class="shimmer" style="width:70px;"></div></td>
      </tr>
    `).join('');
  }

  function initAbsensiPage(){
    const root = $('#absenRoot');
    if(!root || root.dataset.inited === '1') return;
    root.dataset.inited = '1';

    const dateFrom = $('#dateFrom'), dateTo = $('#dateTo'), selDiv = $('#selDivisi'), q = $('#q');
    const btnReset = $('#btnReset'), gridBody = $('#gridBody'), caption = $('#captionRange');

    const chips = {
      hadir: $('#vHadir'),
      tidak: $('#vTidak'),
      persen: $('#vPersen'),
      pegawai: $('#vPegawai')
    };

    const DEF_Y = parseInt(root.dataset.defYear || new Date().getFullYear());
    const DEF_M = parseInt(root.dataset.defMonth || (new Date().getMonth()+1));
    const lastDay = new Date(DEF_Y, DEF_M, 0).getDate();

    dateFrom.value = `${DEF_Y}-${pad2(DEF_M)}-01`;
    dateTo.value   = `${DEF_Y}-${pad2(DEF_M)}-${pad2(lastDay)}`;
    caption.textContent = `${fmtLong(dateFrom.value)} — ${fmtLong(dateTo.value)}`;

    async function loadAll(){
      caption.textContent = `${fmtLong(dateFrom.value)} — ${fmtLong(dateTo.value)}`;
      setShimmer();

      const params = new URLSearchParams({
        from: dateFrom.value, to: dateTo.value,
        divisi: selDiv.value, q: q.value
      });

      try {
        const [sum, rows] = await Promise.all([
          getJSON(`{{ url('/absensi/summary') }}?${params}`),
          getJSON(`{{ url('/absensi/grid') }}?${params}`)
        ]);

        // summary
        chips.hadir.textContent  = safeNum(sum?.total_hadir);
        chips.tidak.textContent  = safeNum(sum?.total_tidak_hadir);
        chips.persen.textContent = (safeNum(sum?.persen_kehadiran)) + '%';
        chips.pegawai.textContent= safeNum(sum?.total_pegawai);

        // grid
        if (!rows || !rows.length){
          gridBody.innerHTML = `<tr><td colspan="6" class="text-center py-4">Tidak ada data pada periode ini.</td></tr>`;
          return;
        }
        gridBody.innerHTML = rows.map(renderRow).join('');
      } catch(e){
        console.error('❌ loadAll error:', e);
        gridBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat data (${e.message})</td></tr>`;
      }
    }

    // triggers
    [dateFrom, dateTo, selDiv].forEach(el=>{
      el.addEventListener('change', loadAll);
      el.addEventListener('input',  loadAll);
    });
    q.addEventListener('keyup', e=>{ if(e.key==='Enter') loadAll(); });
    btnReset.addEventListener('click', ()=>{
      selDiv.value = ''; q.value = '';
      dateFrom.value = `${DEF_Y}-${pad2(DEF_M)}-01`;
      dateTo.value   = `${DEF_Y}-${pad2(DEF_M)}-${pad2(lastDay)}`;
      loadAll();
    });

    // Import
    const btnImport = $('#btnImport');
    const importFile = $('#importFile');
    btnImport?.addEventListener('click', ()=> importFile?.click());
    importFile?.addEventListener('change', ()=>{
      if (!importFile.files?.length) return;
      importFile.closest('form')?.submit();
    });

    // initial load
    loadAll();
  }

  // DOM load & SPA-lite navigation
  document.addEventListener('DOMContentLoaded', initAbsensiPage);
  document.addEventListener('spa:page-loaded', initAbsensiPage);
})();
</script>
@endpush
