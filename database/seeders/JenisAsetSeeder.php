<?php

namespace Database\Seeders;

use App\Models\JenisAset;
use Illuminate\Database\Seeder;

class JenisAsetSeeder extends Seeder
{
    public function run()
    {
        JenisAset::factory()->count(5)->create();
    }
}
