<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class RuaController extends Controller
{
    public function index()
    {
        // Mendapatkan peminjaman yang memiliki 'jenis' asset 'ruangan'
        $ruanganDipinjam = Peminjaman::with(['user', 'asset'])  // Mengambil relasi user dan asset
            ->where('status', '!=', 'selesai') // Menyaring status selain 'selesai'
            ->whereHas('asset', function ($query) {
                $query->where('jenis', 'ruangan'); // Memfilter hanya ruangan
            })
            ->get();

        // Mengirim data ke view 'ruangan.index'
        return view('ruangan.index', compact('ruanganDipinjam'));
    }
}
