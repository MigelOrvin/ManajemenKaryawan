<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\Kehadiran;
use App\Models\HistoryGajiRate;
use App\Models\Pinjaman;
use App\Models\PinjamanHistory;
use App\Models\Gaji;
use App\Services\PayrollCalculator;
use App\Models\ShiftSetting;
use App\Services\GajiExporter;

class GajiController extends Controller
{
	// Format nama pegawai (contoh: trim dan kapitalisasi)
	private function formatNama($nama)
	{
		return ucwords(trim($nama));
	}

	public function index()
	{
		// Get distinct departemen list from pegawai table
		$divisiList = DB::table('pegawai')
			->select('departemen')
			->whereNotNull('departemen')
			->distinct()
			->orderBy('departemen')
			->pluck('departemen')
			->toArray();

		return view('gaji.index', [
			'divisiList' => $divisiList
		]);
	}

	// Return payroll preview data for a date range
	public function getPayrollData(Request $r)
	{
		$r->validate([
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
		]);

		$from = Carbon::parse($r->tanggal_mulai)->startOfDay();
		$to = Carbon::parse($r->tanggal_selesai)->endOfDay();

		$divisi = $r->query('divisi');
		$search = $r->query('q');

		// Select pegawai active or recently worked
		$q = Pegawai::query();
		if ($divisi !== null && $divisi !== '') {
			// Normalisasi: lowercase dan hapus semua spasi untuk konsistensi PabrikCewe vs "Pabrik Cewe"
			$norm = mb_strtolower(preg_replace('/\s+/', '', trim($divisi)));
			$q->whereRaw('REPLACE(LOWER(TRIM(departemen)), " ", "") = ?', [$norm]);
		}
		if ($search) $q->where('nama', 'like', "%{$search}%");

		// include those still working or whose terakhir_kerja >= from
		$q->where(function($q2) use ($from) {
			$q2->where('masih_kerja', true)
			   ->orWhere('terakhir_kerja', '>=', $from->toDateString());
		});

		// fetch as collection first, normalize names, then sort by normalized name
		$pegawaiList = $q->get();
		foreach ($pegawaiList as $row) {
			$row->nama = self::formatNamaStatic($row->nama);
		}
		$pegawaiList = $pegawaiList->sortBy('nama')->values();

		$rows = [];
		foreach ($pegawaiList as $p) {
			$rate = HistoryGajiRate::where('user_id', $p->user_id)->first();
			$gaji_perhari = $rate->gaji_perhari ?? 0;
			$lembur_perjam = intval($rate->lembur_perjam ?? 0);
			$lembur_perhari = intval($rate->lembur_perhari ?? 0);
			$rate_uang_makan = intval($rate->uang_makan ?? 0);
			$rate_uang_aktif = intval($rate->uang_aktif ?? 60000);
			$rate_uang_minggu = intval($rate->uang_minggu ?? 0);

			// count distinct kehadiran tanggal where jam_masuk or jam_keluar not null
			$hariKerja = Kehadiran::where('user_id', $p->user_id)
				->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
				->where(function($qq){
					$qq->whereNotNull('jam_masuk')->orWhereNotNull('jam_keluar');
				})
				->distinct('tanggal')->count('tanggal');

			$pin = Pinjaman::where('user_id', $p->user_id)->first();
			$total_pinjaman = $pin->total_pinjaman ?? 0;

			// Lihat apakah sudah ada record gaji untuk periode ini
			$existingDraft = Gaji::where('user_id', $p->user_id)
				->whereRaw('DATE(tanggal_mulai) = ?', [$from->toDateString()])
				->whereRaw('DATE(tanggal_selesai) = ?', [$to->toDateString()])
				->where('sudah_dibayar', false)
				->first();
			$existingPaid = Gaji::where('user_id', $p->user_id)
				->whereRaw('DATE(tanggal_mulai) = ?', [$from->toDateString()])
				->whereRaw('DATE(tanggal_selesai) = ?', [$to->toDateString()])
				->where('sudah_dibayar', true)
				->first();

			$chosen = $existingDraft ?: $existingPaid;
			if ($chosen) {
				// Gunakan data yang sudah tersimpan
				$gaji_pokok = intval($chosen->gaji_kotor);
				$uang_makan = intval($chosen->uang_makan);
				$uang_aktif = intval($chosen->uang_aktif);
				$uang_lembur = intval($chosen->uang_lembur);
				$uang_minggu = intval($chosen->uang_minggu);
				$total_kotor = intval($chosen->total_kotor);
				$bayar_pinjaman = intval($chosen->bayar_pinjaman);
				$gaji_bersih = intval($chosen->gaji_bersih);
				$paidFlag = (bool)$chosen->sudah_dibayar;
				$gajiId = $chosen->id;
			} else {
				// fallback: preview dengan estimasi dari rate + kehadiran
				$gaji_pokok = intval($hariKerja) * intval($gaji_perhari);
				
				// Estimasi uang makan dari rate
				$uang_makan = $rate_uang_makan;
				
				// Hitung uang aktif berdasarkan hari kerja
				$uang_aktif = $this->hitungUangAktif($hariKerja, $from->toDateString(), $to->toDateString(), $rate_uang_aktif);
				
				// Estimasi lembur
				$uang_lembur = 0;
				if ($lembur_perjam > 0 || $lembur_perhari > 0) {
					$stats = $this->computeKehadiranStats($p->user_id, $from->toDateString(), $to->toDateString());
					$totalHours = floatval($stats['total_overtime_hours'] ?? 0);
					if ($totalHours <= 0 && isset($stats['total_overtime_hours_by_threshold'])) {
						$totalHours = floatval($stats['total_overtime_hours_by_threshold']);
					}
					$totalDays = intval($stats['total_lembur_days'] ?? ($stats['hari_lembur_by_threshold'] ?? 0));
					if ($lembur_perjam > 0) {
						$uang_lembur = intval(round($lembur_perjam * $totalHours));
					} elseif ($lembur_perhari > 0) {
						$uang_lembur = intval(round($lembur_perhari * $totalDays));
					}
				}
				
				// Hitung uang minggu
				$uang_minggu = $this->hitungUangMinggu($p->user_id, $from->toDateString(), $to->toDateString(), $rate_uang_minggu);
				
				// Total kotor
				$total_kotor = $this->hitungTotalKotor($gaji_pokok, $uang_makan, $uang_aktif, $uang_lembur, $uang_minggu);
				
				// Hitung potongan dan gaji bersih
				$potonganInput = intval($r->query('potongan', 0));
				$calculator = new PayrollCalculator();
				$calc = $calculator->applyPotongan($potonganInput, $total_pinjaman, $total_kotor);
				$bayar_pinjaman = $calc['potongan_applied'];
				$gaji_bersih = intval($calc['gaji_bersih']);
				$paidFlag = false;
				$gajiId = null;
			}

			$rows[] = [
				'user_id' => $p->user_id,
				'nama' => $p->nama,
				'departemen' => $p->departemen,
				'gaji_perhari' => intval($gaji_perhari),
				'hari_kerja' => intval($hariKerja),
				'gaji_pokok' => intval($gaji_pokok),
				'uang_makan' => intval($uang_makan),
				'uang_aktif' => intval($uang_aktif),
				'uang_lembur' => intval($uang_lembur),
				'uang_minggu' => intval($uang_minggu),
				'total_kotor' => intval($total_kotor),
				'total_pinjaman' => intval($total_pinjaman),
				'bayar_pinjaman' => intval($bayar_pinjaman),
				'gaji_bersih' => intval($gaji_bersih),
				'paid' => $paidFlag,
				'gaji_id' => $gajiId,
			];
		}

		return response()->json(['success' => true, 'data' => $rows]);
	}

