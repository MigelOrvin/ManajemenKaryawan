<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $now   = Carbon::now();
        $month = (int)($request->query('month', $now->month));
        $year  = (int)($request->query('year',  $now->year));

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end   = (clone $start)->endOfMonth()->endOfDay();
        $lastDay = (int)$end->format('j');

      
$rows = DB::table('kehadiran')
    ->leftJoin('pegawai', 'kehadiran.user_id', '=', 'pegawai.user_id')
    ->select(
        'kehadiran.*',
        'pegawai.nama as nama',
        'pegawai.departemen as dept'
    )
    ->whereBetween('kehadiran.tanggal', [$start->toDateString(), $end->toDateString()])
    ->orderByRaw('pegawai.nama COLLATE NOCASE ASC')  // SQLite-friendly
    ->get();

$employees = collect();
$matrix = [];
$totals = [];

foreach ($rows as $r) {
    $uid = $r->user_id;
    $day = (int)\Carbon\Carbon::parse($r->tanggal)->format('j');

    if (!$employees->has($uid)) {
        // Title Case SEKALI di controller → ringan & konsisten
        $namaTitle = $this->titleCase($r->nama ?? '-');
        $employees[$uid] = (object)[
            'user_id'    => $uid,
            'name'       => $namaTitle,
            'department' => $r->dept ?? '-',
        ];
    }

    if (!isset($matrix[$uid])) $matrix[$uid] = [];
    $matrix[$uid][$day] = [
        'is_kerja'      => (bool)$r->is_kerja,
        'is_tidakhadir' => (bool)$r->is_tidakhadir,
        'jam_masuk'     => $r->jam_masuk,
        'jam_keluar'    => $r->jam_keluar,
    ];
}

$employees = $employees->sortBy('name');


        // === Hitung total per pegawai ===
        foreach ($matrix as $uid => $days) {
            $work = 0; $absent = 0;
            for ($d = 1; $d <= $lastDay; $d++) {
                if (!isset($days[$d])) continue;
                $work   += !empty($days[$d]['is_kerja']) ? 1 : 0;
                $absent += !empty($days[$d]['is_tidakhadir']) ? 1 : 0;
            }
            $totals[$uid] = ['work' => $work, 'absent' => $absent];
        }

        $months = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
            7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
        $years = range($now->year-1, $now->year+1);

        return view('absen.index', [
            'month'     => $month,
            'year'      => $year,
            'months'    => $months,
            'years'     => $years,
            'lastDay'   => $lastDay,
            'employees' => $employees->sortBy('nama'), // urut alfabet
            'matrix'    => $matrix,
            'totals'    => $totals,
        ]);
    }


    
    private function titleCase(?string $s): string {
    if (!$s) return '-';
    return mb_convert_case(trim($s), MB_CASE_TITLE, 'UTF-8');
}

}
