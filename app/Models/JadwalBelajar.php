<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalBelajar extends Model
{
    protected $table = 'jadwal_belajars';

    protected $fillable = [
        'kelas_bimbel_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'nama_pengajar',
    ];

    public function kelas()
    {
        return $this->belongsTo(KelasBimbel::class, 'kelas_bimbel_id');
    }
}