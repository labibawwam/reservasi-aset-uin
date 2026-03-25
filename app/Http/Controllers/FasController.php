<?php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class FasController extends Controller
{
    public function index()
    {
        // Ambil hanya data peminjaman yang jenis asset-nya adalah fasilitas
        $fasilitas = Peminjaman::with(['asset', 'user'])
            ->whereHas('asset', function ($query) {
                $query->where('jenis', 'fasilitas');
            })
            ->latest()
            ->get();

        return view('fasilitas.index', compact('fasilitas'));
    }
}
