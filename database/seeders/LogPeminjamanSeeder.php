<?php

namespace Database\Seeders;

use App\Models\LogPeminjaman;
use Illuminate\Database\Seeder;

class LogPeminjamanSeeder extends Seeder
{
    public function run()
    {
        LogPeminjaman::factory()->count(10)->create();
    }
}
