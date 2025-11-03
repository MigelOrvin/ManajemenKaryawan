@extends('layouts.app')
@section('title', 'View Data Absen')

@section('content')
<div class="absen-margin">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Absen — {{ $months[$month] ?? 'Bulan' }} {{ $year }}</h4>

    <form class="row g-2" method="get" action="{{ route('absen.index') }}">
      <div class="col-auto">
        <select name="month" class="form-select form-select-sm">
          @foreach($months as $k=>$v)
            <option value="{{ $k }}" @if($k == $month) selected @endif>{{ $v }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <select name="year" class="form-select form-select-sm">
          @foreach($years as $y)
            <option value="{{ $y }}" @if($y == $year) selected @endif>{{ $y }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <button class="btn btn-sm btn-primary" type="submit">Tampilkan</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <!-- GRID: left fixed | center scrollable (only dates) | right fixed -->
      <div class="absen-grid">
        <!-- LEFT: No., Nama, Departemen -->
        <div class="absen-left">
          <div class="left-scroll">
            <table class="table table-sm mb-0 left-table">
              <thead class="table-light">
                <tr>
                  <th class="w-nowrap">No.</th>
                  <th class="w-nowrap">Nama</th>
                  <th class="w-nowrap">Departemen</th>
                </tr>
              </thead>
              <tbody>
                @php $i=1; @endphp
                @forelse($employees as $uid => $emp)
                  @php $empName = $emp->nama ?? $emp->name ?? '-'; @endphp
                  <tr>
                    <td class="w-nowrap">{{ $i++ }}</td>
                    <td class="w-nowrap">{{ $empName }}</td>
                    <td class="w-nowrap">{{ $emp->dept ?? $emp->department ?? '-' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="p-4">Tidak ada data untuk bulan ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <!-- CENTER: horizontally scrollable date columns only -->
        <div class="absen-center">
          <div class="center-scroll">
            <table id="absen-table" class="table table-sm mb-0 center-table" data-month="{{ $month }}" data-year="{{ $year }}">
              <thead class="table-light">
                <tr>
                  @for($d=1;$d<=$lastDay;$d++)
                    @php $date = \Illuminate\Support\Carbon::create($year,$month,$d); @endphp
                    <th class="text-center day-col">
                      <div class="d-block fw-bold">{{ $d }}</div>
                      <div class="dow {{ strtolower($date->format('D'))==='sun' ? 'sun' : '' }}">{{ $date->isoFormat('ddd') }}</div>
                    </th>
                  @endfor
                </tr>
              </thead>
              <tbody>
                @foreach($employees as $uid => $emp)
                  @php
                    $rowDays = $matrix[$uid] ?? [];
                  @endphp
                  <tr>
                    @for($d=1;$d<=$lastDay;$d++)
                      @php $cell = $rowDays[$d] ?? null; @endphp
                      <td class="text-center day-col">
                        @if($cell)
                          @if(!empty($cell['is_tidakhadir']))
                            <span class="chip chip-danger">A</span>
                          @elseif(!empty($cell['is_kerja']))
                            <span class="chip chip-success">H</span>
                            <div class="small">
                              @if(!empty($cell['jam_masuk'])) <div class="text-muted">{{ $cell['jam_masuk'] }}</div> @endif
                              @if(!empty($cell['jam_keluar'])) <div class="text-muted">{{ $cell['jam_keluar'] }}</div> @endif
                            </div>
                          @else
                            <span class="text-muted">-</span>
                          @endif
                        @else
                          <span class="text-muted">-</span>
                        @endif
                      </td>
                    @endfor
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <!-- RIGHT: totals -->
        <div class="absen-right">
          <div class="right-scroll">
            <table class="table table-sm mb-0 right-table">
              <thead class="table-light">
                <tr>
                  <th class="text-center">Kerja</th>
                  <th class="text-center">Tidak Masuk</th>
                </tr>
              </thead>
              <tbody>
                @foreach($employees as $uid => $emp)
                  @php $t = $totals[$uid] ?? ['work'=>0,'absent'=>0]; @endphp
                  <tr>
                    <td class="text-center">{{ $t['work'] ?? 0 }}</td>
                    <td class="text-center">{{ $t['absent'] ?? 0 }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div> <!-- /.absen-grid -->
    </div>

    <div class="card-footer small">
      Menampilkan data absen untuk {{ $months[$month] ?? $month }} {{ $year }} — total kolom tanggal: {{ $lastDay }}
    </div>
  </div>
</div>

<script>
(function(){
  const center = document.querySelector('.center-scroll');
  const left = document.querySelector('.left-scroll');
  const right = document.querySelector('.right-scroll');
  if(!center || !left || !right) return;

  // vertical sync between the three panes
  let syncing = false;
  function syncFrom(src){
    if(syncing) return;
    syncing = true;
    const top = src.scrollTop;
    left.scrollTop = top;
    right.scrollTop = top;
    syncing = false;
  }
  center.addEventListener('scroll', () => syncFrom(center));
  left.addEventListener('scroll', () => syncFrom(left));
  right.addEventListener('scroll', () => syncFrom(right));

  // highlight Sundays in center header (safety for PJAX)
  const ths = document.querySelectorAll('.center-table thead th.day-col');
  const month = +document.querySelector('#absen-table')?.dataset.month || 0;
  const year  = +document.querySelector('#absen-table')?.dataset.year || 0;
  if(ths && month && year){
    for(let i=0;i<ths.length;i++){
      const day = i+1;
      const dt = new Date(year, month - 1, day);
      if(dt.getDay() === 0) ths[i].classList.add('sun');
    }
  }
})();
</script>

<style>
/* overall spacing */
.absen-margin{ margin-inline: 50px; overflow-x: hidden; }

/* grid: left fixed | center scroll | right fixed */
.absen-grid{
  display: grid;
  grid-template-columns: 270px 1fr 180px; /* adjust widths */
  gap: 0;
  align-items: start;
  position: relative;
  background: transparent;
  border-top: 1px solid #e9ecef;

  /* important: prevent the grid expanding horizontally beyond its container */
  overflow: hidden;
}

/* scroll containers */
.left-scroll, .center-scroll, .right-scroll{
  max-height: 60vh; /* adjust to desired visible height */
  overflow-y: auto;
}

/* ensure only center allows horizontal scroll; allow center to shrink */
.left-scroll { overflow-x: hidden; }
.right-scroll { overflow-x: hidden; }
.center-scroll {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  min-width: 0;           /* allow grid center column to shrink */
  max-width: 100%;        /* never exceed container width */
}

/* tables: center table can be wider but it will scroll inside center-scroll */
.left-table, .center-table, .right-table{ margin-bottom:0; border-collapse: separate; }
.center-table { width: max-content; table-layout: auto; }

/* keep thead sticky inside each scroll container */
.left-table thead th,
.center-table thead th,
.right-table thead th{ position: sticky; top: 0;  background: #fff; }

/* left pane visuals — sits above center when center scrolls under */
.absen-left{ position: relative; z-index: 20;}
.left-table thead th, .left-table tbody td{ background: #fff; }

/* give an edge shadow so center looks like going behind */
.left-scroll{ box-shadow: 12px 0 16px -12px rgba(0,0,0,.12); }

/* right pane visuals */
.absen-right{ position: relative; z-index: 6; }
.right-table thead th, .right-table tbody td{ background: #fff; }
.right-scroll{ box-shadow: -12px 0 16px -12px rgba(0,0,0,.12); }

/* day columns in center */
.center-table td, .center-table th{ white-space: nowrap; min-width: 64px; vertical-align: middle; text-align: center; }
.day-col{ min-width: 64px; }

/* chips */
.chip{display:inline-flex;align-items:center;gap:.35rem;padding:.15rem .45rem;border-radius:999px;
      font-size:.75rem;font-weight:600; line-height:1.1}
.chip-success{background:rgba(46,160,67,.12);color:#2ea043;border:1px solid rgba(46,160,67,.15)}
.chip-danger{ background:rgba(248,81,73,.12);color:#f85149;border:1px solid rgba(248,81,73,.15)}

/* small helpers */
.w-nowrap{ white-space: nowrap; }

/* Sunday indicator */
.dow.sun, .center-table thead th.sun { color:#ff6b6b; }

/* ensure header above center content but below left/right panes (left/right have z-index:6) */
.center-table thead th { z-index: 3; }

/* responsive: stack into single column on small screens */
@media (max-width: 767.98px){
  .absen-grid{ grid-template-columns: 1fr; }
  .left-scroll, .right-scroll{ display:none; }
  .center-scroll{ overflow:auto; }
  .absen-margin{ margin-inline: 16px; }
}
</style>
@endsection