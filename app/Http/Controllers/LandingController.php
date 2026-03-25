<?php

// app/Http/Controllers/LandingController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;

class LandingController extends Controller
{
    public function index()
{
    $fasilitas = \App\Models\Asset::where('jenis', 'fasilitas')->get();
    $ruangan = \App\Models\Asset::where('jenis', 'ruangan')->get();
    $laboratorium = \App\Models\Asset::where('jenis', 'laboratorium')->get();

    return view('landing.index', compact('fasilitas', 'ruangan', 'laboratorium'));
}

}