	public function exportExcel(Request $r, GajiExporter $exporter)
	{
		$r->validate([
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
		]);

		$from = Carbon::parse($r->tanggal_mulai)->startOfDay();
		$to = Carbon::parse($r->tanggal_selesai)->endOfDay();

		// Ambil semua pegawai yang masih aktif atau terakhir kerja >= from
		$pegawaiList = Pegawai::where(function($q) use ($from) {
			$q->where('masih_kerja', true)
				->orWhere('terakhir_kerja', '>=', $from->toDateString());
		})
			->orderBy('nama')
			->get();

		$rows = [];
		foreach ($pegawaiList as $p) {
			$userId = $p->user_id;
			$rateRow = HistoryGajiRate::where('user_id', $userId)->first();
			$pin = Pinjaman::where('user_id', $userId)->first();
			$total_pinjaman = $pin->total_pinjaman ?? 0;
			$hariKerja = $this->hitungHariKerja($userId, $from->toDateString(), $to->toDateString());

			$gajiPaid = Gaji::where('user_id', $userId)
				->whereRaw('DATE(tanggal_mulai) = ?', [$from->toDateString()])
				->whereRaw('DATE(tanggal_selesai) = ?', [$to->toDateString()])
				->where('sudah_dibayar', true)
				->first();
			$gajiDraft = $gajiPaid ? null : Gaji::where('user_id', $userId)
				->whereRaw('DATE(tanggal_mulai) = ?', [$from->toDateString()])
				->whereRaw('DATE(tanggal_selesai) = ?', [$to->toDateString()])
				->where('sudah_dibayar', false)
				->first();
			$chosen = $gajiPaid ?: $gajiDraft;

			if ($chosen) {
				$gaji_pokok = intval($chosen->gaji_kotor);
				$uang_makan = intval($chosen->uang_makan);
				$uang_aktif = intval($chosen->uang_aktif);
				$uang_lembur = intval($chosen->uang_lembur);
				$uang_minggu = intval($chosen->uang_minggu);
				$total_kotor = intval($chosen->total_kotor);
				$bayar_pinjaman = intval($chosen->bayar_pinjaman);
				$gaji_bersih = intval($chosen->gaji_bersih);
				$hari_lembur = intval($chosen->hari_lembur ?? 0);
			} else {
				$gaji_pokok = 0;
				$uang_makan = intval($rateRow->uang_makan ?? 0);
				$uang_aktif = intval($rateRow->uang_aktif ?? 60000);
				$uang_lembur = 0;
				$uang_minggu = intval($rateRow->uang_minggu ?? 0);
				$total_kotor = $gaji_pokok + $uang_makan + $uang_aktif + $uang_lembur + $uang_minggu;
				$bayar_pinjaman = 0;
				$gaji_bersih = $total_kotor;
				$hari_lembur = 0;
			}

			$rows[] = [
				'user_id' => $userId,
				'nama' => self::formatNamaStatic($p->nama),
				'departemen' => $p->departemen,
				'hari_kerja' => $hariKerja,
				'hari_lembur' => $hari_lembur,
				'gaji_pokok' => $gaji_pokok,
				'uang_makan' => $uang_makan,
				'uang_aktif' => $uang_aktif,
				'uang_lembur' => $uang_lembur,
				'uang_minggu' => $uang_minggu,
				'total_kotor' => $total_kotor,
				'bayar_pinjaman' => $bayar_pinjaman,
				'gaji_bersih' => $gaji_bersih,
				'total_pinjaman' => $total_pinjaman,
			];
		}

		$rangeLabel = $from->toDateString().' — '.$to->toDateString();
		$writer = $exporter->export($rows, $rangeLabel);
		$filename = 'Gaji-'.$from->format('d-m-Y').' s.d '.$to->format('d-m-Y').'.xlsx';

		return response()->streamDownload(function() use ($writer) {
			$writer->save('php://output');
		}, $filename, [
			'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
		]);
	}

