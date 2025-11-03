<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ReportParser;

class ImportController extends Controller
{
    public function form()
    {
        return view('import.form');
    }

    public function store(Request $request, ReportParser $parser)
    {
        $request->validate([
            'file' => ['required','file','mimes:xlsx,xls']
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        // Parse Excel -> arrays
        [$employees, $attendances, $monthly] = $parser->parse($path);

        DB::beginTransaction();
        try {
            // === 1) Upsert PEGAWAI by user_id ===
            if (!empty($employees)) {
                // Pastikan tabel 'pegawai' memiliki kolom user_id (string), nama, departemen
                DB::table('pegawai')->upsert(
                    $employees,
                    ['user_id'],                 // unique key
                    ['nama','departemen']        // update columns if exists
                );
            }

            // === 2) Upsert KEHADIRAN per (user_id, tanggal) ===
            if (!empty($attendances)) {
                DB::table('kehadiran')->upsert(
                    $attendances,
                    ['user_id','tanggal'],       // unique key (ditetapkan di migration)
                    ['jam_masuk','jam_keluar','is_kerja','is_tidakhadir','source_period_from','source_period_to','source_filename']
                );
            }

            // === 3) Upsert ringkasan bulanan (opsional) ===
            if (!empty($monthly)) {
                DB::table('kehadiran_bulanan')->upsert(
                    $monthly,
                    ['user_id','year','month'],
                    ['hari_kerja','hari_tidakhadir','source_filename']
                );
            }

            DB::commit();

            return back()->with('status', 'Import berhasil. Pegawai: '.count($employees).', Kehadiran: '.count($attendances));
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withErrors(['file' => 'Import gagal: '.$e->getMessage()]);
        }
    }
}
