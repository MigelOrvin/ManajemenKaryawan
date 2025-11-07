<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

    /**
     * Utility: hitung jumlah hari (inklusif) dari from..to
     */
    private function countDaysInclusive(string $from, string $to): int
    {
        try {
            $f = strtotime($from);
            $t = strtotime($to);
            if ($f === false || $t === false) return 0;
            $days = (int) floor(($t - $f) / 86400) + 1;
            return max(0, $days);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Utility: base query agregasi per user untuk dipakai grid & summary
     * Menghasilkan: user_id, nama, departemen, hari_kerja, tidak_hadir, total_anomali, persen_kehadiran
     */
    private function perUserAggregate(string $from, string $to, ?string $divisi, ?string $search, int $totalDays)
    {
        // Safety: hindari bagi 0
        $totalDays = max(1, $totalDays);

        $q = DB::table('pegawai as p')
            ->leftJoin('kehadiran as k', function ($j) use ($from, $to) {
                // Samakan tipe user_id (kalau beda, pakai CAST TEXT seperti versi lama)
                $j->whereRaw('CAST(p.user_id AS TEXT) = CAST(k.user_id AS TEXT)')
                  ->whereBetween('k.tanggal', [$from, $to]);
            });

        if (!empty($divisi)) {
            $q->where('p.departemen', $divisi);
        }
        if (!empty($search)) {
            $q->where(function ($w) use ($search) {
                $w->where('p.nama', 'like', "%{$search}%")
                  ->orWhere('p.user_id', 'like', "%{$search}%");
            });
        }

        // SELECT agregat per user
        // - hari_kerja       : SUM(is_kerja=1)
        // - tidak_hadir      : SUM(is_tidakhadir=1)
        // - total_anomali    : mismatch jam (salah satu kolom ada, yang lain null)
        // - persen_kehadiran : (hari_kerja / totalDays) * 100
        $rows = $q->groupBy('p.user_id', 'p.nama', 'p.departemen')
            ->selectRaw('
                p.user_id,
                COALESCE(p.nama, p.user_id) AS nama,
                p.departemen,
                SUM(CASE WHEN k.is_kerja = 1 THEN 1 ELSE 0 END)                      AS hari_kerja,
                SUM(CASE WHEN k.is_tidakhadir = 1 THEN 1 ELSE 0 END)                  AS tidak_hadir,
                SUM(
                    CASE
                      WHEN ( (k.jam_masuk IS NOT NULL AND k.jam_keluar IS NULL)
                             OR (k.jam_masuk IS NULL AND k.jam_keluar IS NOT NULL) )
                      THEN 1 ELSE 0
                    END
                )                                                                     AS total_anomali,
                ROUND(
                    (SUM(CASE WHEN k.is_kerja = 1 THEN 1 ELSE 0 END) * 100.0) / ?,
                    1
                )                                                                     AS persen_kehadiran
            ', [$totalDays])
            ->orderBy('p.nama')
            ->get();

        // Clamp aman (0..100) untuk persen_kehadiran
        return $rows->map(function ($r) {
            $p = is_numeric($r->persen_kehadiran) ? (float)$r->persen_kehadiran : 0.0;
            if ($p < 0) $p = 0.0;
            if ($p > 100) $p = 100.0;
            $r->persen_kehadiran = $p;

            // Legacy field untuk kompatibilitas UI lama: 1 jika ada anomali
            $r->anomali_satu_absen = ($r->total_anomali ?? 0) > 0 ? 1 : 0;
            return $r;
        });
    }

    /**
     * SUMMARY:
     * - total_pegawai      : jumlah user pada hasil grid
     * - total_hadir        : average(hari_kerja per user), dibulatkan ke integer
     * - total_tidak_hadir  : average(tidak_hadir per user), dibulatkan ke integer
     * - persen_kehadiran   : average(persen_kehadiran per user), 1 desimal
     */
    public function summary(Request $r)
    {
        $from = $r->query('from') ?: date('Y-m-01');
        $to   = $r->query('to')   ?: date('Y-m-t');
        $div  = $r->query('divisi');
        $qStr = $r->query('q');

        try {
            $totalDays = $this->countDaysInclusive($from, $to);
            if ($totalDays <= 0) {
                return response()->json([
                    'total_pegawai'     => 0,
                    'total_hadir'       => 0,
                    'total_tidak_hadir' => 0,
                    'persen_kehadiran'  => 0.0,
                ], 200, [], JSON_UNESCAPED_UNICODE);
            }

            $rows = $this->perUserAggregate($from, $to, $div, $qStr, $totalDays);

            $totalPegawai = $rows->count();
            $avgHadir     = (int) round($rows->avg('hari_kerja') ?: 0);
            $avgTidak     = (int) round($rows->avg('tidak_hadir') ?: 0);
            $avgPersen    = round($rows->avg('persen_kehadiran') ?: 0.0, 1);

            return response()->json([
                'total_pegawai'     => $totalPegawai,
                'total_hadir'       => $avgHadir,
                'total_tidak_hadir' => $avgTidak,
                'persen_kehadiran'  => $avgPersen,
            ], 200, [], JSON_UNESCAPED_UNICODE);

        } catch (\Throwable $e) {
            Log::error('summary error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * GRID per user sesuai definisi baru.
     * Output field kompatibel dengan UI:
     * - user_id, nama, departemen, hari_kerja, tidak_hadir, persen_kehadiran,
     * - anomali_satu_absen (legacy 0/1),
     * - total_anomali (baru, jumlah mismatch jam masuk/keluar)
     */
    public function grid(Request $r)
    {
        $from   = $r->query('from') ?: date('Y-m-01');
        $to     = $r->query('to')   ?: date('Y-m-t');
        $divisi = $r->query('divisi');
        $search = $r->query('q');

        try {
            $totalDays = $this->countDaysInclusive($from, $to);
            if ($totalDays <= 0) {
                return response()->json([], 200, [], JSON_UNESCAPED_UNICODE);
            }

            $rows = $this->perUserAggregate($from, $to, $divisi, $search, $totalDays);

            return response()->json($rows->values(), 200, [], JSON_UNESCAPED_UNICODE);

        } catch (\Throwable $e) {
            Log::error('grid error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
