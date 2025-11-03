<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthAdmin extends Model
{
    protected $table = 'auth_admin';
    protected $fillable = ['name','password'];
    protected $hidden = []; // sengaja tanpa hashing sesuai permintaan
}
