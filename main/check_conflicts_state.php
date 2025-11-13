<?php
// Quick diagnostic script for conflict merge state
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

function out($label, $data) {
    echo "==== $label ====".PHP_EOL;
    if (is_scalar($data)) { echo $data.PHP_EOL; return; }
    echo json_encode($data, JSON_PRETTY_PRINT).PHP_EOL;
}

// 1. All pegawai rows for name cikwan (case-insensitive)
$pegawai = DB::table('pegawai')
    ->whereRaw('UPPER(nama) = UPPER(?)', ['cikwan'])
    ->get();
out('pegawai(cikwan)', $pegawai);

// 2. Temp kehadiran rows count (should be 0 after merge)
$tempAttend = DB::table('kehadiran')
    ->where('user_id', 'LIKE', 'TEMP_%')
    ->count();
out('temp_kehadiran_count', $tempAttend);

// 3. Temp monthly rows count
$tempMonthly = DB::table('kehadiran_bulanan')
    ->where('user_id', 'LIKE', 'TEMP_%')
    ->count();
out('temp_kehadiran_bulanan_count', $tempMonthly);

// 4. Latest conflict logs involving cikwan
$logs = DB::table('uid_conflict_log')
    ->whereRaw('UPPER(old_name) = UPPER(?) OR UPPER(new_name) = UPPER(?)', ['cikwan','cikwan'])
    ->orderByDesc('id')
    ->limit(5)
    ->get();
out('uid_conflict_log(cikwan,last5)', $logs);

// 5. Check if any other pegawai share same UID as merged (potential duplication)
if ($pegawai->count() === 1) {
    $uid = $pegawai[0]->uid_excel;
    $sameUidOthers = DB::table('pegawai')
        ->where('uid_excel', $uid)
        ->where('user_id', '!=', $pegawai[0]->user_id)
        ->get();
    out('other_pegawai_same_uid', $sameUidOthers);
}

// 6. Summary
$summary = [
  'pegawai_rows' => $pegawai->count(),
  'has_temp_attend' => $tempAttend > 0,
  'has_temp_monthly' => $tempMonthly > 0,
];
out('summary', $summary);

// 7. List distinct TEMP user_ids present in kehadiran (for diagnosing unresolved merges)
$tempUsers = DB::table('kehadiran')
    ->select('user_id', DB::raw('COUNT(*) as rows'))
    ->where('user_id', 'LIKE', 'TEMP_%')
    ->groupBy('user_id')
    ->get();
out('temp_user_ids_in_kehadiran', $tempUsers);

// 8. Show sample of pegawai table (first 10 names) to verify spelling of target
$samplePegawai = DB::table('pegawai')
    ->select('user_id','nama','departemen','uid_excel','masih_kerja','terakhir_kerja')
    ->orderBy('updated_at','desc')
    ->limit(10)
    ->get();
out('pegawai_sample_top10', $samplePegawai);

// 9. Fuzzy search by LIKE '%cik%' to help locate target
$fuzzy = DB::table('pegawai')
    ->where('nama','LIKE','%cik%')
    ->get();
out('pegawai_fuzzy_cik', $fuzzy);
