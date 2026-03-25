<?php

namespace Database\Factories;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotifikasiFactory extends Factory
{
    protected $model = Notifikasi::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'pesan' => $this->faker->sentence(),
            'dibaca' => $this->faker->boolean(),
        ];
    }
}

