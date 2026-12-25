<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasBimbel extends Model
{
    protected $table = 'kelas_bimbels';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'mata_pelajaran',
        'biaya_bulanan',
        'keterangan',
    ];
}