		// Static helper for use in closure
		private static function formatNamaStatic($nama)
		{
			return ucwords(trim($nama));
		}


	// Save draft payroll (sudah_dibayar=false)
	public function saveDraft(Request $r)
	{
		$r->validate([
			'user_id' => 'required|string',
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
			'gaji_perhari' => 'nullable|numeric',
			'uang_makan' => 'nullable|numeric',
			'uang_aktif' => 'nullable|numeric',
			'uang_minggu' => 'nullable|numeric',
			'potongan' => 'nullable|numeric',
			'lembur_type' => 'nullable|string',
			'lembur_unit' => 'nullable|numeric',
			'hari_lembur' => 'nullable|numeric',
			'jam_lembur' => 'nullable|numeric',
			'update_rate' => 'nullable|boolean',
		]);

		$start = Carbon::parse($r->tanggal_mulai)->startOfDay();
		$end = Carbon::parse($r->tanggal_selesai)->startOfDay();
		if ($start->gt($end)) return response()->json(['success'=>false,'message'=>'tanggal_mulai harus <= tanggal_selesai'], 422);

		$userId = $r->user_id;

		// Check: Jangan izinkan draft untuk periode yang sudah dibayar
		$paid = Gaji::where('user_id', $userId)
			->whereRaw('DATE(tanggal_mulai) = ?', [$start->toDateString()])
			->whereRaw('DATE(tanggal_selesai) = ?', [$end->toDateString()])
			->where('sudah_dibayar', true)
			->first();
		if ($paid) {
			return response()->json([
				'success' => false,
				'message' => 'Periode ini sudah dibayar, tidak bisa menyimpan draft lagi.',
			], 409);
		}

		// Load rate history sebagai fallback
		$rateRow = HistoryGajiRate::where('user_id', $userId)->first();

		// 1. Hitung hari kerja
		$hari = $this->hitungHariKerja($userId, $start->toDateString(), $end->toDateString());

		// 2. Gaji pokok
		$rate = $r->filled('gaji_perhari') ? intval($r->gaji_perhari) : intval($rateRow->gaji_perhari ?? 0);
		$gaji_pokok = $this->hitungGajiKotor($hari, $rate);

		// 3. Uang makan
		$uang_makan = $r->filled('uang_makan') ? intval($r->uang_makan) : intval($rateRow->uang_makan ?? 0);

		// 4. Uang aktif
		if ($r->filled('uang_aktif')) {
			$uang_aktif = intval($r->uang_aktif);
		} else {
			// Auto-calculate berdasarkan hari kerja
			$rate_uang_aktif = intval($rateRow->uang_aktif ?? 60000);
			$uang_aktif = $this->hitungUangAktif($hari, $start->toDateString(), $end->toDateString(), $rate_uang_aktif);
		}

		// 5. Lembur: Hitung berdasarkan tipe yang dipilih (perhari atau perjam)
		$kehadiranStats = $this->computeKehadiranStats($userId, $start->toDateString(), $end->toDateString());
		$totalOvertimeHours = $kehadiranStats['total_overtime_hours'] ?? 0;
		if (floatval($totalOvertimeHours) <= 0 && isset($kehadiranStats['total_overtime_hours_by_threshold'])) {
			$totalOvertimeHours = $kehadiranStats['total_overtime_hours_by_threshold'];
		}
		$totalLemburDays = $kehadiranStats['total_lembur_days'] ?? ($kehadiranStats['hari_lembur_by_threshold'] ?? 0);

		// Ambil input dari user atau default dari kehadiran
		$jamLembur = $r->filled('jam_lembur') ? floatval($r->jam_lembur) : $totalOvertimeHours;
		$hariLembur = $r->filled('hari_lembur') ? intval($r->hari_lembur) : intval($totalLemburDays);
		
		// Ambil tipe lembur dan rate dari request atau history
		$lemburType = $r->input('lembur_type', 'perhari');
		$lemburPerHari = $r->filled('lembur_perhari') ? intval($r->lembur_perhari) : intval($rateRow->lembur_perhari ?? 0);
		$lemburPerJam = $r->filled('lembur_perjam') ? intval($r->lembur_perjam) : intval($rateRow->lembur_perjam ?? 0);
		
		// Hitung uang lembur berdasarkan tipe
		$uang_lembur = $this->hitungLembur($lemburType, $lemburPerHari, $lemburPerJam, $hariLembur, $jamLembur);

		// 6. Uang minggu - SELALU cek kehadiran hari Minggu, pakai rate dari input atau history
		$rate_uang_minggu = $r->filled('uang_minggu') ? intval($r->uang_minggu) : intval($rateRow->uang_minggu ?? 0);
		$uang_minggu = $this->hitungUangMinggu($userId, $start->toDateString(), $end->toDateString(), $rate_uang_minggu);

		// 7. Total kotor
		$total_kotor = $this->hitungTotalKotor($gaji_pokok, $uang_makan, $uang_aktif, $uang_lembur, $uang_minggu);

		// 8. Potongan dan gaji bersih
		$potongan = intval($r->potongan ?? 0);
		$pin = Pinjaman::where('user_id', $userId)->first();
		$total_pinjaman = $pin->total_pinjaman ?? 0;
		$calculator = new PayrollCalculator();
		$calc = $calculator->applyPotongan($potongan, $total_pinjaman, $total_kotor);
		$bayar_pinjaman = $calc['potongan_applied'];
		$gaji_bersih = $calc['gaji_bersih'];

		// Cari record berdasarkan user_id + periode (sesuai unique constraint)
		$g = Gaji::where('user_id', $userId)
			->whereRaw('DATE(tanggal_mulai) = ?', [$start->toDateString()])
			->whereRaw('DATE(tanggal_selesai) = ?', [$end->toDateString()])
			->first();

		$dataToSave = [
			'gaji_kotor' => $gaji_pokok,
			'uang_makan' => $uang_makan,
			'uang_aktif' => $uang_aktif,
			'uang_lembur' => $uang_lembur,
			'uang_minggu' => $uang_minggu,
			'total_kotor' => $total_kotor,
			'bayar_pinjaman' => $bayar_pinjaman,
			'gaji_bersih' => $gaji_bersih,
			'hari_lembur' => $hariLembur,
			'total_jam_lembur' => $jamLembur,
			'sudah_dibayar' => false, // pastikan tetap draft
		];

		if ($g) {
			// Update existing record
			$g->update($dataToSave);
		} else {
			// Create new record
			$g = Gaji::create(array_merge([
				'user_id' => $userId,
				'tanggal_mulai' => $start->toDateString(),
				'tanggal_selesai' => $end->toDateString(),
			], $dataToSave));
		}

		// Always update default rate history on draft save
		HistoryGajiRate::updateOrCreate(['user_id' => $userId], [
			'gaji_perhari' => $rate,
			'lembur_perjam' => $lemburPerJam,
			'lembur_perhari' => $lemburPerHari,
			'uang_makan' => $uang_makan,
			'uang_aktif' => $uang_aktif,
			'uang_minggu' => $uang_minggu,
			'last_updated' => Carbon::now(),
		]);
		
		return response()->json(['success' => true, 'data' => $g]);
	}

