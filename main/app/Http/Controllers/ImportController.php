<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\ReportParser;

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

        DB::beginTransaction();
        try {
            foreach ($files as $file) {
                // === 1️⃣ Simpan file secara manual agar pasti tersedia ===
                $safeName = uniqid('file_') . '_' . preg_replace('/[^\w\-\.]/', '_', $file->getClientOriginalName());
                $destPath = $importPath . DIRECTORY_SEPARATOR . $safeName;
                $file->move($importPath, $safeName);

                if (!file_exists($destPath)) {
                    throw new \Exception("File gagal disimpan: {$safeName}");
                }

                // === 2️⃣ Parse Excel ===
                [$employees, $attendances, $monthly] = $parser->parse($destPath);

                if (empty($employees) && empty($attendances) && empty($monthly)) {
                    throw new \Exception('File kosong / tidak terbaca: ' . $file->getClientOriginalName());
                }

                // === 3️⃣ Upsert Pegawai ===
                if (!empty($employees)) {
                    DB::table('pegawai')->upsert(
                        $employees,
                        ['user_id'],
                        ['nama', 'departemen']
                    );
                }

                // === 4️⃣ Upsert Kehadiran ===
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

                // === 5️⃣ Upsert Rekap Bulanan ===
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

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Import berhasil',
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
}
