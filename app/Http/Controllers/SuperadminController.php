<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Asset;
use App\Models\Peminjaman;
use App\Models\Setting;
use App\Models\Report;
use App\Models\Audit;

class SuperadminController extends Controller
{
    // Menampilkan daftar pengguna dengan pencarian dan pagination
    public function users(Request $request) {
        $search = $request->input('search');

        $users = User::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
        })->paginate(10);

        return view('superadmin.users.index', compact('users', 'search'));
    }

    public function assets() {
        $assets = Asset::all();
        return view('superadmin.assets.index', compact('assets'));
    }

    public function peminjaman() {
        $peminjaman = Peminjaman::all();
        return view('superadmin.peminjaman.index', compact('peminjaman'));
    }

    public function settings() {
        $settings = Setting::all();
        return view('superadmin.settings.index', compact('settings'));
    }

    public function reports() {
        $reports = Report::all();
        return view('superadmin.reports.index', compact('reports'));
    }

    public function audit() {
        $audits = Audit::all();
        return view('superadmin.audit.index', compact('audits'));
    }
}