	/**
	 * Return kehadiran rows for a user in a date range to preview lembur details.
	 * Response: { success:true, data: { rows:[{tanggal,jam_masuk,jam_keluar}], hari_lembur_count, total_hours } }
	 */
	public function kehadiranRange(Request $r)
	{
		$r->validate([
			'user_id' => 'required|string',
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
		]);

		$from = Carbon::parse($r->tanggal_mulai)->toDateString();
		$to = Carbon::parse($r->tanggal_selesai)->toDateString();

		$stats = $this->computeKehadiranStats($r->user_id, $from, $to);
		return response()->json(['success'=>true,'data'=>[
			'rows' => $stats['rows'],
			'hari_lembur_count' => intval($stats['hari_lembur_count']),
			'hari_lembur_by_threshold' => intval($stats['hari_lembur_by_threshold'] ?? 0),
			'total_hours' => round($stats['total_overtime_hours'],2),
			'total_hours_by_threshold' => round($stats['total_overtime_hours_by_threshold'] ?? 0, 2),
			'total_actual_hours' => round($stats['total_actual_hours'],2),
			'total_scheduled_hours' => round($stats['total_scheduled_hours'],2),
		]]);
	}

	/**
	 * Compute kehadiran statistics between dates using scheduled shift definitions.
	 * Returns array: rows (collection), hari_lembur_count, total_overtime_hours, total_actual_hours, total_scheduled_hours,
	 *   hari_lembur_by_threshold (days where jam_keluar >= jam_lembur), total_lembur_days (alias), total_lembur_hours.
	 */
	private function computeKehadiranStats(string $userId, string $from, string $to): array
	{
		$rows = Kehadiran::where('user_id', $userId)
			->whereBetween('tanggal', [$from, $to])
			->where(function($qq){ $qq->whereNotNull('jam_masuk')->orWhereNotNull('jam_keluar'); })
			->orderBy('tanggal','asc')
			->get(['tanggal','jam_masuk','jam_keluar']);

		// Determine scheduled shift hours for this user's department
		$pegawai = Pegawai::where('user_id', $userId)->first();
		$division = $pegawai->departemen ?? null;
		$shift = null;
		if ($division) {
			$shift = ShiftSetting::where('division', $division)->first();
		}

		$grouped = $rows->groupBy('tanggal');
		$hari_lembur_count = 0; // days with actualHours > scheduledHours
		$hari_lembur_by_threshold = 0; // days where jam_keluar >= jam_lembur
		$total_overtime_by_threshold = 0.0; // hours counted from jam_lembur threshold
		$total_overtime = 0.0; // total overtime hours across days
		$total_actual = 0.0;
		$total_scheduled = 0.0;

		foreach ($grouped as $date => $items) {
			// For each date, consider the first jam_masuk and last jam_keluar
			$jamMasuk = null; $jamKeluar = null;
			foreach ($items as $it) {
				if ($it->jam_masuk) { if (!$jamMasuk) $jamMasuk = $it->jam_masuk; }
				if ($it->jam_keluar) { $jamKeluar = $it->jam_keluar; }
			}
			$actualHours = 0.0;
			if ($jamMasuk && $jamKeluar) {
				try {
					$in = Carbon::parse($date.' '.$jamMasuk);
					$out = Carbon::parse($date.' '.$jamKeluar);
					// Robust fractional hours using seconds to support wider Carbon versions
					$secs = $out->diffInSeconds($in, false);
					$actualHours = max(0, $secs) / 3600.0;
				} catch (\Throwable $e) { $actualHours = 0.0; }
			}

			$scheduledHours = 0.0;
			if ($shift && $shift->jam_masuk && $shift->jam_pulang) {
				try {
					$sIn = Carbon::parse($date.' '.$shift->jam_masuk);
					$sOut = Carbon::parse($date.' '.$shift->jam_pulang);
					$secs = $sOut->diffInSeconds($sIn, false);
					$scheduledHours = max(0, $secs) / 3600.0;
				} catch (\Throwable $e) { $scheduledHours = 0.0; }
			}

			$overtime = max(0, $actualHours - $scheduledHours);
			if ($overtime > 0) $hari_lembur_count++;
			// count days where jam_keluar meets or exceeds configured jam_lembur threshold
			$jamLemburThresholdMatch = false;
			if ($shift && $shift->jam_lembur && $jamKeluar) {
				try {
					$threshold = Carbon::parse($date.' '.$shift->jam_lembur);
					$outt = Carbon::parse($date.' '.$jamKeluar);
					if ($outt->greaterThanOrEqualTo($threshold)) {
						$jamLemburThresholdMatch = true;
						// accumulate overtime by threshold distance
						$secsTh = $outt->diffInSeconds($threshold, false);
						$total_overtime_by_threshold += max(0, $secsTh) / 3600.0;
					}
				} catch (\Throwable $e) { $jamLemburThresholdMatch = false; }
			}
			if ($jamLemburThresholdMatch) $hari_lembur_by_threshold++;
			$total_overtime += $overtime;
			$total_actual += $actualHours;
			$total_scheduled += $scheduledHours;
		}

		return [
			'rows' => $rows,
			'hari_lembur_count' => $hari_lembur_count,
			'total_overtime_hours' => $total_overtime,
			'total_overtime_hours_by_threshold' => $total_overtime_by_threshold,
			'total_actual_hours' => $total_actual,
			'total_scheduled_hours' => $total_scheduled,
			'hari_lembur_by_threshold' => $hari_lembur_by_threshold ?? 0,
			'total_lembur_days' => $hari_lembur_by_threshold ?? 0,
			'total_lembur_hours' => $total_overtime,
			'total_hours_by_threshold' => $total_overtime_by_threshold,
		];
	}

