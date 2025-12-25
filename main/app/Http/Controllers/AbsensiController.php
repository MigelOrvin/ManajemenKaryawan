<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Collection;
use Illuminate\Database\Query\JoinClause;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\Response as HttpResponse;

class AbsensiController extends Controller
{
    public function index()
    {
        // Dropdown divisi dari pegawai
        $divisiList = DB::table('pegawai')
            ->select('departemen')
            ->whereNotNull('departemen')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen')
            ->toArray();

        // Default bulan berasal dari tanggal terakhir di kehadiran
        $lastDate = DB::table('kehadiran')->max('tanggal');
        $defYear  = $lastDate ? (int)date('Y', strtotime($lastDate)) : (int)date('Y');
        $defMonth = $lastDate ? (int)date('n', strtotime($lastDate)) : (int)date('n');

        return view('absen.index', compact('divisiList', 'defYear', 'defMonth'));
    }

    //UTILITIES

    private function formatNama(?string $nama): string
    {
        if (!$nama) {
            return '';
        }
        return ucwords(strtolower(trim($nama)));
    }

    private function formatDepartemen(?string $dept): string
    {
        if (!$dept) {
            return '';
        }
        $dept = strtoupper(trim($dept));
        switch ($dept) {
            case 'ADMIN':
                return 'Admin';
            case 'PABRIKCOWO':
                return 'Pabrik Cowo';
            case 'PABRIKCEWE':
                return 'Pabrik Cewe';
            case 'TOKORUMAH':
                return 'Toko Rumah';
            case 'TOKOABUSA':
                return 'Toko Abusa';
            case 'RUKO':
                return 'Ruko';
            default:
                // Return original capitalized if not matched
                return ucwords(strtolower(trim($dept)));
        }
    }

    private function getShiftTimes(string $dept): array
    {
        // Prefer settings from DB if available
        try {
            $nameRaw = trim($dept);
            $nameNorm = strtoupper(str_replace([' ', '-'], '', $nameRaw));

            // Attempt direct match first
            $row = DB::table('shift_settings')->where('division', $nameRaw)->first();

            // Fallback mapping for common normalized names
            if (!$row) {
                $map = [
                    'ADMIN' => 'Admin',
                    'RUKO' => 'Ruko',
                    'PABRIKCOWO' => 'Pabrik Cowo',
                    'PABRIKCEWE' => 'Pabrik Cewe',
                    'TOKORUMAH' => 'Toko Rumah',
                    'TOKOABUSA' => 'Toko Abusa',
                ];
                if (isset($map[$nameNorm])) {
                    $row = DB::table('shift_settings')->where('division', $map[$nameNorm])->first();
                }
            }

            if ($row) {
                return [
                    'masuk' => $row->jam_masuk,
                    'pulang' => $row->jam_pulang,
                    'lembur' => $row->jam_lembur ?? '16:30:00',
                ];
            }
        } catch (\Throwable $e) {
            // ignore and use defaults
        }

        // Hard defaults if settings missing (general default untuk divisi baru)
        $deptU = strtoupper(trim($dept));
        switch ($deptU) {
            case 'ADMIN':
                return ['masuk' => '08:15:00', 'pulang' => '16:00:00', 'lembur' => '16:30:00'];
            default:
                // Default umum untuk semua divisi lainnya (termasuk Toko Rumah, Toko Abusa, dll)
                return ['masuk' => '07:15:00', 'pulang' => '16:00:00', 'lembur' => '16:30:00'];
        }
    }

