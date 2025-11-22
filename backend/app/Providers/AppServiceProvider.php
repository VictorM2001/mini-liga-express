<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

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
        // Ensure web and api routes are registered (project scaffolding may omit RouteServiceProvider)
        if (file_exists(base_path('routes/api.php'))) {
            Route::prefix('api')->middleware('api')->group(base_path('routes/api.php'));
        }

        if (file_exists(base_path('routes/web.php'))) {
            Route::middleware('web')->group(base_path('routes/web.php'));
        }
    }
}