	// Finalize payment
	public function pay(Request $r)
	{
		$r->validate([
			'user_id' => 'required|string',
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
			'gaji_perhari' => 'nullable|numeric',
			'uang_makan' => 'nullable|numeric',
			'uang_aktif' => 'nullable|numeric',
			'uang_minggu' => 'nullable|numeric',
			'potongan' => 'nullable|numeric',
			'lembur_type' => 'nullable|string',
			'lembur_unit' => 'nullable|numeric',
			'hari_lembur' => 'nullable|numeric',
			'jam_lembur' => 'nullable|numeric',
			'update_rate' => 'nullable|boolean',
		]);

		$start = Carbon::parse($r->tanggal_mulai)->startOfDay();
		$end = Carbon::parse($r->tanggal_selesai)->startOfDay();
		if ($start->gt($end)) return response()->json(['success'=>false,'message'=>'tanggal_mulai harus <= tanggal_selesai'], 422);

		$userId = $r->user_id;

		// check overlap against already paid records
		$overlap = Gaji::where('user_id', $userId)
			->where('sudah_dibayar', true)
			->where(function($q) use ($start, $end) {
				$startStr = $start->toDateString();
				$endStr = $end->toDateString();
				$q->whereRaw('DATE(tanggal_mulai) BETWEEN ? AND ?', [$startStr, $endStr])
				  ->orWhereRaw('DATE(tanggal_selesai) BETWEEN ? AND ?', [$startStr, $endStr])
				  ->orWhereRaw('DATE(tanggal_mulai) <= ? AND DATE(tanggal_selesai) >= ?', [$startStr, $endStr]);
			})->first();

		if ($overlap) {
			$suggestStart = Carbon::parse($overlap->tanggal_selesai)->addDay();
			$requestedDays = $start->diffInDays($end);
			$suggestEnd = $suggestStart->copy()->addDays($requestedDays);
			
			return response()->json([
				'success' => false,
				'message' => sprintf(
					'Periode yang dipilih (%s s/d %s) overlap dengan periode yang sudah dibayar (%s s/d %s). Silakan pilih periode lain.',
					$start->format('d/m/Y'),
					$end->format('d/m/Y'),
					$overlap->tanggal_mulai,
					$overlap->tanggal_selesai
				),
				'suggest' => [
					'start' => $suggestStart->toDateString(),
					'end' => $suggestEnd->toDateString()
				]
			], 409);
		}

		// perform payment inside transaction
		try {
			DB::beginTransaction();

			// Load rate history sebagai fallback
			$rateRow = HistoryGajiRate::where('user_id', $userId)->first();

			// 1. Hitung hari kerja
			$hari = $this->hitungHariKerja($userId, $start->toDateString(), $end->toDateString());

			// 2. Gaji pokok
			$rate = $r->filled('gaji_perhari') ? intval($r->gaji_perhari) : intval($rateRow->gaji_perhari ?? 0);
			$gaji_pokok = $this->hitungGajiKotor($hari, $rate);

			// 3. Uang makan
			$uang_makan = $r->filled('uang_makan') ? intval($r->uang_makan) : intval($rateRow->uang_makan ?? 0);

			// 4. Uang aktif
			if ($r->filled('uang_aktif')) {
				$uang_aktif = intval($r->uang_aktif);
			} else {
				$rate_uang_aktif = intval($rateRow->uang_aktif ?? 60000);
				$uang_aktif = $this->hitungUangAktif($hari, $start->toDateString(), $end->toDateString(), $rate_uang_aktif);
			}

			// 5. Lembur: Hitung berdasarkan tipe yang dipilih (perhari atau perjam)
			$kehadiranStats = $this->computeKehadiranStats($userId, $start->toDateString(), $end->toDateString());
			$totalOvertimeHours = $kehadiranStats['total_overtime_hours'] ?? 0;
			if (floatval($totalOvertimeHours) <= 0 && isset($kehadiranStats['total_overtime_hours_by_threshold'])) {
				$totalOvertimeHours = $kehadiranStats['total_overtime_hours_by_threshold'];
			}
			$totalLemburDays = $kehadiranStats['total_lembur_days'] ?? ($kehadiranStats['hari_lembur_by_threshold'] ?? 0);

			// Ambil input dari user atau default dari kehadiran
			$jamLembur = $r->filled('jam_lembur') ? floatval($r->jam_lembur) : $totalOvertimeHours;
			$hariLembur = $r->filled('hari_lembur') ? intval($r->hari_lembur) : intval($totalLemburDays);
			
			// Ambil tipe lembur dan rate dari request atau history
			$lemburType = $r->input('lembur_type', 'perhari');
			$lemburPerHari = $r->filled('lembur_perhari') ? intval($r->lembur_perhari) : intval($rateRow->lembur_perhari ?? 0);
			$lemburPerJam = $r->filled('lembur_perjam') ? intval($r->lembur_perjam) : intval($rateRow->lembur_perjam ?? 0);
			
			// Hitung uang lembur berdasarkan tipe
			$uang_lembur = $this->hitungLembur($lemburType, $lemburPerHari, $lemburPerJam, $hariLembur, $jamLembur);

			// 6. Uang minggu - SELALU cek kehadiran hari Minggu, pakai rate dari input atau history
			$rate_uang_minggu = $r->filled('uang_minggu') ? intval($r->uang_minggu) : intval($rateRow->uang_minggu ?? 0);
			$uang_minggu = $this->hitungUangMinggu($userId, $start->toDateString(), $end->toDateString(), $rate_uang_minggu);

			// 7. Total kotor
			$total_kotor = $this->hitungTotalKotor($gaji_pokok, $uang_makan, $uang_aktif, $uang_lembur, $uang_minggu);

			// 8. Potongan dan gaji bersih
			$potongan = intval($r->potongan ?? 0);
			$pin = Pinjaman::where('user_id', $userId)->lockForUpdate()->first();
			$total_pinjaman = $pin->total_pinjaman ?? 0;
			$calculator = new PayrollCalculator();
			$calc = $calculator->applyPotongan($potongan, $total_pinjaman, $total_kotor);
			$bayar_pinjaman = $calc['potongan_applied'];
			$gaji_bersih = $calc['gaji_bersih'];

			// Create or update gaji record
			$g = Gaji::where('user_id', $userId)
				->whereRaw('DATE(tanggal_mulai) = ?', [$start->toDateString()])
				->whereRaw('DATE(tanggal_selesai) = ?', [$end->toDateString()])
				->lockForUpdate()
				->first();

			if ($g && $g->sudah_dibayar) {
				DB::rollBack();
				return response()->json(['success'=>false,'message'=>'Record sudah dibayar sebelumnya'], 409);
			}

			// FIXED: Simpan hari_lembur dan jam_lembur ke database (tidak lagi depend on lemburType)
			if ($g) {
				$g->update([
					'gaji_kotor' => $gaji_pokok,
					'uang_makan' => $uang_makan,
					'uang_aktif' => $uang_aktif,
					'uang_lembur' => $uang_lembur,
					'uang_minggu' => $uang_minggu,
					'total_kotor' => $total_kotor,
					'bayar_pinjaman' => $bayar_pinjaman,
					'gaji_bersih' => $gaji_bersih,
					'hari_lembur' => $hariLembur,
					'total_jam_lembur' => $jamLembur,
					'sudah_dibayar' => true,
					'tanggal_dibayar' => Carbon::now(),
				]);
			} else {
				$g = Gaji::create([
					'user_id' => $userId,
					'tanggal_mulai' => $start->toDateString(),
					'tanggal_selesai' => $end->toDateString(),
					'gaji_kotor' => $gaji_pokok,
					'uang_makan' => $uang_makan,
					'uang_aktif' => $uang_aktif,
					'uang_lembur' => $uang_lembur,
					'uang_minggu' => $uang_minggu,
					'total_kotor' => $total_kotor,
					'bayar_pinjaman' => $bayar_pinjaman,
					'gaji_bersih' => $gaji_bersih,
					'hari_lembur' => $hariLembur,
					'total_jam_lembur' => $jamLembur,
					'sudah_dibayar' => true,
					'tanggal_dibayar' => Carbon::now(),
				]);
			}

			// Update pinjaman
			if ($bayar_pinjaman > 0 && $pin) {
				$pin->total_pinjaman = max(0, $pin->total_pinjaman - $bayar_pinjaman);
				$pin->save();

				PinjamanHistory::create([
					'user_id' => $userId,
					'perubahan' => -$bayar_pinjaman,
					'keterangan' => 'Potong gaji periode '.$start->toDateString().'—'.$end->toDateString(),
				]);
			}

			// Always update default rate history on pay
			HistoryGajiRate::updateOrCreate(['user_id' => $userId], [
				'gaji_perhari' => $rate,
				'lembur_perjam' => $lemburPerJam,
				'lembur_perhari' => $lemburPerHari,
				'uang_makan' => $uang_makan,
				'uang_aktif' => $uang_aktif,
				'uang_minggu' => $uang_minggu,
				'last_updated' => Carbon::now(),
			]);

			DB::commit();
			return response()->json(['success' => true, 'data' => $g]);

		} catch (\Throwable $e) {
			DB::rollBack();
			return response()->json(['success'=>false,'message'=>$e->getMessage()], 500);
		}
	}

