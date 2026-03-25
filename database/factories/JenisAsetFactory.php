<?php

namespace Database\Factories;

use App\Models\JenisAset;
use Illuminate\Database\Eloquent\Factories\Factory;

class JenisAsetFactory extends Factory
{
    protected $model = JenisAset::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->word(),
        ];
    }
}
