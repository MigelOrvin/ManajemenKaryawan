<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftSetting extends Model
{
    protected $table = 'shift_settings';

    protected $fillable = [
        'division',
        'jam_masuk',
        'jam_pulang',
        'jam_lembur',
    ];
}
