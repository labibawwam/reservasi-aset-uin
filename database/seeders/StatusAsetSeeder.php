<?php

namespace Database\Seeders;

use App\Models\StatusAset;
use Illuminate\Database\Seeder;

class StatusAsetSeeder extends Seeder
{
    public function run()
    {
        StatusAset::factory()->count(5)->create();
    }
}
