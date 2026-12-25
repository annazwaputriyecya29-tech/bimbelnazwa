<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_siswa' => fake()->name(),
            'nama_orang_tua' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(Siswa::JENIS_KELAMIN),
            'umur' => fake()->numberBetween(5, 12),
            'kelas' => fake()->randomElement(Siswa::KELAS_OPTIONS),
            'no_hp' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
        ];
    }
}
