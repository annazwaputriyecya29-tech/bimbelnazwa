<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrangTua extends Model
{
    protected $table = 'orang_tuas';

    protected $fillable = [
        'nama_orang_tua',
        'no_hp',
        'pekerjaan',
        'alamat',
    ];
}