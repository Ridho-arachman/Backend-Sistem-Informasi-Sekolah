<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition(): array
    {
        return [
            'nama'          => $this->faker->unique()->word . ' ' . $this->faker->randomNumber(1),
            'wali_kelas_id' => null,
        ];
    }
}