	// --- HELPERS ---

	/**
	 * Get rate history for a specific user to pre-fill form inputs.
	 * Response: { success:true, data:{ gaji_perhari, lembur_perjam, lembur_perhari, uang_makan, uang_aktif, uang_minggu } }
	 */
	public function getRateHistory(Request $r)
	{
		$r->validate(['user_id' => 'required|string']);
		
		$rate = HistoryGajiRate::where('user_id', $r->user_id)->first();
		
		if (!$rate) {
			return response()->json(['success' => true, 'data' => [
				'gaji_perhari' => 0,
				'lembur_perjam' => 0,
				'lembur_perhari' => 0,
				'uang_makan' => 0,
				'uang_aktif' => 60000,
				'uang_minggu' => 0,
			]]);
		}
		
		return response()->json(['success' => true, 'data' => [
			'gaji_perhari' => intval($rate->gaji_perhari ?? 0),
			'lembur_perjam' => intval($rate->lembur_perjam ?? 0),
			'lembur_perhari' => intval($rate->lembur_perhari ?? 0),
			'uang_makan' => intval($rate->uang_makan ?? 0),
			'uang_aktif' => intval($rate->uang_aktif ?? 60000),
			'uang_minggu' => intval($rate->uang_minggu ?? 0),
		]]);
	}

