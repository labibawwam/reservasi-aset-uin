<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use App\Models\Ruangan; 
use App\Models\Laboratorium; 
class FasilitasController extends Controller
{
    public function index()
{
    $fasilitas = Fasilitas::all();
    $ruangan = Ruangan::all();
    $laboratorium = Laboratorium::all();

    return view('superadmin.assets.index', compact('fasilitas', 'ruangan', 'laboratorium'));
}


    public function create()
    {
        return view('superadmin.fasilitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kapasitas' => 'required|integer',
            'ketersediaan' => 'required|boolean',
            'deskripsi' => 'nullable|string',
        ]);

        Fasilitas::create($request->all());

        return redirect()->route('superadmin.fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('superadmin.fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kapasitas' => 'required|integer',
            'ketersediaan' => 'required|boolean',
            'deskripsi' => 'nullable|string',
        ]);

        $fasilitas->update($request->all());

        return redirect()->route('superadmin.fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas)
    {
        $fasilitas->delete();
        return redirect()->route('superadmin.fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
