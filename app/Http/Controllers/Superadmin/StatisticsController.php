<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Asset;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index()
    {
        // Total keseluruhan
        $totalUsers = User::count();
        $totalAssets = Asset::count();
        $totalLoans = Peminjaman::count();

        // Jumlah peminjaman per status
        $loansPerStatus = Peminjaman::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // Jumlah aset per jenis
        $assetsPerJenis = Asset::select('jenis', DB::raw('count(*) as total'))
            ->groupBy('jenis')
            ->get()
            ->pluck('total', 'jenis');

        // Jumlah aset per fakultas
        $assetsPerFakultas = Asset::select('fakultas', DB::raw('count(*) as total'))
            ->groupBy('fakultas')
            ->get()
            ->pluck('total', 'fakultas');

        // Top 5 user dengan peminjaman terbanyak
        $topUsers = Peminjaman::select('user_id', DB::raw('count(*) as total_peminjaman'))
            ->groupBy('user_id')
            ->orderByDesc('total_peminjaman')
            ->with('user')  // pastikan relasi user ada di model Peminjaman
            ->take(5)
            ->get();

        // Statistik peminjaman per bulan tahun berjalan (jumlah peminjaman tiap bulan)
        $currentYear = date('Y');
        $loansPerMonth = Peminjaman::select(
                DB::raw('MONTH(tanggal_pinjam) as bulan'),
                DB::raw('count(*) as total')
            )
            ->whereYear('tanggal_pinjam', $currentYear)
            ->groupBy(DB::raw('MONTH(tanggal_pinjam)'))
            ->orderBy('bulan')
            ->get()
            ->pluck('total', 'bulan');

        return view('superadmin.statistics.index', compact(
            'totalUsers', 
            'totalAssets', 
            'totalLoans', 
            'loansPerStatus', 
            'assetsPerJenis', 
            'assetsPerFakultas', 
            'topUsers',
            'loansPerMonth'
        ));
    }
}