	/**
	 * Hitung uang aktif berdasarkan jumlah hari kerja per minggu dari data kehadiran aktual.
	 * Algoritma: 
	 * - Periode dikelompokkan per minggu (Minggu-Sabtu)
	 * - Setiap minggu: 6-7 hari kerja = 100%, 5 hari = 50%, <5 = 0%
	 * - Total uang aktif = jumlah dari semua minggu
	 */
	private function hitungUangAktif(int $hariKerja, string $from, string $to, int $rateUangAktif = 60000): int
	{
		// Jika tidak ada hari kerja, return 0
		if ($hariKerja == 0) return 0;
		
		$start = Carbon::parse($from)->startOfDay();
		$end = Carbon::parse($to)->startOfDay();
		$totalDays = $start->diffInDays($end) + 1;
		
		// Jika periode kurang dari 7 hari, hitung langsung
		if ($totalDays <= 7) {
			if ($hariKerja >= 6) {
				return $rateUangAktif; // 100%
			} elseif ($hariKerja == 5) {
				return intval($rateUangAktif * 0.5); // 50%
			} else {
				return 0; // <5 hari = 0
			}
		}
		
		// Untuk periode > 7 hari, hitung ekspektasi berdasarkan jumlah minggu
		$jumlahMinggu = ceil($totalDays / 7.0);
		$targetHariTotal = $jumlahMinggu * 6; // Target: 6 hari per minggu
		
		// Hitung rata-rata hari kerja per minggu
		$rataHariPerMinggu = $hariKerja / $jumlahMinggu;
		
		$totalUangAktif = 0;
		
		if ($rataHariPerMinggu >= 6) {
			// Jika rata-rata >= 6 hari per minggu, dapat 100% per minggu
			$totalUangAktif = intval($jumlahMinggu * $rateUangAktif);
		} elseif ($rataHariPerMinggu >= 5) {
			// Jika rata-rata 5-5.99 hari per minggu, dapat 50% per minggu
			$totalUangAktif = intval($jumlahMinggu * $rateUangAktif * 0.5);
		}
		// rata-rata <5 hari = 0
		
		return intval($totalUangAktif);
	}

	/**
	 * Hitung uang minggu berdasarkan jumlah hari Minggu yang pegawai masuk kerja dalam periode.
	 */
	private function hitungUangMinggu(string $userId, string $from, string $to, int $rateUangMinggu = 0): int
	{
		$start = Carbon::parse($from)->startOfDay();
		$end = Carbon::parse($to)->startOfDay();
		
		// Hitung jumlah hari Minggu yang ada kehadiran
		$jumlahMinggu = Kehadiran::where('user_id', $userId)
			->whereBetween('tanggal', [$from, $to])
			->where(function($q){
				$q->whereNotNull('jam_masuk')->orWhereNotNull('jam_keluar');
			})
			->whereRaw("strftime('%w', tanggal) = '0'") // 0 = Sunday in SQLite
			->distinct('tanggal')
			->count('tanggal');
		
		return intval($jumlahMinggu * $rateUangMinggu);
	}

	/**
	 * Return the last week (Sunday to Saturday) based on latest attendance record.
	 * Response: { success:true, data:{ tanggal_mulai, tanggal_selesai, last_date } }
	 */
	public function lastAttendanceWeek()
	{
		// Ambil tanggal terakhir yang punya jam_masuk atau jam_keluar
		$lastDate = Kehadiran::where(function($q){
			$q->whereNotNull('jam_masuk')->orWhereNotNull('jam_keluar');
		})->max('tanggal');
		if (!$lastDate) {
			// fallback: gunakan minggu berjalan hari ini
			$today = Carbon::today();
			$start = $today->copy()->subDays($today->dayOfWeek); // dayOfWeek: 0=Sun
			$end = $start->copy()->addDays(6);
			return response()->json(['success'=>true,'data'=>[
				'tanggal_mulai' => $start->toDateString(),
				'tanggal_selesai' => $end->toDateString(),
				'last_date' => null,
			]]);
		}
		$last = Carbon::parse($lastDate)->startOfDay();
		$start = $last->copy()->subDays($last->dayOfWeek); // Sunday of that week
		$end = $start->copy()->addDays(6); // Saturday
		return response()->json(['success'=>true,'data'=>[
			'tanggal_mulai' => $start->toDateString(),
			'tanggal_selesai' => $end->toDateString(),
			'last_date' => $last->toDateString(),
		]]);
	}

