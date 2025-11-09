<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use DateTime;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class ReportParser
{
    /** Rentang waktu siang untuk klasifikasi single-scan sebagai "keluar" */
    private const NOON_HOUR = 12;

    /** Pola rentang periode di B5 seperti "01/07/2025~31/07/2025" (dd/mm/yyyy~dd/mm/yyyy) */
    private const PERIOD_RE = '/(\d{2})\/(\d{2})\/(\d{4})~(\d{2})\/(\d{2})\/(\d{4})/';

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
        if (preg_match(self::PERIOD_RE, trim($raw), $m)) {
            $from = sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]);
            $to   = sprintf('%04d-%02d-%02d', (int)$m[6], (int)$m[5], (int)$m[4]);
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

        // Ambil dua digit pertama sebagai tanggal (01..31)
        if (!preg_match('/^(\d{1,2})\b/', $label, $m)) return null;
        $d = (int)$m[1];

        // Gunakan bulan & tahun dari period.from
        $from = new DateTimeImmutable($period['from']);
        // Jika tanggal melebihi jumlah hari, tetap biarkan; batasan real akan empty di excel terakhir
        $date = $from->setDate((int)$from->format('Y'), (int)$from->format('m'), $d);
        return $date->format('Y-m-d');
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
        $period = $this->parsePeriod($periodRaw);
        // Jika gagal parse period, tetap lanjut tanpa isian period (bisa null)
        $periodFrom = $period['from'] ?? null;
        $periodTo   = $period['to']   ?? null;

        // Ringkasan bulanan
        $sumAbsent = $this->intvalCell($ws->getCell($block['sum_absent'])->getCalculatedValue());
        $sumWork   = $this->intvalCell($ws->getCell($block['sum_work'])->getCalculatedValue());

        // Kumpulkan employee unik

        $userId = $this->findOrCreatePegawai($uid, $name, $dept);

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

    private function findOrCreatePegawai(string $uid_excel, string $nama, string $departemen): string
    {
        // Normalisasi hanya untuk pencarian (tidak disimpan)
        $namaNorm = strtoupper(trim($nama));
        $uidNorm  = trim((string)$uid_excel);

        // 1️⃣ Cek apakah sudah ada kombinasi nama + UID (case-insensitive, exact match)
        $pegawai = DB::table('pegawai')
            ->whereRaw('TRIM(UPPER(nama)) = ?', [$namaNorm])
            ->where('uid_excel', $uidNorm)
            ->first();

        if ($pegawai) {
            return $pegawai->user_id; // gunakan user_id lama
        }

        // 2️⃣ Cek apakah UID Excel pernah dipakai tapi nama berbeda
        $conflict = DB::table('pegawai')
            ->where('uid_excel', $uidNorm)
            ->first();

        // 3️⃣ Buat user_id baru (pakai data dari Excel apa adanya)
        $userId = uniqid('U');
        DB::table('pegawai')->insert([
            'user_id'     => $userId,
            'nama'        => trim($nama),        // disimpan sesuai aslinya dari Excel
            'departemen'  => trim($departemen),  // disimpan sesuai aslinya dari Excel
            'uid_excel'   => $uidNorm,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // 4️⃣ (Opsional) log kalau UID Excel sudah pernah dipakai nama lain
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
}
