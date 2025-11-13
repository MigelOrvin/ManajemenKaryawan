@extends('layouts.app')

@section('title','Settings')

@section('content')

<style>
  /* =============================================================
   SETTINGS PAGE — CLEAN GLASS MACOS (REWORKED & PATCHED)
   ============================================================= */

  /* Wrapper */
  .settings-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 60px;
  }

  /* =============================
    HERO — macOS frosted panel
   ============================= */
  .hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: 20px 26px;
    background: linear-gradient(135deg,
        rgba(255, 255, 255, .18),
        rgba(255, 255, 255, .12));
    border: 1px solid var(--border);
    backdrop-filter: blur(16px) saturate(1.1);
  }

  [data-theme="dark"] .hero {
    background: linear-gradient(135deg,
        rgba(17, 21, 32, .38),
        rgba(17, 21, 32, .26));
  }

  /* Title (diperkecil) */
  .hero h1 {
    font-weight: 800;
    margin: 0;
    font-size: 1.6rem;
    /* patched */
    letter-spacing: .2px;
  }

  /* Remove subtext */
  .hero .sub {
    display: none !important;
  }

  /* Remove glossy shine for minimal clean */
  .hero .shine {
    display: none !important;
  }

  /* ===========================================
   FULL WIDTH PANEL — Apple glass panel
   =========================================== */
  .panel {
    margin-top: 22px;
    background: rgba(255, 255, 255, .32);
    /* patched */
    border-radius: 20px;
    border: 1px solid var(--border);
    backdrop-filter: blur(18px) saturate(1.1);
    box-shadow: var(--shadow-1);
  }

  [data-theme="dark"] .panel {
    background: rgba(17, 21, 32, .38);
  }

  .panel .hdr {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
  }

  .panel .hdr .title-main {
    font-weight: 800;
    font-size: .92rem;
    /* patched */
  }

  .panel .hdr .sub-main {
    font-size: .78rem;
    /* patched */
    color: var(--muted);
  }

  /* =======================================
   DIVISION CARD — macOS Section
   ======================================= */
  .division-card {
    padding: 22px 24px 22px;
    border-bottom: 1px solid var(--border);
  }

  .division-card:last-child {
    border-bottom: none;
  }

  .div-title {
    font-weight: 800;
    font-size: 1.05rem;
    /* patched */
    letter-spacing: .15px;
  }

  .div-sub {
    margin-top: -4px;
    color: var(--muted);
    font-size: .78rem;
    /* patched */
  }

  /* GRID for input row */
  .input-row {
    margin-top: 16px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }

  /* Responsive — laptop half screen */
  @media (max-width: 980px) {
    .input-row {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 680px) {
    .input-row {
      grid-template-columns: 1fr;
    }
  }

  /* ============================
   TIMEBOX — macOS input style (clickable)
   ============================ */
  .timebox {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 13px;
    border-radius: 12px;
    border: 1px solid var(--border);
    background: linear-gradient(180deg,
        rgba(127, 132, 156, .12),
        rgba(127, 132, 156, .05));
    transition: .25s var(--ease);
    cursor: pointer;
  }

  .timebox:hover {
    box-shadow: 0 4px 16px rgba(2, 6, 23, .14);
    transform: translateY(-1px);
    border-color: var(--ring);
  }

  .timebox input {
    border: 0;
    outline: 0;
    background: transparent;
    font-weight: 700;
    letter-spacing: 0;
    font-size: .88rem;
    line-height: 1.5;
    width: 100%;
    color: var(--text);
    cursor: pointer;
    vertical-align: middle;
    font-variant-numeric: tabular-nums;
  }

  .timebox:focus-within {
    outline: 2px solid var(--ring);
    outline-offset: 2px;
    box-shadow: 0 4px 16px rgba(92, 169, 255, .28);
  }

  /* ============================
   SAVE BUTTON — macOS Aqua
   ============================ */

  .save-btn {
    margin-top: 26px;
    border: none;
    padding: 10px 22px;
    border-radius: 14px;
    font-weight: 800;
    font-size: .92rem;
    /* patched */
    color: #fff;
    background: linear-gradient(135deg, var(--grad1), var(--grad2));
    box-shadow: 0 8px 22px rgba(92, 169, 255, .28);
    transition: .25s var(--ease);
  }

  .save-btn:hover {
    filter: brightness(1.08);
    transform: translateY(-2px);
  }

  /* ============================
   ALERT SUCCESS
   ============================ */
  .alert-lite {
    border: 1px solid var(--border);
    border-radius: 12px;
    font-weight: 800;
    background: linear-gradient(180deg,
        rgba(34, 197, 94, .14),
        rgba(34, 197, 94, .08));
    color: #064e3b;
  }

  [data-theme="dark"] .alert-lite {
    color: #bbf7d0;
  }
  /* RESET DEFAULT — macOS secondary glass button */
.reset-btn {
  border: 1px solid var(--border);
  padding: 9px 18px;
  border-radius: 12px;
  font-weight: 700;
  font-size: .9rem;
  background: linear-gradient(180deg,
      rgba(127,132,156,.10),
      rgba(127,132,156,.04)
  );
  color: var(--text);
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: .25s var(--ease);
  backdrop-filter: blur(12px);
}
.reset-btn:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg,
      var(--grad1),
      var(--grad2)
  );
  color: #fff;
  border-color: transparent;
  box-shadow: 0 8px 22px rgba(92,169,255,.22);
}
[data-theme="dark"] .reset-btn {
  background: rgba(255,255,255,.06);
}
[data-theme="dark"] .reset-btn i,
[data-theme="dark"] .save-btn i {
    color: #fff;
}

