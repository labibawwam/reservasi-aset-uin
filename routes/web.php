<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Superadmin\{
    RolePermissionController,
    FasilitasController,
    RuanganController,
    LaboratoriumController,
    LogPeminjamanController,
    KonfigurasiController,
    NotifikasiController,
    ReferensiController,
    LaporanController,
    AuditController,
    UserController,
    DashboardController,
    AssetController,
    SettingController,
    ReportController,
    PeminjamanController,
    StatisticsController,  // Perbaikan di sini
};

// ==========================
// Halaman Publik / Landing Page
// ==========================
Route::get('/', function () {
    return view('landing');  // Halaman landing page
})->name('landing');  // Pastikan nama route 'landing' sudah ditambahkan
Route::get('/assets/{jenis}', [AssetController::class, 'getByJenis'])->name('assets.byJenis');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
// ==========================
// Dashboard Umum Setelah Login
// ==========================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ==========================
// Profil Pengguna (Semua Role)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================
// Routing Khusus Mahasiswa
// ==========================
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard-mahasiswa', function () {
        return view('mahasiswa.dashboard');
    })->name('mahasiswa.dashboard');
    Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
Route::get('/laboratorium', [LaboratoriumController::class, 'index'])->name('laboratorium.index');
});

// ==========================
// Routing Khusus Admin
// ==========================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard-admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// ==========================
// Routing Khusus Superadmin
// ==========================
Route::prefix('superadmin')->name('superadmin.')->middleware(['auth'])->group(function () {

    // Dashboard Superadmin (tanpa middleware role:superadmin)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Statistics
    Route::resource('statistics', StatisticsController::class);

    // Manajemen Pengguna
    Route::resource('users', UserController::class);

    // Manajemen Aset
    Route::resource('assets', AssetController::class); // Perbaikan di sini

    // Role & Permission
    Route::resource('roles', RolePermissionController::class);

    // Fasilitas Umum
    Route::resource('fasilitas', FasilitasController::class);

    // Ruangan
    Route::resource('ruangan', RuanganController::class);

    // Laboratorium
    Route::resource('laboratorium', LaboratoriumController::class);

    // Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);  // Perbaikan di sini

    // Log Peminjaman
    Route::resource('log-peminjaman', LogPeminjamanController::class);

    // Konfigurasi
    Route::resource('konfigurasi', KonfigurasiController::class);

    // Notifikasi
    Route::resource('notifikasi', NotifikasiController::class);

    // Referensi
    // Route::resource('referensi', ReferensiController::class);

    // Laporan
    Route::resource('laporan', LaporanController::class);

    // Audit Sistem
    Route::resource('audit', AuditController::class);

    // Settings Sistem
    Route::resource('settings', SettingController::class);

    // Reports
    Route::resource('reports', ReportController::class);

    
});

// ==========================
// Auth Routes (Laravel Breeze)
// ==========================
require __DIR__.'/auth.php';


use App\Http\Controllers\DasController;

use App\Http\Controllers\PemController;

Route::middleware(['auth'])->group(function () {
    Route::get('/peminjaman', [PemController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PemController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PemController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{id}', [PemController::class, 'show'])->name('peminjaman.show');
});



use App\Http\Controllers\FasController;
use App\Http\Controllers\RuaController;
use App\Http\Controllers\LabController;
Route::get('/fasilitas', [FasController::class, 'index'])->name('fasilitas.index');
Route::get('/ruangan', [RuaController::class, 'index'])->name('ruangan.index');
Route::get('/laboratorium', [LabController::class, 'index'])->name('laboratorium.index');


use Illuminate\Support\Facades\Mail;

Route::get('/test-email', function () {
    Mail::raw('Tes email Mailtrap dari Laravel.', function ($message) {
        $message->to('test@example.com')->subject('Tes Mailtrap');
    });

    return 'Email terkirim (atau coba cek log Mailtrap)!';
});
