<?php

namespace Database\Factories;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Fasilitas;
use App\Models\Ruangan;
use App\Models\Laboratorium;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeminjamanFactory extends Factory
{
    protected $model = Peminjaman::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id, // Memilih user secara acak
            'fasilitas_id' => Fasilitas::inRandomOrder()->first()->id, // Memilih fasilitas secara acak
            'ruangan_id' => Ruangan::inRandomOrder()->first()->id, // Memilih ruangan secara acak
            'laboratorium_id' => Laboratorium::inRandomOrder()->first()->id, // Memilih laboratorium secara acak
            'tanggal_pinjam' => $this->faker->date(),
            'tanggal_kembali' => $this->faker->date(),
            'status' => $this->faker->randomElement(['menunggu', 'disetujui', 'ditolak', 'selesai']),
        ];
    }
}
