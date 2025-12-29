<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // @role directive
        Blade::if('role', function ($role) {
            return auth()->check() && auth()->user()->hasRole($role);
        });

        // @hasanyrole directive
        Blade::if('hasanyrole', function (...$roles) {
            if (!auth()->check()) {
                return false;
            }

            foreach ($roles as $role) {
                if (auth()->user()->hasRole($role)) {
                    return true;
                }
            }
            return false;
        });

        // @can directive (already exists in Laravel, but we can extend it)
        // Using Laravel's built-in @can directive with our permission system
    }
}
