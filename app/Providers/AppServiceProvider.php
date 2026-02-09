<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $helpers = app_path('Helpers');

        if (File::exists($helpers)) {
            foreach (File::allFiles($helpers) as $file) {
                require_once $file->getPathname();
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user) {
            if ($user->hasRole('superadmin')) {
                return true;
            }
        });
    }
}
