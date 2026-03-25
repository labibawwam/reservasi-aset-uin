<?php

namespace Database\Factories;

use App\Models\StatusAset;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatusAsetFactory extends Factory
{
    protected $model = StatusAset::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->word(),
        ];
    }
}
