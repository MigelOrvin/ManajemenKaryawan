<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\ReportParser;
use Carbon\Carbon;

class ImportController extends Controller
{
    public function form()
    {
        return view('import.form');
    }

    public function store(Request $request, ReportParser $parser)
    {
        // Pastikan folder imports tersedia
        $importPath = storage_path('app/imports');
        if (!is_dir($importPath)) {
            mkdir($importPath, 0775, true);
        }

        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'mimes:xlsx,xls']
        ]);

        $files = $request->file('files');
        $summary = [];
        $allConflicts = [];

        // === 0️⃣ Update status pegawai DULU sebelum parsing ===
        // Supaya conflict detection bisa detect pegawai yang sudah tidak aktif
        $this->updatePegawaiStatus();

        DB::beginTransaction();
        try {
            foreach ($files as $file) {
                // === 1️⃣ Simpan file manual ===
                $safeName = uniqid('file_') . '_' . preg_replace('/[^\w\-\.]/', '_', $file->getClientOriginalName());
                $destPath = $importPath . DIRECTORY_SEPARATOR . $safeName;
                $file->move($importPath, $safeName);

                if (!file_exists($destPath)) {
                    throw new \Exception("File gagal disimpan: {$safeName}");
                }

                // === 2️⃣ Parse Excel (sekarang return conflicts juga) ===
                [$employees, $attendances, $monthly] = $parser->parse($destPath);

                if (empty($employees) && empty($attendances) && empty($monthly)) {
                    throw new \Exception('File kosong / tidak terbaca: ' . $file->getClientOriginalName());
                }
                
                // Collect all conflicts dari parser instance
                $conflicts = $parser->getConflicts();
                
                Log::info("📋 Parse result for file: " . $file->getClientOriginalName(), [
                    'employees_count' => count($employees),
                    'attendances_count' => count($attendances),
                    'conflicts_count' => count($conflicts),
                ]);
                
                if (!empty($conflicts)) {
                    Log::warning("⚠️ Conflicts detected:", $conflicts);
                    $allConflicts = array_merge($allConflicts, $conflicts);
                }

                // === 3️⃣ Upsert Pegawai (skip TEMP_ user_id) ===
                if (!empty($employees)) {
                    $realEmployees = array_filter($employees, function($e) {
                        return !str_starts_with($e['user_id'], 'TEMP_');
                    });
                    
                    if (!empty($realEmployees)) {
                        DB::table('pegawai')->upsert(
                            $realEmployees,
                            ['user_id'],
                            ['nama', 'departemen']
                        );
                    }
                }

                // === 4️⃣ Upsert Kehadiran (termasuk yang pakai TEMP_ user_id) ===
                if (!empty($attendances)) {
                    DB::table('kehadiran')->upsert(
                        $attendances,
                        ['user_id', 'tanggal'],
                        [
                            'jam_masuk',
                            'jam_keluar',
                            'is_kerja',
                            'is_tidakhadir',
                            'source_period_from',
                            'source_period_to',
                            'source_filename'
                        ]
                    );
                }

                // === 5️⃣ Upsert Rekap Bulanan (termasuk yang pakai TEMP_ user_id) ===
                if (!empty($monthly)) {
                    DB::table('kehadiran_bulanan')->upsert(
                        $monthly,
                        ['user_id', 'year', 'month'],
                        ['hari_kerja', 'hari_tidakhadir', 'source_filename', 'updated_at']
                    );
                }

                $summary[] = [
                    'file' => $file->getClientOriginalName(),
                    'pegawai' => count($employees ?? []),
                    'absensi' => count($attendances ?? []),
                ];
            }

            // === 6️⃣ Update status masih_kerja otomatis ===
            $this->updatePegawaiStatus();

            DB::commit();
            
            // === 7️⃣ Jika ada conflicts, simpan ke session dan return untuk konfirmasi ===
            Log::info("🎯 Final allConflicts check", [
                'count' => count($allConflicts),
                'conflicts' => $allConflicts,
            ]);
            
            if (!empty($allConflicts)) {
                Log::warning("🚨 RETURNING CONFLICTS_DETECTED STATUS");
                
                session(['import_conflicts' => $allConflicts]);
                session(['import_parser_instance' => serialize($parser)]); // Save parser state
                
                return response()->json([
                    'status'   => 'conflicts_detected',
                    'message'  => 'Ditemukan ' . count($allConflicts) . ' pegawai dengan UID berbeda yang perlu konfirmasi',
                    'conflicts' => $allConflicts,
                    'summary'  => $summary
                ]);
            }
            
            Log::info("✅ No conflicts, returning success");

            return response()->json([
                'status'  => 'success',
                'message' => 'Import berhasil & status pegawai diperbarui otomatis',
                'summary' => $summary
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('IMPORT FAILED: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Import gagal: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Resolve conflicts after user confirmation
     */
    public function resolveConflicts(Request $request, ReportParser $parser)
    {
        $_args = func_get_args();
        $request = $_args[0];
        $parser = $_args[1];
        
        $request->validate([
            'resolutions' => 'required|array',
            'resolutions.*' => 'required|in:merge,keep_separate',
        ]);

        $conflicts = session('import_conflicts');
        if (empty($conflicts)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada conflict yang perlu diresolve'
            ], 400);
        }

        $resolutions = $request->input('resolutions', []);

        DB::beginTransaction();
        try {
            // === Fallback: manual apply conflicts (parser instance baru kosong) ===
            foreach ($conflicts as $conflict) {
                $tempUserId = $conflict['temp_user_id'] ?? null;
                $oldUserId  = $conflict['old_user_id'] ?? null;
                $newUid     = $conflict['new_uid_excel'] ?? null;
                $oldUid     = $conflict['old_uid_excel'] ?? null;
                $nama       = $conflict['nama'] ?? '-';
                $departemen = $conflict['departemen'] ?? '-';

                if (!$tempUserId || !$newUid) {
                    Log::warning('⚠️ Conflict data incomplete, skip', $conflict);
                    continue;
                }

                $mode = $resolutions[$tempUserId] ?? 'keep_separate';
                
                // Prepare common variables for logging
                $now = now();
                $triggerReason = $conflict['trigger_reason'] ?? 'merged_fingerprint_bug';

                if ($mode === 'merge') {
                    // MERGE: anggap orang sama → update UID pegawai lama & relink temp attendance
                    if ($oldUserId) {
                        // === TIME-AWARE UID MERGE ===
                        // Dapatkan periode data yang baru diimport dari TEMP_ records
                        $importedPeriod = DB::table('kehadiran')
                            ->where('user_id', $tempUserId)
                            ->max('source_period_to'); // Ambil akhir periode import (e.g., '2025-08-31')
                        
                        // Dapatkan last_seen dari UID yang saat ini aktif
                        $currentUidHistory = DB::table('pegawai_uid_history')
                            ->where('user_id', $oldUserId)
                            ->where('is_current', true)
                            ->orderBy('last_seen', 'desc')
                            ->first();
                        
                        $currentUidLastSeen = $currentUidHistory ? $currentUidHistory->last_seen : null;
                        
                        // Tentukan apakah harus update UID atau tidak
                        $shouldUpdateUid = true;
                        if ($currentUidLastSeen && $importedPeriod) {
                            // Hanya update jika data import lebih baru dari UID saat ini
                            $shouldUpdateUid = ($importedPeriod >= $currentUidLastSeen);
                            
                            Log::info("🕰️ Time-aware merge check", [
                                'old_user_id' => $oldUserId,
                                'imported_period' => $importedPeriod,
                                'current_uid_last_seen' => $currentUidLastSeen,
                                'should_update_uid' => $shouldUpdateUid,
                            ]);
                        }
                        
                        // Update UID pegawai hanya jika data lebih baru
                        if ($shouldUpdateUid) {
                            DB::table('pegawai')
                                ->where('user_id', $oldUserId)
                                ->update([
                                    'uid_excel'   => $newUid,
                                    'masih_kerja' => true,
                                    'updated_at'  => now(),
                                ]);
                            
                            Log::info("✅ UID updated to newer value", [
                                'old_user_id' => $oldUserId,
                                'new_uid' => $newUid,
                            ]);
                        } else {
                            Log::info("⏸️ UID NOT updated - imported data is older", [
                                'old_user_id' => $oldUserId,
                                'kept_uid' => $oldUid,
                                'skipped_uid' => $newUid,
                            ]);
                        }

                        // Relink kehadiran dari temp ke old (selalu lakukan, terlepas dari UID update)
                        DB::table('kehadiran')
                            ->where('user_id', $tempUserId)
                            ->update(['user_id' => $oldUserId]);

                        DB::table('kehadiran_bulanan')
                            ->where('user_id', $tempUserId)
                            ->update(['user_id' => $oldUserId]);

                        // Log to uid_conflict_log (backward compat)
                        DB::table('uid_conflict_log')->insert([
                            'old_uid_excel' => $oldUid,
                            'old_name'      => $nama,
                            'new_name'      => $nama,
                            'new_user_id'   => $oldUserId,
                            'action'        => 'merged_fingerprint_bug',
                            'created_at'    => $now,
                        ]);
                        
                        // === Log to pegawai_uid_history (multi-UID tracking) ===
                        if ($shouldUpdateUid) {
                            // 1. Mark old UID as not current, update last_seen
                            DB::table('pegawai_uid_history')
                                ->where('user_id', $oldUserId)
                                ->where('uid_excel', $oldUid)
                                ->update([
                                    'is_current' => false,
                                    'last_seen' => $now,
                                    'updated_at' => $now,
                                ]);
                            
                            // 2. Insert or update new UID as current (manual approach for SQLite compatibility)
                            $existingHistory = DB::table('pegawai_uid_history')
                                ->where('user_id', $oldUserId)
                                ->where('uid_excel', $newUid)
                                ->first();
                            
                            if ($existingHistory) {
                                // Update existing record
                                DB::table('pegawai_uid_history')
                                    ->where('user_id', $oldUserId)
                                    ->where('uid_excel', $newUid)
                                    ->update([
                                        'is_current' => true,
                                        'last_seen' => $importedPeriod ?? $now,
                                        'detection_reason' => $triggerReason,
                                        'updated_at' => $now,
                                    ]);
                            } else {
                                // Insert new record
                                DB::table('pegawai_uid_history')->insert([
                                    'user_id' => $oldUserId,
                                    'uid_excel' => $newUid,
                                    'is_current' => true,
                                    'first_seen' => $importedPeriod ?? $now,
                                    'last_seen' => $importedPeriod ?? $now,
                                    'detection_reason' => $triggerReason,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ]);
                            }
                        } else {
                            // Data import lebih lama, tambahkan ke history tapi TIDAK set sebagai current
                            $existingOldHistory = DB::table('pegawai_uid_history')
                                ->where('user_id', $oldUserId)
                                ->where('uid_excel', $newUid)
                                ->first();
                            
                            if ($existingOldHistory) {
                                // Update last_seen jika UID ini pernah dipakai sebelumnya
                                DB::table('pegawai_uid_history')
                                    ->where('user_id', $oldUserId)
                                    ->where('uid_excel', $newUid)
                                    ->update([
                                        'is_current' => false, // tetap false
                                        'last_seen' => $importedPeriod ?? $now,
                                        'updated_at' => $now,
                                    ]);
                            } else {
                                // Insert sebagai historical UID (is_current = false)
                                DB::table('pegawai_uid_history')->insert([
                                    'user_id' => $oldUserId,
                                    'uid_excel' => $newUid,
                                    'is_current' => false,
                                    'first_seen' => $importedPeriod ?? $now,
                                    'last_seen' => $importedPeriod ?? $now,
                                    'detection_reason' => $triggerReason . '_old_import',
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ]);
                            }
                        }
                    } else {
                        // fallback kalau tidak ada old_user_id (harusnya selalu ada)
                        $realUserId = uniqid('U');
                        DB::table('pegawai')->insert([
                            'user_id'     => $realUserId,
                            'nama'        => $nama,
                            'departemen'  => $departemen,
                            'uid_excel'   => $newUid,
                            'masih_kerja' => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                        DB::table('kehadiran')
                            ->where('user_id', $tempUserId)
                            ->update(['user_id' => $realUserId]);
                        DB::table('kehadiran_bulanan')
                            ->where('user_id', $tempUserId)
                            ->update(['user_id' => $realUserId]);
                    }
                } else {
                    // KEEP SEPARATE: buat pegawai baru dengan UID baru
                    $realUserId = uniqid('U');
                    DB::table('pegawai')->insert([
                        'user_id'     => $realUserId,
                        'nama'        => $nama,
                        'departemen'  => $departemen,
                        'uid_excel'   => $newUid,
                        'masih_kerja' => true,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                    DB::table('kehadiran')
                        ->where('user_id', $tempUserId)
                        ->update(['user_id' => $realUserId]);
                    DB::table('kehadiran_bulanan')
                        ->where('user_id', $tempUserId)
                        ->update(['user_id' => $realUserId]);
                }
            }

            // Setelah semua resolved, update status pegawai
            $this->updatePegawaiStatus();

            DB::commit();
            session()->forget(['import_conflicts', 'import_parser_instance']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Conflict berhasil diresolve dan data telah diperbarui'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('RESOLVE CONFLICT FAILED: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal resolve conflict: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update otomatis status pegawai (masih_kerja, terakhir_kerja)
     */
   private function updatePegawaiStatus(): void
{
    // cari tanggal absen terakhir di seluruh sistem
    $lastSystemAbsen = DB::table('kehadiran')->max('tanggal');

    if (!$lastSystemAbsen) {
        return; // kalau belum ada data absensi sama sekali
    }

    // buat patokan "1 bulan sebelum tanggal terakhir sistem"
    $cutoffDate = Carbon::parse($lastSystemAbsen)
        ->subDays(25)
        ->toDateString();

    // ambil semua pegawai yg tidak di-lock admin
    $pegawaiList = DB::table('pegawai')
        ->where('status_lock_admin', false)
        ->get();

    foreach ($pegawaiList as $p) {
        // cari absensi terakhir masing-masing pegawai
        $lastAbsen = DB::table('kehadiran')
            ->where('user_id', $p->user_id)
            ->max('tanggal');

        $update = [
            'terakhir_kerja' => $lastAbsen,
            // bandingkan dengan cutoffDate, bukan waktu sekarang
            'masih_kerja' => $lastAbsen && $lastAbsen > $cutoffDate,
            'updated_at' => now(),
        ];

        DB::table('pegawai')
            ->where('user_id', $p->user_id)
            ->update($update);
    }
}

}
