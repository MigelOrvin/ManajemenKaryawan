<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KaryawanController extends Controller
{
   
    public function info()
    {
        $divisiList = DB::table('pegawai')
            ->select('departemen')
            ->whereNotNull('departemen')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen')
            ->toArray();

        $statusFilter = request()->query('status');
        $divisiFilter = request()->query('divisi');
        $qStr = request()->query('q');

        $q = DB::table('pegawai');

        if (!empty($divisiFilter)) {
            $q->where('departemen', $divisiFilter);
        }

        if (!empty($qStr)) {
            $q->where(function ($w) use ($qStr) {
                $w->where('nama', 'like', '%' . $qStr . '%')
                  ->orWhere('user_id', 'like', '%' . $qStr . '%');
            });
        }

        $karyawan = $q->get();

        // Get latest attendance date in the system (where jam_masuk OR jam_keluar is not null)
        $latestAbsenDate = DB::table('kehadiran')
            ->where(function($q) {
                $q->whereNotNull('jam_masuk')
                  ->orWhereNotNull('jam_keluar');
            })
            ->max('tanggal');

        // Get last attendance date for each employee (where jam_masuk OR jam_keluar is not null)
        $lastAbsenMap = DB::table('kehadiran')
            ->select('user_id', DB::raw('MAX(tanggal) as last_attendance'))
            ->where(function($q) {
                $q->whereNotNull('jam_masuk')
                  ->orWhereNotNull('jam_keluar');
            })
            ->groupBy('user_id')
            ->pluck('last_attendance', 'user_id')
            ->toArray();

        // Efficient totals: map of user_id => total_pinjaman
        $pinjamanTotals = DB::table('pinjaman')
            ->select('user_id', 'total_pinjaman')
            ->pluck('total_pinjaman', 'user_id')
            ->toArray();

        // Normalize names and update status based on attendance comparison
        $karyawan->transform(function ($row) use ($lastAbsenMap, $latestAbsenDate) {
            $row->nama = $this->formatNama($row->nama);
            
            // Get employee's last attendance date
            $employeeLastAbsen = $lastAbsenMap[$row->user_id] ?? null;
            $row->terakhir_kerja = $employeeLastAbsen;
            
            // Determine if still working based on attendance comparison
            // If locked by admin, status is forced to false
            if ($row->status_lock_admin) {
                $row->masih_kerja = false;
            } else {
                // Check if employee has recent attendance
                if ($employeeLastAbsen && $latestAbsenDate) {
                    $lastDate = Carbon::parse($employeeLastAbsen);
                    $latestDate = Carbon::parse($latestAbsenDate);
                    
                    // Consider still working if last attendance is within 30 days of latest system date
                    $daysDiff = $lastDate->diffInDays($latestDate);
                    $row->masih_kerja = $daysDiff <= 30;
                } else {
                    // No attendance data = not working
                    $row->masih_kerja = false;
                }
            }
            
            return $row;
        });

        // Filter berdasarkan status jika ada
        if (!empty($statusFilter)) {
            $karyawan = $karyawan->filter(function ($row) use ($statusFilter) {
                if ($statusFilter === 'aktif') {
                    return !$row->status_lock_admin && $row->masih_kerja;
                } elseif ($statusFilter === 'tidak-aktif') {
                    return !$row->status_lock_admin && !$row->masih_kerja;
                } elseif ($statusFilter === 'diberhentikan') {
                    return (bool)$row->status_lock_admin;
                }
                return true;
            })->values();
        }

        // Sort by masih_kerja (true first) then by normalized nama
        $karyawan = $karyawan->sortBy([
            ['masih_kerja', 'desc'],
            ['nama', 'asc']
        ])->values();

        // Count only active employees per division (masih_kerja = true, calculated dynamically)
        $divisionCounts = [];
        foreach ($divisiList as $div) {
            $divisionCounts[$div] = $karyawan->where('departemen', $div)
                                             ->where('masih_kerja', true)
                                             ->count();
        }

        return view('karyawan.info', [
            'karyawans' => $karyawan,
            'divisiList' => $divisiList,
            'divisionCounts' => $divisionCounts,
            'statusFilter' => $statusFilter,
            'divisiFilter' => $divisiFilter,
            'pinjamanTotals' => $pinjamanTotals,
            'latestAbsenDate' => $latestAbsenDate,
        ]);
    }

    private function formatNama(?string $nama): string
    {
        if (!$nama) return '';
        return ucwords(strtolower(trim($nama)));
    }

    /**
     * Toggle admin lock for a karyawan (mark as diberhentikan / nonaktif)
     */
    public function toggleLock(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|string',
            'action'  => 'required|in:lock,unlock',
        ]);

        $lock = $data['action'] === 'lock';

        // Get last attendance date for this employee (where jam_masuk OR jam_keluar is not null)
        $lastAbsen = DB::table('kehadiran')
            ->where('user_id', $data['user_id'])
            ->where(function($q) {
                $q->whereNotNull('jam_masuk')
                  ->orWhereNotNull('jam_keluar');
            })
            ->max('tanggal');

        // Get latest attendance date in the system (where jam_masuk OR jam_keluar is not null)
        $latestAbsenDate = DB::table('kehadiran')
            ->where(function($q) {
                $q->whereNotNull('jam_masuk')
                  ->orWhereNotNull('jam_keluar');
            })
            ->max('tanggal');

        if ($lock) {
            // Lock (admin marks as terminated): force not working
            DB::table('pegawai')
                ->where('user_id', $data['user_id'])
                ->update([
                    'status_lock_admin' => true,
                    'masih_kerja' => false,
                    'terakhir_kerja' => $lastAbsen,
                    'updated_at' => Carbon::now(),
                ]);
        } else {
            // Unlock: recalculate status based on attendance comparison
            $masihKerja = false;
            
            if ($lastAbsen && $latestAbsenDate) {
                $lastDate = Carbon::parse($lastAbsen);
                $latestDate = Carbon::parse($latestAbsenDate);
                
                // Consider still working if last attendance is within 30 days of latest system date
                $daysDiff = $lastDate->diffInDays($latestDate);
                $masihKerja = $daysDiff <= 30;
            }

            DB::table('pegawai')
                ->where('user_id', $data['user_id'])
                ->update([
                    'status_lock_admin' => false,
                    'masih_kerja' => $masihKerja,
                    'terakhir_kerja' => $lastAbsen,
                    'updated_at' => Carbon::now(),
                ]);
        }

        return back()->with('success', $lock ? 'Karyawan diberhentikan (di-lock).' : 'Karyawan dikembalikan aktif.');
    }

    /**
     * Tambah pinjaman untuk karyawan (API)
     */
    public function addPinjaman(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|string',
            'amount' => 'required|integer|min:1',
        ]);

        // Cek apakah user ada
        $pegawai = DB::table('pegawai')->where('user_id', $data['user_id'])->first();
        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Pegawai tidak ditemukan'], 404);
        }

        // Cek apakah sudah ada record pinjaman
        $pinjaman = DB::table('pinjaman')->where('user_id', $data['user_id'])->first();
        if ($pinjaman) {
            // Update total pinjaman
            $newTotal = ($pinjaman->total_pinjaman ?? 0) + $data['amount'];
            DB::table('pinjaman')->where('user_id', $data['user_id'])->update([
                'total_pinjaman' => $newTotal,
                'updated_at' => now(),
            ]);
        } else {
            // Insert baru
            DB::table('pinjaman')->insert([
                'user_id' => $data['user_id'],
                'total_pinjaman' => $data['amount'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Log history (migration defines 'perubahan' and 'keterangan')
        DB::table('pinjaman_history')->insert([
            'user_id' => $data['user_id'],
            'perubahan' => $data['amount'],
            'keterangan' => 'Penambahan pinjaman',
            'created_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Adjust pinjaman (tambah atau kurang) untuk karyawan (API)
     */
    public function adjustPinjaman(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|string',
            'amount' => 'required|integer', // bisa positif atau negatif
        ]);

        // Cek apakah user ada
        $pegawai = DB::table('pegawai')->where('user_id', $data['user_id'])->first();
        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Pegawai tidak ditemukan'], 404);
        }

        // Cek apakah sudah ada record pinjaman
        $pinjaman = DB::table('pinjaman')->where('user_id', $data['user_id'])->first();
        $currentTotal = $pinjaman ? ($pinjaman->total_pinjaman ?? 0) : 0;
        $newTotal = $currentTotal + $data['amount'];
        
        // Prevent negative balance
        if ($newTotal < 0) {
            return response()->json(['success' => false, 'message' => 'Pinjaman tidak boleh negatif'], 400);
        }

        if ($pinjaman) {
            // Update total pinjaman
            DB::table('pinjaman')->where('user_id', $data['user_id'])->update([
                'total_pinjaman' => $newTotal,
                'updated_at' => now(),
            ]);
        } else {
            // Insert baru (jika amount positif)
            if ($data['amount'] > 0) {
                DB::table('pinjaman')->insert([
                    'user_id' => $data['user_id'],
                    'total_pinjaman' => $newTotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Log history
        $keterangan = $data['amount'] > 0 ? 'Penambahan pinjaman' : 'Pengurangan pinjaman';
        DB::table('pinjaman_history')->insert([
            'user_id' => $data['user_id'],
            'perubahan' => $data['amount'],
            'keterangan' => $keterangan,
            'created_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * API endpoint to get active employee count (based on 30-day attendance threshold)
     */
    public function getActiveCount()
    {
        // Get all employees
        $allEmployees = DB::table('pegawai')->get();

        // Get latest attendance date in the system (where jam_masuk OR jam_keluar is not null)
        $latestAbsenDate = DB::table('kehadiran')
            ->where(function($q) {
                $q->whereNotNull('jam_masuk')
                  ->orWhereNotNull('jam_keluar');
            })
            ->max('tanggal');

        // Get last attendance date for each employee (where jam_masuk OR jam_keluar is not null)
        $lastAbsenMap = DB::table('kehadiran')
            ->select('user_id', DB::raw('MAX(tanggal) as last_attendance'))
            ->where(function($q) {
                $q->whereNotNull('jam_masuk')
                  ->orWhereNotNull('jam_keluar');
            })
            ->groupBy('user_id')
            ->pluck('last_attendance', 'user_id')
            ->toArray();

        // Count active employees based on same logic as info() method
        $activeCount = 0;
        foreach ($allEmployees as $emp) {
            // Skip if locked by admin
            if ($emp->status_lock_admin) {
                continue;
            }

            $employeeLastAbsen = $lastAbsenMap[$emp->user_id] ?? null;
            
            // Check if employee has recent attendance
            if ($employeeLastAbsen && $latestAbsenDate) {
                $lastDate = Carbon::parse($employeeLastAbsen);
                $latestDate = Carbon::parse($latestAbsenDate);
                
                // Consider still working if last attendance is within 30 days of latest system date
                $daysDiff = $lastDate->diffInDays($latestDate);
                if ($daysDiff <= 30) {
                    $activeCount++;
                }
            }
        }

        return response()->json([
            'total_active' => $activeCount
        ]);
    }
}
