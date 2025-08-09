<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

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
        Filament::serving(function () {
            // Set the default redirect after login
            config(['filament.auth.guard.prefix' => 'admin']);
            config(['filament.auth.pages.login.redirect_route' => 'filament.pages.dashboard']);
        });
    }
}
