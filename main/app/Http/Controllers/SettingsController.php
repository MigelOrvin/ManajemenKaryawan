<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ShiftSetting;

class SettingsController extends Controller
{
    public function index()
    {
        // Get all unique divisions from pegawai table
        $divisions = DB::table('pegawai')
            ->select('departemen')
            ->whereNotNull('departemen')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen')
            ->toArray();

        // Get existing shift settings
        $rows = ShiftSetting::all()->keyBy('division');

        // Default shift times
        $defaultShift = [
            'jam_masuk' => '07:15:00',
            'jam_pulang' => '16:00:00',
            'jam_lembur' => '16:30:00',
        ];

        // Special defaults for specific divisions
        $specialDefaults = [
            'Admin' => ['jam_masuk'=>'08:15:00','jam_pulang'=>'16:00:00','jam_lembur'=>'16:30:00'],
        ];

        $settings = [];
        foreach ($divisions as $division) {
            $record = $rows[$division] ?? null;
            
            if ($record) {
                // Use existing settings from database
                $settings[$division] = [
                    'jam_masuk' => $record->jam_masuk,
                    'jam_pulang' => $record->jam_pulang,
                    'jam_lembur' => $record->jam_lembur,
                ];
            } else {
                // Auto-create default shift for new division
                $defaults = $specialDefaults[$division] ?? $defaultShift;
                
                ShiftSetting::create([
                    'division' => $division,
                    'jam_masuk' => $defaults['jam_masuk'],
                    'jam_pulang' => $defaults['jam_pulang'],
                    'jam_lembur' => $defaults['jam_lembur'],
                ]);
                
                $settings[$division] = $defaults;
            }
        }

        return view('pages.settings', [
            'settings' => $settings,
            'divisions' => $divisions,
        ]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function save()
    {
        $args = func_get_args();
        /** @var Request $request */
        $request = $args[0] ?? request();
        
        /** @var array<string, array<string, string>> $data */
        $data = $request->validate([
            'settings' => 'required|array',
            'settings.*.jam_masuk' => 'required|string|regex:/^\d{2}:\d{2}(:\d{2})?$/',
            'settings.*.jam_pulang' => 'required|string|regex:/^\d{2}:\d{2}(:\d{2})?$/',
            'settings.*.jam_lembur' => 'required|string|regex:/^\d{2}:\d{2}(:\d{2})?$/',
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['settings'] as $division => $row) {
                ShiftSetting::updateOrCreate(
                    ['division' => $division],
                    [
                        'jam_masuk' => self::normalizeTime($row['jam_masuk']),
                        'jam_pulang' => self::normalizeTime($row['jam_pulang']),
                        'jam_lembur' => self::normalizeTime($row['jam_lembur']),
                    ]
                );
            }
        });

        return redirect()->route('settings')->with('ok', 'Pengaturan tersimpan.');
    }

    /**
     * @param string $timeInput
     * @return string
     */
    private static function normalizeTime(): string
    {
        $args = func_get_args();
        /** @var string $time */
        $time = $args[0] ?? '';
        
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }
        return $time;
    }
}
