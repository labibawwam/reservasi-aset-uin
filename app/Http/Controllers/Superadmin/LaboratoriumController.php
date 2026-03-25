<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Laboratorium;
use Illuminate\Http\Request;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $laboratorium = Laboratorium::all();
        return view('superadmin.laboratorium.index', compact('laboratorium'));
    }

    public function create()
    {
        return view('superadmin.laboratorium.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kapasitas' => 'required|integer',
            'deskripsi' => 'nullable|string',
        ]);

        Laboratorium::create($request->all());

        return redirect()->route('superadmin.laboratorium.index')->with('success', 'Laboratorium berhasil ditambahkan.');
    }

    public function edit(Laboratorium $laboratorium)
    {
        return view('superadmin.laboratorium.edit', compact('laboratorium'));
    }

    public function update(Request $request, Laboratorium $laboratorium)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kapasitas' => 'required|integer',
            'deskripsi' => 'nullable|string',
        ]);

        $laboratorium->update($request->all());

        return redirect()->route('superadmin.laboratorium.index')->with('success', 'Laboratorium berhasil diperbarui.');
    }

    public function destroy(Laboratorium $laboratorium)
    {
        $laboratorium->delete();
        return redirect()->route('superadmin.laboratorium.index')->with('success', 'Laboratorium berhasil dihapus.');
    }
}