</style>


<div class="settings-wrap">

  <!-- ========================= HERO ========================= -->
  <div class="hero mb-4" id="hero">
    <div class="shine"></div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div>
        <h1 class="display-6">Pengaturan Shift</hh1>
      </div>

      <div class="toolbar">
        <button type="button" id="btnResetDefault" class="reset-btn">
        <i class="bi bi-stars"></i> Reset Default
    </button>
      </div>
    </div>
  </div>

  <!-- Alerts -->
  @if(session('ok'))
  <div class="alert alert-lite p-2 px-3 mb-3 with-transition">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('ok') }}
  </div>
  @endif

  @if($errors->any())
  <div class="alert alert-danger">Input tidak valid. Cek kembali jam yang dimasukkan.</div>
  @endif


  <!-- ========================= FORM ========================= -->
  <form method="POST" action="{{ route('settings.save') }}" id="settingsForm">
    @csrf

    <div class="panel">

      <div class="hdr">
        <div class="title-main">Pengaturan Per Divisi</div>
      </div>

      @php $divisions = $divisions ?? ['Admin','Pabrik Cowo','Pabrik Cewe','Ruko']; @endphp

      @foreach($divisions as $div)
      @php
      $row = ($settings[$div] ?? [
      'jam_masuk'=>'08:15:00',
      'jam_pulang'=>'16:00:00',
      'jam_lembur'=>'16:30:00'
      ]);
      @endphp

      <div class="division-card">

        <!-- Title -->
        <div class="div-title">{{ $div }}</div>
        <div class="div-sub">Waktu kerja & lembur</div>

        <!-- 3 inputs in a row -->
        <div class="input-row mt-3">

          <!-- Masuk -->
          <div>
            <label class="fw-bold mb-1">Jam Masuk</label>
            <div class="timebox" onclick="this.querySelector('input').showPicker()">
              <input type="time" step="60"
                name="settings[{{ $div }}][jam_masuk]"
                value="{{ substr($row['jam_masuk'],0,5) }}">
            </div>
          </div>

          <!-- Pulang -->
          <div>
            <label class="fw-bold mb-1">Jam Pulang</label>
            <div class="timebox" onclick="this.querySelector('input').showPicker()">
              <input type="time" step="60"
                name="settings[{{ $div }}][jam_pulang]"
                value="{{ substr($row['jam_pulang'],0,5) }}">
            </div>
          </div>

          <!-- Lembur -->
          <div>
            <label class="fw-bold mb-1">Jam Lembur</label>
            <div class="timebox" onclick="this.querySelector('input').showPicker()">
              <input type="time" step="60"
                name="settings[{{ $div }}][jam_lembur]"
                value="{{ substr($row['jam_lembur'],0,5) }}">
            </div>
          </div>

        </div>

      </div>
      @endforeach

    </div>

    <!-- SAVE BUTTON -->
    <button class="save-btn">
      <i class="bi bi-save"></i> Simpan Pengaturan
    </button>


  </form>
</div>

<!-- ========================= PAGE SCRIPT ========================= -->
<script data-page-script>
  (function() {

    /* Interactive shine movement */
    const hero = document.getElementById('hero');
    hero?.addEventListener('pointermove', (e) => {
      const r = hero.getBoundingClientRect();
      const x = ((e.clientX - r.left) / r.width) * 100;
      const y = ((e.clientY - r.top) / r.height) * 100;
      hero.style.setProperty('--x', x + '%');
      hero.style.setProperty('--y', y + '%');
    });

    /* Collect all time inputs by division */
    const blocks = Array.from(document.querySelectorAll('[name^="settings["]')).reduce((acc, el) => {
      const m = el.name.match(/^settings\[(.+?)\]\[(.+?)\]$/);
      if (!m) return acc;
      const [, div, key] = m;
      (acc[div] || (acc[div] = {}))[key] = el;
      return acc;
    }, {});

    /* Get button reference */
    const btnResetDefault = document.getElementById('btnResetDefault');

    /* Button: Reset Default */
    btnResetDefault?.addEventListener('click', () => {
      const defs = {
        'Admin': {
          jam_masuk: '08:15',
          jam_pulang: '16:00',
          jam_lembur: '16:30'
        },
        'Pabrik Cowo': {
          jam_masuk: '07:15',
          jam_pulang: '16:00',
          jam_lembur: '16:30'
        },
        'Pabrik Cewe': {
          jam_masuk: '07:15',
          jam_pulang: '16:00',
          jam_lembur: '16:30'
        },
        'Ruko': {
          jam_masuk: '07:15',
          jam_pulang: '16:00',
          jam_lembur: '16:30'
        },
      };
      Object.keys(blocks).forEach(div => {
        const d = defs[div] || defs['Admin'];
        blocks[div].jam_masuk.value = d.jam_masuk;
        blocks[div].jam_pulang.value = d.jam_pulang;
        blocks[div].jam_lembur.value = d.jam_lembur;
      });
    });

  })();
</script>

@endsection