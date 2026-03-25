<?php

namespace Database\Factories;

use App\Models\KategoriPeminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

class KategoriPeminjamanFactory extends Factory
{
    protected $model = KategoriPeminjaman::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->word(),
        ];
    }
}

