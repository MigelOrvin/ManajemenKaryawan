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
  z-index: 999;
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

/* ===== ATTENDANCE DETAIL MODAL ===== */
.attendance-backdrop {
  position: fixed;
  inset: 0;
  z-index: 1050;
  display: none;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(8px);
  background: rgba(0, 0, 0, .15);
  animation: fadeIn 250ms cubic-bezier(.2, .9, .2, 1) forwards;
}

.attendance-backdrop.show {
  display: flex;
}

.attendance-backdrop.hide {
  animation: fadeOut 250ms cubic-bezier(.2, .9, .2, 1) forwards;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes fadeOut {
  from { opacity: 1; }
  to { opacity: 0; }
}

.attendance-modal {
  width: min(480px, 95vw);
  border-radius: 20px;
  background: var(--card);
  border: 1px solid var(--border);
  box-shadow: 0 20px 60px rgba(2, 6, 23, .18);
  overflow: hidden;
  animation: popIn 350ms cubic-bezier(.2, .9, .2, 1) forwards;
}

.attendance-backdrop.hide .attendance-modal {
  animation: popOut 250ms cubic-bezier(.2, .9, .2, 1) forwards;
}

@keyframes popIn {
  from {
    opacity: 0;
    transform: scale(.92);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes popOut {
  from {
    opacity: 1;
    transform: scale(1);
  }
  to {
    opacity: 0;
    transform: scale(.92);
  }
}

.attendance-header {
  padding: 18px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid var(--border);
  background: linear-gradient(135deg, rgba(92, 169, 255, .05), rgba(176, 142, 252, .05));
}

.attendance-title {
  font-weight: 800;
  font-size: 1.15rem;
  letter-spacing: -0.3px;
}

.attendance-subtitle {
  font-size: 0.9rem;
  opacity: .75;
  margin-top: 2px;
}

.attendance-close {
  border: 1px solid var(--border);
  background: linear-gradient(135deg, rgba(127, 132, 156, .10), rgba(127, 132, 156, .06));
  border-radius: 12px;
  width: 40px;
  height: 40px;
  display: grid;
  place-items: center;
  cursor: pointer;
  transition: all 200ms ease;
}

.attendance-close:hover {
  background: linear-gradient(135deg, rgba(127, 132, 156, .15), rgba(127, 132, 156, .10));
  transform: rotate(90deg);
}

.attendance-body {
  padding: 24px 20px;
}

.calendar-container {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.calendar-title {
  text-align: center;
  font-weight: 700;
  font-size: 1.05rem;
  margin-bottom: 8px;
  letter-spacing: -0.2px;
}

.calendar-days-header {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 8px;
  margin-bottom: 12px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--border);
}

.calendar-day-name {
  text-align: center;
  font-weight: 700;
  font-size: 0.9rem;
  padding: 8px 0;
  opacity: .85;
  letter-spacing: 0.3px;
}

.calendar-dates {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 10px;
}

.calendar-date {
  aspect-ratio: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 12px;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: default;
  position: relative;
  border: 1px solid transparent;
  transition: all 250ms cubic-bezier(.2, .9, .2, 1);
}

/* Empty date (other month) */
.calendar-date.empty {
  opacity: 0;
  pointer-events: none;
}

/* No attendance record */
.calendar-date.no-attend {
  color: var(--text);
  opacity: .5;
  background: rgba(127, 132, 156, .04);
}

/* Sunday without attendance */
.calendar-date.sunday {
  color: #ef4444;
  font-weight: 700;
  opacity: .8;
}

/* Full attendance (has jam_masuk and jam_keluar) */
.calendar-date.full-attend {
  background: linear-gradient(135deg, var(--grad1), var(--grad2));
  color: #fff;
  box-shadow: 0 6px 16px rgba(92, 169, 255, .25);
  border: 1px solid rgba(255, 255, 255, .2);
  font-weight: 700;
}

/* Only 1 absence (partial/anomali) */
.calendar-date.partial-attend {
  background: linear-gradient(135deg, #fcd34d, #fbbf24);
  color: #0b0e14;
  box-shadow: 0 6px 16px rgba(252, 211, 77, .25);
  border: 1px solid rgba(255, 255, 255, .3);
  font-weight: 700;
}

.calendar-date:not(.empty):hover {
  transform: translateY(-3px);
}

.calendar-date.full-attend:hover,
.calendar-date.partial-attend:hover {
  box-shadow: 0 10px 24px rgba(92, 169, 255, .4);
}

.calendar-date.partial-attend:hover {
  box-shadow: 0 10px 24px rgba(252, 211, 77, .35);
}

.calendar-date-tooltip {
  position: fixed;
  background: rgba(0, 0, 0, .92);
  color: #fff;
  padding: 8px 12px;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 500;
  white-space: nowrap;
  pointer-events: none;
  opacity: 0;
  visibility: hidden;
  transition: all 200ms ease;
  z-index: 2000;
  box-shadow: 0 4px 12px rgba(0, 0, 0, .3);
  border: 1px solid rgba(255, 255, 255, .1);
}

/* Indikator telat/pulang cepat di pojok kanan atas */
.calendar-date-indicator {
  position: absolute;
  top: 3px;
  right: 3px;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  z-index: 1;
}

/* Indikator hanya telat (merah) */
.calendar-date-indicator.telat-only {
  background: #ef4444;
}

/* Indikator hanya pulang cepat (ungu) */
.calendar-date-indicator.cepat-only {
  background: #a855f7;
}

/* Indikator telat DAN pulang cepat (setengah merah setengah ungu) */
.calendar-date-indicator.telat-cepat {
  background: linear-gradient(90deg, #ef4444 0%, #ef4444 50%, #a855f7 50%, #a855f7 100%);
}

.btn-detail-arrow {
  background: transparent;
  border: none;
  color: var(--text);
  padding: 4px 8px;
  font-size: 1.2rem;
  cursor: pointer;
  border-radius: 8px;
  transition: all 200ms ease;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 36px;
  min-height: 36px;
}

.btn-detail-arrow:hover {
  background: rgba(92, 169, 255, .15);
  color: var(--grad1);
  transform: scale(1.1);
}

.attendance-footer {
  padding: 16px 20px;
  border-top: 1px solid var(--border);
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.stat-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 10px;
  font-size: 0.85rem;
  font-weight: 600;
  white-space: nowrap;
}

.stat-badge.stat-late {
  background: rgba(244, 63, 94, .15);
  color: #f43f5e;
  border: 1px solid rgba(244, 63, 94, .3);
}

.stat-badge.stat-early {
  background: rgba(168, 85, 247, .15);
  color: #a855f7;
  border: 1px solid rgba(168, 85, 247, .3);
}

.stat-badge.stat-good {
  background: rgba(34, 197, 94, .15);
  color: #22c55e;
  border: 1px solid rgba(34, 197, 94, .3);
}

.stat-icon {
  font-size: 1rem;
}

/* ===== EXPORT MODAL STYLES ===== */
.export-option-btn {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 18px 20px;
  border: 2px solid var(--border);
  border-radius: 16px;
  background: linear-gradient(135deg, rgba(127, 132, 156, .06), rgba(127, 132, 156, .02));
  cursor: pointer;
  transition: all 300ms cubic-bezier(.2, .9, .2, 1);
  width: 100%;
  text-align: left;
}

.export-option-btn:hover {
  border-color: var(--grad1);
  background: linear-gradient(135deg, rgba(92, 169, 255, .12), rgba(176, 142, 252, .08));
  transform: translateY(-3px);
  box-shadow: 0 12px 28px rgba(92, 169, 255, .2);
}

.export-icon {
  flex-shrink: 0;
  width: 60px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 14px;
  background: rgba(255, 255, 255, .5);
}

[data-theme="dark"] .export-icon {
  background: rgba(17, 21, 32, .6);
}

.export-format-title {
  font-weight: 700;
  font-size: 1.05rem;
  margin-bottom: 4px;
}

.export-format-desc {
  font-size: 0.875rem;
  opacity: .75;
}

[data-theme="light"] .export-format-title {
  color: #0f172a;
}

[data-theme="dark"] .export-format-title {
  color: #e2e8f0;
}

[data-theme="light"] .export-format-desc {
  color: #475569;
}

[data-theme="dark"] .export-format-desc {
  color: #cbd5e1;
}

  /* Export Info Alert */
  .export-info-alert {
    border-radius: 12px;
  }

  [data-theme="light"] .export-info-alert {
    background: rgba(13, 110, 253, .08);
    border: 1px solid rgba(13, 110, 253, .2);
    color: #084298;
  }

  [data-theme="dark"] .export-info-alert {
    background: rgba(92, 169, 255, .15);
    border: 1px solid rgba(92, 169, 255, .35);
    color: #a8d1ff;
  }

  [data-theme="dark"] .export-info-alert strong {
    color: #5ca9ff;
  }

/* ===== CONFLICT RESOLUTION MODAL ===== */
.conflict-card {
  padding: 18px 20px;
  border-radius: 16px;
  border: 2px solid var(--border);
  background: linear-gradient(135deg, rgba(127, 132, 156, .06), rgba(127, 132, 156, .02));
  margin-bottom: 16px;
  transition: all 250ms cubic-bezier(.2, .9, .2, 1);
}

.conflict-card:hover {
  border-color: var(--grad1);
  background: linear-gradient(135deg, rgba(92, 169, 255, .08), rgba(176, 142, 252, .04));
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(92, 169, 255, .15);
}

.conflict-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}

.conflict-name {
  font-weight: 800;
  font-size: 1.05rem;
  letter-spacing: -0.2px;
}

.conflict-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 8px;
  font-size: 0.8rem;
  font-weight: 700;
  background: rgba(244, 63, 94, .15);
  color: #f43f5e;
  border: 1px solid rgba(244, 63, 94, .3);
}

.conflict-info {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-bottom: 16px;
}

@media (max-width: 640px) {
  .conflict-info {
    grid-template-columns: 1fr;
  }
}

.conflict-info-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.conflict-info-label {
  font-size: 0.8rem;
  font-weight: 600;
  opacity: .75;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.conflict-info-value {
  font-weight: 700;
  font-size: 0.95rem;
}

.conflict-uid-compare {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px;
  border-radius: 12px;
  background: rgba(127, 132, 156, .08);
  margin-bottom: 16px;
}

.conflict-uid-box {
  flex: 1;
  text-align: center;
}

.conflict-uid-label {
  font-size: 0.75rem;
  font-weight: 600;
  opacity: .7;
  margin-bottom: 4px;
}

.conflict-uid-value {
  font-weight: 800;
  font-size: 1.1rem;
  font-family: 'Courier New', monospace;
  color: var(--grad1);
}

.conflict-arrow {
  font-size: 1.5rem;
  opacity: .6;
}

.conflict-choices {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}

@media (max-width: 640px) {
  .conflict-choices {
    grid-template-columns: 1fr;
  }
}

.conflict-choice {
  position: relative;
}

.conflict-choice input[type="radio"] {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.conflict-choice-label {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 16px 12px;
  border-radius: 12px;
  border: 2px solid var(--border);
  background: rgba(255, 255, 255, .3);
  cursor: pointer;
  transition: all 250ms cubic-bezier(.2, .9, .2, 1);
  text-align: center;
}

[data-theme="dark"] .conflict-choice-label {
  background: rgba(17, 21, 32, .4);
}

.conflict-choice-label:hover {
  border-color: var(--grad1);
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(92, 169, 255, .2);
}

.conflict-choice input:checked + .conflict-choice-label {
  border-color: var(--grad1);
  background: linear-gradient(135deg, rgba(92, 169, 255, .15), rgba(176, 142, 252, .10));
  box-shadow: 0 6px 16px rgba(92, 169, 255, .25);
}

.conflict-choice-icon {
  font-size: 2rem;
}

.conflict-choice-title {
  font-weight: 700;
  font-size: 0.95rem;
  margin-bottom: 4px;
}

.conflict-choice-desc {
  font-size: 0.8rem;
  opacity: .75;
}

.conflict-warning {
  display: flex;
  align-items: start;
  gap: 10px;
  padding: 12px 14px;
  border-radius: 12px;
  background: rgba(245, 158, 11, .12);
  border: 1px solid rgba(245, 158, 11, .3);
  color: #d97706;
  font-size: 0.85rem;
  margin-bottom: 20px;
}

[data-theme="dark"] .conflict-warning {
  background: rgba(251, 191, 36, .15);
  color: #fbbf24;
}

.conflict-warning-icon {
  font-size: 1.2rem;
  margin-top: 2px;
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
          <input id="q" type="text" class="form-control" placeholder="Nama">
        </div>
      </div>
      <div class="col-6 col-md-1">
        <button id="btnReset" class="btn btn-outline-secondary w-100" type="button" title="Reset">
          <i class="bi bi-arrow-counterclockwise"></i>
        </button>
      </div>
      <div class="col-6 col-md-auto ms-md-auto d-flex justify-content-md-end">
        <button id="btnExport" class="btn btn-grad d-inline-flex align-items-center gap-2" type="button" title="Export Data">
          <i class="bi bi-file-earmark-arrow-down"></i>
          <span>Export</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ===== Summary Chips ===== -->
  <div class="glass-card p-3 mb-3">
    <div class="chips-grid d-grid gap-2">
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-person-check"></i><span class="chip-title">Rata² Hadir</span></div>
        <div class="chip-value" id="vHadir">0</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-person-x"></i><span class="chip-title">Rata² Tidak Hadir</span></div>
        <div class="chip-value" id="vTidak">0</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-activity"></i><span class="chip-title">Rata² Kehadiran</span></div>
        <div class="chip-value" id="vPersen">0%</div>
      </div>
      <div class="chip">
        <div class="d-flex align-items-center gap-2"><i class="bi bi-people"></i><span class="chip-title">Total Pegawai</span></div>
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

  <!-- ===== EXPORT FORMAT MODAL TEMPLATE ===== -->
  <div id="exportPortal" style="display:none;">
    <div class="import-backdrop">
      <div class="import-modal" role="dialog" aria-modal="true">
        <div class="import-header">
          <div class="import-title">Export Laporan Absensi</div>
          <button class="import-close" id="exportCloseBtn" type="button" title="Tutup" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="import-body">
          <p class="mb-3 hc-muted">Pilih format file untuk export data absensi:</p>
          
          <div class="d-grid gap-3">
            <button class="export-option-btn" data-format="pdf">
              <div class="export-icon">
                <i class="bi bi-file-earmark-pdf" style="color:#dc3545;font-size:2rem;"></i>
              </div>
              <div>
                <div class="export-format-title">PDF Document</div>
                <div class="export-format-desc">Siap cetak di kertas A4, landscape format</div>
              </div>
            </button>

            <button class="export-option-btn" data-format="excel">
              <div class="export-icon">
                <i class="bi bi-file-earmark-spreadsheet" style="color:#198754;font-size:2rem;"></i>
              </div>
              <div>
                <div class="export-format-title">Excel Spreadsheet</div>
                <div class="export-format-desc">Format .xlsx untuk diedit lebih lanjut</div>
              </div>
            </button>
          </div>

          <div class="mt-3">
            <div class="alert alert-info d-flex align-items-start gap-2 mb-0 export-info-alert">
              <i class="bi bi-info-circle mt-1"></i>
              <div class="small">
                <strong>Info:</strong> Export akan menggunakan filter yang sedang aktif (rentang tanggal, divisi, pencarian)
              </div>
            </div>
          </div>
        </div>
        <div class="import-footer">
          <button class="btn btn-outline-secondary" id="exportCancelBtn">Batal</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== ATTENDANCE DETAIL MODAL TEMPLATE ===== -->
  <div id="attendancePortal" style="display:none;">
    <div class="attendance-backdrop">
      <div class="attendance-modal" role="dialog" aria-modal="true">
        <div class="attendance-header">
          <div>
            <div class="attendance-title" id="attendanceEmployeeName">-</div>
            <div class="attendance-subtitle" id="attendanceEmployeeMonth">-</div>
          </div>
          <button class="attendance-close" id="attendanceCloseBtn" type="button" title="Tutup" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="attendance-body">
          <div class="calendar-container">
            <div class="calendar-title" id="attendanceCalendarTitle">Kalender Absensi</div>
            <div class="calendar-days-header">
              <div class="calendar-day-name">Minggu</div>
              <div class="calendar-day-name">Senin</div>
              <div class="calendar-day-name">Selasa</div>
              <div class="calendar-day-name">Rabu</div>
              <div class="calendar-day-name">Kamis</div>
              <div class="calendar-day-name">Jumat</div>
              <div class="calendar-day-name">Sabtu</div>
            </div>
            <div class="calendar-dates" id="attendanceCalendarDates">
              <!-- Calendar cells will be populated by JavaScript -->
            </div>
          </div>
        </div>
        <div class="attendance-footer" id="attendanceFooter">
          <!-- Stats will be populated by JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <!-- ===== CONFLICT RESOLUTION MODAL TEMPLATE ===== -->
  <div id="conflictPortal" style="display:none;">
    <div class="import-backdrop">
      <div class="import-modal" role="dialog" aria-modal="true" style="max-width: 680px;">
        <div class="import-header">
          <div>
            <div class="import-title">⚠️ Deteksi Konflik UID</div>
            <div class="attendance-subtitle" style="margin-top: 4px;">Pegawai dengan nama sama tapi UID berbeda ditemukan</div>
          </div>
          <button class="import-close" id="conflictCloseBtn" type="button" title="Tutup" aria-label="Tutup">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="import-body" style="max-height: 60vh; overflow-y: auto;">
          <div class="conflict-warning">
            <i class="bi bi-exclamation-triangle-fill conflict-warning-icon"></i>
            <div>
              <strong>Perhatian!</strong> Ditemukan pegawai yang sudah tidak aktif dengan nama & departemen sama persis, tapi UID mesin fingerprint berbeda. Kemungkinan ini <strong>bug mesin fingerprint</strong> atau benar-benar <strong>orang berbeda</strong>. Silakan pilih tindakan untuk setiap kasus di bawah.
            </div>
          </div>
          
          <div id="conflictList">
            <!-- Conflict cards will be populated by JavaScript -->
          </div>
        </div>
        <div class="import-footer">
          <button class="btn btn-outline-secondary" id="conflictCancelBtn">Batal</button>
          <button class="btn btn-grad" id="conflictConfirmBtn">
            <i class="bi bi-check-circle"></i> Konfirmasi & Lanjutkan
          </button>
        </div>
      </div>
    </div>
  </div>
<!-- Script moved inline; section ends after script -->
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
    // === Global Toast Utility (moved out of import modal scope so conflict resolution can use it) ===
    if (!window.showToast) {
      window.showToast = function (m) {
        var el = document.querySelector('.toast-mini');
        if (!el) {
          el = document.createElement('div');
          el.className = 'toast-mini';
          el.innerHTML = '<i class="bi bi-info-circle"></i><span id="toastMsg"></span>';
          document.body.appendChild(el);
        }
        el.querySelector('#toastMsg').textContent = m;
        el.classList.add('show');
        setTimeout(function () { el.classList.remove('show'); }, 2400);
      };
    }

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
      
      // Get current year/month from date inputs
      const getCurrentYearMonth = () => {
        const df = new Date(dateFrom.value || new Date());
        return { year: df.getFullYear(), month: df.getMonth() + 1 };
      };
      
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
        
        const { year, month } = getCurrentYearMonth();
        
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
  <td class="text-center">
    <button class="btn btn-sm btn-detail-arrow" data-user-id="${r.user_id}" data-year="${year}" data-month="${month}" title="Detail Absensi">
      <i class="bi bi-chevron-right"></i>
    </button>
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
          gridBody.innerHTML = `<tr><td colspan="9" class="text-center text-warning py-4">Rentang tanggal tidak valid.</td></tr>`;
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
          chips.hadir.textContent = Math.round(safeNum(sum?.rata_rata_hadir));
          chips.tidak.textContent = Math.round(safeNum(sum?.rata_rata_tidak_hadir));
          chips.persen.textContent = safeNum(sum?.rata_rata_persen_kehadiran).toFixed(1) + "%";
          chips.pegawai.textContent = safeNum(sum?.total_pegawai);
          gridBody.innerHTML = (!rows?.length) ? `<tr><td colspan="9" class="text-center py-4">Tidak ada data pada periode ini.</td></tr>` :
            rows.map(renderRow).join("");
        } catch (e) {
          if (e?.name === "AbortError") return;
          console.error(e);
          gridBody.innerHTML = `<tr><td colspan="9" class="text-center text-danger py-4">Gagal memuat data (${e.message})</td></tr>`;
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
        const showToast = window.showToast; // use global version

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
            const fd = new FormData();
            fd.append('_token', csrfToken);
            filesQueue.forEach(f => fd.append('files[]', f, f.name));

            statusText.textContent = `Memproses ${filesQueue.length} file...`;
            const res = await fetch(`{{ route('import.store') }}`, {
              method: 'POST',
              body: fd,
              headers: {
                'X-Requested-With': 'fetch'
              }
            });

            if (!res.ok) throw new Error(`Gagal import: ${res.statusText}`);
            
            const result = await res.json();

            if (result.status === 'conflicts_detected') {
              // 🔥 CONFLICTS DETECTED! Show conflict resolution modal
              progressBar.style.width = "100%";
              statusText.textContent = "Menunggu konfirmasi...";
              
              setTimeout(() => {
                window.__ModalPortal.unmount();
                showConflictModal(result.conflicts, result.summary);
              }, 800);
              
            } else if (result.status === 'success') {
              // No conflicts, import success
              progressBar.style.width = "100%";
              statusText.textContent = "Import berhasil ✅";
              showToast("Import berhasil!");
              setTimeout(() => {
                window.__ModalPortal.unmount();
                progressBar.style.width = "0%";
                statusText.textContent = "";
                loadAll(); // Reload data
              }, 1300);
            } else {
              throw new Error(result.message || 'Import gagal');
            }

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

      /* ===== EXPORT via PORTAL ===== */
      const btnExport = $("#btnExport");
      const exportPortalTpl = $("#exportPortal");

      btnExport?.addEventListener("click", () => {
        if (!window.__ModalPortal) {
          console.warn("ModalPortal belum siap");
          return;
        }
        
        // Mount export modal using ModalPortal
        window.__ModalPortal.mount(exportPortalTpl.innerHTML);
        
        const modalRoot = document.getElementById('modalRoot');
        modalRoot?.querySelector('.import-backdrop')?.classList.add('show');

        setTimeout(() => {
          const rootReady = document.getElementById('modalRoot');
          if (rootReady) window.__ModalPortal.show();
        }, 80);

        const root = document.querySelector("#modalRoot");
        const btnCloseExport = root.querySelector("#exportCloseBtn");
        const btnCancelExport = root.querySelector("#exportCancelBtn");
        const exportOptions = root.querySelectorAll(".export-option-btn");

        // Close handlers
        btnCloseExport?.addEventListener('click', () => {
          root?.querySelector('.import-backdrop')?.classList.remove('show');
          window.__ModalPortal.unmount();
        });

        btnCancelExport?.addEventListener('click', () => {
          root?.querySelector('.import-backdrop')?.classList.remove('show');
          window.__ModalPortal.unmount();
        });

        // Export format selection
        exportOptions.forEach(btn => {
          btn.addEventListener('click', async () => {
            const format = btn.dataset.format;
            
            // Build query params with current filters
            const qs = new URLSearchParams({
              from: dateFrom.value,
              to: dateTo.value,
              divisi: selDiv.value,
              q: q.value,
              format: format
            });

            // Show loading state
            btn.disabled = true;
            btn.innerHTML = `
              <div class="export-icon">
                <div class="spinner-border spinner-border-sm" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>
              <div>
                <div class="export-format-title">Generating ${format.toUpperCase()}...</div>
                <div class="export-format-desc">Mohon tunggu sebentar</div>
              </div>
            `;

            try {
              // Trigger download using invisible link (prevent page navigation)
              const url = `{{ url('/absensi/export') }}?${qs}`;
              
              const downloadLink = document.createElement('a');
              downloadLink.href = url;
              downloadLink.download = ''; // Browser will use filename from Content-Disposition header
              downloadLink.style.display = 'none';
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);
              
              // Close modal after short delay
              setTimeout(() => {
                root?.querySelector('.import-backdrop')?.classList.remove('show');
                window.__ModalPortal.unmount();
              }, 800);

            } catch (err) {
              console.error(err);
              alert('Gagal export: ' + (err.message || 'Unknown error'));
              btn.disabled = false;
            }
          });
        });
      });

      document.addEventListener('spa:page-loaded', function(e) {
        if (!e.detail?.url?.includes('/absen')) {
          window.__ModalPortal?.unmount?.();
        }
      });
      // Pastikan modalRoot aktif setiap kali halaman absensi diload ulang oleh SPA
      document.addEventListener('spa:page-loaded', (e) => {
        if (e.detail?.url?.includes('/absen')) {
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
      if (location.pathname.includes('/absen')) {
        initAbsensiPage();
        initModernRangePicker();
      }
    });

    // Jalankan ulang setiap kali navigasi SPA ke /absen
    document.addEventListener('spa:page-loaded', (e) => {
      if (e.detail?.url?.includes('/absen')) {
        // Pastikan portal root sudah ada
        if (!document.getElementById('modalRoot')) {
          const div = document.createElement('div');
          div.id = 'modalRoot';
          div.className = 'modal-root';
          document.body.appendChild(div);
        }
        setTimeout(() => {
          initAbsensiPage();
          initModernRangePicker();
        }, 120);
      }
    });

    // Tambahkan fallback untuk jaga-jaga load event
    window.addEventListener('load', () => {
      if (location.pathname.includes('/absen')) {
        initAbsensiPage();
        initModernRangePicker();
      }
    });


    function initModernRangePicker() {
      const field = document.querySelector("#dateRangeDisplay");
      const modal = document.querySelector("#calendarModal");
      const fromInput = document.querySelector("#dateFrom");
      const toInput = document.querySelector("#dateTo");

      // Safety check: if elements don't exist, exit early
      if (!field || !modal || !fromInput || !toInput) {
        console.warn("Date picker elements not found, skipping initialization");
        return;
      }

      // Prevent duplicate initialization
      if (field.dataset.pickerInit === "1") {
        return;
      }
      field.dataset.pickerInit = "1";

      let startDate = null, endDate = null, currentMonth = new Date();

      // local YYYY-MM-DD helper (avoids timezone shifts from toISOString)
      const pad2 = n => String(n).padStart(2, '0');
      const isoDate = d => d ? `${d.getFullYear()}-${pad2(d.getMonth()+1)}-${pad2(d.getDate())}` : '';

      // initialize from existing inputs if present
      if (fromInput.value) {
        // parse using local midnight to avoid timezone offset problems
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
              // temporarily show single date as start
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
              } catch (e) {
                
              }
              field.querySelector("span").innerText =
                `${startDate.toLocaleDateString("id-ID",{day:'2-digit',month:'short',year:'numeric'})} — ${endDate.toLocaleDateString("id-ID",{day:'2-digit',month:'short',year:'numeric'})}`;
              modal.classList.remove("show");
            }
            // keep calendar aligned to startDate month when possible
            if (startDate) currentMonth = new Date(startDate.getFullYear(), startDate.getMonth(), 1);
            renderCalendar();
          });
        });
      };

      field.addEventListener("click",()=>{
        modal.classList.toggle("show");
        if(modal.classList.contains("show")) renderCalendar();
      });

      renderCalendar();
    }

    // ===== ATTENDANCE DETAIL MODAL (menggunakan Portal seperti Import Modal) ===== 
    const attendancePortalTpl = $("#attendancePortal");

    const formatTime = (timeStr) => {
      if (!timeStr) return '-';
      const parts = timeStr.split(':');
      return parts.slice(0, 2).join(':');
    };

    const getDayOfWeek = (dateStr) => {
      const date = new Date(dateStr + 'T00:00:00');
      return date.getDay(); // 0=Sun, 1=Mon, ..., 6=Sat
    };

    const buildCalendar = (data) => {
      const { calendar, nama, bulan_text, tahun } = data;
      const dates = Object.values(calendar).sort((a, b) => a.day - b.day);
      
      const root = document.getElementById('attendanceRoot');
      const attendanceEmployeeName = root.querySelector('#attendanceEmployeeName');
      const attendanceEmployeeMonth = root.querySelector('#attendanceEmployeeMonth');
      const attendanceCalendarDates = root.querySelector('#attendanceCalendarDates');
      
      attendanceEmployeeName.textContent = nama || '-';
      attendanceEmployeeMonth.textContent = `${bulan_text} ${tahun}`;

      attendanceCalendarDates.innerHTML = '';
      
      // Cleanup any existing tooltips before rebuilding
      const existingTooltips = document.querySelectorAll('.calendar-date-tooltip');
      existingTooltips.forEach(t => {
        try {
          t.remove();
        } catch (e) {
          // Ignore
        }
      });
      
      // Shared tooltip state (di luar forEach loop)
      let activeTooltip = null;
      let tooltipTimeout = null;

      // Get first date to determine starting empty cells
      const firstDate = dates[0];
      if (firstDate) {
        const firstDow = getDayOfWeek(`${tahun}-${String(data.bulan).padStart(2, '0')}-${String(firstDate.day).padStart(2, '0')}`);
        
        // Add empty cells for days before month starts
        for (let i = 0; i < firstDow; i++) {
          const emptyCell = document.createElement('div');
          emptyCell.className = 'calendar-date empty';
          attendanceCalendarDates.appendChild(emptyCell);
        }
      }

      // Build calendar cells
      dates.forEach(dayData => {
        const cell = document.createElement('div');
        const dateStr = `${tahun}-${String(data.bulan).padStart(2, '0')}-${String(dayData.day).padStart(2, '0')}`;
        const isSunday = dayData.dow === 0;
        
        cell.className = 'calendar-date';
        cell.textContent = dayData.day;

        // Determine status and apply classes
        if (dayData.status === 'kerja') {
          // Has attendance record
          if (dayData.jam_masuk && dayData.jam_keluar) {
            cell.classList.add('full-attend');
          } else {
            cell.classList.add('partial-attend');
          }
          
          // Add indicator for telat/pulang cepat
          const isTelat = dayData.telat === true;
          const isCepatPulang = dayData.cepat_pulang === true;
          
          if (isTelat || isCepatPulang) {
            const indicator = document.createElement('div');
            indicator.className = 'calendar-date-indicator';
            
            if (isTelat && isCepatPulang) {
              // Telat DAN pulang cepat: setengah merah setengah ungu
              indicator.classList.add('telat-cepat');
            } else if (isTelat) {
              // Hanya telat: merah
              indicator.classList.add('telat-only');
            } else {
              // Hanya pulang cepat: ungu
              indicator.classList.add('cepat-only');
            }
            
            cell.appendChild(indicator);
          }
          
          // Add hover handler for tooltip (use fixed positioning)
          const tooltipText = `Masuk: ${formatTime(dayData.jam_masuk)}, Keluar: ${formatTime(dayData.jam_keluar)}`;
            
          cell.addEventListener('mouseenter', (e) => {
            // Clear timeout first to prevent race condition
            if (tooltipTimeout) {
              clearTimeout(tooltipTimeout);
              tooltipTimeout = null;
            }
            
            // Force remove old tooltip immediately
            if (activeTooltip) {
              try {
                activeTooltip.remove();
              } catch (e) {
                // Ignore if already removed
              }
              activeTooltip = null;
            }
            
            // Create new tooltip
            const tooltip = document.createElement('div');
            tooltip.className = 'calendar-date-tooltip';
            tooltip.textContent = tooltipText;
            document.body.appendChild(tooltip);
            activeTooltip = tooltip;
            
            // Position tooltip
            requestAnimationFrame(() => {
              if (!tooltip.isConnected) return; // Already removed
              const rect = cell.getBoundingClientRect();
              tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
              tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
              tooltip.style.opacity = '1';
              tooltip.style.visibility = 'visible';
            });
          });
          
          cell.addEventListener('mouseleave', () => {
            // Clear any pending timeout
            if (tooltipTimeout) {
              clearTimeout(tooltipTimeout);
              tooltipTimeout = null;
            }
            
            // Hide and schedule removal immediately
            if (activeTooltip) {
              const tooltipToRemove = activeTooltip;
              activeTooltip = null; // Clear reference immediately
              tooltipToRemove.style.opacity = '0';
              tooltipToRemove.style.visibility = 'hidden';
              
              // Remove after fade out
              setTimeout(() => {
                try {
                  if (tooltipToRemove.isConnected) {
                    tooltipToRemove.remove();
                  }
                } catch (e) {
                  // Ignore if already removed
                }
              }, 150);
            }
          });
        } else if (dayData.status === 'absen') {
            // No attendance
            if (isSunday) {
              cell.classList.add('sunday');
            } else {
              cell.classList.add('no-attend');
            }
          } else if (isSunday && dayData.status === 'tidak_kerja') {
            cell.classList.add('sunday');
          }

          attendanceCalendarDates.appendChild(cell);
        });
      };

    const showAttendanceModal = async (userId, year, month) => {
      try {
        // Check portal availability
        if (!window.__AttendancePortal) {
          console.warn("AttendancePortal belum siap");
          return;
        }

        // Mount modal HTML
        window.__AttendancePortal.mount(attendancePortalTpl.innerHTML);
        
        // Add show class to backdrop
        const root = document.getElementById('attendanceRoot');
        const backdrop = root.querySelector('.attendance-backdrop');
        if (backdrop) {
          backdrop.classList.add('show');
        }

        setTimeout(() => {
          window.__AttendancePortal.show();
        }, 50);

        // Fetch data
        const url = `{{ url('/api/absensi/detail') }}/${userId}/${year}/${month}`;
        const response = await fetch(url, {
          headers: {
            'X-Requested-With': 'fetch',
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('HTTP ' + response.status);
        }

        const data = await response.json();
        buildCalendar(data);
        
        // Calculate and display stats
        const footer = root.querySelector('#attendanceFooter');
        if (footer) {
          const stats = calculateStats(data);
          footer.innerHTML = '';
          
          if (stats.lateCount > 0) {
            const lateBadge = document.createElement('div');
            lateBadge.className = 'stat-badge stat-late';
            lateBadge.innerHTML = `<span class="stat-icon">⏰</span> <strong>${stats.lateCount}× Terlambat</strong>`;
            footer.appendChild(lateBadge);
          }
          
          if (stats.earlyCount > 0) {
            const earlyBadge = document.createElement('div');
            earlyBadge.className = 'stat-badge stat-early';
            earlyBadge.innerHTML = `<span class="stat-icon">🏃</span> <strong>${stats.earlyCount}× Pulang Cepat</strong>`;
            footer.appendChild(earlyBadge);
          }
          
          if (stats.lateCount === 0 && stats.earlyCount === 0) {
            const goodBadge = document.createElement('div');
            goodBadge.className = 'stat-badge stat-good';
            goodBadge.innerHTML = `<span class="stat-icon">✓</span> <strong>Disiplin Baik</strong>`;
            footer.appendChild(goodBadge);
          }
        }
      } catch (e) {
        console.error('Error loading attendance detail:', e);
        alert('Gagal memuat detail absensi: ' + e.message);
        window.__AttendancePortal?.unmount?.();
      }
    };

    const calculateStats = (data) => {
      // Use totals calculated from backend (same logic as grid function)
      const lateCount = data.total_telat || 0;
      const earlyCount = data.total_cepat_pulang || 0;
      
      return { lateCount, earlyCount };
    };

    // Delegate click handler for arrow buttons
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.btn-detail-arrow');
      if (!btn) return;
      
      const userId = btn.dataset.userId;
      const year = btn.dataset.year;
      const month = btn.dataset.month;
      
      if (userId && year && month) {
        showAttendanceModal(userId, year, month);
      }
    });

    // ===== CONFLICT RESOLUTION MODAL =====
    function showConflictModal(conflicts, summary) {
      if (!window.__ModalPortal) {
        console.warn("ModalPortal belum siap");
        return;
      }

      const conflictPortalTpl = document.getElementById('conflictPortal');
      window.__ModalPortal.mount(conflictPortalTpl.innerHTML);

      const modalRoot = document.getElementById('modalRoot');
      modalRoot?.querySelector('.import-backdrop')?.classList.add('show');

      setTimeout(() => {
        window.__ModalPortal.show();
      }, 80);

      const root = document.querySelector("#modalRoot");
      const conflictList = root.querySelector("#conflictList");
      const btnClose = root.querySelector("#conflictCloseBtn");
      const btnCancel = root.querySelector("#conflictCancelBtn");
      const btnConfirm = root.querySelector("#conflictConfirmBtn");

      // Build conflict cards
      conflictList.innerHTML = conflicts.map((conflict, index) => {
        // Map trigger_reason to human-readable labels
        const reasonMap = {
          'flag_inactive': '❌ Tidak Aktif',
          'stale_last_work': '⏳ Lama Tidak Absen (>25 hari)',
          'active_uid_change': '🔄 Aktif, UID Berubah',
          'uid_history_match': '🕰️ UID dari Riwayat'
        };
        const reasonLabel = reasonMap[conflict.trigger_reason] || '⚠️ Konflik Terdeteksi';
        const lastWork = conflict.old_terakhir_kerja || 'Tidak diketahui';
        
        return `
        <div class="conflict-card">
          <div class="conflict-header">
            <div class="conflict-name">${conflict.nama || 'Unknown'}</div>
            <div class="conflict-badge">
              <i class="bi bi-exclamation-triangle"></i>
              <span>Konflik</span>
            </div>
          </div>
          
          <div class="conflict-info">
            <div class="conflict-info-item">
              <div class="conflict-info-label">Departemen</div>
              <div class="conflict-info-value">${conflict.departemen || '-'}</div>
            </div>
            <div class="conflict-info-item">
              <div class="conflict-info-label">Alasan Deteksi</div>
              <div class="conflict-info-value">${reasonLabel}</div>
            </div>
            <div class="conflict-info-item">
              <div class="conflict-info-label">Terakhir Kerja</div>
              <div class="conflict-info-value">${lastWork}</div>
            </div>
            <div class="conflict-info-item">
              <div class="conflict-info-label">Status Aktif</div>
              <div class="conflict-info-value">${conflict.old_is_active ? '✅ Aktif' : '❌ Tidak Aktif'}</div>
            </div>
          </div>

          <div class="conflict-uid-compare">
            <div class="conflict-uid-box">
              <div class="conflict-uid-label">UID Lama</div>
              <div class="conflict-uid-value">${conflict.old_uid_excel || '-'}</div>
            </div>
            <div class="conflict-arrow">→</div>
            <div class="conflict-uid-box">
              <div class="conflict-uid-label">UID Baru</div>
              <div class="conflict-uid-value">${conflict.new_uid_excel || '-'}</div>
            </div>
          </div>

          <div class="conflict-choices">
            <div class="conflict-choice">
              <input type="radio" 
                id="merge_${conflict.temp_user_id}" 
                name="conflict_${conflict.temp_user_id}" 
                value="merge" 
                checked>
              <label for="merge_${conflict.temp_user_id}" class="conflict-choice-label">
                <div class="conflict-choice-icon">🔗</div>
                <div>
                  <div class="conflict-choice-title">Orang Sama (Merge)</div>
                  <div class="conflict-choice-desc">Bug fingerprint, gabungkan data</div>
                </div>
              </label>
            </div>
            
            <div class="conflict-choice">
              <input type="radio" 
                id="separate_${conflict.temp_user_id}" 
                name="conflict_${conflict.temp_user_id}" 
                value="keep_separate">
              <label for="separate_${conflict.temp_user_id}" class="conflict-choice-label">
                <div class="conflict-choice-icon">👥</div>
                <div>
                  <div class="conflict-choice-title">Orang Berbeda</div>
                  <div class="conflict-choice-desc">Buat pegawai baru terpisah</div>
                </div>
              </label>
            </div>
          </div>
        </div>
      `;
      }).join('');

      // Close handlers
      const closeModal = () => {
        root?.querySelector('.import-backdrop')?.classList.remove('show');
        window.__ModalPortal.unmount();
      };

      btnClose?.addEventListener('click', closeModal);
      btnCancel?.addEventListener('click', closeModal);

      // Confirm handler
      btnConfirm?.addEventListener('click', async () => {
        btnConfirm.disabled = true;
        btnConfirm.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

        try {
          // Collect resolutions
          const resolutions = {};
          conflicts.forEach(conflict => {
            const selected = root.querySelector(`input[name="conflict_${conflict.temp_user_id}"]:checked`);
            if (selected) {
              resolutions[conflict.temp_user_id] = selected.value;
            }
          });

          // Send to backend
          const res = await fetch(`{{ route('import.resolveConflicts') }}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'fetch',
              'X-CSRF-TOKEN': document.querySelector('input[name=_token]')?.value || ''
            },
            body: JSON.stringify({ resolutions })
          });

          if (!res.ok) throw new Error(`HTTP ${res.status}`);

          const result = await res.json();

          if (result.status === 'success') {
            showToast('✅ Konflik berhasil diresolve!');
            closeModal();
            setTimeout(() => {
              if (typeof loadAll === 'function') loadAll(); // Reload data
            }, 500);
          } else {
            throw new Error(result.message || 'Gagal resolve conflict');
          }

        } catch (err) {
          console.error(err);
          alert('Gagal resolve conflict: ' + err.message);
          btnConfirm.disabled = false;
          btnConfirm.innerHTML = '<i class="bi bi-check-circle"></i> Konfirmasi & Lanjutkan';
        }
      });
    }

  })();
</script>
@endsection