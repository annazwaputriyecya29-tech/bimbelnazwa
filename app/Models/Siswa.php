<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    public const JENIS_KELAMIN = ['Laki-laki', 'Perempuan'];

    public const KELAS_OPTIONS = [
        'TK',
        'SD Kelas 1',
        'SD Kelas 2',
        'SD Kelas 3',
        'SD Kelas 4',
        'SD Kelas 5',
        'SD Kelas 6',
    ];

    protected $fillable = [
        'nama_siswa',
        'nama_orang_tua',
        'jenis_kelamin',
        'umur',
        'kelas',
        'no_hp',
        'alamat',
    ];
}