	/**
	 * Check if a date range overlaps with already paid periods for a user.
	 * Returns overlap info and suggests next available range.
	 */
	public function checkOverlap(Request $r)
	{
		$r->validate([
			'user_id' => 'required|string',
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
		]);

		$start = Carbon::parse($r->tanggal_mulai)->startOfDay();
		$end = Carbon::parse($r->tanggal_selesai)->startOfDay();
		$userId = $r->user_id;

		// Check for any overlap with paid records
		$overlap = Gaji::where('user_id', $userId)
			->where('sudah_dibayar', true)
			->where(function($q) use ($start, $end) {
				$startStr = $start->toDateString();
				$endStr = $end->toDateString();
				$q->whereRaw('DATE(tanggal_mulai) BETWEEN ? AND ?', [$startStr, $endStr])
				  ->orWhereRaw('DATE(tanggal_selesai) BETWEEN ? AND ?', [$startStr, $endStr])
				  ->orWhereRaw('DATE(tanggal_mulai) <= ? AND DATE(tanggal_selesai) >= ?', [$startStr, $endStr]);
			})
			->orderBy('tanggal_selesai', 'desc')
			->first();

		if ($overlap) {
			// Suggest next available start (day after overlap end)
			$suggestStart = Carbon::parse($overlap->tanggal_selesai)->addDay();
			// Calculate suggested end (same duration as requested)
			$requestedDays = $start->diffInDays($end);
			$suggestEnd = $suggestStart->copy()->addDays($requestedDays);

			return response()->json([
				'success' => true,
				'has_overlap' => true,
				'overlap' => [
					'tanggal_mulai' => $overlap->tanggal_mulai,
					'tanggal_selesai' => $overlap->tanggal_selesai,
				],
				'suggestion' => [
					'tanggal_mulai' => $suggestStart->toDateString(),
					'tanggal_selesai' => $suggestEnd->toDateString(),
				],
			]);
		}

		return response()->json([
			'success' => true,
			'has_overlap' => false,
		]);
	}

	// Get saved draft for a specific user and period (if any)
	public function getDraft(Request $r)
	{
		$r->validate([
			'user_id' => 'required|string',
			'tanggal_mulai' => 'required|date',
			'tanggal_selesai' => 'required|date',
		]);

		$g = Gaji::where('user_id', $r->user_id)
			->whereRaw('DATE(tanggal_mulai) = ?', [Carbon::parse($r->tanggal_mulai)->toDateString()])
			->whereRaw('DATE(tanggal_selesai) = ?', [Carbon::parse($r->tanggal_selesai)->toDateString()])
			->where('sudah_dibayar', false)
			->first();

		if (!$g) return response()->json(['success' => true, 'data' => null]);

		// Ambil data langsung dari kolom database (bukan dari catatan JSON lama)
		return response()->json(['success' => true, 'data' => [
			'gaji_kotor' => $g->gaji_kotor,
			'uang_makan' => $g->uang_makan,
			'uang_aktif' => $g->uang_aktif,
			'uang_lembur' => $g->uang_lembur,
			'uang_minggu' => $g->uang_minggu,
			'total_kotor' => $g->total_kotor,
			'bayar_pinjaman' => $g->bayar_pinjaman,
			'gaji_bersih' => $g->gaji_bersih,
			'hari_lembur' => $g->hari_lembur, // Ambil dari kolom DB
			'jam_lembur' => $g->total_jam_lembur, // Ambil dari kolom DB (total_jam_lembur)
			'catatan' => $g->catatan,
		]]);
	}

	private function hitungHariKerja(string $userId, string $from, string $to): int
	{
		return Kehadiran::where('user_id', $userId)
			->whereBetween('tanggal', [$from, $to])
			->where(function($qq){ $qq->whereNotNull('jam_masuk')->orWhereNotNull('jam_keluar'); })
			->distinct('tanggal')->count('tanggal');
	}

	private function hitungGajiKotor(int $hari, int $rate, int $lemburTotal = 0): int
	{
		// Gaji pokok = hari kerja × rate per hari
		return intval($hari) * intval($rate);
	}

	private function hitungTotalKotor(int $gajiPokok, int $uangMakan, int $uangAktif, int $uangLembur, int $uangMinggu): int
	{
		return intval($gajiPokok) + intval($uangMakan) + intval($uangAktif) + intval($uangLembur) + intval($uangMinggu);
	}

	private function hitungLembur(string $type, float $ratePerHari, float $ratePerJam, int $hari, float $jamLembur): int
	{
		// Hitung uang lembur berdasarkan tipe yang dipilih
		if ($type === 'perhari') {
			// Formula: hari_lembur × rate_perhari
			return intval(round(floatval($hari) * floatval($ratePerHari)));
		} else {
			// Formula: jam_lembur × rate_perjam
			return intval(round(floatval($jamLembur) * floatval($ratePerJam)));
		}
	}

}


