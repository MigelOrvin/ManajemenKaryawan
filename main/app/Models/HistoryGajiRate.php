<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryGajiRate extends Model
{
    protected $table = 'history_gaji_rate';
    protected $fillable = [
        'user_id',
        'gaji_perhari',
        'lembur_perjam',
        'lembur_perhari',
        'uang_makan',
        'uang_aktif',
        'uang_minggu',
        'last_updated'
    ];

    protected $casts = [
        'last_updated' => 'datetime',
    ];
}
