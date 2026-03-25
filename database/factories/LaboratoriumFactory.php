<?php

namespace Database\Factories;

use App\Models\Laboratorium;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaboratoriumFactory extends Factory
{
    protected $model = Laboratorium::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->word(),
            'jenis' => $this->faker->randomElement(['Komputer', 'Kimia', 'Biologi', 'Fisika']),
            'kapasitas' => $this->faker->numberBetween(10, 50),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
