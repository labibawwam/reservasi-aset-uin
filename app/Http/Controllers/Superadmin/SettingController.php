<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    public function index()
    {
        return view('superadmin.settings.index');
    }
}
