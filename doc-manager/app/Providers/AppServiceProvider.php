<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'show2FALogin' => function () {
                return session('show2FALogin', false);
            },
            'twofa_passed' => function () {
                return session('2fa_passed', false);
            },
            'success' => function () {
                return session('success');
            },
            'error' => function () {
                return session('error');
            },
            'csrf_token' => function () {
                return csrf_token();
            },
        ]);
        Vite::prefetch(concurrency: 3);
    }
}
