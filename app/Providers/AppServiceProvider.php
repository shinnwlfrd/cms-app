<?php

namespace App\Providers;

use App\Services\SettingService;
use Inertia\Inertia;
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
        Inertia::share([
            'theme' => fn () => app(SettingService::class)->getGlobalTheme(),
        ]);
    }
}
