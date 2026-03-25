<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Asset;
use Illuminate\Http\Request;

class PemController extends Controller
{
    /**
     * Menampilkan daftar peminjaman milik user yang sedang login.
     */
    public function index()
    {
        $peminjamans = Peminjaman::where('user_id', auth()->id())->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Menampilkan form pengajuan peminjaman.
     */
    public function create()
    {
        $assets = Asset::all(); // Mengambil semua aset untuk dropdown
        return view('peminjaman.create', compact('assets'));
    }

    /**
     * Menyimpan data peminjaman ke database.
     */
    public function store(Request $request)
{
    $request->validate([
        'asset_id' => 'required|exists:assets,id',
        'tanggal_pinjam' => 'required|date|after_or_equal:today',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        'catatan' => 'nullable|string',
    ]);

    // Cek konflik tanggal dengan asset yang sama hanya dengan status 'disetujui'
    $conflict = Peminjaman::where('asset_id', $request->asset_id)
        ->where(function ($query) use ($request) {
            $query->whereBetween('tanggal_pinjam', [$request->tanggal_pinjam, $request->tanggal_kembali])
                  ->orWhereBetween('tanggal_kembali', [$request->tanggal_pinjam, $request->tanggal_kembali])
                  ->orWhere(function ($query) use ($request) {
                      $query->where('tanggal_pinjam', '<=', $request->tanggal_pinjam)
                            ->where('tanggal_kembali', '>=', $request->tanggal_kembali);
                  });
        })
        ->where('status', 'disetujui')  // hanya cek yang sudah disetujui
        ->exists();

    if ($conflict) {
        return back()
            ->withErrors(['asset_id' => 'Aset ini sudah dipinjam pada rentang tanggal tersebut dan sudah disetujui.'])
            ->withInput();
    }

    // Simpan peminjaman dengan status default 'pending'
    Peminjaman::create([
        'user_id' => auth()->id(),
        'asset_id' => $request->asset_id,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'catatan' => $request->catatan,
        'status' => 'pending',
    ]);

    return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan.');
}

    /**
     * Menampilkan detail satu peminjaman.
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }
}
