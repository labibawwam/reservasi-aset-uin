<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Asset;

Route::get('/assets/{jenis}', function ($jenis) {
    $data = Asset::where('jenis', $jenis)->get(['nama', 'deskripsi','gambar']);
    return response()->json($data);
});
