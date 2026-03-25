<?php
namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\PeminjamanRequest;  // Mengimpor PeminjamanRequest
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // Menyimpan peminjaman aset
    public function store(PeminjamanRequest $request)
    {
        // Validasi sudah dilakukan otomatis oleh PeminjamanRequest

        // Menyimpan data peminjaman
        Peminjaman::create([
            'mahasiswa_id' => auth()->user()->id,  // ID mahasiswa yang login
            'asset_id' => $request->asset_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'pending',  // Status peminjaman awalnya pending
        ]);

        return redirect()->route('mahasiswa.peminjaman.create')->with('success', 'Peminjaman aset berhasil diajukan.');
    }
}
