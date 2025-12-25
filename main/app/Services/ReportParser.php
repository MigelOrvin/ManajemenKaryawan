<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use DateTime;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReportParser
{
    /** Rentang waktu siang untuk klasifikasi single-scan sebagai "keluar" */
    private const NOON_HOUR = 12;

    /** Pola rentang periode - support multiple formats */
    // Format 1: dd/mm/yyyy~dd/mm/yyyy (e.g., "01/07/2025~31/07/2025")
    private const PERIOD_RE_DMY = '/(\d{2})\/(\d{2})\/(\d{4})~(\d{2})\/(\d{2})\/(\d{4})/';
    
    // Format 2: yyyy-mm-dd~yyyy-mm-dd (e.g., "2025-11-01~2025-11-29")
    private const PERIOD_RE_YMD = '/(\d{4})-(\d{2})-(\d{2})~(\d{4})-(\d{2})-(\d{2})/';
    
    /** Storage untuk conflict detection */
    private array $uidConflicts = [];
    private array $tempAttendances = [];
    private array $tempMonthly = [];

    /** Struktur mapping blok per karyawan di satu sheet */
    private const BLOCKS = [
        // Pegawai 1 (kolom referensi pertama)
        [
            'uid'   => 'J5',
            'name'  => 'J4',
            'dept'  => 'B4',
            'period' => 'B5',
            'sum_absent' => 'A8',
            'sum_work'   => 'E8',
            'date_col'   => 'A',   // tanggal mulai di A13
            'date_row0'  => 13,
            'time_from'  => 'B',   // jam tersebar dari B13..M13
            'time_to'    => 'M',
        ],
        // Pegawai 2
        [
            'uid'   => 'Y5',
            'name'  => 'Y4',
            'dept'  => 'Q4',
            'period' => 'Q5', // mengikuti pola “kembar” dengan blok; kalau sebenarnya tetap B5, parser masih punya fallback dari blok1
            'sum_absent' => 'P8',
            'sum_work'   => 'T8',
            'date_col'   => 'P',
            'date_row0'  => 13,
            'time_from'  => 'Q',
            'time_to'    => 'AB',
        ],
        // Pegawai 3
        [
            'uid'   => 'AN5',
            'name'  => 'AN4',
            'dept'  => 'AF4',
            'period' => 'AF5',
            'sum_absent' => 'AE8',
            'sum_work'   => 'AI8',
            'date_col'   => 'AE',
            'date_row0'  => 13,
            'time_from'  => 'AF',
            'time_to'    => 'AQ',
        ],
    ];

    private function iterColumns(string $from, string $to): array
    {
        $cols = [];
        $f = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($from);
        $t = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($to);
        for ($i = $f; $i <= $t; $i++) {
            $cols[] = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
        }
        return $cols;
    }

    private function parsePeriod(?string $raw): ?array
    {
        if (!$raw) return null;
        
        $raw = trim($raw);
        
        // Try Format 1: dd/mm/yyyy~dd/mm/yyyy
        if (preg_match(self::PERIOD_RE_DMY, $raw, $m)) {
            $from = sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]);
            $to   = sprintf('%04d-%02d-%02d', (int)$m[6], (int)$m[5], (int)$m[4]);
            return ['from' => $from, 'to' => $to];
        }
        
        // Try Format 2: yyyy-mm-dd~yyyy-mm-dd
        if (preg_match(self::PERIOD_RE_YMD, $raw, $m)) {
            $from = sprintf('%04d-%02d-%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
            $to   = sprintf('%04d-%02d-%02d', (int)$m[4], (int)$m[5], (int)$m[6]);
            return ['from' => $from, 'to' => $to];
        }
        
        return null;
    }

    private function intvalCell($val): int
    {
        if ($val === null || $val === '') return 0;
        if (is_numeric($val)) return (int)$val;
        $digits = preg_replace('/[^\d]/', '', (string)$val);
        return (int)($digits ?: 0);
    }

    /** Cek apakah string jam "HH:MM" atau "HH:MM:SS" */
    private function isTimeString(?string $v): bool
    {
        if ($v === null) return false;
        $v = trim((string)$v);
        return (bool)preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $v);
    }


    private function normTime(string $v): string
    {
        $v = trim($v);
        if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $v, $m)) {
            $h = (int)$m[1];
            $mi = (int)$m[2];
            $s = isset($m[3]) ? (int)$m[3] : 0;
            return sprintf('%02d:%02d:%02d', $h, $mi, $s);
        }
        return $v;
    }


    private function parseDateLabel(string $label, array $period): ?string
    {
        $label = trim($label);
        if ($label === '' || $label === null) return null;

        // Support berbagai format:
        // 1. "01 Sa" (digit + space + hari singkat)
        // 2. "1 Mo" (digit tanpa leading zero)
        // 3. "01Sa" (tanpa space)
        // 4. "01 Sabtu" (full day name Indonesia)
        // 5. "01 Saturday" (full day name English)
        
        // Extract digit(s) di awal string
        if (!preg_match('/^(\d{1,2})/', $label, $m)) return null;
        $d = (int)$m[1];
        
        // Validasi range tanggal (1-31)
        if ($d < 1 || $d > 31) return null;

        // Gunakan bulan & tahun dari period.from
        $from = new DateTimeImmutable($period['from']);
        
        // Cek apakah tanggal valid untuk bulan ini
        $year = (int)$from->format('Y');
        $month = (int)$from->format('m');
        $lastDay = (int)$from->format('t'); // jumlah hari di bulan ini
        
        // Jika tanggal melebihi hari terakhir bulan, skip (misal: 31 Feb)
        if ($d > $lastDay) return null;
        
        try {
            $date = $from->setDate($year, $month, $d);
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }


    private function parseBlock(Worksheet $ws, array $block, string $fallbackPeriodCell, string $sourceFile): array
    {
        $employees = [];
        $attend = [];
        $monthly = [];

        // Baca identitas pegawai
        $uid = trim((string)$ws->getCell($block['uid'])->getCalculatedValue());
        $name = trim((string)$ws->getCell($block['name'])->getCalculatedValue());
        $dept = trim((string)$ws->getCell($block['dept'])->getCalculatedValue());

        // Jika block kosong (misal sheet terakhir tidak pas 3 orang)
        if ($uid === '' && $name === '') {
            return [$employees, $attend, $monthly];
        }

        // Period bisa ada di blok atau fallback ke B5
        $periodRaw = (string)$ws->getCell($block['period'])->getCalculatedValue();
        if (!$periodRaw) {
            $periodRaw = (string)$ws->getCell($fallbackPeriodCell)->getCalculatedValue();
        }
        
        Log::info("🗓️ Period raw value", [
            'block_period_cell' => $block['period'],
            'fallback_cell' => $fallbackPeriodCell,
            'raw_value' => $periodRaw,
            'name' => $name,
        ]);
        
        $period = $this->parsePeriod($periodRaw);
        
        if (!$period) {
            Log::warning("⚠️ Period parse FAILED", [
                'raw' => $periodRaw,
                'name' => $name,
                'dept' => $dept,
            ]);
        }
        
        // Jika gagal parse period, tetap lanjut tanpa isian period (bisa null)
        $periodFrom = $period['from'] ?? null;
        $periodTo   = $period['to']   ?? null;

        // Ringkasan bulanan
        $sumAbsent = $this->intvalCell($ws->getCell($block['sum_absent'])->getCalculatedValue());
        $sumWork   = $this->intvalCell($ws->getCell($block['sum_work'])->getCalculatedValue());

        // Kumpulkan employee unik

        $userId = $this->findOrCreatePegawai($uid, $name, $dept, $periodTo);

        $employees[] = [
            'user_id'    => $userId,
            'nama'       => $name,
            'departemen' => $dept,
            'uid_excel'  => $uid,
        ];


        // Bulanan (jika period tersedia)
        if ($periodFrom) {
            $dt = new DateTime($periodFrom);
            $monthly[] = [
                'user_id'          => $userId,
                'year'             => (int)$dt->format('Y'),
                'month'            => (int)$dt->format('n'),
                'hari_kerja'       => $sumWork,
                'hari_tidakhadir'  => $sumAbsent,
                'source_filename'  => $sourceFile,
                'updated_at'     => now(),
            ];
        }

        // Iterasi baris tanggal mulai row0 sampai kosong
        $row = (int)$block['date_row0'];
        $cols = $this->iterColumns($block['time_from'], $block['time_to']);
        $dateCol = $block['date_col'];

        while (true) {
            $dateLabel = (string)$ws->getCell($dateCol . $row)->getCalculatedValue();
            $date = $period ? $this->parseDateLabel($dateLabel, $period) : null;

            if (!$date) {
                // berhenti saat tanggal kosong
                break;
            }

            // Kumpulkan semua jam valid di baris ini
            $times = [];
            foreach ($cols as $c) {
                $val = $ws->getCell($c . $row)->getFormattedValue();
                if ($val === null || trim((string)$val) === '') continue;

                $str = trim((string)$val);
                // Jika cell menyimpan Excel time serial number, getFormattedValue sudah memberi "HH:MM:SS"
                if ($this->isTimeString($str)) {
                    $times[] = $this->normTime($str);
                }
            }

            // Tentukan jam masuk/keluar
            $jamMasuk = null;
            $jamKeluar = null;

            if (count($times) >= 2) {
                // earliest -> masuk, latest -> keluar
                sort($times);
                $jamMasuk = $times[0];
                $jamKeluar = $times[count($times) - 1];
            } elseif (count($times) === 1) {
                $t = $times[0];
                $h = (int)substr($t, 0, 2);
                if ($h >= self::NOON_HOUR) {
                    $jamKeluar = $t;
                } else {
                    $jamMasuk = $t;
                }
            }

            // Flag harian dasar (bisa ditingkatkan jika perlu)
            $isAbsent = (count($times) === 0);
            $isWork   = !$isAbsent;

            $attend[] = [
                'user_id'           => $userId,
                'tanggal'           => $date,
                'jam_masuk'         => $jamMasuk,
                'jam_keluar'        => $jamKeluar,
                'is_kerja'          => $isWork,
                'is_tidakhadir'     => $isAbsent,
                'source_period_from' => $periodFrom,
                'source_period_to'  => $periodTo,
                'source_filename'   => $sourceFile,
            ];

            $row++;
        }

        return [$employees, $attend, $monthly];
    }

    /**
     * Parse keseluruhan file Excel.
     * @return array [$employees, $attendances, $monthly]
     */
    public function parse(string $path): array
    {
        // Reset conflict storage
        $this->uidConflicts = [];
        $this->tempAttendances = [];
        $this->tempMonthly = [];
        
        $spread = IOFactory::load($path);
        $employees = [];
        $attendances = [];
        $monthly = [];

        $sheets = $spread->getAllSheets();
        $sourceFile = basename($path);

        foreach ($sheets as $index => $ws) {
            // Skip 2 sheet pertama (pengaturan shift, analisa kehadiran)
            if ($index < 2) continue;

            // Fallback period cell untuk sheet ini (B5)
            $fallbackPeriodCell = 'B5';

            foreach (self::BLOCKS as $block) {
                [$emps, $atts, $mons] = $this->parseBlock($ws, $block, $fallbackPeriodCell, $sourceFile);

                // Jika blok kosong di sheet terakhir, parseBlock mengembalikan kosong
                if (!empty($emps)) {
                    $employees = array_merge($employees, $emps);
                }
                if (!empty($atts)) {
                    $attendances = array_merge($attendances, $atts);
                }
                if (!empty($mons)) {
                    $monthly = array_merge($monthly, $mons);
                }
            }
        }

        // Unik-kan employees by user_id (prioritaskan entri terakhir)
        $uniqEmp = [];
        foreach ($employees as $e) {
            $uniqEmp[$e['user_id']] = $e;
        }
        $employees = array_values($uniqEmp);

        return [$employees, $attendances, $monthly];
    }

    private function findOrCreatePegawai(string $uid_excel, string $nama, string $departemen, ?string $periodTo = null): string
    {
        // Normalisasi untuk pencarian case-insensitive
        $namaNorm = strtoupper(trim($nama));
        $uidNorm  = trim((string)$uid_excel);
        $deptNorm = trim($departemen);

        Log::info("🔍 findOrCreatePegawai called", [
            'nama' => $nama,
            'uid_excel' => $uidNorm,
            'departemen' => $deptNorm,
            'periodTo' => $periodTo,
        ]);
        // 1️⃣ PRIORITAS PERTAMA: DETEKSI CALON CONFLICT
        // Ambil pegawai lain dengan nama & departemen sama tetapi UID berbeda (tanpa peduli aktif/tidak)
        $possibleConflict = DB::table('pegawai')
            ->where('nama', trim($nama))
            ->where('departemen', $deptNorm)
            ->where('uid_excel', '!=', $uidNorm)
            ->orderByDesc('updated_at')
            ->first();

        $conflictTriggered = false;
        $inactiveReason = null;
        $thresholdDays = 25; // ambang batas dianggap lama tidak absen

        if ($possibleConflict) {
            // Evaluasi kondisi: pegawai lama tidak aktif ATAU terakhir_kerja lebih tua dari now()-threshold
            $lastWork = $possibleConflict->terakhir_kerja ? Carbon::parse($possibleConflict->terakhir_kerja) : null;
            $ageOk = $lastWork ? $lastWork->lt(Carbon::now()->subDays($thresholdDays)) : false;
            $isInactiveFlag = !$possibleConflict->masih_kerja;
            $isActiveChange = !$isInactiveFlag && !$ageOk; // aktif & terbaru tapi UID berganti → kemungkinan bug mesin

            if ($isInactiveFlag) {
                $conflictTriggered = true;
                $inactiveReason = 'flag_inactive';
            } elseif ($ageOk) {
                $conflictTriggered = true;
                $inactiveReason = 'stale_last_work';
            } elseif ($isActiveChange) {
                // Tetap treat sebagai conflict agar user memutuskan merge atau separate
                $conflictTriggered = true;
                $inactiveReason = 'active_uid_change';
            }
        }

        Log::info('🔎 Conflict pre-check', [
            'found_other_uid' => $possibleConflict ? 'YES' : 'NO',
            'other_uid' => $possibleConflict->uid_excel ?? null,
            'other_user_id' => $possibleConflict->user_id ?? null,
            'conflictTriggered' => $conflictTriggered ? 'YES' : 'NO',
            'reason' => $inactiveReason,
        ]);

        if ($conflictTriggered && $possibleConflict) {
            // === TIME-AWARE CONFLICT DETECTION ===
            // Jika data yang diimport lebih lama dari UID yang sekarang aktif, SKIP conflict
            if ($periodTo) {
                $currentUidHistory = DB::table('pegawai_uid_history')
                    ->where('user_id', $possibleConflict->user_id)
                    ->where('is_current', true)
                    ->orderBy('last_seen', 'desc')
                    ->first();
                
                if ($currentUidHistory && $currentUidHistory->last_seen) {
                    // Bandingkan periode import dengan last_seen UID aktif
                    if ($periodTo < $currentUidHistory->last_seen) {
                        Log::info('⏸️ SKIP CONFLICT - Import data is older than current UID', [
                            'nama' => $nama,
                            'import_period_to' => $periodTo,
                            'current_uid_last_seen' => $currentUidHistory->last_seen,
                            'current_uid' => $currentUidHistory->uid_excel,
                            'import_uid' => $uidNorm,
                        ]);
                        
                        // Return user_id yang sudah ada, tidak trigger conflict
                        return $possibleConflict->user_id;
                    }
                }
            }
            
            $tempUserId = uniqid('TEMP_');

            Log::warning('🔥 CONFLICT DETECTED (enhanced)', [
                'temp_user_id' => $tempUserId,
                'old_user_id' => $possibleConflict->user_id,
                'old_uid' => $possibleConflict->uid_excel,
                'new_uid' => $uidNorm,
                'nama' => trim($nama),
                'reason' => $inactiveReason,
                'old_last_work' => $possibleConflict->terakhir_kerja ?? null,
            ]);

            $this->uidConflicts[] = [
                'temp_user_id'    => $tempUserId,
                'old_user_id'     => $possibleConflict->user_id,
                'old_uid_excel'   => $possibleConflict->uid_excel,
                'new_uid_excel'   => $uidNorm,
                'nama'            => trim($nama),
                'departemen'      => $deptNorm,
                'old_is_active'   => (bool)$possibleConflict->masih_kerja,
                'old_terakhir_kerja' => $possibleConflict->terakhir_kerja,
                'trigger_reason'  => $inactiveReason,
                'threshold_days'  => $thresholdDays,
            ];

            Log::info('📦 Total conflicts stored: ' . count($this->uidConflicts));
            return $tempUserId; // gunakan temp id dulu
        }

        // 2️⃣ Cek apakah sudah ada kombinasi nama + UID (case-insensitive, exact match)
        $pegawai = DB::table('pegawai')
            ->whereRaw('TRIM(UPPER(nama)) = ?', [$namaNorm])
            ->where('uid_excel', $uidNorm)
            ->first();

        if ($pegawai) {
            return $pegawai->user_id; // gunakan user_id lama
        }

        // 2a️⃣ LEVERAGE UID HISTORY: Cek apakah UID baru ini pernah jadi UID lama pegawai yang ada
        // (misal: Agustus pakai UID 38, merge jadi 5, November import lagi 38 → harus deteksi sebagai conflict dengan user yang sama)
        $historyMatch = DB::table('pegawai_uid_history')
            ->where('uid_excel', $uidNorm)
            ->where('is_current', false) // hanya cek UID yang TIDAK sedang aktif (sudah diganti)
            ->first();
        
        if ($historyMatch) {
            // Cek apakah user_id dari history masih ada dan namanya cocok
            $historicalUser = DB::table('pegawai')
                ->where('user_id', $historyMatch->user_id)
                ->whereRaw('TRIM(UPPER(nama)) = ?', [$namaNorm])
                ->first();
            
            if ($historicalUser && $historicalUser->uid_excel !== $uidNorm) {
                // UID ini pernah dipakai user yang sama → kemungkinan besar masih orang yang sama
                // Tapi UID sekarang berbeda → trigger conflict agar user bisa memutuskan
                Log::info('🕰️ UID history match found', [
                    'current_uid' => $uidNorm,
                    'historical_user_id' => $historicalUser->user_id,
                    'current_user_uid' => $historicalUser->uid_excel,
                    'nama' => $nama,
                    'history_last_seen' => $historyMatch->last_seen ?? null,
                ]);
                
                // Trigger conflict dengan alasan history
                $tempUserId = uniqid('TEMP_');
                $this->uidConflicts[] = [
                    'temp_user_id'    => $tempUserId,
                    'old_user_id'     => $historicalUser->user_id,
                    'old_uid_excel'   => $historicalUser->uid_excel,
                    'new_uid_excel'   => $uidNorm,
                    'nama'            => trim($nama),
                    'departemen'      => $deptNorm,
                    'old_is_active'   => (bool)$historicalUser->masih_kerja,
                    'old_terakhir_kerja' => $historicalUser->terakhir_kerja,
                    'trigger_reason'  => 'uid_history_match',
                    'threshold_days'  => $thresholdDays,
                ];
                
                Log::info('📦 Total conflicts stored: ' . count($this->uidConflicts));
                return $tempUserId;
            }
        }

        // 3️⃣ Cek apakah UID Excel pernah dipakai tapi nama berbeda (log biasa)
        $conflict = DB::table('pegawai')
            ->where('uid_excel', $uidNorm)
            ->first();

        // 4️⃣ Buat user_id baru (pegawai benar-benar baru)
        $userId = uniqid('U');
        DB::table('pegawai')->insert([
            'user_id'     => $userId,
            'nama'        => trim($nama),
            'departemen'  => $deptNorm,
            'uid_excel'   => $uidNorm,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // 5️⃣ Log kalau UID Excel sudah pernah dipakai nama lain (bukan exact match conflict)
        if ($conflict && strtoupper(trim($conflict->nama)) !== $namaNorm) {
            DB::table('uid_conflict_log')->insert([
                'old_uid_excel' => $uidNorm,
                'old_name'      => $conflict->nama,
                'new_name'      => trim($nama),
                'new_user_id'   => $userId,
                'created_at'    => now(),
            ]);
        }

        return $userId;
    }
    
    /**
     * Resolve UID conflicts setelah user konfirmasi
     * @param array $resolutions Array of ['temp_user_id' => 'merge' or 'keep_separate']
     */
    public function resolveConflicts(array $resolutions): void
    {
        foreach ($this->uidConflicts as $conflict) {
            $tempUserId = $conflict['temp_user_id'];
            $resolution = $resolutions[$tempUserId] ?? 'keep_separate';
            
            if ($resolution === 'merge') {
                // User konfirmasi: ini orang yang sama, merge data
                $oldUserId = $conflict['old_user_id'];
                $newUid = $conflict['new_uid_excel'];
                
                // 1. Update UID pegawai lama ke UID baru
                DB::table('pegawai')
                    ->where('user_id', $oldUserId)
                    ->update([
                        'uid_excel'   => $newUid,
                        'masih_kerja' => true,  // Aktifkan kembali
                        'updated_at'  => now(),
                    ]);
                
                // 2. Update relasi kehadiran dari temp_user_id ke old_user_id
                DB::table('kehadiran')
                    ->where('user_id', $tempUserId)
                    ->update(['user_id' => $oldUserId]);
                
                // 3. Update relasi kehadiran_bulanan dari temp_user_id ke old_user_id
                DB::table('kehadiran_bulanan')
                    ->where('user_id', $tempUserId)
                    ->update(['user_id' => $oldUserId]);
                
                // 4. Log merge action
                DB::table('uid_conflict_log')->insert([
                    'old_uid_excel' => $conflict['old_uid_excel'],
                    'old_name'      => $conflict['nama'],
                    'new_name'      => $conflict['nama'],
                    'new_user_id'   => $oldUserId,
                    'action'        => 'merged_fingerprint_bug',
                    'created_at'    => now(),
                ]);
                
            } else {
                // User konfirmasi: ini orang berbeda, buat pegawai baru
                $realUserId = uniqid('U');
                
                // 1. Buat pegawai baru dengan UID baru
                DB::table('pegawai')->insert([
                    'user_id'     => $realUserId,
                    'nama'        => $conflict['nama'],
                    'departemen'  => $conflict['departemen'],
                    'uid_excel'   => $conflict['new_uid_excel'],
                    'masih_kerja' => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
                
                // 2. Update relasi kehadiran dari temp_user_id ke real_user_id
                DB::table('kehadiran')
                    ->where('user_id', $tempUserId)
                    ->update(['user_id' => $realUserId]);
                
                // 3. Update relasi kehadiran_bulanan dari temp_user_id ke real_user_id
                DB::table('kehadiran_bulanan')
                    ->where('user_id', $tempUserId)
                    ->update(['user_id' => $realUserId]);
            }
        }
        
        // Clear conflict storage setelah resolve
        $this->uidConflicts = [];
    }
    
    /**
     * Get detected conflicts untuk ditampilkan di UI
     */
    public function getConflicts(): array
    {
        return $this->uidConflicts;
    }
}
