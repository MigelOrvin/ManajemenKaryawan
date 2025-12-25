<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamanHistory extends Model
{
    protected $table = 'pinjaman_history';
    protected $fillable = ['user_id','perubahan','keterangan'];
}
