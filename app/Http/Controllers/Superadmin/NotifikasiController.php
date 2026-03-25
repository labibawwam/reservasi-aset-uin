<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::latest()->get();
        return view('superadmin.notifikasi.index', compact('notifikasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesan' => 'required|string',
            'waktu_kirim' => 'required|date',
        ]);

        Notifikasi::create($request->all());

        return back()->with('success', 'Notifikasi berhasil dibuat.');
    }

    public function destroy($id)
    {
        $notifikasi = Notifikasi::findOrFail($id);
        $notifikasi->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}
