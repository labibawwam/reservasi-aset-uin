<?php

namespace App\Http\Controllers\Superadmin;

use App\Models\Ruangan;
use Illuminate\Http\Request; // Pastikan ini menggunakan Illuminate\Http\Request
use App\Http\Controllers\Controller;

class RuanganController extends Controller
{
    // Menampilkan daftar ruangan
    public function index()
    {
        $ruangans = Ruangan::all();
        return view('superadmin.ruangan.index', compact('ruangans'));
    }

    // Menampilkan form untuk menambahkan ruangan baru
    public function create()
    {
        return view('superadmin.ruangan.create');
    }

    // Menyimpan ruangan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
        ]);

        Ruangan::create($request->all());

        return redirect()->route('superadmin.ruangan.index')
                         ->with('success', 'Ruangan berhasil ditambahkan');
    }

    // Menampilkan form untuk mengedit ruangan
    public function edit(Ruangan $ruangan)
    {
        return view('superadmin.ruangan.edit', compact('ruangan'));
    }

    // Memperbarui data ruangan yang sudah ada
    public function update(Request $request, Ruangan $ruangan)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'fakultas' => 'required|string|max:255',
        ]);

        $ruangan->update($request->all());

        return redirect()->route('superadmin.ruangan.index')
                         ->with('success', 'Ruangan berhasil diperbarui');
    }

    // Menghapus ruangan dari database
    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return redirect()->route('superadmin.ruangan.index')
                         ->with('success', 'Ruangan berhasil dihapus');
    }
}
