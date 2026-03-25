<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LabController extends Controller
{
    // Menampilkan daftar peminjaman laboratorium yang statusnya tidak 'selesai'
    public function index()
    {
        // Mengambil data peminjaman yang hanya berkaitan dengan aset berjenis 'laboratorium'
        $laboratoriumDipinjam = Peminjaman::with(['asset.laboratorium', 'user'])
            ->where('status', '!=', 'selesai')
            ->whereHas('asset', function ($query) {
                $query->where('jenis', 'laboratorium');
            })
            ->get();

        return view('laboratorium.index', compact('laboratoriumDipinjam'));
    }
}