    private function countDaysInclusive(string $from, string $to): int
    {
        try {
            $f = strtotime($from);
            $t = strtotime($to);
            if ($f === false || $t === false) {
                return 0;
            }
            return max(0, (int)floor(($t - $f) / 86400) + 1);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    // === INTI AGREGASI ===
    private function perUserAggregate(string $from, string $to, ?string $divisi, ?string $search, int $totalDays): Collection
    {
        $totalDays = max(1, $totalDays);

        $q = DB::table('pegawai as p')
            ->leftJoin('kehadiran as k', function (JoinClause $j) use ($from, $to) {
                $j->whereRaw('CAST(p.user_id AS TEXT) = CAST(k.user_id AS TEXT)')
                    ->whereBetween('k.tanggal', [$from, $to]);
            });

        if (!empty($divisi)) {
            $q->where('p.departemen', $divisi);
        }

        if (!empty($search)) {
            $q->where(function ($w) use ($search) {
                $w->where('p.nama', 'like', '%' . $search . '%')
                    ->orWhere('p.user_id', 'like', '%' . $search . '%');
            });
        }

        $rows = $q->groupBy('p.user_id', 'p.nama', 'p.departemen')
            ->selectRaw('
                p.user_id,
                COALESCE(p.nama, p.user_id) AS nama,
                p.departemen,
                SUM(CASE WHEN k.is_kerja = 1 THEN 1 ELSE 0 END) AS hari_kerja,
                SUM(CASE WHEN k.is_tidakhadir = 1 THEN 1 ELSE 0 END) AS tidak_hadir,
                SUM(CASE WHEN ((k.jam_masuk IS NOT NULL AND k.jam_keluar IS NULL)
                             OR (k.jam_masuk IS NULL AND k.jam_keluar IS NOT NULL))
                         THEN 1 ELSE 0 END) AS total_anomali,
                ROUND((SUM(CASE WHEN k.is_kerja = 1 THEN 1 ELSE 0 END) * 100.0) / ?, 1) AS persen_kehadiran
            ', [$totalDays])
            ->orderBy('p.nama')
            ->get();

        $final = collect();

        foreach ($rows as $r) {
            $departemenRaw = $r->departemen;

            $r->nama = $this->formatNama($r->nama);
            $r->departemen = $this->formatDepartemen($r->departemen);
            $r->anomali_satu_absen = ($r->total_anomali ?? 0) > 0 ? 1 : 0;
            $r->persen_kehadiran = min(max((float)($r->persen_kehadiran ?? 0), 0), 100);

            $shift = $this->getShiftTimes($departemenRaw);
            $telat = 0;
            $cepat = 0;

            $absenList = DB::table('kehadiran')
                ->where('user_id', $r->user_id)
                ->whereBetween('tanggal', [$from, $to])
                ->select('jam_masuk', 'jam_keluar')
                ->get();

            foreach ($absenList as $abs) {
                if (!empty($abs->jam_masuk) && $abs->jam_masuk > $shift['masuk']) {
                    $telat++;
                }
                if (!empty($abs->jam_keluar) && $abs->jam_keluar < $shift['pulang']) {
                    $cepat++;
                }
            }

            $r->total_telat = $telat;
            $r->total_cepatpulang = $cepat;

            if (($r->hari_kerja ?? 0) == 0 && ($r->tidak_hadir ?? 0) == 0) {
                continue;
            }

            $final->push($r);
        }

        $final = $final->sortBy(function ($x) {
            return strtoupper($x->nama);
        })->values();

        return $final;
    }

    // === SUMMARY ===
    public function summary(Request $r): JsonResponse
    {
        $from = $r->query('from') ?: date('Y-m-01');
        $to   = $r->query('to') ?: date('Y-m-t');
        $div  = $r->query('divisi');
        $qStr = $r->query('q');

        try {
            $totalDays = $this->countDaysInclusive($from, $to);
            if ($totalDays <= 0) {
                return response()->json([
                    'total_pegawai' => 0,
                    'rata_rata_hadir' => 0.0,
                    'rata_rata_tidak_hadir' => 0.0,
                    'rata_rata_persen_kehadiran' => 0.0,
                ]);
            }

            /** @var Collection<int, object> $employees */
            $employees = $this->perUserAggregate($from, $to, $div, $qStr, $totalDays);

            // Calculate averages from all employees' attendance data
            $totalPegawai = $employees->count();
            
            // Average of days present per employee
            $rataRataHadir = $totalPegawai > 0 
                ? round($employees->avg('hari_kerja') ?: 0, 1) 
                : 0.0;
            
            // Average of days absent per employee
            $rataRataTidakHadir = $totalPegawai > 0 
                ? round($employees->avg('tidak_hadir') ?: 0, 1) 
                : 0.0;
            
            // Average attendance percentage across all employees
            $rataRataPersenKehadiran = $totalPegawai > 0 
                ? round($employees->avg('persen_kehadiran') ?: 0.0, 1) 
                : 0.0;

            return response()->json([
                'total_pegawai' => $totalPegawai,
                'rata_rata_hadir' => $rataRataHadir,
                'rata_rata_tidak_hadir' => $rataRataTidakHadir,
                'rata_rata_persen_kehadiran' => $rataRataPersenKehadiran,
            ]);
        } catch (\Throwable $e) {
            Log::error('summary error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get attendance grid data for all employees
     * 
     * @param Request $r
     * @return JsonResponse
     */
    // === GRID ===
    public function grid(Request $r): JsonResponse
    {
        /** @var Request $r */
        $from   = $r->query('from') ?: date('Y-m-01');
        $to     = $r->query('to') ?: date('Y-m-t');
        $divisi = $r->query('divisi');
        $search = $r->query('q');

        try {
            $totalDays = $this->countDaysInclusive($from, $to);
            if ($totalDays <= 0) {
                return response()->json([]);
            }

            /** @var Collection<int, object> $employees */
            $employees = $this->perUserAggregate($from, $to, $divisi, $search, $totalDays);

            return response()->json($employees, 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            Log::error('grid error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get detailed attendance calendar for a specific employee
     * 
     * @param Request $r
     * @param string $user_id
     * @param int $year
     * @param int $month
     * @return JsonResponse
     */
    // === ATTENDANCE DETAIL (Calendar Modal) ===
    public function detail(Request $r, string $user_id, int $year, int $month): JsonResponse
    {
        /** @var Request $r */
        /** @var string $user_id */
        /** @var int $year */
        /** @var int $month */
        try {
            if ($month < 1 || $month > 12 || $year < 1900 || $year > 2100) {
                return response()->json(['error' => 'Tahun atau bulan tidak valid'], 400);
            }

            $firstDay = date('Y-m-01', mktime(0, 0, 0, $month, 1, $year));
            $lastDay = date('Y-m-t', mktime(0, 0, 0, $month, 1, $year));

            $records = DB::table('kehadiran')
                ->where('user_id', $user_id)
                ->whereBetween('tanggal', [$firstDay, $lastDay])
                ->select('tanggal', 'jam_masuk', 'jam_keluar')
                ->get();

            $pegawai = DB::table('pegawai')->where('user_id', $user_id)->first();

            if (!$pegawai) {
                return response()->json(['error' => 'Pegawai tidak ditemukan'], 404);
            }

            $shift = $this->getShiftTimes($pegawai->departemen ?? 'ADMIN');

            $calendarData = [];
            $daysInMonth = (int)date('t', mktime(0, 0, 0, $month, 1, $year));
            $totalTelat = 0;
            $totalCepatPulang = 0;

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
                $dayOfWeek = (int)date('w', strtotime($dateStr));

                $calendarData[$dateStr] = [
                    'day' => $d,
                    'dow' => $dayOfWeek,
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                    'telat' => false,
                    'cepat_pulang' => false,
                    'status' => $dayOfWeek === 0 ? 'libur' : 'tidak_kerja',
                ];
            }

            foreach ($records as $rec) {
                $dateStr = $rec->tanggal;
                if (isset($calendarData[$dateStr])) {
                    $calendarData[$dateStr]['jam_masuk'] = $rec->jam_masuk;
                    $calendarData[$dateStr]['jam_keluar'] = $rec->jam_keluar;

                    if (empty($rec->jam_masuk) && empty($rec->jam_keluar)) {
                        $calendarData[$dateStr]['status'] = 'absen';
                    } else {
                        $calendarData[$dateStr]['status'] = 'kerja';
                        if (!empty($rec->jam_masuk) && $rec->jam_masuk > $shift['masuk']) {
                            $calendarData[$dateStr]['telat'] = true;
                            $totalTelat++;
                        }
                        if (!empty($rec->jam_keluar) && $rec->jam_keluar < $shift['pulang']) {
                            $calendarData[$dateStr]['cepat_pulang'] = true;
                            $totalCepatPulang++;
                        }
                    }
                }
            }

            return response()->json([
                'user_id' => $user_id,
                'nama' => $pegawai->nama ?? $user_id,
                'tahun' => $year,
                'bulan' => $month,
                'bulan_text' => $this->getBulanText($month),
                'shift_masuk' => $shift['masuk'],
                'shift_pulang' => $shift['pulang'],
                'total_telat' => $totalTelat,
                'total_cepat_pulang' => $totalCepatPulang,
                'calendar' => $calendarData,
            ]);
        } catch (\Throwable $e) {
            Log::error('detail error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Convert month number to Indonesian month name
     * 
     * @param int $month Month number (1-12)
     * @return string Indonesian month name
     */
    private function getBulanText(int $month): string
    {
        /** @var int $month */
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $months[$month] ?? 'Bulan Tidak Valid';
    }

    /**
     * Export attendance data to PDF or Excel
     * 
     * @param Request $r
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\Response
     */
    /**
     * @return HttpResponse|BinaryFileResponse
     */
    public function export(Request $r)
    {
        /** @var Request $r */
        $from = $r->query('from') ?: date('Y-m-01');
        $to = $r->query('to') ?: date('Y-m-t');
        $divisi = $r->query('divisi');
        $search = $r->query('q');
        $format = $r->query('format', 'pdf'); // pdf or excel

        try {
            $totalDays = $this->countDaysInclusive($from, $to);
            if ($totalDays <= 0) {
                return response('Invalid date range', 400);
            }

            // Get all employee data
            /** @var Collection<int, object> $employees */
            $employees = $this->perUserAggregate($from, $to, $divisi, $search, $totalDays);
            
            // Get dates in range
            $dates = [];
            $current = strtotime($from);
            $end = strtotime($to);
            
            while ($current <= $end) {
                $dates[] = date('Y-m-d', $current);
                $current = strtotime('+1 day', $current);
            }

            // Get attendance records for all employees in date range
            $userIds = $employees->pluck('user_id')->toArray();
            /** @var Collection<string, Collection<int, object>> $attendanceRecords */
            $attendanceRecords = DB::table('kehadiran')
                ->whereIn('user_id', $userIds)
                ->whereBetween('tanggal', [$from, $to])
                ->select('user_id', 'tanggal', 'jam_masuk', 'jam_keluar')
                ->get()
                ->groupBy('user_id');

            // Prepare data for export
            $exportData = [];
            foreach ($employees as $employee) {
                $employeeData = [
                    'nama' => $employee->nama,
                    'departemen' => $employee->departemen,
                    'dates' => []
                ];

                /** @var Collection<int, object> $userRecords */
                $userRecords = $attendanceRecords->get($employee->user_id, collect());
                /** @var Collection<string, object> $recordsByDate */
                $recordsByDate = $userRecords->keyBy('tanggal');

                foreach ($dates as $date) {
                    $record = $recordsByDate->get($date);
                    $employeeData['dates'][$date] = [
                        'jam_masuk' => $record->jam_masuk ?? '-',
                        'jam_keluar' => $record->jam_keluar ?? '-',
                        'dow' => (int)date('w', strtotime($date)) // day of week (0=Sun)
                    ];
                }

                $employeeData['hadir'] = $employee->hari_kerja ?? 0;
                $employeeData['tidak_hadir'] = $employee->tidak_hadir ?? 0;

                $exportData[] = $employeeData;
            }

            // Sort by departemen then nama
            usort($exportData, function($a, $b) {
                $deptCompare = strcmp($a['departemen'], $b['departemen']);
                if ($deptCompare !== 0) return $deptCompare;
                return strcmp($a['nama'], $b['nama']);
            });

            $viewData = [
                'data' => $exportData,
                'dates' => $dates,
                'from' => $from,
                'to' => $to,
                'divisi' => $divisi,
                'search' => $search,
                'period' => date('d M Y', strtotime($from)) . ' - ' . date('d M Y', strtotime($to))
            ];

            if ($format === 'excel') {
                return $this->exportExcel($viewData);
            } else {
                return $this->exportPDF($viewData);
            }

        } catch (\Throwable $e) {
            Log::error('export error: ' . $e->getMessage());
            return response('Export failed: ' . $e->getMessage(), 500);
        }
    }

    /** @param array<string,mixed> $viewData */
    private function exportPDF(array $viewData): HttpResponse
    {
        // avoid direct param reference to silence some analyzers
        $args = func_get_args();
        /** @var array<string,mixed> $dataLocal */
        $dataLocal = $args[0] ?? [];
        $pdf = Pdf::loadView('absen.export-pdf', $dataLocal);
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'Laporan_Absensi_' . date('YmdHis') . '.pdf';
        return $pdf->download($filename);
    }

    /** @param array<string,mixed> $viewData */
    private function exportExcel(array $viewData): BinaryFileResponse
    {
        // normalize view payload for static analyzers and avoid direct param reference
        $args = func_get_args();
        /** @var array<string,mixed> $dataLocal */
        $dataLocal = $args[0] ?? [];
        /** @var array<int,string> $dates */
        $dates = isset($dataLocal['dates']) && is_array($dataLocal['dates']) ? $dataLocal['dates'] : [];
        /** @var array<int,array<string,mixed>> $rowsData */
        $rowsData = isset($dataLocal['data']) && is_array($dataLocal['data']) ? $dataLocal['data'] : [];
        $period = isset($dataLocal['period']) ? (string)$dataLocal['period'] : '';
        $divisiFilter = isset($dataLocal['divisi']) ? (string)$dataLocal['divisi'] : '';
        $searchFilter = isset($dataLocal['search']) ? (string)$dataLocal['search'] : '';
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
    $totalCols = count($dates) + 4;
        $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);
        
        // Title
        $sheet->setCellValue('A1', 'LAPORAN ABSENSI KARYAWAN');
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF3B82F6');
        $sheet->getStyle('A1')->getFont()->getColor()->setARGB('FFFFFFFF');
        $sheet->getRowDimension(1)->setRowHeight(30);
        
        // Period
    $sheet->setCellValue('A2', 'Periode: ' . $period);
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->getStyle('A2')->getFont()->setSize(11);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFEFF6FF');
        
        $currentRow = 3;
        
        // Filter info
        if (!empty($divisiFilter) || !empty($searchFilter)) {
            $filterText = '';
            if (!empty($divisiFilter)) $filterText .= 'Divisi: ' . $divisiFilter . ' ';
            if (!empty($searchFilter)) $filterText .= '| Pencarian: "' . $searchFilter . '"';
            
            $sheet->setCellValue("A{$currentRow}", $filterText);
            $sheet->mergeCells("A{$currentRow}:{$lastCol}{$currentRow}");
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("A{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8FAFC');
            $currentRow++;
        }
        
        // Column headers
        $headerRow = $currentRow;
        $sheet->setCellValue("A{$headerRow}", 'Nama');
        $sheet->setCellValue("B{$headerRow}", 'Departemen');
        
        $col = 3;
    foreach ($dates as $date) {
            $dayNum = (int)date('j', strtotime($date));
            $dow = (int)date('w', strtotime($date));
            $isSunday = $dow === 0;
            
            $cellCoord = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $sheet->setCellValue("{$cellCoord}{$headerRow}", $dayNum);
            $sheet->getStyle("{$cellCoord}{$headerRow}")->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB($isSunday ? 'FFFEE2E2' : 'FF2563EB');
            $sheet->getStyle("{$cellCoord}{$headerRow}")->getFont()->getColor()
                ->setARGB($isSunday ? 'FF991B1B' : 'FFFFFFFF');
            $sheet->getColumnDimension($cellCoord)->setWidth(8);
            $col++;
        }
        
        $hadirCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
        $absenCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
        
        $sheet->setCellValue("{$hadirCol}{$headerRow}", 'Hadir');
        $sheet->setCellValue("{$absenCol}{$headerRow}", 'Tidak Hadir');
        
        // Style header
        $sheet->getStyle("A{$headerRow}:{$absenCol}{$headerRow}")->getFont()->setBold(true);
        $sheet->getStyle("A{$headerRow}:{$absenCol}{$headerRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle("A{$headerRow}:B{$headerRow}")->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF2563EB');
        $sheet->getStyle("A{$headerRow}:B{$headerRow}")->getFont()->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle("{$hadirCol}{$headerRow}")->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF22C55E');
        $sheet->getStyle("{$hadirCol}{$headerRow}")->getFont()->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle("{$absenCol}{$headerRow}")->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFEF4444');
        $sheet->getStyle("{$absenCol}{$headerRow}")->getFont()->getColor()->setARGB('FFFFFFFF');
        
        $sheet->getColumnDimension('A')->setWidth(25);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension($hadirCol)->setWidth(8);
        $sheet->getColumnDimension($absenCol)->setWidth(8);
        $sheet->getRowDimension($headerRow)->setRowHeight(20);
        
        // Data rows
        $currentRow = $headerRow + 1;
    foreach ($rowsData as $employee) {
            $sheet->setCellValue("A{$currentRow}", $employee['nama']);
            $sheet->setCellValue("B{$currentRow}", $employee['departemen']);
            
            $col = 3;
            foreach ($dates as $date) {
                $attendance = $employee['dates'][$date];
                $isSunday = $attendance['dow'] === 0;
                $hasIn = $attendance['jam_masuk'] !== '-';
                $hasOut = $attendance['jam_keluar'] !== '-';
                
                $timeIn = $hasIn ? substr($attendance['jam_masuk'], 0, 5) : '-';
                $timeOut = $hasOut ? substr($attendance['jam_keluar'], 0, 5) : '-';
                
                $cellValue = ($hasIn || $hasOut) ? $timeIn . "\n" . $timeOut : '-';
                $cellCoord = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
                
                $sheet->setCellValue("{$cellCoord}{$currentRow}", $cellValue);
                $sheet->getStyle("{$cellCoord}{$currentRow}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);
                
                if ($isSunday) {
                    $sheet->getStyle("{$cellCoord}{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFFEE2E2');
                } elseif (!$hasIn && !$hasOut) {
                    $sheet->getStyle("{$cellCoord}{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFF8FAFC');
                }
                
                $col++;
            }
            
            $sheet->setCellValue("{$hadirCol}{$currentRow}", $employee['hadir']);
            $sheet->setCellValue("{$absenCol}{$currentRow}", $employee['tidak_hadir']);
            
            $sheet->getStyle("A{$currentRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$currentRow}:B{$currentRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("{$hadirCol}{$currentRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("{$hadirCol}{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFDCFCE7');
            $sheet->getStyle("{$hadirCol}{$currentRow}")->getFont()->getColor()->setARGB('FF166534');
            $sheet->getStyle("{$hadirCol}{$currentRow}")->getFont()->setBold(true);
            
            $sheet->getStyle("{$absenCol}{$currentRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("{$absenCol}{$currentRow}")->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFEE2E2');
            $sheet->getStyle("{$absenCol}{$currentRow}")->getFont()->getColor()->setARGB('FF991B1B');
            $sheet->getStyle("{$absenCol}{$currentRow}")->getFont()->setBold(true);
            
            $sheet->getRowDimension($currentRow)->setRowHeight(30);
            $currentRow++;
        }
        
        // Footer
        $footerRow = $currentRow;
    $sheet->setCellValue("A{$footerRow}", 'Dicetak pada: ' . date('d M Y H:i') . ' | Total Karyawan: ' . count($rowsData));
        $sheet->mergeCells("A{$footerRow}:{$absenCol}{$footerRow}");
        $sheet->getStyle("A{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle("A{$footerRow}")->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF8FAFC');
        $sheet->getStyle("A{$footerRow}")->getFont()->setSize(8)->getColor()->setARGB('FF94A3B8');
        
        // Borders
        $sheet->getStyle("A{$headerRow}:{$absenCol}" . ($currentRow - 1))
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Save
        $filename = 'Laporan_Absensi_' . date('YmdHis') . '.xlsx';
        $tempFile = storage_path('app/temp/' . $filename);
        
        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);
        
        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
}
