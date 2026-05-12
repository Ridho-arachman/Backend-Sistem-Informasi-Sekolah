<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        return [
            'nis'      => $this->faker->unique()->numerify('######'),
            'nama'     => $this->faker->name,
            'kelas_id' => Kelas::factory(),
            'alamat'   => $this->faker->address,
            'foto'     => null,
        ];
    }
}
