<?php

namespace Database\Factories;

use App\Models\Fasilitas;
use Illuminate\Database\Eloquent\Factories\Factory;

class FasilitasFactory extends Factory
{
    protected $model = Fasilitas::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->word(),
            'deskripsi' => $this->faker->text(),
            'kapasitas' => $this->faker->numberBetween(10, 100),
            'ketersediaan' => $this->faker->boolean(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
