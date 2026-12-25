<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        if (Siswa::query()->exists()) {
            return;
        }

        Siswa::factory()->count(10)->create();
    }
}
