<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Konfigurasi;

class KonfigurasiController extends Controller
{
    public function index()
    {
        $config = Konfigurasi::first();
        return view('superadmin.konfigurasi.index', compact('config'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'jam_operasional' => 'required|string',
            'batas_waktu' => 'required|integer',
            'kebijakan' => 'nullable|string',
        ]);

        $config = Konfigurasi::first();
        $config->update($request->all());

        return back()->with('success', 'Konfigurasi berhasil diperbarui.');
    }
}
