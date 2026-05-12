<?php

namespace Database\Factories;

use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuruFactory extends Factory
{
    protected $model = Guru::class;

    public function definition(): array
    {
        return [
            'nip'     => $this->faker->unique()->numerify('1990###########'),
            'nama'    => $this->faker->name,
            'mapel'   => $this->faker->randomElement(['Matematika', 'Fisika', 'Kimia', 'Biologi']),
            'telepon' => $this->faker->phoneNumber,
            'user_id' => null, // opsional
        ];
    }
}
