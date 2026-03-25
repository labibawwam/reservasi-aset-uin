<?php

namespace Database\Factories;

use App\Models\LogPeminjaman;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

class LogPeminjamanFactory extends Factory
{
    protected $model = LogPeminjaman::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'peminjaman_id' => Peminjaman::factory(),
            'aktivitas' => $this->faker->sentence(),
        ];
    }
}
