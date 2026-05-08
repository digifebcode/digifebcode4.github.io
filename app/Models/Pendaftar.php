<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $fillable = [
        'nama', 'nim', 'angkatan', 'alamat', 'whatsapp', 'status', 'password'
    ];

    protected $hidden = ['password'];
}