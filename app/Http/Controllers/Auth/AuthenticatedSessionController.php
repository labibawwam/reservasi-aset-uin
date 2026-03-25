<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Regenerate session to prevent fixation
        $request->session()->regenerate();

        // Redirect berdasarkan role
        $user = Auth::user();
        
        // Periksa role pengguna dan arahkan ke halaman yang sesuai
        if ($user->role == 'mahasiswa') {
            return redirect()->route('landing');  // Mahasiswa ke halaman landing
        } elseif ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');  // Admin ke dashboard admin
        } elseif ($user->role == 'superadmin') {
            return redirect()->route('dashboard');  // Superadmin ke dashboard superadmin
        }

        // Default redirect jika role tidak sesuai
        return redirect()->route('landing');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::logout();  // Logout pengguna
        $request->session()->invalidate();  // Hapus session
        $request->session()->regenerateToken();  // Regenerasi CSRF token
        return redirect()->route('landing');  // Redirect ke halaman landing
    }

}
