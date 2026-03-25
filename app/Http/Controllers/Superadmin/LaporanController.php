<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Peminjaman::with(['user', 'aset'])->get();
        return view('superadmin.laporan.index', compact('laporan'));
    }

    public function exportPdf()
    {
        // Gunakan DomPDF atau Snappy untuk export PDF
    }

    public function exportExcel()
    {
        // Gunakan Laravel Excel untuk export
    }
}
