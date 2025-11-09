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

    // === UTILITIES ===

    private function formatNama(?string $nama): string
    {
        if (!$nama) return '';
        return ucwords(strtolower(trim($nama)));
    }

    private function formatDepartemen(?string $dept): string
    {
        if (!$dept) return '';
        $dept = strtoupper(trim($dept));
        return match ($dept) {
            'ADMIN' => 'Admin',
            'PABRIKCOWO' => 'Pabrik Cowo',
            'PABRIKCEWE' => 'Pabrik Cewe',
            default => 'Ruko',
        };
    }

    private function getShiftTimes(string $dept): array
    {
        $dept = strtoupper(trim($dept));
        return match ($dept) {
            'ADMIN' => ['masuk' => '09:15:00', 'pulang' => '16:00:00'],
            'RUKO' => ['masuk' => '08:15:00', 'pulang' => '16:00:00'],
            'PABRIKCOWO', 'PABRIKCEWE' => ['masuk' => '07:15:00', 'pulang' => '16:00:00'],
            default => ['masuk' => '08:00:00', 'pulang' => '16:00:00'],
        };
    }

    private function countDaysInclusive(string $from, string $to): int
    {
        try {
            $f = strtotime($from);
            $t = strtotime($to);
            if ($f === false || $t === false) return 0;
            return max(0, (int) floor(($t - $f) / 86400) + 1);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    // === INTI AGREGASI ===
    private function perUserAggregate(string $from, string $to, ?string $divisi, ?string $search, int $totalDays)
    {
        $totalDays = max(1, $totalDays);

        $q = DB::table('pegawai as p')
            ->leftJoin('kehadiran as k', function ($j) use ($from, $to) {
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

        // Pasca-proses hasil query
        // Pasca-proses hasil query
        $final = collect();

        foreach ($rows as $r) {
            // Format nama & departemen
            $r->nama = $this->formatNama($r->nama);
            $r->departemen = $this->formatDepartemen($r->departemen);
            $r->anomali_satu_absen = ($r->total_anomali ?? 0) > 0 ? 1 : 0;
            $r->persen_kehadiran = min(max((float)($r->persen_kehadiran ?? 0), 0), 100);

            // Hitung telat dan cepat pulang
            $shift = $this->getShiftTimes($r->departemen);
            $telat = 0;
            $cepat = 0;

            $absenList = DB::table('kehadiran')
                ->where('user_id', $r->user_id)
                ->whereBetween('tanggal', [$from, $to])
                ->select('jam_masuk', 'jam_keluar')
                ->get();

            foreach ($absenList as $abs) {
                if (!empty($abs->jam_masuk) && $abs->jam_masuk > $shift['masuk']) $telat++;
                if (!empty($abs->jam_keluar) && $abs->jam_keluar < $shift['pulang']) $cepat++;
            }

            $r->total_telat = $telat;
            $r->total_cepatpulang = $cepat;

            // Filter 0/0 (hari kerja & tidak hadir)
            if (($r->hari_kerja ?? 0) == 0 && ($r->tidak_hadir ?? 0) == 0) continue;

            $final->push($r);
        }

        // ✨ Urutkan berdasarkan nama yang sudah diformat (case-insensitive)
        $final = $final->sortBy(fn($x) => strtoupper($x->nama))->values();

        return $final;
    }

    // === SUMMARY ===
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
                    'total_pegawai' => 0,
                    'total_hadir' => 0,
                    'total_tidak_hadir' => 0,
                    'persen_kehadiran' => 0.0,
                ]);
            }

            $rows = $this->perUserAggregate($from, $to, $div, $qStr, $totalDays);

            return response()->json([
                'total_pegawai' => $rows->count(),
                'total_hadir' => (int) round($rows->avg('hari_kerja') ?: 0),
                'total_tidak_hadir' => (int) round($rows->avg('tidak_hadir') ?: 0),
                'persen_kehadiran' => round($rows->avg('persen_kehadiran') ?: 0.0, 1),
            ]);
        } catch (\Throwable $e) {
            Log::error('summary error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // === GRID ===
    public function grid(Request $r)
    {
        $from   = $r->query('from') ?: date('Y-m-01');
        $to     = $r->query('to')   ?: date('Y-m-t');
        $divisi = $r->query('divisi');
        $search = $r->query('q');

        try {
            $totalDays = $this->countDaysInclusive($from, $to);
            if ($totalDays <= 0) return response()->json([]);

            $rows = $this->perUserAggregate($from, $to, $divisi, $search, $totalDays);

            return response()->json($rows, 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            Log::error('grid error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
