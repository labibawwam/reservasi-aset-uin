<?php

namespace Database\Seeders;

use App\Models\KategoriPeminjaman;
use Illuminate\Database\Seeder;

class KategoriPeminjamanSeeder extends Seeder
{
    public function run()
    {
        KategoriPeminjaman::factory()->count(5)->create();
    }
}
