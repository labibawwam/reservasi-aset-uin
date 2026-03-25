<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Jalur ke "halaman utama" aplikasi Anda.
     *
     * Biasanya, pengguna diarahkan ke sini setelah login.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Tentukan rute model binding, pola, dan lainnya.
     */
    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
