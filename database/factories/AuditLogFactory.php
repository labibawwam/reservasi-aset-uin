<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'aksi' => $this->faker->sentence(),
            'ip_address' => $this->faker->ipv4(),
            'device' => $this->faker->word(),
        ];
    }
}

