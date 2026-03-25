<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\LogPeminjaman;

class LogPeminjamanController extends Controller
{
    public function index()
    {
        $logs = LogPeminjaman::with('user')->latest()->paginate(20);
        return view('superadmin.log-peminjaman.index', compact('logs'));
    }

    public function show($id)
    {
        $log = LogPeminjaman::findOrFail($id);
        return view('superadmin.log-peminjaman.show', compact('log'));
    }
}
