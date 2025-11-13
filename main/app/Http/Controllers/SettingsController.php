<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ShiftSetting;

class SettingsController extends Controller
{
    private array $divisions = ['Admin','Pabrik Cowo','Pabrik Cewe','Ruko'];

    public function index()
    {
        $rows = ShiftSetting::whereIn('division', $this->divisions)
            ->get()
            ->keyBy('division');

        $defaults = [
            'Admin' => ['jam_masuk'=>'08:15:00','jam_pulang'=>'16:00:00','jam_lembur'=>'16:30:00'],
            'Pabrik Cowo' => ['jam_masuk'=>'07:15:00','jam_pulang'=>'16:00:00','jam_lembur'=>'16:30:00'],
            'Pabrik Cewe' => ['jam_masuk'=>'07:15:00','jam_pulang'=>'16:00:00','jam_lembur'=>'16:30:00'],
            'Ruko' => ['jam_masuk'=>'07:15:00','jam_pulang'=>'16:00:00','jam_lembur'=>'16:30:00'],
        ];

        $settings = [];
        foreach ($this->divisions as $division) {
            $record = $rows[$division] ?? null;
            $settings[$division] = [
                'jam_masuk' => $record->jam_masuk ?? $defaults[$division]['jam_masuk'],
                'jam_pulang'=> $record->jam_pulang ?? $defaults[$division]['jam_pulang'],
                'jam_lembur'=> $record->jam_lembur ?? $defaults[$division]['jam_lembur'],
            ];
        }

        return view('pages.settings', [
            'settings' => $settings,
            'divisions' => $this->divisions,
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
