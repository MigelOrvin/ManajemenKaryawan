<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    protected $table = 'gaji';
    protected $fillable = [
        'user_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'gaji_kotor',
        'uang_makan',
        'uang_aktif',
        'uang_lembur',
        'uang_minggu',
        'total_kotor',
        'bayar_pinjaman',
        'gaji_bersih',
        'hari_lembur',
        'total_jam_lembur',
        'sudah_dibayar',
        'tanggal_dibayar'
    ];

    protected $casts = [
        'sudah_dibayar' => 'boolean',
        'tanggal_dibayar' => 'datetime',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
}
