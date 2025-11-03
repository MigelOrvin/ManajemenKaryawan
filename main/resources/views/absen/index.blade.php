@extends('layouts.app')
@section('title','View Data Absen')

@section('content')
<div class="absen-margin"> {{-- jarak kanan–kiri 50px --}}
  <div class="card">
    <div class="card-header">
      <div class="d-flex align-items-center justify-content-between">
        <h2 class="card-title h3 mb-0">Data Absen</h2>
        <form class="d-flex gap-2" method="GET" action="{{ route('absen.index') }}" id="filter-form">
          <select id="month" name="month" class="form-select form-select-sm">
            @foreach ($months as $mVal => $mName)
              <option value="{{ $mVal }}" @selected($mVal==$month)>{{ $mName }}</option>
            @endforeach
          </select>
          <select id="year" name="year" class="form-select form-select-sm">
            @foreach ($years as $y)
              <option value="{{ $y }}" @selected($y==$year)>{{ $y }}</option>
            @endforeach
          </select>
          <button class="btn btn-sm btn-primary">Terapkan</button>
        </form>
      </div>
      <div class="small text-muted mt-2">
        Periode: <strong id="periode">{{ str_pad($month,2,'0',STR_PAD_LEFT) }}/{{ $year }}</strong>. Hover nama untuk lihat User ID. Hover sel tanggal untuk jam masuk/keluar.
      </div>
    </div>

    <div class="card-body p-0">
      <div class="absen-scroll-wrap">
        <table class="table table-vcenter card-table table-bordered table-sm w-nowrap m-0"
               id="absen-table"
               data-month="{{ $month }}" data-year="{{ $year }}" data-lastday="{{ $lastDay }}">
          <thead>
            <tr>
              {{-- LEFT STICKY (identitas) --}}
              <th class="sticky-left-1header">Nama</th>
              <th class="sticky-left-2header">Departemen</th>

              {{-- CENTER (tanggal – dapat discroll) --}}
              @for ($d=1; $d<=$lastDay; $d++)
                <th class="text-center day-col">
                  <span class="dnum">{{ $d }}</span>
                  <span class="dow" data-day="{{ $d }}">—</span>
                </th>
              @endfor

              {{-- RIGHT STICKY (totals) --}}
              <th class="text-center sticky-right-2header">Kerja</th>
              <th class="text-center sticky-right-1header">Tidak Masuk</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($employees as $uid => $emp)
              <tr>
                {{-- Nama: tampil Title Case dari controller; tooltip tampilkan UID --}}
                <td class="sticky-left-1" title="User ID = {{ $uid }}">{{ $emp->name }}</td>
                <td class="sticky-left-2">{{ $emp->department ?? '-' }}</td>

                {{-- SEL TANGGAL --}}
                @for ($d=1; $d<=$lastDay; $d++)
                  @php
                    $cell = $matrix[$uid][$d] ?? null;
                    $hadir = $cell && !empty($cell['is_kerja']);
                    $absen = $cell && !empty($cell['is_tidakhadir']);
                    $single = $cell && (
                      ($cell['jam_masuk'] && !$cell['jam_keluar']) ||
                      (!$cell['jam_masuk'] && $cell['jam_keluar'])
                    );
                    $title = $cell ? trim(
                      ($cell['jam_masuk'] ? 'Masuk: '.$cell['jam_masuk'] : '') .
                      (($cell['jam_masuk'] && $cell['jam_keluar']) ? ' | ' : '') .
                      ($cell['jam_keluar'] ? 'Keluar: '.$cell['jam_keluar'] : '')
                    ) : '';
                  @endphp

                  <td class="text-center {{ $single ? 'bg-warning-subtle' : '' }}" title="{{ $title }}">
                    @if($single)
                      <span class="chip chip-warning">⚠</span>
                    @elseif($absen && !$hadir)
                      <span class="chip chip-danger">✘</span>
                    @elseif($hadir)
                      <span class="chip chip-success">✅</span>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>
                @endfor

                {{-- TOTALS (kanan, sticky) --}}
                <td class="text-center fw-semibold sticky-right-2">{{ $totals[$uid]['work'] ?? 0 }}</td>
                <td class="text-center sticky-right-1">{{ $totals[$uid]['absent'] ?? 0 }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="{{ 2 + $lastDay + 2 }}" class="text-center text-muted">Tidak ada data untuk periode ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>

        <div class="edge-fade left"></div>
        <div class="edge-fade right"></div>
      </div>
    </div>

    <div class="card-footer small">
      <span class="chip chip-success">✅ Hadir</span>
      <span class="chip chip-danger ms-2">✘ Tidak Masuk</span>
      <span class="chip chip-warning ms-2">⚠ Single Scan</span>
    </div>
  </div>
</div>

{{-- SCRIPT: hitung nama hari sesuai device locale & warnai Minggu --}}
<script>
  (function(){
    const tbl = document.getElementById('absen-table');
    const month = +tbl.dataset.month;   // 1..12
    const year  = +tbl.dataset.year;
    const last  = +tbl.dataset.lastday;
    const fDow = new Intl.DateTimeFormat('id-ID', { weekday: 'short' });

    for (let d=1; d<=last; d++){
      const el = document.querySelector(`.dow[data-day="${d}"]`);
      if (!el) continue;
      const date = new Date(year, month-1, d);
      el.textContent = fDow.format(date);
      const isSun = date.getDay() === 0;
      el.classList.toggle('sun', isSun);
    }
  })();
</script>

{{-- STYLE --}}
<style>
  /* margin kiri-kanan 50px untuk area halaman ini saja */
  .absen-margin{ margin-inline: 50px; }
  

  /* wrapper scroll untuk bagian tengah (tanggal) */
  .absen-scroll-wrap{
    position: relative;
    overflow: auto;          /* scroll horizontal & vertikal */
    max-height: 70vh;
    --sticky-bg: rgba(13,17,23,.98);   /* dark solid bg untuk sticky (sesuaikan bila perlu) */
    --edge-fade: rgba(13,17,23,1);     /* warna fade di tepi */
  }
  
  .table thead th{ position: sticky; top: 0;  } /* header paling atas */
  .w-nowrap{ white-space: nowrap; }

  /* —— LEFT STICKY (identitas) —— */
  .sticky-left-1, .sticky-left-2{
    position: sticky;
    left: 0;
    z-index: 7;                         /* di atas layer tanggal */
    background: var(--sticky-bg);
  }

  .sticky-left-1header, .sticky-left-2header{
    position: sticky;
    left: 0;
    z-index: 8;
    background: var(--sticky-bg);
  }
  

  .sticky-left-1{ min-width: 220px; }   /* Nama */
  .sticky-left-2{ min-width: 140px; left: 220px; } /* Dept menempel di kanan Nama */
  .sticky-left-1header{ min-width: 220px; }   /* Nama */
  .sticky-left-2header{ min-width: 140px; left: 220px; }
  /* Beri edge shadow agar terasa ada layer di atas area tanggal */
  .sticky-left-2,
  thead .sticky-left-2{ box-shadow: 12px 0 16px -12px rgba(0,0,0,.55); }

  /* —— RIGHT STICKY (totals) —— */
  .sticky-right-1, .sticky-right-2{
    position: sticky;
    right: 0;
    z-index: 7;                         /* di atas layer tanggal */
    background: var(--sticky-bg);
  }
  .sticky-right-2header, .sticky-right-1header{
    position: sticky;
    right: 0;
    z-index: 8;
    background: var(--sticky-bg);
  }
  .sticky-right-1, .sticky-right-2{ min-width: 100px; text-align: center; }
  .sticky-right-2{ right: 100px; }      /* Kerja sebelum Tidak Masuk */
  
.sticky-right-1header, .sticky-right-2header{ min-width: 100px; text-align: center; }
  .sticky-right-2header{ right: 100px; }

  .sticky-right-2,
  thead .sticky-right-2{ box-shadow: -12px 0 16px -12px rgba(0,0,0,.55); }

  /* —— AREA TANGGAL (scrollable middle) —— */
  .day-col{ min-width: 65px; }          /* lebih lega */
  .dow{ display:block; font-size:.7rem; opacity:.9 }
  .dow.sun{ color:#ff6b6b }             /* Minggu merah */

  /* Chip status */
  .chip{display:inline-flex;align-items:center;gap:.35rem;padding:.15rem .5rem;border-radius:999px;
        font-size:.75rem;font-weight:600; line-height:1.1}
  .chip-danger{ color:#f85149;}

  /* /* Sel warning (single scan) — lebih lembut untuk dark */
  .bg-warning-subtle{background-color:none;}

  /* —— FADES (overlay) —— */
  .edge-fade{
    position: sticky; top: 0; bottom: 0; width: 32px; z-index: 9; pointer-events: none;
  }
  .edge-fade.left{
    left: 0;
    background: linear-gradient(90deg, var(--edge-fade), transparent);
  }
  .edge-fade.right{
    float: right; right: 0;
    background: linear-gradient(270deg, var(--edge-fade), transparent);
  }

  /* Pastikan sel normal tidak menempel ke border sticky (sedikit ruang) */
  td, th { vertical-align: middle; }
</style>

@endsection
