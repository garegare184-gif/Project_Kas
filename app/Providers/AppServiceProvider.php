<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Buat middleware admin tanpa daftar di Kernel
        // AppServiceProvider.php
Route::aliasMiddleware('checkAdmin', function ($request, $next) {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }
    abort(403, 'Anda tidak punya akses ke halaman ini.');
});
    Route::aliasMiddleware('warga', \App\Http\Middleware\WargaMiddleware::class);


    }
}
