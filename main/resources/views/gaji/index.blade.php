@extends('layouts.app')

@section('title', 'Gaji')

@section('content')

<style>

  .glass-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.25rem;
    box-shadow: 0 10px 30px rgba(2,6,23,.06);
    margin-bottom: 1rem;
  }

  .toolbar {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
  }

  .table-gaji {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 6px;
  }

  .table-gaji th {
    font-weight: 700;
    padding: 0.75rem;
    color: var(--muted);
    text-transform: uppercase;
    font-size: .75rem;
  }

  .table-gaji td {
    background: var(--card);
    border: 1px solid var(--border);
    padding: 0.85rem 1rem;
    border-radius: 10px;
    color: var(--text);
  }

  .row-hover:hover td {
    background: rgba(92,169,255,0.08);
  }

  /* Row status colors */
  .row-paid td {
    background: rgba(16, 185, 129, 0.12); /* emerald-500 tint */
    border-color: rgba(16, 185, 129, 0.35);
  }
  [data-theme='dark'] .row-paid td {
    background: rgba(16, 185, 129, 0.18);
    border-color: rgba(16, 185, 129, 0.45);
  }
  .row-draft td {
    background: rgba(245, 158, 11, 0.12); /* amber-500 tint */
    border-color: rgba(245, 158, 11, 0.35);
  }
  [data-theme='dark'] .row-draft td {
    background: rgba(245, 158, 11, 0.18);
    border-color: rgba(245, 158, 11, 0.45);
  }

  .btn-arrow {
    width: 36px;
    height: 36px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    border: 1px solid var(--border);
    background: var(--chip-bg);
    cursor: pointer;
  }

  .btn-arrow:hover {
    background: linear-gradient(135deg, var(--grad1), var(--grad2));
    color: #fff;
  }

  .shimmer {
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    height: 16px;
  }

  .shimmer::after {
    content: "";
    position: absolute;
    inset: 0;
    animation: shimmer 1.2s infinite;
    background: linear-gradient(
      90deg,
      transparent,
      rgba(255,255,255,0.6),
      transparent
    );
  }

  @keyframes shimmer {
    0% {transform: translateX(-100%)}
    100% {transform: translateX(100%)}
  }


  /* ===== MODAL ===== */

  #payrollModal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 5000;
    background: rgba(0,0,0,.25);
    backdrop-filter: blur(8px);
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  #payrollModal.show {
    display: flex;
  }

  .modal-box {
    width: 100%;
    max-width: 1200px;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.5rem 2rem;
    box-shadow: 0 15px 40px rgba(0,0,0,.18);
    animation: fadeScale .35s var(--ease);
    transition: opacity .18s ease, transform .18s ease;
    position: relative;
    max-height: 90vh;
    overflow-y: auto;
  }

  /* loader overlay inside modal */
  .modal-loader{
    position:absolute;inset:0;display:grid;place-items:center;background:rgba(255,255,255,0.65);backdrop-filter:blur(4px);border-radius:inherit;z-index:20;transition:opacity .18s ease,visibility .18s ease;}
  .modal-loader.hidden{opacity:0;visibility:hidden;pointer-events:none}
  .modal-loader.show{opacity:1;visibility:visible}
  .spinner{width:36px;height:36px;border:4px solid rgba(0,0,0,0.08);border-top-color:var(--grad1);border-radius:50%;animation:spin .9s linear infinite}
  @keyframes spin{to{transform:rotate(360deg)}}

  @keyframes fadeScale {
    0% {opacity:0; transform:scale(.96)}
    100% {opacity:1; transform:scale(1)}
  }

  .modal-title {
    font-size: 1.2rem;
    font-weight: 800;
    margin-bottom: .5rem;
  }

  .field {
    margin-bottom: 1rem;
  }

  .field label {
    font-size: .85rem;
    color: var(--muted);
    margin-bottom: .35rem;
    display: block;
  }

  .field input {
    width: 100%;
    padding: .6rem .8rem;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text);
  }

  .btn-primary {
    width: 100%;
    padding: .8rem;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, var(--grad1), var(--grad2));
    font-weight: 700;
    color: #fff;
    cursor: pointer;
  }

  .btn-muted {
    width: 100%;
    padding: .7rem;
    border-radius: 12px;
    border: 1px solid var(--border);
    background: var(--chip-bg);
    color: var(--text);
    font-weight: 700;
    cursor: pointer;
    margin-top: .5rem;
  }

  .date-range-field {
    position: relative;
    display: inline-block;
  }
  .range-display {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    border-radius: 14px;
    cursor: pointer;
    font-size: .9rem;
    transition: all .3s var(--ease);
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.15);
    backdrop-filter: blur(10px);
  }
  [data-theme='light'] .range-display {
    background: rgba(250,250,255,.65);
    border: 1px solid rgba(0,0,0,.05);
  }
  .range-display:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
  }
  .calendar-modal {
    display: none;
    position: absolute;
    top: 110%;
    left: 0;
    z-index: 7001; /* above page content and other overlays */
    width: 300px;
    padding: 16px;
    border-radius: 20px;
    background: rgba(255,255,255,.2);
    backdrop-filter: blur(20px);
    box-shadow: 0 20px 40px rgba(0,0,0,.15);
    transition: opacity .3s ease, transform .3s ease;
  }
  [data-theme='dark'] .calendar-modal {
    background: rgba(25,25,35,.7);
    box-shadow: 0 20px 40px rgba(0,0,0,.4);
  }
  .calendar-modal.show {
    display: block;
    opacity: 1;
    transform: translateY(0);
  }
  .calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    gap: 2px;
  }
  .calendar-grid div {
    padding: 8px 0;
    border-radius: 10px;
    cursor: pointer;
    transition: all .25s;
    font-size: .85rem;
  }
  .calendar-grid div:hover {
    background: rgba(127,127,255,.1);
  }
  .calendar-grid .in-range {
    background: rgba(150,150,255,.15);
  }
  .calendar-grid .selected {
    background: linear-gradient(135deg,var(--grad1),var(--grad2));
    color: #fff;
  }
  .calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: .5rem;
    font-weight: 500;
  }
  .calendar-header button {
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: var(--hc);
  }

  /* ===== Dark/Light Contrast Tweaks ===== */
  /* Overlays and loaders */
  [data-theme='dark'] #payrollModal { background: rgba(0,0,0,.5); }
  [data-theme='dark'] #overlapModal { background: rgba(0,0,0,.5) !important; }
  [data-theme='dark'] .modal-loader { background: rgba(0,0,0,.45); }
  [data-theme='dark'] .spinner { border: 4px solid rgba(255,255,255,0.12); border-top-color: var(--grad1); }

  /* Shimmer visibility in dark */
  [data-theme='dark'] .shimmer { background: rgba(255,255,255,0.08); }
  [data-theme='dark'] .shimmer::after { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.16), transparent); }

  /* Muted button contrast */
  .btn-muted:hover { filter: brightness(1.03); }
  [data-theme='dark'] .btn-muted { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.14); color: var(--text); }
  [data-theme='dark'] .btn-muted:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.22); }

  /* Date range chip */
  [data-theme='dark'] .range-display { background: rgba(36,44,66,.55); border-color: rgba(255,255,255,.12); color: var(--text); }
  [data-theme='dark'] .range-display:hover { box-shadow: 0 6px 16px rgba(0,0,0,.5); }

  /* Focus visibility */
  .btn-arrow:focus-visible,
  button:focus-visible,
  .form-select:focus,
  input[type="text"]:focus,
  input[type="number"]:focus,
  input[type="date"]:focus {
    outline: 2px solid var(--grad1);
    outline-offset: 2px;
  }

  /* ===== PAYROLL PORTAL (full-screen like Absensi) ===== */
  .payroll-backdrop {
    position: fixed;
    inset: 0;
    z-index: 6000;
    display: none;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(8px);
    background: rgba(0,0,0,.25);
    animation: fadeIn .25s var(--ease);
    padding: 20px;
  }
  .payroll-backdrop.show { display: flex; }
  .payroll-backdrop.hide { animation: fadeOut .25s var(--ease) forwards; }
  @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
  @keyframes fadeOut { from{opacity:1;} to{opacity:0;} }
  [data-theme='dark'] .payroll-backdrop { background: rgba(0,0,0,.5); }

  /* Confirm modal helpers */
  .modal-actions { display:flex; gap:.5rem; margin-top:.75rem; }
  .confirm-highlights { display:grid; grid-template-columns: 1fr; gap:.4rem; margin:.6rem 0; }
  .confirm-row { display:flex; justify-content:space-between; font-size:.9rem; }
  .confirm-row b { font-weight:700; }

  /* Toolbar inputs (Divisi dropdown + Search) */
  .toolbar .form-control,
  .toolbar .form-select {
    background: rgba(255,255,255,.85);
    color: var(--text);
    border-color: var(--border);
    border-radius: 12px;
  }
  [data-theme='dark'] .toolbar .form-control,
  [data-theme='dark'] .toolbar .form-select {
    background: rgba(17,21,32,.9);
    color: #e5e7eb;
    border-color: rgba(255,255,255,.14);
  }
  .toolbar .form-control::placeholder { color: #64748b; opacity: .9; }
  [data-theme='dark'] .toolbar .form-control::placeholder { color: #94a3b8; opacity: .9; }
  .toolbar .input-group-text {
    background: transparent;
    color: var(--text);
    border-color: var(--border);
  }
  [data-theme='dark'] .toolbar .input-group-text {
    background: rgba(17,21,32,.9);
    color: #cbd5e1;
    border-color: rgba(255,255,255,.14);
  }
</style>

<div class="content">

  <!-- ===== PAGE TITLE ===== -->
  <h3 class="fw-bold mb-3">Gaji Pegawai</h3>
  <input type="hidden" id="csrfToken" value="{{ csrf_token() }}">


  <!-- ===== TOOLBAR ===== -->
  <div class="toolbar mb-3">
    <div class="row g-2 align-items-end" style="width:100%;">
      <div class="col-12 col-md-3 date-range-field">
        <label class="form-label small mb-1 hc-muted">Rentang Tanggal</label>
        <div class="range-display" id="dateRangeDisplay">
          <i class="bi bi-calendar3-range"></i>
          <span>Pilih rentang tanggal...</span>
        </div>
        <div class="calendar-modal" id="calendarModal"></div>

        <input type="hidden" id="dateFrom">
        <input type="hidden" id="dateTo">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label small mb-1 hc-muted">Divisi</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-buildings"></i></span>
          <select id="selDivisi" class="form-select" style="min-width:160px;">
            <option value="">Semua Departemen</option>
            @foreach($divisiList ?? [] as $div)
              <option value="{{ $div }}">{{ $div }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label small mb-1 hc-muted">Cari Pegawai</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input id="q" type="text" class="form-control" placeholder="Nama" style="min-width:200px;">
        </div>
      </div>

      <div class="col-6 col-md-1">
        <button id="btnReset" class="btn btn-outline-secondary w-100" type="button" title="Reset">
          <i class="bi bi-arrow-counterclockwise"></i>
        </button>
      </div>

      <div class="col-6 col-md-2 ms-auto">
        <button id="btnExport" class="btn btn-primary w-100" type="button" title="Export Excel">
          <i class="bi bi-download"></i> Export Excel
        </button>
      </div>
      
    </div>
  </div>


  <!-- ===== TABEL GAJI ===== -->
  <div class="glass-card">
    <table class="table-gaji">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Dept</th>
          <th>Hari</th>
          <th>Gaji Pokok</th>
          <th>U.Makan</th>
          <th>U.Aktif</th>
          <th>U.Lembur</th>
          <th>U.Minggu</th>
          <th>Total Kotor</th>
          <th>Bayar Pinj</th>
          <th>Bersih</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="payrollBody">
        <tr>
          <td><div class="shimmer" style="width:140px;"></div></td>
          <td><div class="shimmer" style="width:90px;"></div></td>
          <td><div class="shimmer" style="width:40px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td></td>
        </tr>
        <tr>
          <td><div class="shimmer" style="width:140px;"></div></td>
          <td><div class="shimmer" style="width:90px;"></div></td>
          <td><div class="shimmer" style="width:40px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td></td>
        </tr>
        <tr>
          <td><div class="shimmer" style="width:140px;"></div></td>
          <td><div class="shimmer" style="width:90px;"></div></td>
          <td><div class="shimmer" style="width:40px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td></td>
        </tr>
        <tr>
          <td><div class="shimmer" style="width:140px;"></div></td>
          <td><div class="shimmer" style="width:90px;"></div></td>
          <td><div class="shimmer" style="width:40px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:70px;margin:0 auto;"></div></td>
          <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
          <td></td>
        </tr>

      </tbody>
    </table>
  </div>

</div>


<!-- ===== MODAL OVERLAP WARNING ===== -->
<div id="overlapModal" style="display:none;position:fixed;inset:0;z-index:6000;background:rgba(0,0,0,.3);backdrop-filter:blur(8px);align-items:center;justify-content:center;padding:20px;">
  <div style="width:480px;background:var(--card);border:2px solid #f59e0b;border-radius:var(--radius);padding:1.5rem;box-shadow:0 20px 50px rgba(0,0,0,.25);">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:1rem;">
      <i class="bi bi-exclamation-triangle-fill" style="font-size:2rem;color:#f59e0b;"></i>
      <div style="font-size:1.15rem;font-weight:800;">Periode Overlap Terdeteksi</div>
    </div>
    
    <div id="overlapMessage" style="padding:1rem;background:rgba(245,158,11,0.1);border-radius:10px;margin-bottom:1rem;line-height:1.6;">
      <!-- Overlap message will be inserted here -->
    </div>

    <div style="padding:1rem;background:var(--bg);border-radius:10px;border:1px solid var(--border);margin-bottom:1rem;">
      <div style="font-weight:700;margin-bottom:.5rem;color:var(--grad1);">Saran Periode Valid:</div>
      <div style="display:flex;gap:.5rem;align-items:center;">
        <div>
          <label class="small hc-muted">Tanggal Mulai</label>
          <input type="date" id="suggestStart" class="form-control" readonly style="background:var(--chip-bg);">
        </div>
        <div>
          <label class="small hc-muted">Tanggal Selesai</label>
          <input type="date" id="suggestEnd" class="form-control" readonly style="background:var(--chip-bg);">
        </div>
      </div>
    </div>

    <div style="display:flex;gap:.5rem;">
      <button class="btn-primary" id="btnUseSuggestion" style="flex:1;">Gunakan Saran Ini</button>
      <button class="btn-muted" id="btnCancelOverlap" style="flex:1;">Batal</button>
    </div>
  </div>
</div>

<!-- ===== MODAL PAYROLL (via portal) ===== -->
<div id="payrollPortal" style="display:none;">
  <div class="payroll-backdrop" id="payrollBackdrop">
    <div class="modal-box">
      <div class="modal-loader hidden" id="payrollLoader"><div class="spinner"></div></div>

    <div class="modal-title">Detail Gaji</div>

    <div id="payrollInfo" class="mb-2">
      <div><strong id="modalNama">-</strong> <span id="modalDept" class="hc-muted small"></span></div>
      <div class="hc-muted small" id="modalRange">-</div>
      <div class="hc-muted small">Hari kerja: <span id="modalHari">0</span></div>
    </div>

    <div style="display:flex;gap:2rem;align-items:flex-start;">
      <div style="flex:1 1 50%;">
        <!-- Left column: info + rate + komponen gaji + hutang -->
        <div class="field">
          <label>Rate Harian (Gaji per Hari)</label>
          <input type="number" id="rateInput" value="0" min="0" step="1">
          <div class="small hc-muted">Tampilan: Rp <span id="rateInputFmt">0</span></div>
        </div>

        <div class="field">
          <label>Uang Makan (per periode)</label>
          <input type="number" id="uangMakanInput" value="0" min="0" step="1">
          <div class="small hc-muted">Tampilan: Rp <span id="uangMakanInputFmt">0</span></div>
        </div>

        <div class="field">
          <label>Rate Uang Aktif (otomatis dihitung di preview)</label>
          <input type="number" id="uangAktifInput" value="0" min="0" step="1">
          <div class="small hc-muted">Tampilan: Rp <span id="uangAktifInputFmt">0</span> | Per minggu: 6-7 hari = 100%, 5 hari = 50%, <5 = 0%</div>
          <div class="small" style="color:var(--grad2);margin-top:0.3rem;">💡 Nilai aktual dihitung otomatis berdasarkan hari kerja dan periode</div>
        </div>

        <div class="field">
          <label>Rate Uang Minggu (per hari Minggu kerja)</label>
          <input type="number" id="uangMingguInput" value="0" min="0" step="1">
          <div class="small hc-muted">Tampilan: Rp <span id="uangMingguInputFmt">0</span></div>
          <div class="small hc-muted">Info: Pegawai kerja <span id="jumlahMingguKerjaDisplay">0</span> hari Minggu pada periode ini</div>
          <div class="small" style="color:var(--grad2);margin-top:0.3rem;">💡 Uang Minggu = <span id="jumlahMingguKerjaDisplay2">0</span> Minggu × rate ini</div>
        </div>

        <div class="field">
          <label>Potongan Pinjaman</label>
          <input type="number" id="hutangInput" value="0" min="0" step="1">
          <div class="small hc-muted">Tampilan: Rp <span id="hutangInputFmt">0</span></div>
        </div>

        <div class="field">
          <label>Preview Hari Lembur (daftar tanggal & jam masuk-keluar)</label>
          <div id="lemburList" style="max-height:120px;overflow:auto;padding:8px;border:1px solid var(--border);border-radius:8px;background:var(--bg);"></div>
        </div>
      </div>

      <div style="flex:1 1 50%;">
        <!-- Right column: lembur inputs + preview calculations -->
        
        <div class="field">
          <label>Pilih Tipe Lembur</label>
          <select id="lemburType" class="form-select">
            <option value="perhari">Per Hari</option>
            <option value="perjam">Per Jam</option>
          </select>
        </div>

        <div class="field" id="fieldTarifPerHari">
          <label>Tarif Per Hari Lembur (Rp)</label>
          <input type="number" id="tarifPerHariInput" value="0" min="0" step="1000">
          <div class="small hc-muted">Tampilan: Rp <span id="tarifPerHariFmt">0</span></div>
        </div>

        <div class="field" id="fieldTarifPerJam" style="display:none;">
          <label>Tarif Per Jam Lembur (Rp)</label>
          <input type="number" id="tarifPerJamInput" value="0" min="0" step="1000">
          <div class="small hc-muted">Tampilan: Rp <span id="tarifPerJamFmt">0</span></div>
        </div>

        <div class="field" id="fieldHariLembur">
          <label>Jumlah Hari Lembur</label>
          <input type="number" id="hariLemburInput" value="0" min="0" step="1">
          <div class="small hc-muted">Info: Hari lembur dari data kehadiran: <span id="hariLemburDisplay">0</span> hari</div>
        </div>

        <div class="field" id="fieldJamLembur" style="display:none;">
          <label>Jumlah Jam Lembur</label>
          <input type="number" id="jamLemburInput" value="0" min="0" step="0.1" placeholder="Contoh: 2.5">
          <div class="small hc-muted">Info: Total jam lembur dari data kehadiran: <span id="totalHoursDisplay">0</span> jam</div>
        </div>

        <div class="field">
          <label>💰 Live Preview Perhitungan</label>
          <div style="padding:.8rem;border-radius:10px;border:1px solid var(--border);background:var(--bg);line-height:1.8;">
            <div style="font-size:.9rem;color:var(--text);margin-bottom:.5rem;"><b>Penghasilan:</b></div>
            <div class="small" style="display:flex;justify-content:space-between;padding-left:.5rem;">
              <span>Gaji Pokok:</span> <b id="previewGajiPokok">Rp 0</b>
            </div>
            <div class="small" style="display:flex;justify-content:space-between;padding-left:.5rem;">
              <span>Uang Makan:</span> <b id="previewUangMakan">Rp 0</b>
            </div>
            <div class="small" style="display:flex;justify-content:space-between;padding-left:.5rem;">
              <span>Uang Aktif:</span> <b id="previewUangAktif">Rp 0</b>
            </div>
            <div class="small" style="display:flex;justify-content:space-between;padding-left:.5rem;">
              <span>Uang Lembur:</span> <b id="previewUangLembur">Rp 0</b>
            </div>
            <div class="small" style="display:flex;justify-content:space-between;padding-left:.5rem;">
              <span>Uang Minggu:</span> <b id="previewUangMinggu">Rp 0</b>
            </div>
            <hr style="margin:.5rem 0;border-color:var(--border);">
            <div style="font-size:.95rem;display:flex;justify-content:space-between;color:var(--text);">
              <b>Total Kotor:</b> <b id="previewTotalKotor" style="color:var(--grad1);">Rp 0</b>
            </div>
            <hr style="margin:.5rem 0;border-color:var(--border);">
            <div style="font-size:.9rem;color:var(--text);margin-bottom:.3rem;"><b>Potongan:</b></div>
            <div class="small" style="display:flex;justify-content:space-between;padding-left:.5rem;">
              <span>Bayar Hutang:</span> <b id="previewPotongan" style="color:#ef4444;">Rp 0</b>
            </div>
            <hr style="margin:.5rem 0;border-color:var(--border);">
            <div style="font-size:1rem;display:flex;justify-content:space-between;color:var(--text);">
              <b>Gaji Bersih:</b> <b id="previewGajiBersih" style="color:#10b981;font-size:1.1rem;">Rp 0</b>
            </div>
            <div class="small hc-muted" style="margin-top:.5rem;">Sisa Hutang: <b id="previewSisaPinjaman">Rp 0</b></div>
          </div>
        </div>
      </div>
    </div>

    

    <!-- Tombol Simpan Draft -->
    <button class="btn-muted" id="btnSaveDraft">Simpan Draft</button>

    <!-- Tombol Bayar -->
    <button class="btn-primary mt-2" id="btnPay">Bayar</button>

    <!-- Close -->
    <button class="btn-muted" onclick="closePayrollModal()">Tutup</button>

    <input type="hidden" id="modalUserId">
    <input type="hidden" id="modalStart">
    <input type="hidden" id="modalEnd">
    </div>
  </div>
</div>

<!-- ===== CONFIRM PAY MODAL (via portal) ===== -->
<div id="confirmPayPortal" style="display:none;">
  <div class="payroll-backdrop" id="confirmPayBackdrop">
    <div class="modal-box" id="confirmPayBox" role="dialog" aria-modal="true" aria-labelledby="confirmPayTitle">
      <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.35rem;">
        <i class="bi bi-cash-coin" style="font-size:1.4rem;color:var(--grad1);"></i>
        <div class="modal-title" id="confirmPayTitle">Konfirmasi Pembayaran</div>
      </div>
      <div class="hc-muted small" id="confirmPaySubtitle">Mohon cek detail sebelum melanjutkan.</div>
      <div style="padding:.7rem;border:1px solid var(--border);border-radius:10px;background:var(--bg);margin:.8rem 0 .4rem;">
        <div class="confirm-highlights">
          <div class="confirm-row"><span>Pegawai</span><b id="cpNama">-</b></div>
          <div class="confirm-row"><span>Periode</span><b id="cpRange">-</b></div>
          <div class="confirm-row"><span>Hari Kerja</span><b id="cpHariKerja">0</b></div>
          <hr style="margin:.5rem 0;border:none;border-top:1px solid var(--border);">
          <div class="confirm-row small"><span>Gaji Pokok</span><b id="cpGajiPokok">0</b></div>
          <div class="confirm-row small"><span>Uang Makan</span><b id="cpUangMakan">0</b></div>
          <div class="confirm-row small"><span>Uang Aktif</span><b id="cpUangAktif">0</b></div>
          <div class="confirm-row small"><span>Uang Lembur</span><b id="cpUangLembur">0</b></div>
          <div class="confirm-row small"><span>Uang Minggu</span><b id="cpUangMinggu">0</b></div>
          <hr style="margin:.5rem 0;border:none;border-top:1px solid var(--border);">
          <div class="confirm-row"><span>Total Kotor</span><b id="cpKotor">0</b></div>
          <div class="confirm-row"><span>Potongan Pinjaman</span><b id="cpPotongan">0</b></div>
          <div class="confirm-row" style="color:var(--grad1);font-weight:600;"><span>Gaji Bersih</span><b id="cpBersih">0</b></div>
        </div>
      </div>
      <div class="hc-muted small" style="display:flex;align-items:center;gap:.4rem;">
        <i class="bi bi-shield-check" style="color:var(--grad2);"></i>
        <span>Transaksi ini akan ditandai sebagai telah dibayar dan tidak bisa ditarik kembali.</span>
      </div>
      <div class="modal-actions" style="margin-top:1rem;">
        <button class="btn-muted" id="btnCancelConfirm" style="flex:1;">Batal</button>
        <button class="btn-primary" id="btnConfirmPay" style="flex:1;">Ya, Bayar</button>
      </div>
    </div>
  </div>
 </div>


<!-- ===== JS ===== -->
<script>
  function openPayrollModal(name) {
    console.log('[GAJI] openPayrollModal called');
    const portal = document.getElementById('payrollPortal');
    const backdrop = document.getElementById('payrollBackdrop');
    console.log('[GAJI] portal:', portal, 'backdrop:', backdrop);
    if (!portal || !backdrop) {
      console.warn('[GAJI] Payroll portal or backdrop not found in DOM');
      return;
    }
    // Ensure the portal is mounted at body root so it's not clipped by transformed ancestors
    if (portal.parentElement !== document.body) {
      document.body.appendChild(portal);
    }
    portal.style.display = 'block';
    // Force visible in case CSS hasn't applied yet
    backdrop.style.display = 'flex';
    backdrop.classList.remove('hide');
    backdrop.classList.add('show');
  }

  function closePayrollModal() {
    const portal = document.getElementById('payrollPortal');
    const backdrop = document.getElementById('payrollBackdrop');
    if (portal && backdrop) {
      // Invalidate pending opens and reset loader
      window.__gajiModalSeq = (window.__gajiModalSeq || 0) + 1;
      const loader = document.getElementById('payrollLoader');
      if (loader) { loader.classList.remove('show'); loader.classList.add('hidden'); }
      backdrop.classList.remove('show');
      backdrop.classList.add('hide');
      setTimeout(()=>{ portal.style.display = 'none'; backdrop.classList.remove('hide'); }, 260);
    }
  }

  function saveDraft() {
    alert("Draft tersimpan (dummy)!");
  }

  function paySalary() {
    alert("Gaji dibayar (dummy)!");
  }
</script>

<script data-page-script="gaji">
  // Date-range picker copied from Absensi page for identical behavior
  window.initModernRangePicker = function() {
    if (window.__gajiPickerInit) return; // global guard to avoid double-binding across SPA
    const field = document.querySelector("#dateRangeDisplay");
    let modal = document.querySelector("#calendarModal");
    const fromInput = document.querySelector("#dateFrom");
    const toInput = document.querySelector("#dateTo");

    if (!field || !modal || !fromInput || !toInput) {
      console.warn("Date picker elements not found, skipping initialization");
      return;
    }

    field.setAttribute('role','button');
    field.setAttribute('tabindex','0');
    field.style.cursor = 'pointer';
    if (field.dataset.pickerInit === "1") { window.__gajiPickerInit = true; return; }
    field.dataset.pickerInit = "1";
    window.__gajiPickerInit = true;

    let startDate = null, endDate = null, currentMonth = new Date();
    const pad2 = n => String(n).padStart(2, '0');
    const isoDate = d => d ? `${d.getFullYear()}-${pad2(d.getMonth()+1)}-${pad2(d.getDate())}` : '';

    if (fromInput.value) {
      startDate = new Date(fromInput.value + 'T00:00:00');
      currentMonth = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
    }
    if (toInput.value) {
      endDate = new Date(toInput.value + 'T00:00:00');
    }
    if (startDate && endDate) {
      const label = `${startDate.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})} — ${endDate.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})}`;
      const span = field.querySelector('span'); if (span) span.innerText = label;
    }

    const renderCalendar = () => {
      const month = currentMonth.getMonth();
      const year = currentMonth.getFullYear();
      const firstDay = new Date(year, month, 1);
      const lastDay = new Date(year, month + 1, 0);
      const days = [];
      for (let i = 0; i < firstDay.getDay(); i++) days.push("");
      for (let d = 1; d <= lastDay.getDate(); d++) days.push(new Date(year, month, d));

      modal.innerHTML = `
        <div class="calendar-header">
          <button id="prevMonth" type="button"><i class="bi bi-chevron-left"></i></button>
          <span>${firstDay.toLocaleString('id-ID',{month:'long',year:'numeric'})}</span>
          <button id="nextMonth" type="button"><i class="bi bi-chevron-right"></i></button>
        </div>
        <div class="calendar-grid">
          ${["Min","Sen","Sel","Rab","Kam","Jum","Sab"].map(d=>`<div class="dayname">${d}</div>`).join("")}
          ${days.map(d=>{
            if(!d) return `<div></div>`;
            const iso = isoDate(d);
            const inRange = startDate && endDate && d >= startDate && d <= endDate;
            const selected = (startDate && iso === isoDate(startDate)) || (endDate && iso === isoDate(endDate));
            return `<div class="${inRange?"in-range":""} ${selected?"selected":""}" data-date="${iso}">${d.getDate()}</div>`;
          }).join("")}
        </div>`;

      modal.querySelector("#prevMonth").onclick = ()=>{ currentMonth = new Date(year, month - 1, 1); renderCalendar(); };
      modal.querySelector("#nextMonth").onclick = ()=>{ currentMonth = new Date(year, month + 1, 1); renderCalendar(); };

      modal.querySelectorAll("[data-date]").forEach(cell=>{
        cell.addEventListener("click",()=>{
          const picked = new Date(cell.dataset.date + 'T00:00:00');
          if(!startDate || endDate) {
            startDate = picked; endDate = null;
            const span = field.querySelector('span'); if (span) span.innerText = startDate.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'});
          } else {
            endDate = picked;
            if(endDate < startDate) [startDate,endDate]=[endDate,startDate];
            fromInput.value = isoDate(startDate);
            toInput.value = isoDate(endDate);
            try {
              fromInput.dispatchEvent(new Event('input', { bubbles: true }));
              toInput.dispatchEvent(new Event('input', { bubbles: true }));
              fromInput.dispatchEvent(new Event('change', { bubbles: true }));
              toInput.dispatchEvent(new Event('change', { bubbles: true }));
            } catch (e) {}
            field.querySelector("span").innerText =
              `${startDate.toLocaleDateString("id-ID",{day:'2-digit',month:'short',year:'numeric'})} — ${endDate.toLocaleDateString("id-ID",{day:'2-digit',month:'short',year:'numeric'})}`;
            // Notify page script for SPA wiring
            try {
              document.dispatchEvent(new CustomEvent('gaji:range-changed', {
                detail: { from: fromInput.value, to: toInput.value }
              }));
            } catch(_) {}
            // Close calendar fully after selecting end date
            closeCalendar();
            return; // prevent re-render after close
          }
          if (startDate) currentMonth = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
          renderCalendar();
        });
      });
    };

    // Mount modal to body (portal) and position under the field to avoid clipping/stacking issues
    function positionCalendar() {
      const rect = field.getBoundingClientRect();
      const scrollX = window.pageXOffset || document.documentElement.scrollLeft;
      const scrollY = window.pageYOffset || document.documentElement.scrollTop;
      const left = rect.left + scrollX;
      const top = rect.bottom + scrollY + 6;
      modal.style.left = left + 'px';
      modal.style.top = top + 'px';
    }

    function openCalendar() {
      try {
        // if a stale modal exists in body, use it; else move current one to body
        if (!modal || !modal.isConnected) modal = document.querySelector('#calendarModal');
        if (modal && modal.parentElement !== document.body) document.body.appendChild(modal);
        modal.style.position = 'absolute';
        modal.style.display = 'block';
        modal.classList.add('show');
          // Sync current selection from inputs so UI matches backend/defaults
          try {
            startDate = fromInput.value ? new Date(fromInput.value + 'T00:00:00') : null;
            endDate = toInput.value ? new Date(toInput.value + 'T00:00:00') : null;
            if (startDate) currentMonth = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
            else if (endDate) currentMonth = new Date(endDate.getFullYear(), endDate.getMonth(), 1);
            else currentMonth = new Date();
          } catch(_) {}
        positionCalendar();
        renderCalendar();
        // Outside click closes
        setTimeout(()=>{
          function onDocClick(e){
            if (!modal.contains(e.target) && !field.contains(e.target)) closeCalendar();
          }
          function onEsc(e){ if (e.key === 'Escape') { closeCalendar(); } }
          function onResize(){ if (modal.classList.contains('show')) positionCalendar(); }
          function onScroll(){ if (modal.classList.contains('show')) positionCalendar(); }
          document.addEventListener('mousedown', onDocClick, { once: true });
          document.addEventListener('keydown', onEsc, { once: true });
          window.addEventListener('resize', onResize, { passive:true });
          window.addEventListener('scroll', onScroll, { passive:true, capture:true });
          // Keep refs on element for cleanup if needed
          modal.__onDocClick = onDocClick; modal.__onEsc = onEsc; modal.__onResize = onResize; modal.__onScroll = onScroll;
        },0);
      } catch (_) {}
    }
    function closeCalendar(){
      try {
        modal.classList.remove('show');
        modal.style.display = 'none';
        if (modal.__onDocClick) document.removeEventListener('mousedown', modal.__onDocClick);
        if (modal.__onEsc) document.removeEventListener('keydown', modal.__onEsc);
        if (modal.__onResize) window.removeEventListener('resize', modal.__onResize);
        if (modal.__onScroll) window.removeEventListener('scroll', modal.__onScroll, { capture:true });
        modal.__onDocClick = null; modal.__onEsc = null; modal.__onResize = null; modal.__onScroll = null;
      } catch (_) {}
    }
    

    field.addEventListener("click",()=>{
      if (modal.classList.contains('show')) closeCalendar(); else openCalendar();
    });
    field.addEventListener('keydown', (e)=>{
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (modal.classList.contains('show')) closeCalendar(); else openCalendar(); }
    });

    renderCalendar();

    // Cleanup orphan calendar when navigating away via SPA
    if (!window.__gajiPickerSpaCleanupBound) {
      document.addEventListener('spa:page-loaded', function(e){
        if (!location.pathname.includes('/gaji')) {
          const stale = document.getElementById('calendarModal');
          if (stale && stale.parentElement === document.body) {
            try { stale.remove(); } catch(_) {}
          }
          window.__gajiPickerInit = false; // allow re-init when returning
        }
      });
      window.__gajiPickerSpaCleanupBound = true;
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    try { 
      if (typeof window.initModernRangePicker === 'function') {
        window.initModernRangePicker(); 
      }
    } catch (e) { console.warn('initModernRangePicker failed', e); }
  });
</script>

<script data-page-script="gaji">
  // Payroll front-end wiring: load data, render rows, modal actions
  (function(){
    // Wait for DOM to be ready (handles both SPA navigation and hard load)
    function initGajiPage() {
      console.log('[GAJI] initGajiPage called, pathname:', location.pathname);
      
      // Reset binding guards on re-init to allow rebinding after DOM replacement
      // (Only reset modal-specific guards, keep global ones like click handler)
      window.__gajiPreviewBound = false;
      window.__gajiMoneyDisplayBound = false;
      window.__gajiInputsBound = false;
      
      // **FIX: Reset date picker guard so it can re-initialize on SPA navigation**
      window.__gajiPickerInit = false;
      const rangeField = document.querySelector("#dateRangeDisplay");
      if (rangeField) delete rangeField.dataset.pickerInit;
      
      // **FIX: Initialize date picker for SPA navigation**
      try { 
        if (typeof window.initModernRangePicker === 'function') {
          window.initModernRangePicker(); 
        }
      } catch (e) { console.warn('initModernRangePicker failed on SPA', e); }
      
      // Ensure only one payroll portal exists (SPA-lite can duplicate DOM)
      (function ensureSinglePayrollPortal(){
        const portals = document.querySelectorAll('#payrollPortal');
        if (portals.length > 1) {
          const keep = Array.from(portals).find(p => p.parentElement === document.body) || portals[0];
          portals.forEach(p => { if (p !== keep) p.remove(); });
        }
        const backdrop = document.getElementById('payrollBackdrop');
        if (backdrop && !backdrop.dataset.bound) {
          backdrop.addEventListener('mousedown', (e) => { if (e.target === backdrop) closePayrollModal(); });
          backdrop.dataset.bound = '1';
        }
        if (!window.__gajiEscBound) {
          window.addEventListener('keydown', (e)=>{ if (e.key === 'Escape') { try{ closePayrollModal(); document.getElementById('overlapModal').style.display='none'; if (typeof closeConfirmPayModal === 'function') { closeConfirmPayModal(); } const r=window.__confirmPayResolver; window.__confirmPayResolver=null; if (r) r(false); }catch(_){} } });
          window.__gajiEscBound = true;
        }
      })();

      // Define global modal helpers to ensure availability under SPA
      window.openPayrollModal = function(name) {
        try {
          console.log('[GAJI] [SPA] openPayrollModal called');
          const portal = document.getElementById('payrollPortal');
          const backdrop = document.getElementById('payrollBackdrop');
          if (!portal || !backdrop) {
            console.warn('[GAJI] [SPA] Payroll portal or backdrop not found in DOM');
            return;
          }
          if (portal.parentElement !== document.body) {
            document.body.appendChild(portal);
          }
          portal.style.display = 'block';
          backdrop.style.display = 'flex';
          backdrop.classList.remove('hide');
          backdrop.classList.add('show');
        } catch (err) {
          console.error('[GAJI] openPayrollModal error', err);
        }
      };

      window.closePayrollModal = function() {
        try {
          const portal = document.getElementById('payrollPortal');
          const backdrop = document.getElementById('payrollBackdrop');
          if (portal && backdrop) {
            window.__gajiModalSeq = (window.__gajiModalSeq || 0) + 1;
            const loader = document.getElementById('payrollLoader');
            if (loader) { loader.classList.remove('show'); loader.classList.add('hidden'); }
            backdrop.classList.remove('show');
            backdrop.classList.add('hide');
            setTimeout(()=>{ portal.style.display = 'none'; backdrop.classList.remove('hide'); }, 260);
          }
        } catch (err) {
          console.error('[GAJI] closePayrollModal error', err);
        }
      };

      // ===== Confirm Pay modal helpers =====
      function openConfirmPayModal(payload){
        try {
          const portal = document.getElementById('confirmPayPortal');
          const backdrop = document.getElementById('confirmPayBackdrop');
          if (!portal || !backdrop) return;
          if (portal.parentElement !== document.body) document.body.appendChild(portal);
          const nf = new Intl.NumberFormat('id-ID');
          const setText = (id, val) => { const el=document.getElementById(id); if (el) el.textContent = val; };
          setText('cpNama', payload.nama || '-');
          setText('cpRange', payload.range || '-');
          setText('cpHariKerja', payload.hariKerja || '0');
          setText('cpGajiPokok', 'Rp ' + nf.format(Math.max(0, Number(payload.gajiPokok||0))));
          setText('cpUangMakan', 'Rp ' + nf.format(Math.max(0, Number(payload.uangMakan||0))));
          setText('cpUangAktif', 'Rp ' + nf.format(Math.max(0, Number(payload.uangAktif||0))));
          setText('cpUangLembur', 'Rp ' + nf.format(Math.max(0, Number(payload.uangLembur||0))));
          setText('cpUangMinggu', 'Rp ' + nf.format(Math.max(0, Number(payload.uangMinggu||0))));
          setText('cpKotor', 'Rp ' + nf.format(Math.max(0, Number(payload.kotor||0))));
          setText('cpPotongan', 'Rp ' + nf.format(Math.max(0, Number(payload.potongan||0))));
          setText('cpBersih', 'Rp ' + nf.format(Math.max(0, Number(payload.bersih||0))));
          portal.style.display = 'block';
          backdrop.style.display = 'flex';
          backdrop.classList.remove('hide');
          backdrop.classList.add('show');
        } catch(_){}
      }
      function closeConfirmPayModal(){
        const portal = document.getElementById('confirmPayPortal');
        const backdrop = document.getElementById('confirmPayBackdrop');
        if (portal && backdrop){
          backdrop.classList.remove('show');
          backdrop.classList.add('hide');
          setTimeout(()=>{ portal.style.display='none'; backdrop.classList.remove('hide'); }, 220);
        }
      }
      async function uiConfirmPay(){
        return new Promise((resolve)=>{
          try {
            const nama = document.getElementById('modalNama')?.textContent || '-';
            const range = document.getElementById('modalRange')?.textContent || '-';
            const hariKerja = document.getElementById('modalHari')?.textContent || '0';
            
            // Parse values from preview (remove "Rp" and dots)
            const parsePreview = (id) => {
              const text = document.getElementById(id)?.textContent || '0';
              return Number(text.replace(/[^0-9]/g, ''));
            };
            
            const gajiPokok = parsePreview('previewGajiPokok');
            const uangMakan = parsePreview('previewUangMakan');
            const uangAktif = parsePreview('previewUangAktif');
            const uangLembur = parsePreview('previewUangLembur');
            const uangMinggu = parsePreview('previewUangMinggu');
            const kotor = parsePreview('previewTotalKotor');
            const potongan = parsePreview('previewPotongan');
            const bersih = parsePreview('previewGajiBersih');
            
            openConfirmPayModal({ 
              nama, range, hariKerja,
              gajiPokok, uangMakan, uangAktif, uangLembur, uangMinggu,
              kotor, potongan, bersih 
            });

            if (window.__confirmPayResolver) { try { window.__confirmPayResolver(false); } catch(_){} }
            window.__confirmPayResolver = resolve;

            const btnYes = document.getElementById('btnConfirmPay');
            const btnNo = document.getElementById('btnCancelConfirm');
            const backdrop = document.getElementById('confirmPayBackdrop');

            if (btnYes && !btnYes.dataset.bound) {
              btnYes.addEventListener('click', ()=>{ closeConfirmPayModal(); const r=window.__confirmPayResolver; window.__confirmPayResolver=null; if (r) r(true); });
              btnYes.dataset.bound='1';
            }
            if (btnNo && !btnNo.dataset.bound) {
              btnNo.addEventListener('click', ()=>{ closeConfirmPayModal(); const r=window.__confirmPayResolver; window.__confirmPayResolver=null; if (r) r(false); });
              btnNo.dataset.bound='1';
            }
            if (backdrop && !backdrop.dataset.bound) {
              backdrop.addEventListener('mousedown', (e)=>{
                if (e.target === backdrop){ closeConfirmPayModal(); const r=window.__confirmPayResolver; window.__confirmPayResolver=null; if (r) r(false);} 
              });
              backdrop.dataset.bound='1';
            }
          } catch(_) { resolve(false); }
        });
      }
      
    const $ = (s, r = document) => r.querySelector(s);
    const payrollBody = $('#payrollBody');
    const dateFrom = $('#dateFrom');
    const dateTo = $('#dateTo');
    const selDiv = $('#selDivisi');
    const q = $('#q');
    const btnReset = $('#btnReset');
    const btnExport = $('#btnExport');
    const csrf = $('#csrfToken')?.value || '';

    // Safety check: ensure critical elements exist
    if (!payrollBody || !dateFrom || !dateTo) {
      console.warn('[GAJI] Critical elements missing, delaying init...');
      setTimeout(initGajiPage, 100);
      return;
    }
    console.log('[GAJI] All critical elements found, proceeding with init');

    const pad2 = n => String(n).padStart(2,'0');
    const setShimmer = () => {
      payrollBody.innerHTML = Array.from({length:6}).map(()=>`<tr>
        <td><div class="shimmer" style="width:160px;"></div></td>
        <td><div class="shimmer" style="width:120px;"></div></td>
        <td><div class="shimmer" style="width:80px;"></div></td>
        <td><div class="shimmer" style="width:60px;margin:0 auto;"></div></td>
        <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
        <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
        <td><div class="shimmer" style="width:80px;margin:0 auto;"></div></td>
        <td></td>
      </tr>`).join('');
    };

    async function getJSON(url) {
      const r = await fetch(url, { headers: { 'X-Requested-With': 'fetch' } });
      if (!r.ok) throw new Error('HTTP '+r.status);
      return r.json();
    }

    async function loadRangeData() {
      if (!dateFrom.value || !dateTo.value) {
        // default to current month
        const now = new Date();
        const y = now.getFullYear();
        const m = now.getMonth()+1;
        const last = new Date(y, m, 0).getDate();
        dateFrom.value = `${y}-${pad2(m)}-01`;
        dateTo.value = `${y}-${pad2(m)}-${pad2(last)}`;
      }
      const from = dateFrom.value; const to = dateTo.value;
      payrollBody.innerHTML = '';
      setShimmer();
      const qs = new URLSearchParams({ tanggal_mulai: from, tanggal_selesai: to, divisi: selDiv.value || '', q: q.value || '' });
      try {
        const res = await getJSON(`{{ url('/api/gaji/data') }}?${qs}`);
        if (!res.success) throw new Error('API error');
        const rows = res.data || [];
        if (!rows.length) {
          payrollBody.innerHTML = `<tr><td colspan="8" class="text-center py-4">Tidak ada data pada periode ini.</td></tr>`;
          return;
        }
        payrollBody.innerHTML = rows.map(renderRow).join('');
      } catch (e) {
        console.error(e);
        payrollBody.innerHTML = `<tr><td colspan="8" class="text-center text-danger py-4">Gagal memuat data (${e.message})</td></tr>`;
      }
    }

    // Debounced reloader to prevent rapid repeated fetches
    const debounce = (fn, wait) => {
      let t; return function(...args){ clearTimeout(t); t = setTimeout(()=>fn.apply(this,args), wait); };
    };
    const loadRangeDataDebounced = debounce(loadRangeData, 300);

    function money(v){ return new Intl.NumberFormat('id-ID').format(Number(v||0)); }

    // Parse a localized money string like "1.000" into plain number
    function parseMoneyInput(str){
      if (typeof str !== 'string') return Number(str||0);
      // remove non-numeric currency characters (e.g., Rp, spaces)
      const only = str.replace(/[^\d.,-]/g,'');
      const cleaned = only.replace(/\./g,'').replace(/,/g,'.');
      const n = Number(cleaned);
      return Number.isFinite(n) ? n : 0;
    }

    function renderRow(r){
      // r: user_id, nama, departemen, hari_kerja, gaji_pokok, uang_makan, uang_aktif, uang_lembur, uang_minggu, total_kotor, bayar_pinjaman, gaji_bersih, paid
      const paid = r.paid ? true : false;
      const rowClass = paid ? 'row-hover row-paid' : 'row-hover row-draft';
      return `<tr class="${rowClass}" data-user="${r.user_id}" data-from="${dateFrom.value}" data-to="${dateTo.value}" data-pinjaman="${r.total_pinjaman}">
        <td class="fw-semibold">${r.nama || '-'}</td>
        <td>${r.departemen || '-'}</td>
        <td class="text-center">${r.hari_kerja}</td>
        <td class="text-end">${money(r.gaji_pokok)}</td>
        <td class="text-end">${money(r.uang_makan)}</td>
        <td class="text-end">${money(r.uang_aktif)}</td>
        <td class="text-end">${money(r.uang_lembur)}</td>
        <td class="text-end">${money(r.uang_minggu)}</td>
        <td class="text-end fw-semibold">${money(r.total_kotor)}</td>
        <td class="text-end">${money(r.bayar_pinjaman)}</td>
        <td class="text-end fw-semibold text-success">${money(r.gaji_bersih)}</td>
        <td class="text-center">
          <button class="btn-arrow" data-user="${r.user_id}" ${paid? 'title="Sudah Dibayar" disabled':''}>
            <i class="bi bi-chevron-right"></i>
          </button>
        </td>
      </tr>`;
    }

    // Delegate click for arrow buttons (bind once across SPA navigations)
    async function __onGajiRowClick(e){
      const btn = e.target.closest('.btn-arrow');
      if (!btn) return;
      console.log('[GAJI] Row click detected, btn:', btn);
      const tr = btn.closest('tr');
      const userId = btn.dataset.user || tr?.dataset?.user;
      const from = tr?.dataset?.from || dateFrom.value;
      const to = tr?.dataset?.to || dateTo.value;
      if (!userId) return;

      // Check for overlap first
      try {
        const qsCheck = new URLSearchParams({ user_id: userId, tanggal_mulai: from, tanggal_selesai: to });
        const resOverlap = await fetch(`{{ url('/api/gaji/check-overlap') }}?${qsCheck}`, { headers: { 'X-Requested-With':'fetch' } });
        const overlapData = await resOverlap.json();
        
        if (overlapData.success && overlapData.has_overlap) {
          // Show overlap modal with suggestion
          showOverlapModal(overlapData, userId, from, to);
          return;
        }
      } catch (e) {
        console.warn('Overlap check failed', e);
      }

      // Safety check: ensure modal elements exist
      if (!$('#modalUserId') || !$('#payrollPortal')) {
        console.warn('Modal elements not found, cannot open modal');
        return;
      }

      // populate modal
      $('#modalUserId').value = userId;
      $('#modalStart').value = from;
      $('#modalEnd').value = to;
      $('#modalNama').textContent = tr.querySelector('td')?.textContent || userId;
      $('#modalDept').textContent = tr.children[1]?.textContent || '';
      $('#modalRange').textContent = `${new Date(from).toLocaleDateString('id-ID')} — ${new Date(to).toLocaleDateString('id-ID')}`;
      $('#modalHari').textContent = tr.children[2]?.textContent || '0';
      
      // Initialize default inputs (will be overwritten by rate history and draft)
      $('#rateInput').value = 0;
      $('#uangMakanInput').value = 0;
      $('#uangAktifInput').value = 60000; // default
      $('#uangMingguInput').value = 0;
      $('#hutangInput').value = 0;
      $('#lemburType').value = 'perhari'; // DEFAULT: per hari
      $('#tarifPerHariInput').value = 0;
      $('#tarifPerJamInput').value = 0;
      $('#hariLemburInput').value = 0;
      $('#jamLemburInput').value = 0;
      

      // Sequence token to avoid re-open after user closes during async prefill
      const seq = (window.__gajiModalSeq = (window.__gajiModalSeq || 0) + 1);
      // Open immediately with loader for better perceived performance
      openPayrollModal();
      const loader = document.getElementById('payrollLoader');
      if (loader) { loader.classList.remove('hidden'); loader.classList.add('show'); }

      // load rate history, draft, and kehadiran preview, then show modal
      (async function(localSeq){
        try {
          const qs = new URLSearchParams({ user_id: userId, tanggal_mulai: from, tanggal_selesai: to });
          
          // 1. Load rate history first (provides default values)
          await reloadRateHistory(userId);
          
          // Set initial field visibility based on default type
          toggleLemburInputs();
          
          // 2. Load draft (overrides rate history if exists)
          const resDraft = await fetch(`{{ url('/api/gaji/draft') }}?${qs}`, { headers: { 'X-Requested-With':'fetch' } });
          let draftData = null;
          if (resDraft.ok) {
            const j = await resDraft.json();
            if (j.success && j.data) {
              draftData = j.data;
              // Draft overrides rate history untuk komponen yang tersimpan di DB
              if (j.data.uang_makan !== null && j.data.uang_makan !== undefined) $('#uangMakanInput').value = Number(j.data.uang_makan || 0);
              if (j.data.uang_aktif !== null && j.data.uang_aktif !== undefined) $('#uangAktifInput').value = Number(j.data.uang_aktif || 0);
              if (j.data.uang_minggu !== null && j.data.uang_minggu !== undefined) $('#uangMingguInput').value = Number(j.data.uang_minggu || 0);
              
              // restore hari_lembur and jam_lembur from draft if available
              if (j.data.hari_lembur !== null && j.data.hari_lembur !== undefined) {
                $('#hariLemburInput').value = Number(j.data.hari_lembur || 0);
              }
              if (j.data.jam_lembur !== null && j.data.jam_lembur !== undefined) {
                $('#jamLemburInput').value = Number(j.data.jam_lembur || 0);
              }
              
              // Deteksi tipe lembur dari data yang ada: jika jam_lembur > 0 maka perjam, sebaliknya perhari
              const hariVal = Number(j.data.hari_lembur || 0);
              const jamVal = Number(j.data.jam_lembur || 0);
              if (jamVal > 0 && hariVal === 0) {
                $('#lemburType').value = 'perjam';
              } else {
                $('#lemburType').value = 'perhari';
              }
              
              // Toggle visibility sesuai tipe lembur
              toggleLemburInputs();
            }
          }

          // 3. kehadiran details for lembur preview
          const resK = await fetch(`{{ url('/api/gaji/kehadiran') }}?${qs}`, { headers: { 'X-Requested-With':'fetch' } });
          if (resK.ok) {
            const jk = await resK.json();
            console.log('[kehadiran response]', jk); // Debug log
            if (jk.success && jk.data) {
              const rows = jk.data.rows || [];
              console.log('[kehadiran rows]', rows); // Debug log
              const listEl = $('#lemburList'); 
              if (!listEl) {
                console.warn('Element #lemburList not found!');
              } else {
                listEl.innerHTML = '';
                if (rows.length === 0) {
                  listEl.innerHTML = '<div class="small hc-muted">Tidak ada data kehadiran</div>';
                } else {
                  rows.forEach(rw => {
                    const inText = rw.jam_masuk ? rw.jam_masuk : '-';
                    const outText = rw.jam_keluar ? rw.jam_keluar : '-';
                    const li = document.createElement('div');
                    li.className = 'small hc-muted';
                    li.textContent = `${new Date(rw.tanggal).toLocaleDateString('id-ID')} — ${inText} → ${outText}`;
                    listEl.appendChild(li);
                  });
                }
              }
              
              // Hitung jumlah hari Minggu yang ada kehadiran (untuk validasi Uang Minggu)
              let jumlahMingguKerja = 0;
              rows.forEach(rw => {
                const tanggal = new Date(rw.tanggal);
                if (tanggal.getDay() === 0) { // 0 = Sunday
                  // Cek apakah ada jam_masuk atau jam_keluar
                  if (rw.jam_masuk || rw.jam_keluar) {
                    jumlahMingguKerja++;
                  }
                }
              });
              // Simpan ke global variable untuk digunakan di updatePreview()
              window.__jumlahMingguKerja = jumlahMingguKerja;
              
              // Update display jumlah hari Minggu kerja
              $('#jumlahMingguKerjaDisplay').textContent = jumlahMingguKerja;
              $('#jumlahMingguKerjaDisplay2').textContent = jumlahMingguKerja;
              
              // set default lembur values from stats
              const totalDays = Number(jk.data.total_lembur_days ?? jk.data.hari_lembur_by_threshold ?? 0);
              const hoursStat = Number(jk.data.total_lembur_hours ?? jk.data.total_hours ?? 0);
              const hoursByThreshold = Number(jk.data.total_hours_by_threshold ?? 0);
              const totalHours = hoursStat > 0 ? hoursStat : hoursByThreshold;
              
              // Update display info
              $('#hariLemburDisplay').textContent = totalDays;
              $('#totalHoursDisplay').textContent = totalHours;
              
              // Set defaults only if draft didn't already set them
              const currentType = $('#lemburType').value;
              if (currentType === 'perhari') {
                // If no draft value for hari_lembur, use computed days
                if (!draftData || draftData.hari_lembur === null || draftData.hari_lembur === undefined) {
                  $('#hariLemburInput').value = totalDays > 0 ? totalDays : 0;
                }
              } else {
                // If no draft value for jam_lembur, use computed hours
                if (!draftData || draftData.jam_lembur === null || draftData.jam_lembur === undefined) {
                  $('#jamLemburInput').value = totalHours > 0 ? totalHours : 0;
                }
              }
              
              try { updatePreview(); } catch(e){}
            }
          }

        } catch (e) {
          console.warn('prefill error', e);
            } finally {
          if (localSeq === window.__gajiModalSeq) {
            // hide loader and update preview
            const l = document.getElementById('payrollLoader');
            if (l) { l.classList.remove('show'); l.classList.add('hidden'); }
            updatePreview();
          }
        }
      })(seq);
    }

    // Bind click handler once globally (but execution will check if elements exist)
    if (!window.__gajiClickBound) {
      document.addEventListener('click', __onGajiRowClick);
      window.__gajiClickBound = true;
    }


    async function reloadRateHistory(user_id) {
      // Fetch latest rate history for user and populate form inputs with defaults
      try {
        const res = await fetch(`{{ url('/api/gaji/rate-history') }}?user_id=${encodeURIComponent(user_id)}`);
        const j = await res.json();
        if (j.success && j.data) {
          const d = j.data;
          // Set default values to form inputs
          $('#rateInput').value = d.gaji_perhari || 0;
          $('#uangMakanInput').value = d.uang_makan || 0;
          $('#uangAktifInput').value = d.uang_aktif || 60000;
          $('#uangMingguInput').value = d.uang_minggu || 0;
          
          // Set lembur rates from history
          $('#tarifPerHariInput').value = d.lembur_perhari || 0;
          $('#tarifPerJamInput').value = d.lembur_perjam || 0;
          
          // Update formatted displays
          updateMoneyDisplays();
          
          // Trigger preview update
          updatePreview();
        }
      } catch (e) { console.warn('[reloadRateHistory] error:', e); }
    }

    // Toggle visibility of lembur input fields based on type
    function toggleLemburInputs() {
      const type = $('#lemburType').value;
      const fieldTarifPerHari = document.getElementById('fieldTarifPerHari');
      const fieldTarifPerJam = document.getElementById('fieldTarifPerJam');
      const fieldHariLembur = document.getElementById('fieldHariLembur');
      const fieldJamLembur = document.getElementById('fieldJamLembur');
      
      if (type === 'perhari') {
        // Show per hari fields, hide per jam fields
        if (fieldTarifPerHari) fieldTarifPerHari.style.display = 'block';
        if (fieldHariLembur) fieldHariLembur.style.display = 'block';
        if (fieldTarifPerJam) fieldTarifPerJam.style.display = 'none';
        if (fieldJamLembur) fieldJamLembur.style.display = 'none';
      } else {
        // Show per jam fields, hide per hari fields
        if (fieldTarifPerHari) fieldTarifPerHari.style.display = 'none';
        if (fieldHariLembur) fieldHariLembur.style.display = 'none';
        if (fieldTarifPerJam) fieldTarifPerJam.style.display = 'block';
        if (fieldJamLembur) fieldJamLembur.style.display = 'block';
      }
      
      // Update preview after toggling
      try { updatePreview(); } catch(e){}
    }

    // preview helper: updates live preview values in modal with complete breakdown
    function updatePreview() {
      try {
        const hari = Number($('#modalHari').textContent || 0);
        const rate = parseMoneyInput($('#rateInput').value || 0);
        let uangMakan = parseMoneyInput($('#uangMakanInput').value || 0);
        let uangAktif = 0; // Default 0, will be calculated
        const hariLembur = Number($('#hariLemburInput').value || 0);
        const jamLembur = Number($('#jamLemburInput').value || 0);
        const lemburType = $('#lemburType').value;
        const tarifPerHari = Number($('#tarifPerHariInput').value || 0);
        const tarifPerJam = Number($('#tarifPerJamInput').value || 0);
        
        // Uang Minggu: Hanya dihitung jika pegawai kerja di hari Minggu
        const jumlahMingguKerja = window.__jumlahMingguKerja || 0;
        const rateUangMinggu = parseMoneyInput($('#uangMingguInput').value || 0);
        let uangMinggu = jumlahMingguKerja * rateUangMinggu; // 0 jika tidak kerja Minggu
        
        // Auto-calculate Uang Aktif based on hari kerja and periode
        const from = $('#modalStart').value;
        const to = $('#modalEnd').value;
        
        // CRITICAL: Hanya hitung jika hari kerja > 0
        if (from && to && hari > 0) {
          const startDate = new Date(from);
          const endDate = new Date(to);
          const totalDays = Math.floor((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;
          const rateUangAktif = parseMoneyInput($('#uangAktifInput').value || 0);
          
          if (totalDays <= 7) {
            // 1 minggu atau kurang: Minimal 5 hari untuk dapat
            if (hari >= 6) {
              uangAktif = rateUangAktif; // 100%
            } else if (hari == 5) {
              uangAktif = Math.floor(rateUangAktif * 0.5); // 50%
            }
            // else: <5 hari = 0 (sudah default)
          } else {
            // Multi minggu: Minimal rata-rata 5 hari/minggu untuk dapat
            const jumlahMinggu = Math.ceil(totalDays / 7);
            const rataHariPerMinggu = hari / jumlahMinggu;
            
            if (rataHariPerMinggu >= 6) {
              uangAktif = Math.floor(jumlahMinggu * rateUangAktif); // 100% per minggu
            } else if (rataHariPerMinggu >= 5) {
              uangAktif = Math.floor(jumlahMinggu * rateUangAktif * 0.5); // 50% per minggu
            }
            // else: <5 rata-rata = 0 (sudah default)
          }
        }
        // else: hari = 0 atau periode invalid → uangAktif tetap 0
        
        // 1. Gaji pokok
        const gaji_pokok = hari * rate;
        
        // 2. Uang lembur berdasarkan tipe yang dipilih
        let uang_lembur = 0;
        if (lemburType === 'perhari') {
          uang_lembur = hariLembur * tarifPerHari;
        } else {
          uang_lembur = jamLembur * tarifPerJam;
        }

        // 3. Total kotor = gaji_pokok + uang_makan + uang_aktif + uang_lembur + uang_minggu
        const total_kotor = gaji_pokok + uangMakan + uangAktif + uang_lembur + uangMinggu;
        
        // 4. Potongan dan gaji bersih
        const potonganInput = parseMoneyInput($('#hutangInput').value || 0);
        const totalPinjaman = Number(document.querySelector('tr.row-hover[data-user="'+$('#modalUserId').value+'"]')?.dataset?.pinjaman || 0);
        const potApplied = Math.min(potonganInput, totalPinjaman, total_kotor);
        const gaji_bersih = Math.max(0, total_kotor - potApplied);
        const sisaPinjaman = Math.max(0, totalPinjaman - potApplied);

        // Update preview displays
        $('#previewGajiPokok').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(gaji_pokok));
        $('#previewUangMakan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(uangMakan));
        $('#previewUangAktif').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(uangAktif));
        $('#previewUangLembur').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(uang_lembur));
        $('#previewUangMinggu').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(uangMinggu));
        $('#previewTotalKotor').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(total_kotor));
        $('#previewPotongan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(potApplied));
        $('#previewGajiBersih').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(gaji_bersih));
        $('#previewSisaPinjaman').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(sisaPinjaman));
      } catch (e) { console.warn('[updatePreview] error:', e); }
    }

    // wire preview inputs (with guard to prevent double-binding)
    if (!window.__gajiPreviewBound) {
      ['#rateInput','#uangMakanInput','#uangAktifInput','#uangMingguInput','#hutangInput','#hariLemburInput','#jamLemburInput','#tarifPerHariInput','#tarifPerJamInput','#lemburType'].forEach(id => {
        const el = document.querySelector(id);
        if (!el) return;
        el.addEventListener('input', updatePreview);
        el.addEventListener('change', updatePreview);
      });
      
      // Add specific listener for lemburType to toggle visibility
      const lemburTypeEl = document.querySelector('#lemburType');
      if (lemburTypeEl) {
        lemburTypeEl.addEventListener('change', toggleLemburInputs);
      }
      
      window.__gajiPreviewBound = true;
    }

    // show formatted preview below inputs (without changing input values)
    function updateMoneyDisplays(){
      const r = Number(document.querySelector('#rateInput')?.value || 0);
      const um = Number(document.querySelector('#uangMakanInput')?.value || 0);
      const ua = Number(document.querySelector('#uangAktifInput')?.value || 0);
      const ug = Number(document.querySelector('#uangMingguInput')?.value || 0);
      const h = Number(document.querySelector('#hutangInput')?.value || 0);
      const tph = Number(document.querySelector('#tarifPerHariInput')?.value || 0);
      const tpj = Number(document.querySelector('#tarifPerJamInput')?.value || 0);
      const nf = new Intl.NumberFormat('id-ID');
      const setText = (id, val)=>{ const el=document.getElementById(id); if(el) el.textContent = nf.format(Math.max(0, Math.round(val))); };
      setText('rateInputFmt', r);
      setText('uangMakanInputFmt', um);
      setText('uangAktifInputFmt', ua);
      setText('uangMingguInputFmt', ug);
      setText('hutangInputFmt', h);
      setText('tarifPerHariFmt', tph);
      setText('tarifPerJamFmt', tpj);
    }
    
    // Bind money display updates (with guard)
    if (!window.__gajiMoneyDisplayBound) {
      ['#rateInput','#uangMakanInput','#uangAktifInput','#uangMingguInput','#hutangInput','#tarifPerHariInput','#tarifPerJamInput'].forEach(id => {
        const el = document.querySelector(id);
        if (!el) return;
        el.addEventListener('input', ()=>{ updateMoneyDisplays(); updatePreview(); });
        el.addEventListener('change', ()=>{ updateMoneyDisplays(); updatePreview(); });
      });
      window.__gajiMoneyDisplayBound = true;
    }
    // initialize displays once
    updateMoneyDisplays();

    // change label & helper text when lemburType changes (with guard)
    const lemburTypeSel = document.querySelector('#lemburType');
    if (lemburTypeSel && !lemburTypeSel.dataset.bound) {
      lemburTypeSel.addEventListener('change', () => {
        const type = lemburTypeSel.value;
        const fieldTarifPerHari = document.getElementById('fieldTarifPerHari');
        const fieldTarifPerJam = document.getElementById('fieldTarifPerJam');
        const fieldHari = document.getElementById('fieldHariLembur');
        const fieldJam = document.getElementById('fieldJamLembur');
        
        if (type === 'perhari') {
          if (fieldTarifPerHari) fieldTarifPerHari.style.display = 'block';
          if (fieldTarifPerJam) fieldTarifPerJam.style.display = 'none';
          if (fieldHari) fieldHari.style.display = 'block';
          if (fieldJam) fieldJam.style.display = 'none';
        } else {
          if (fieldTarifPerHari) fieldTarifPerHari.style.display = 'none';
          if (fieldTarifPerJam) fieldTarifPerJam.style.display = 'block';
          if (fieldHari) fieldHari.style.display = 'none';
          if (fieldJam) fieldJam.style.display = 'block';
        }
        updatePreview();
      });
      lemburTypeSel.dataset.bound = '1';
      // initialize field visibility at modal open
      setTimeout(() => {
        const event = new Event('change');
        lemburTypeSel.dispatchEvent(event);
      }, 0);
    }

    // Save draft (with guard)
    const btnSaveDraft = $('#btnSaveDraft');
    if (btnSaveDraft && !btnSaveDraft.dataset.bound) {
      btnSaveDraft.addEventListener('click', async () => {
      const user_id = $('#modalUserId').value;
      const tanggal_mulai = $('#modalStart').value;
      const tanggal_selesai = $('#modalEnd').value;
      const gaji_perhari = Number($('#rateInput').value || 0);
      const uang_makan = Number($('#uangMakanInput').value || 0);
      const uang_aktif = Number($('#uangAktifInput').value || 0);
      const uang_minggu = Number($('#uangMingguInput').value || 0);
      const potongan = Number($('#hutangInput').value || 0);
      const lembur_type = $('#lemburType').value || 'perhari';
      const lembur_perhari = Number($('#tarifPerHariInput').value || 0);
      const lembur_perjam = Number($('#tarifPerJamInput').value || 0);
      const hariLembur = Number($('#hariLemburInput').value || 0);
      const jamLembur = Number($('#jamLemburInput').value || 0);
      
      
      if (!user_id || !tanggal_mulai || !tanggal_selesai) return alert('Data tidak lengkap');
      
      try {
        const res = await fetch(`{{ url('/api/gaji/save-draft') }}`, {
          method: 'POST',
          headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With':'fetch' },
          body: JSON.stringify({ 
            user_id, tanggal_mulai, tanggal_selesai, 
            gaji_perhari, uang_makan, uang_aktif, uang_minggu,
            potongan, 
            lembur_type, lembur_perhari, lembur_perjam,
            hari_lembur: hariLembur, jam_lembur: jamLembur 
          })
        });
        const j = await res.json();
        if (!j.success) throw new Error(j.message || 'Gagal');
        if (window.showToast) { showToast('Draft tersimpan', 'success'); } else { alert('Draft tersimpan'); }
        closePayrollModal();
        loadRangeData();
        reloadRateHistory(user_id);
      } catch (e) {
        console.error(e); alert('Gagal menyimpan draft: '+e.message);
      }
      });
      btnSaveDraft.dataset.bound = '1';
    }

    // Export Excel (with guard)
    if (btnExport && !btnExport.dataset.bound) {
      btnExport.addEventListener('click', () => {
        const from = dateFrom.value;
        const to = dateTo.value;
        if (!from || !to) {
          alert('Pilih rentang tanggal dulu.');
          return;
        }
        const qs = new URLSearchParams({ tanggal_mulai: from, tanggal_selesai: to });
        window.open(`{{ url('/api/gaji/export') }}?${qs.toString()}`, '_blank');
      });
      btnExport.dataset.bound = '1';
    }

    // Pay (with guard)
    const btnPay = $('#btnPay');
    if (btnPay && !btnPay.dataset.bound) {
      btnPay.addEventListener('click', async () => {
      const user_id = $('#modalUserId').value;
      const tanggal_mulai = $('#modalStart').value;
      const tanggal_selesai = $('#modalEnd').value;
      const gaji_perhari = Number($('#rateInput').value || 0);
      const uang_makan = Number($('#uangMakanInput').value || 0);
      const uang_aktif = Number($('#uangAktifInput').value || 0);
      const uang_minggu = Number($('#uangMingguInput').value || 0);
      const potongan = Number($('#hutangInput').value || 0);
      const lembur_type = $('#lemburType').value || 'perhari';
      const lembur_perhari = Number($('#tarifPerHariInput').value || 0);
      const lembur_perjam = Number($('#tarifPerJamInput').value || 0);
      const hariLembur = Number($('#hariLemburInput').value || 0);
      const jamLembur = Number($('#jamLemburInput').value || 0);
      
      
      const confirmOk = await uiConfirmPay();
      if (!confirmOk) return;
      
      try {
        const res = await fetch(`{{ url('/api/gaji/pay') }}`, {
          method: 'POST',
          headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With':'fetch' },
          body: JSON.stringify({ 
            user_id, tanggal_mulai, tanggal_selesai, 
            gaji_perhari, uang_makan, uang_aktif, uang_minggu,
            potongan, 
            lembur_type, lembur_perhari, lembur_perjam,
            hari_lembur: hariLembur, jam_lembur: jamLembur 
          })
        });
        const j = await res.json();
        if (!j.success) throw new Error(j.message || 'Gagal');
        if (window.showToast) { showToast('Gaji berhasil dibayar', 'success'); } else { alert('Gaji berhasil dibayar'); }
        closePayrollModal();
        loadRangeData();
        reloadRateHistory(user_id);
      } catch (e) {
        console.error(e);
        if (window.showToast) { showToast('Gagal membayar: '+e.message, 'error'); } else { alert('Gagal membayar: '+e.message); }
      }
      });
      btnPay.dataset.bound = '1';
    }

    // inputs wiring (with guards)
    if (!window.__gajiInputsBound) {
      [dateFrom, dateTo, selDiv].forEach(el => {
        if (el) el.addEventListener('change', () => { loadRangeDataDebounced(); });
      });
      if (q) q.addEventListener('keyup', e => { if (e.key === 'Enter') loadRangeDataDebounced(); });
      if (btnReset) btnReset.addEventListener('click', ()=>{ selDiv.value=''; q.value=''; dateFrom.value=''; dateTo.value=''; loadRangeData(); });
      window.__gajiInputsBound = true;
    }

    // Also listen to custom picker event for robustness
    if (!window.__gajiRangeEvtBound) {
      document.addEventListener('gaji:range-changed', (e) => {
        try { loadRangeDataDebounced(); } catch(_) {}
      });
      window.__gajiRangeEvtBound = true;
    }

    // Overlap modal functions
    function showOverlapModal(overlapData, userId, origFrom, origTo) {
      const modal = document.getElementById('overlapModal');
      const msgDiv = document.getElementById('overlapMessage');
      const suggestStart = document.getElementById('suggestStart');
      const suggestEnd = document.getElementById('suggestEnd');

      const overlap = overlapData.overlap;
      const suggestion = overlapData.suggestion;

      // Format dates for display
      const formatDate = (dateStr) => {
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
      };

      msgDiv.innerHTML = `
        <strong>Periode yang Anda pilih (${formatDate(origFrom)} s/d ${formatDate(origTo)}) 
        overlap dengan periode yang sudah dibayar:</strong><br>
        <div style="margin-top:8px;padding-left:16px;">
          📅 ${formatDate(overlap.tanggal_mulai)} s/d ${formatDate(overlap.tanggal_selesai)}
        </div>
      `;

      suggestStart.value = suggestion.tanggal_mulai;
      suggestEnd.value = suggestion.tanggal_selesai;

      // Store context for suggestion button
      modal.dataset.userId = userId;
      modal.dataset.suggestStart = suggestion.tanggal_mulai;
      modal.dataset.suggestEnd = suggestion.tanggal_selesai;

      // Mount overlap modal at body root to guarantee full-screen coverage
      if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
      }
      modal.style.display = 'flex';
    }

    // Use suggestion button (with guard)
    const btnUseSuggestion = document.getElementById('btnUseSuggestion');
    if (btnUseSuggestion && !btnUseSuggestion.dataset.bound) {
      btnUseSuggestion.addEventListener('click', () => {
        const modal = document.getElementById('overlapModal');
        const userId = modal.dataset.userId;
        const newFrom = modal.dataset.suggestStart;
        const newTo = modal.dataset.suggestEnd;

        // Close overlap modal
        modal.style.display = 'none';

        // Update date inputs
        dateFrom.value = newFrom;
        dateTo.value = newTo;

        // Reload data with new dates
        loadRangeData().then(() => {
          // Find the row for this user and trigger modal open
          const userRow = document.querySelector(`tr[data-user="${userId}"]`);
          if (userRow) {
            const btn = userRow.querySelector('.btn-arrow');
            if (btn) btn.click();
          }
        });
      });
      btnUseSuggestion.dataset.bound = '1';
    }

    // Cancel overlap modal (with guard)
    const btnCancelOverlap = document.getElementById('btnCancelOverlap');
    if (btnCancelOverlap && !btnCancelOverlap.dataset.bound) {
      btnCancelOverlap.addEventListener('click', () => {
        document.getElementById('overlapModal').style.display = 'none';
      });
      btnCancelOverlap.dataset.bound = '1';
    }

    // Initial auto-week selection based on last attendance week
    async function initAutoWeek() {
      console.log('[GAJI] initAutoWeek called, dateFrom:', dateFrom.value, 'dateTo:', dateTo.value);
      if (!dateFrom.value || !dateTo.value) {
        try {
          console.log('[GAJI] Fetching last week from API...');
          const r = await fetch(`{{ url('/api/gaji/last-week') }}`, { headers: { 'X-Requested-With':'fetch' } });
          console.log('[GAJI] API response status:', r.status);
          if (r.ok) {
            const j = await r.json();
            console.log('[GAJI] API response data:', j);
            if (j.success && j.data) {
              dateFrom.value = j.data.tanggal_mulai;
              dateTo.value = j.data.tanggal_selesai;
              console.log('[GAJI] Date range set:', dateFrom.value, 'to', dateTo.value);
              // Update label
              const span = document.querySelector('#dateRangeDisplay span');
              const sd = new Date(dateFrom.value);
              const ed = new Date(dateTo.value);
              if (span) span.textContent = `${sd.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})} — ${ed.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'})}`;
              // Initialize / refresh picker AFTER values set so it reflects preset range
              try { if (typeof window.initModernRangePicker === 'function') window.initModernRangePicker(); } catch(e){ console.warn('picker init (autoWeek) fail', e); }
            }
          }
        } catch(e) {
          console.warn('[GAJI] Gagal ambil minggu terakhir, fallback ke default bulan', e);
        }
      } else {
        console.log('[GAJI] Date range already set, using existing values');
        // Already have range (e.g. navigation back); ensure picker sees it
        try { if (typeof window.initModernRangePicker === 'function') window.initModernRangePicker(); } catch(e){ /* ignore */ }
      }
      console.log('[GAJI] Calling loadRangeData...');
      await loadRangeData();
      console.log('[GAJI] loadRangeData completed');
    }

    // Jalankan segera (tanpa menunggu DOMContentLoaded karena elemen sudah ada)
    initAutoWeek().catch(e => console.error('[GAJI] initAutoWeek error:', e));

    } // end initGajiPage

    // Initialize on both hard load and SPA navigation
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initGajiPage);
    } else {
      // DOM already ready (SPA navigation or deferred script)
      setTimeout(initGajiPage, 0);
    }
    
    // Also listen for SPA page-loaded event to re-init after navigation
    if (!window.__gajiSpaListenerBound) {
      document.addEventListener('spa:page-loaded', function(e) {
        if (location.pathname.includes('/gaji')) {
          // Debounce repeated events (initial+forced) and multiple listeners
          clearTimeout(window.__gajiSpaTimer);
          window.__gajiSpaTimer = setTimeout(initGajiPage, 150);
        }
      });
      window.__gajiSpaListenerBound = true;
    }

  })();
</script>
@endsection
