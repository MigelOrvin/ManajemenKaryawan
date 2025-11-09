@extends('layouts.app')
@section('title','Absensi')

@section('content')
<style>
  @media (prefers-reduced-motion: no-preference) {
    .shimmer {
      animation: shimmerMove 1.2s linear infinite;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .shimmer {
      animation: none;
      background: rgba(200, 200, 200, 0.12);
    }

  }

  .pr-bar {
    position: relative;
  }

  .pr-bar::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, .05);
    mix-blend-mode: overlay;
    border-radius: inherit;
  }

  .absensi-scope {
    color: var(--text);
  }

  .glass-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: 0 10px 30px rgba(2, 6, 23, .06);
  }

  .toolbar {
    padding: 16px 18px;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
  }

  .btn-grad {
    border: 0;
    color: #fff;
    font-weight: 700;
    border-radius: 12px;
    padding: .6rem .9rem;
    background: linear-gradient(135deg, var(--grad1), var(--grad2));
    box-shadow: 0 10px 24px rgba(92, 169, 255, .22);
  }

  .btn-grad:hover {
    filter: brightness(1.03);
    box-shadow: 0 12px 26px rgba(92, 169, 255, .28);
  }

  /* contrast helpers */
  [data-theme="light"] .absensi-scope .hc-muted {
    color: #475569 !important;
  }

  [data-theme="dark"] .absensi-scope .hc-muted {
    color: #cbd5e1 !important;
  }

  [data-theme="light"] .absensi-scope .hc-caption {
    color: #0f172a !important;
  }

  [data-theme="dark"] .absensi-scope .hc-caption {
    color: #e2e8f0 !important;
  }

  [data-theme="light"] .absensi-scope .hc-subtle {
    color: #334155 !important;
  }

  [data-theme="dark"] .absensi-scope .hc-subtle {
    color: #e5e7eb !important;
  }

  [data-theme="light"] .absensi-scope i.bi {
    color: #0f172a;
  }

  [data-theme="dark"] .absensi-scope i.bi {
    color: #e2e8f0;
  }

  [data-theme="light"] .absensi-scope .icon-muted {
    color: #475569 !important;
  }

  [data-theme="dark"] .absensi-scope .icon-muted {
    color: #cbd5e1 !important;
  }

  /* inputs */
  .absensi-scope .form-control,
  .absensi-scope .form-select {
    background: rgba(255, 255, 255, .65);
    border-color: var(--border);
    color: var(--text);
  }

  [data-theme="dark"] .absensi-scope .form-control,
  [data-theme="dark"] .absensi-scope .form-select {
    background: rgba(17, 21, 32, .92);
  }

  .absensi-scope .form-control::placeholder {
    opacity: .9;
  }

  [data-theme="light"] .absensi-scope .form-control::placeholder {
    color: #64748b;
  }

  [data-theme="dark"] .absensi-scope .form-control::placeholder {
    color: #cbd5e1;
  }

  .absensi-scope .input-group-text {
    background: transparent;
    border-color: var(--border);
  }

  [data-theme="light"] .absensi-scope .input-group-text i {
    color: #334155;
  }

  [data-theme="dark"] .absensi-scope .input-group-text i {
    color: #e5e7eb;
  }

  /* chips */
  .chip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: .9rem 1rem;
    border-radius: 14px;
    background: linear-gradient(180deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
    border: 1px solid var(--border);
    backdrop-filter: blur(8px);
  }

  .chip .chip-title {
    font-weight: 700;
  }

  .chip .chip-value {
    font-weight: 800;
  }

  [data-theme="light"] .absensi-scope .chip .chip-title {
    color: #334155;
  }

  [data-theme="dark"] .absensi-scope .chip .chip-title {
    color: #e2e8f0;
  }

  [data-theme="light"] .absensi-scope .chip i {
    color: #0f172a;
  }

  [data-theme="dark"] .absensi-scope .chip i {
    color: #f1f5f9;
  }

  /* progress */
  .pr-wrap {
    height: 8px;
    background: rgba(127, 132, 156, .18);
    border-radius: 999px;
    overflow: hidden;
  }

  .pr-bar {
    height: 100%;
    transition: width .35s cubic-bezier(.2, .9, .2, 1);
  }

  .pr-ok {
    background: linear-gradient(135deg, #22c55e, #0ea5e9);
  }

  .pr-mid {
    background: linear-gradient(135deg, #f59e0b, #f97316);
  }

  .pr-low {
    background: linear-gradient(135deg, #ef4444, #f43f5e);
  }

  /* table */
  .absensi-scope .table thead th {
    border-bottom: 1px solid var(--border);
    font-weight: 700;
  }

  [data-theme="light"] .absensi-scope .table thead th {
    color: #0f172a;
    background: rgba(255, 255, 255, .35);
  }

  [data-theme="dark"] .absensi-scope .table thead th {
    color: #e2e8f0;
    background: rgba(17, 21, 32, .55);
  }

  .absensi-scope .table> :not(caption)>*>* {
    background-color: transparent;
  }

  .absensi-scope .table-hover tbody tr:hover {
    background: rgba(127, 132, 156, .10);
  }

  .absensi-scope .table {
    --bs-table-color: #0f172a;
    --bs-table-striped-color: #0f172a;
    --bs-table-hover-color: #0f172a;
    --bs-table-bg: transparent;
    --bs-table-striped-bg: rgba(127, 132, 156, .06);
    --bs-table-hover-bg: rgba(127, 132, 156, .10);
    color: var(--bs-table-color);
  }

  [data-theme="dark"] .absensi-scope .table {
    --bs-table-color: #e5e7eb;
    --bs-table-striped-color: #e5e7eb;
    --bs-table-hover-color: #e5e7eb;
    --bs-table-bg: transparent;
    --bs-table-striped-bg: rgba(255, 255, 255, .06);
    --bs-table-hover-bg: rgba(255, 255, 255, .10);
    --bs-border-color: var(--border);
    color: var(--bs-table-color) !important;
  }

  [data-theme="dark"] .absensi-scope .table thead th,
  [data-theme="dark"] .absensi-scope .table tbody td,
  [data-theme="dark"] .absensi-scope .table tfoot td,
  [data-theme="dark"] .absensi-scope .table tfoot th {
    color: var(--bs-table-color) !important;
  }

  [data-theme="dark"] .absensi-scope .table .small,
  [data-theme="dark"] .absensi-scope .table i.bi {
    color: var(--bs-table-color) !important;
  }

  [data-theme="dark"] .absensi-scope .badge.text-bg-warning {
    color: #0b0e14 !important;
  }

  .shimmer {
    height: 12px;
    border-radius: 8px;
    background: linear-gradient(90deg,
        rgba(200, 200, 200, 0.12) 25%,
        rgba(200, 200, 200, 0.3) 37%,
        rgba(200, 200, 200, 0.12) 63%);
    background-size: 400% 100%;
    animation: shimmerMove 1.4s ease infinite;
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

  /* Centered numeric alignment for consistency */
  .absensi-scope td.text-center {
    vertical-align: middle;
    text-align: center;
  }


  /* captions */
  [data-theme="light"] .absensi-scope .caption-strong {
    color: #0f172a !important;
  }

  [data-theme="dark"] .absensi-scope .caption-strong {
    color: #e2e8f0 !important;
  }

  /* focus */
  .absensi-scope .btn:focus-visible,
  .absensi-scope .form-control:focus-visible,
  .absensi-scope .form-select:focus-visible {
    outline: 2px solid var(--ring);
    outline-offset: 2px;
    box-shadow: 0 0 0 4px rgba(92, 169, 255, .15);
  }

  /* grid */
  @media (max-width:768px) {
    .chips-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (min-width:769px) {
    .chips-grid {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  /* ===== POPUP MODAL (glassmorphism) ===== */
  .import-backdrop {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: none;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
    background: rgba(0, 0, 0, .15);
  }

  .import-backdrop.show {
    display: flex;
  }

  .import-modal {
    width: min(520px, 92vw);
    border-radius: 20px;
    background: var(--card);
    border: 1px solid var(--border);
    box-shadow: 0 20px 60px rgba(2, 6, 23, .18);
    overflow: hidden;
  }

  .import-header {
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--border);
  }

  .import-title {
    font-weight: 800;
  }

  .import-close {
    border: 1px solid var(--border);
    background: linear-gradient(135deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
    border-radius: 12px;
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    cursor: pointer;
  }

  .import-body {
    padding: 16px;
  }

  .dz-card {
    border: 2px dashed var(--border);
    border-radius: 16px;
    padding: 18px;
    text-align: center;
    background: rgba(127, 132, 156, .08);
    transition: all .25s cubic-bezier(.2, .9, .2, 1);
  }

  .dz-card.dragover {
    border-color: var(--grad1);
    background: rgba(92, 169, 255, .15);
    box-shadow: 0 12px 26px rgba(92, 169, 255, .18);
  }

  .dz-cta {
    margin-top: 8px;
  }

  .dz-cta .btn {
    margin: 2px;
  }

  .file-list {
    margin-top: 12px;
    text-align: left;
    max-height: 220px;
    overflow: auto;
  }

  .file-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 10px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: rgba(127, 132, 156, .06);
    margin-bottom: 8px;
  }

  .file-name {
    font-weight: 700;
  }

  .file-size {
    font-size: .9rem;
    opacity: .85;
  }

  .import-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 12px 16px;
    border-top: 1px solid var(--border);
  }

  /* toast mini */
  .toast-mini {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 1100;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(2, 6, 23, .18);
    padding: 10px 12px;
    display: none;
    gap: 8px;
    align-items: center;
  }

  .toast-mini.show {
    display: flex;
  }

  /* ===== LOADING BAR (import progress) ===== */
  .import-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 4px;
    width: 0%;
    border-radius: 0 0 12px 12px;
    background: linear-gradient(90deg, var(--grad1), var(--grad2));
    transition: width 0.3s ease;
  }

  [data-theme="light"] .import-progress {
    background: linear-gradient(90deg, #3b82f6, #22c55e);
  }

  [data-theme="dark"] .import-progress {
    background: linear-gradient(90deg, #38bdf8, #4ade80);
  }

  .import-status {
    text-align: center;
    font-size: .9rem;
    font-weight: 600;
    margin-top: 6px;
  }

  [data-theme="light"] .import-status {
    color: #334155;
  }

  [data-theme="dark"] .import-status {
    color: #e2e8f0;
  }






  /* === Centering numeric cells for better balance === */
  .absensi-scope td.text-center {
    vertical-align: middle;
  }

  /* === Warna Telat dan Cepat Pulang (Light / Dark Mode) === */
  /* === Perbaikan kontras warna Telat & Cepat Pulang === */
  /* === Perbaikan kontras warna Telat & Pulang Cepat === */
  /* === FIX: Warna Telat & Cepat Pulang di Darkmode Override Bootstrap === */
  [data-theme="dark"] .absensi-scope table td.text-warning {
    color: #f87171 !important;
    /* red */
    --bs-table-color: #facc15 !important;
  }

  [data-theme="dark"] .absensi-scope table td.text-danger {

    color: #facc15 !important;
    /* amber */
    --bs-table-color: #f87171 !important;
  }

  [data-theme="light"] .absensi-scope table td.text-warning {
    color: #b45309 !important;
  }

  [data-theme="light"] .absensi-scope table td.text-danger {
    color: #b91c1c !important;
  }

  /* ✨ Efek soft glow di dark mode */
  [data-theme="dark"] .absensi-scope td.text-warning,
  [data-theme="dark"] .absensi-scope td.text-danger {
    text-shadow: 0 0 4px rgba(250, 250, 250, 0.08);
  }
</style>
<div class="absensi-scope">
  <div id="absenRoot"
    data-def-year="{{ (int)($defYear ?? date('Y')) }}"
    data-def-month="{{ (int)($defMonth ?? date('n')) }}"></div>

  <!-- ===== Header ===== -->
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-0 fw-bold">📊 Panel Absensi</h4>
      <small id="captionRange" class="caption-strong"></small>
    </div>
    <form id="importForm" action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" class="m-0 p-0">
      @csrf
      <button type="button" class="btn btn-grad with-transition" id="btnImport" title="Import data">
        <i class="bi bi-file-earmark-arrow-up"></i> <span class="d-none d-md-inline">Import</span>
      </button>
    </form>
  </div>

  <!-- ===== MODAL TEMPLATE (hidden, for portal mount) ===== -->
  <div id="importPortal" style="display:none;">
    <div class="import-backdrop" aria-hidden="false">
      <div class="import-modal" role="dialog" aria-modal="true" aria-labelledby="importTitle">
        <div class="import-header">
          <div class="import-title" id="importTitle">Import Data</div>
          <button class="import-close" id="btnCloseImport" type="button" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>

        <div class="import-body">
          <div id="dzCard" class="dz-card">
            <i class="bi bi-cloud-arrow-up display-6"
              style="background:linear-gradient(135deg,var(--grad1),var(--grad2));-webkit-background-clip:text;background-clip:text;color:transparent;"></i>
            <div class="fw-semibold mt-2">Tarik & lepas file .xlsx / .xls di sini</div>
            <div class="hc-muted small">atau</div>
            <button class="btn btn-sm btn-outline-secondary mt-1" type="button" id="btnPickFiles">
              <i class="bi bi-folder2-open"></i> Pilih File
            </button>
            <input type="file" id="filePicker" name="files[]" class="d-none" accept=".xlsx,.xls" multiple>

          </div>

          <div class="file-list" id="fileList" aria-live="polite"></div>
        </div>

        <div class="import-footer">

          <!-- 🔥 Tambahan baru untuk feedback progress -->
          <div class="import-status" id="importStatus"></div>
          <div class="import-progress" id="importProgress"></div>
          <!-- 🔥 Akhir tambahan -->

          <button class="btn btn-outline-secondary" type="button" id="btnCancelImport">Batal</button>
          <button class="btn btn-grad" type="button" id="btnConfirmImport" disabled>
            <i class="bi bi-upload"></i> Import Sekarang
          </button>
        </div>
      </div>
    </div>
  </div>


  <!-- ===== Toolbar ===== -->
  <div class="toolbar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-5">
        <label class="form-label small mb-1 hc-muted">Rentang Tanggal</label>
        <div class="d-flex gap-2">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar-date"></i></span>
            <input id="dateFrom" type="date" class="form-control" placeholder="Dari">
          </div>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-calendar-date"></i></span>
            <input id="dateTo" type="date" class="form-control" placeholder="Sampai">
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label small mb-1 hc-muted">Divisi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-buildings"></i></span>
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
        <label class="form-label small mb-1 hc-muted">Cari Pegawai</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input id="q" type="text" class="form-control" placeholder="Nama / user_id… (Enter untuk cari)">
        </div>
      </div>
      <div class="col-12 col-md-1">
        <button id="btnReset" class="btn btn-outline-secondary w-100" type="button" title="Reset">
          <i class="bi bi-arrow-counterclockwise"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- ===== Summary Chips ===== -->
  <div class="glass-card p-3 mb-3">
    <div class="chips-grid d-grid gap-2">
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-person-check"></i><span class="chip-title">Hadir</span></div>
        <div class="chip-value" id="vHadir">0</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-person-x"></i><span class="chip-title">Tidak Hadir</span></div>
        <div class="chip-value" id="vTidak">0</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-activity"></i><span class="chip-title">% Kehadiran</span></div>
        <div class="chip-value" id="vPersen">0%</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-people"></i><span class="chip-title">Pegawai</span></div>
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
            <th class="text-center">Hari Kerja</th>
            <th class="text-center">Tidak Hadir</th>

            <th class="text-center">Absen 1x</th>
            <th class="text-center">Telat</th>
            <th class="text-center">Pulang Cepat</th>

            <th class="text-center">% Kehadiran</th>
          </tr>
        </thead>

        <tbody id="gridBody">
          @for($i = 0; $i < 6; $i++)
            <tr>
            <td>
              <div class="shimmer" style="width:160px;"></div>
            </td>
            <td>
              <div class="shimmer" style="width:120px;"></div>
            </td>
            <td class="text-center">
              <div class="shimmer" style="width:64px;"></div>
            </td>
            <td class="text-center">
              <div class="shimmer" style="width:64px;"></div>
            </td>
            <td>
              <div class="shimmer" style="width:180px;height:10px;margin:0 auto;"></div>
            </td>
            <td class="text-center">
              <div class="shimmer" style="width:64px;"></div>
            </td>
            <td class="text-center">
              <div class="shimmer" style="width:64px;"></div>
            </td>
            <td class="text-center">
              <div class="shimmer" style="width:50px;"></div>
            </td>
            </tr>
            @endfor
        </tbody>

      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script data-page-script="absensi">
  (function() {
    "use strict";
    const $ = (s, r = document) => r.querySelector(s);
    const pad2 = n => String(n).padStart(2, "0");
    const fmtLong = d => d ? new Date(d + "T00:00:00").toLocaleDateString("id-ID", {
      weekday: "long",
      day: "2-digit",
      month: "long",
      year: "numeric"
    }) : "";
    const safeNum = n => Number.isFinite(+n) ? +n : 0;

    function initAbsensiPage() {
      const root = $("#absenRoot");
      if (!root || root.dataset.inited === "1") return;
      root.dataset.inited = "1";

      const dateFrom = $("#dateFrom"),
        dateTo = $("#dateTo"),
        selDiv = $("#selDivisi"),
        q = $("#q"),
        btnReset = $("#btnReset"),
        gridBody = $("#gridBody"),
        caption = $("#captionRange");

      const chips = {
        hadir: $("#vHadir"),
        tidak: $("#vTidak"),
        persen: $("#vPersen"),
        pegawai: $("#vPegawai")
      };

      const DEF_Y = parseInt(root.dataset.defYear || new Date().getFullYear());
      const DEF_M = parseInt(root.dataset.defMonth || (new Date().getMonth() + 1));
      const lastDay = new Date(DEF_Y, DEF_M, 0).getDate();
      dateFrom.value = `${DEF_Y}-${pad2(DEF_M)}-01`;
      dateTo.value = `${DEF_Y}-${pad2(DEF_M)}-${pad2(lastDay)}`;
      caption.textContent = `${fmtLong(dateFrom.value)} — ${fmtLong(dateTo.value)}`;

      const validRange = () => !!(dateFrom.value && dateTo.value && new Date(dateFrom.value) <= new Date(dateTo.value));

      const setShimmer = () => {
        gridBody.innerHTML = Array.from({
            length: 6
          })
          .map(
            () => `
      <tr>
        <td><div class="shimmer" style="width:160px;"></div></td>
        <td><div class="shimmer" style="width:120px;"></div></td>
        <td class="text-center"><div class="shimmer" style="width:64px;margin:0 auto;"></div></td>
        <td class="text-center"><div class="shimmer" style="width:64px;margin:0 auto;"></div></td>
        <td class="text-center"><div class="shimmer" style="width:50px;margin:0 auto;"></div></td>
        <td class="text-center"><div class="shimmer" style="width:64px;margin:0 auto;"></div></td>
        <td class="text-center"><div class="shimmer" style="width:64px;margin:0 auto;"></div></td>
        
        <td><div class="shimmer" style="width:180px;height:10px;margin:0 auto;"></div></td>
      </tr>`
          )
          .join("");
      };


      const progressClass = p => p >= 85 ? "pr-ok" : p >= 60 ? "pr-mid" : "pr-low";
      const renderRow = r => {
        const nama = (r.nama ?? r.user_id ?? "-"),
          dept = (r.departemen ?? "-"),
          kerja = safeNum(r.hari_kerja),
          absen = safeNum(r.tidak_hadir),
          telat = safeNum(r.total_telat),
          cepat = safeNum(r.total_cepatpulang);

        let persen = safeNum(r.persen_kehadiran);
        persen = Math.min(100, Math.max(0, persen));
        const pc = progressClass(persen),
          warn = (+r.total_anomali > 0 || +r.anomali_satu_absen === 1) ?
          `<span class="badge rounded-pill text-bg-warning">${safeNum(r.total_anomali||1)}×</span>` : `<span class="hc-muted">-</span>`;
        return `<tr>
  <td class="fw-semibold">${nama}</td>
  <td>${dept}</td>
  <td class="text-center">${kerja}</td>
  <td class="text-center">${absen}</td>
<td class="text-center">${warn}</td>
  
  <td class="text-center fw-semibold ${telat > 0 ? 'text-warning' : 'hc-muted'}">${telat || '-'}</td>
  <td class="text-center fw-semibold ${cepat > 0 ? 'text-danger' : 'hc-muted'}">${cepat || '-'}</td>
  <td>
    <div class="d-flex align-items-center gap-2">
      <div class="pr-wrap flex-grow-1"><div class="pr-bar ${pc}" style="width:${persen}%"></div></div>
      <span class="small fw-semibold">${persen}%</span>
    </div>
  </td>
</tr>`;


      };

      async function getJSON(url, {
        signal,
        timeoutMs = 12000
      } = {}) {
        const ctrl = new AbortController();
        const to = setTimeout(() => ctrl.abort("timeout"), timeoutMs);
        if (signal) signal.addEventListener("abort", () => ctrl.abort(signal.reason), {
          once: true
        });
        const r = await fetch(url, {
          headers: {
            'X-Requested-With': 'fetch',
            'Accept': 'application/json'
          },
          signal: ctrl.signal
        });
        clearTimeout(to);
        if (!r.ok) throw new Error("HTTP " + r.status);
        const ct = (r.headers.get("content-type") || "").toLowerCase();
        if (!ct.includes("application/json")) throw new Error("Non-JSON");
        return r.json();
      }

      let inFlight = null,
        runId = 0;
      async function loadAll() {
        if (!validRange()) {
          gridBody.innerHTML = `<tr><td colspan="6" class="text-center text-warning py-4">Rentang tanggal tidak valid.</td></tr>`;
          return;
        }
        if (inFlight) inFlight.abort("superseded");
        inFlight = new AbortController();
        const my = ++runId;
        caption.textContent = `${fmtLong(dateFrom.value)} — ${fmtLong(dateTo.value)}`;
        setShimmer();
        const qs = new URLSearchParams({
          from: dateFrom.value,
          to: dateTo.value,
          divisi: selDiv.value,
          q: q.value,
          _t: Date.now()
        });
        try {
          const [sum, rows] = await Promise.all([
            getJSON(`{{ url('/absensi/summary') }}?${qs}`, {
              signal: inFlight.signal
            }),
            getJSON(`{{ url('/absensi/grid') }}?${qs}`, {
              signal: inFlight.signal
            })
          ]);
          if (my !== runId) return;
          chips.hadir.textContent = safeNum(sum?.total_hadir);
          chips.tidak.textContent = safeNum(sum?.total_tidak_hadir);
          chips.persen.textContent = safeNum(sum?.persen_kehadiran) + "%";
          chips.pegawai.textContent = safeNum(sum?.total_pegawai);
          gridBody.innerHTML = (!rows?.length) ? `<tr><td colspan="6" class="text-center py-4">Tidak ada data pada periode ini.</td></tr>` :
            rows.map(renderRow).join("");
        } catch (e) {
          if (e?.name === "AbortError") return;
          console.error(e);
          gridBody.innerHTML = `<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat data (${e.message})</td></tr>`;
        }
      }

      const debounce = (fn, wait = 600) => {
        let t;
        return (...a) => {
          clearTimeout(t);
          t = setTimeout(() => fn(...a), wait);
        };
      };
      const deb = debounce(loadAll, 600);
      [dateFrom, dateTo, selDiv].forEach(el => {
        el.addEventListener("input", deb);
        el.addEventListener("change", deb);
        el.addEventListener("blur", deb);
      });
      q.addEventListener("keyup", e => {
        if (e.key === "Enter") loadAll();
      });
      q.addEventListener("input", deb);
      btnReset.addEventListener("click", () => {
        selDiv.value = "";
        q.value = "";
        const ld = new Date(DEF_Y, DEF_M, 0).getDate();
        dateFrom.value = `${DEF_Y}-${pad2(DEF_M)}-01`;
        dateTo.value = `${DEF_Y}-${pad2(DEF_M)}-${pad2(ld)}`;
        loadAll();
      });

      /* ===== IMPORT via PORTAL ===== */
      const btnImport = $("#btnImport");
      const portalTpl = $("#importPortal");

      const csrfToken = document.querySelector('input[name=_token]')?.value;
      btnImport?.addEventListener("click", () => {
        if (!window.__ModalPortal) {
          console.warn("ModalPortal belum siap");
          return;
        }
        window.__ModalPortal.mount(portalTpl.innerHTML);
        // aktifkan konten modal di dalam portal
        const modalRoot = document.getElementById('modalRoot');
        modalRoot?.querySelector('.import-backdrop')?.classList.add('show');

        setTimeout(() => {
          const rootReady = document.getElementById("modalRoot");
          if (rootReady) window.__ModalPortal.show();
        }, 80);


        const root = document.querySelector("#modalRoot");
        const picker = root.querySelector("#filePicker");
        const fileList = root.querySelector("#fileList");
        const btnPick = root.querySelector("#btnPickFiles");
        const btnClose = root.querySelector("#btnCloseImport");
        const btnCancel = root.querySelector("#btnCancelImport");
        const btnConfirm = root.querySelector("#btnConfirmImport");
        const dz = root.querySelector("#dzCard");

        let filesQueue = [];
        const esc = x => (x ?? "").replace(/[&<>"']/g, m => ({
          '&': '&amp;',
          '<': '&lt;',
          '>': '&gt;',
          '"': '&quot;',
          "'": '&#39;'
        } [m]));
        const humanSize = n => n < 1024 ? n + ' B' : n < 1048576 ? (n / 1024).toFixed(1) + ' KB' : (n / 1048576).toFixed(2) + ' MB';
        const showToast = m => {
          let el = $('.toast-mini');
          if (!el) {
            el = document.createElement('div');
            el.className = 'toast-mini';
            el.innerHTML = '<i class="bi bi-info-circle"></i><span id="toastMsg"></span>';
            document.body.appendChild(el);
          }
          el.querySelector('#toastMsg').textContent = m;
          el.classList.add('show');
          setTimeout(() => el.classList.remove('show'), 2200);
        };

        const renderList = () => {
          fileList.innerHTML = filesQueue.map((f, i) => `
        <div class="file-item">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-spreadsheet"></i>
            <div><div class="file-name">${esc(f.name)}</div><div class="file-size hc-muted">${humanSize(f.size)}</div></div>
          </div>
          <button class="btn btn-sm btn-outline-danger" data-remove="${i}"><i class="bi bi-x-lg"></i></button>
        </div>`).join('');
          btnConfirm.disabled = !filesQueue.length;
        };

        const addFiles = fl => {
          const arr = [...fl].filter(f => /\.(xlsx|xls)$/i.test(f.name));
          if (!arr.length) return showToast("Hanya file .xlsx/.xls yang diizinkan");
          const set = new Set(filesQueue.map(f => f.name + ':' + f.size));
          arr.forEach(f => {
            const k = f.name + ':' + f.size;
            if (!set.has(k)) {
              filesQueue.push(f);
              set.add(k);
            }
          });
          renderList();
        };

        dz.addEventListener('dragover', e => {
          e.preventDefault();
          dz.classList.add('dragover');
        });
        dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
        dz.addEventListener('drop', e => {
          e.preventDefault();
          dz.classList.remove('dragover');
          addFiles(e.dataTransfer.files);
        });
        btnPick.addEventListener('click', () => picker.click());
        picker.addEventListener('change', () => addFiles(picker.files));
        fileList.addEventListener('click', e => {
          const b = e.target.closest('[data-remove]');
          if (b) {
            filesQueue.splice(+b.dataset.remove, 1);
            renderList();
          }
        });
        btnClose.addEventListener('click', () => {
          const root = document.getElementById('modalRoot');
          root?.querySelector('.import-backdrop')?.classList.remove('show');
          window.__ModalPortal.unmount();
        });

        btnCancel.addEventListener('click', () => {
          const root = document.getElementById('modalRoot');
          root?.querySelector('.import-backdrop')?.classList.remove('show');
          window.__ModalPortal.unmount();
        });

        btnConfirm.addEventListener('click', async () => {
          if (!filesQueue.length || !csrfToken) return showToast("Tidak ada file dipilih");
          btnConfirm.disabled = true;
          const progressBar = root.querySelector("#importProgress");
          const statusText = root.querySelector("#importStatus");

          statusText.textContent = "Mengunggah file...";
          progressBar.style.width = "0%";
          progressBar.style.opacity = "1";

          try {
            let completed = 0;
            for (const f of filesQueue) {
              const fd = new FormData();
              fd.append('_token', csrfToken);
              fd.append('files[]', f, f.name);

              statusText.textContent = `Mengunggah ${f.name}...`;
              const res = await fetch(`{{ route('import.store') }}`, {
                method: 'POST',
                body: fd,
                headers: {
                  'X-Requested-With': 'fetch'
                }
              });

              if (!res.ok) throw new Error(`Gagal import ${f.name}`);

              completed++;
              const percent = Math.round((completed / filesQueue.length) * 100);
              progressBar.style.width = percent + "%";
            }

            progressBar.style.width = "100%";
            statusText.textContent = "Import berhasil ✅";
            showToast("Import berhasil!");
            setTimeout(() => {
              window.__ModalPortal.unmount();
              progressBar.style.width = "0%";
              statusText.textContent = "";
            }, 1300);

          } catch (err) {
            console.error(err);
            statusText.textContent = "Terjadi kesalahan ❌";
            showToast(err.message || "Import gagal");
            progressBar.style.width = "0%";
          } finally {
            btnConfirm.disabled = false;
          }

        });
      });
      document.addEventListener('spa:page-loaded', function(e) {
        if (!e.detail?.url?.includes('/absensi')) {
          window.__ModalPortal?.unmount?.();
        }
      });
      // Pastikan modalRoot aktif setiap kali halaman absensi diload ulang oleh SPA
      document.addEventListener('spa:page-loaded', (e) => {
        if (e.detail?.url?.includes('/absensi')) {
          const modalRoot = document.getElementById('modalRoot');
          root?.querySelector('.import-backdrop')?.classList.remove('show');
          if (!modalRoot) {
            const div = document.createElement('div');
            div.id = 'modalRoot';
            div.className = 'modal-root';
            document.body.appendChild(div);
          }
        }
      });



      loadAll();
    }

    // Jalankan saat pertama kali page di-load penuh
    document.addEventListener('DOMContentLoaded', () => {
      if (location.pathname.includes('/absensi')) {
        initAbsensiPage();
      }
    });

    // Jalankan ulang setiap kali navigasi SPA ke /absensi
    document.addEventListener('spa:page-loaded', (e) => {
      if (e.detail?.url?.includes('/absensi')) {
        // Pastikan portal root sudah ada
        if (!document.getElementById('modalRoot')) {
          const div = document.createElement('div');
          div.id = 'modalRoot';
          div.className = 'modal-root';
          document.body.appendChild(div);
        }
        setTimeout(initAbsensiPage, 120);
      }
    });

    // Tambahkan fallback untuk jaga-jaga load event
    window.addEventListener('load', () => {
      if (location.pathname.includes('/absensi')) initAbsensiPage();
    });
  })();
</script>
@endpush