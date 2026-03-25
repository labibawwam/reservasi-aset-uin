<?php

namespace Database\Factories;

use App\Models\Konfigurasi;
use Illuminate\Database\Eloquent\Factories\Factory;

class KonfigurasiFactory extends Factory
{
    protected $model = Konfigurasi::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->word(),
            'nilai' => $this->faker->word(),
        ];
    }
}
