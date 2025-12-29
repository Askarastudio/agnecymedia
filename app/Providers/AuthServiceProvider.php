<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates based on user permissions
        Gate::before(function ($user, $ability) {
            // Super admin has all permissions
            if ($user->roles->contains('code', 'super-admin')) {
                return true;
            }

            // Check if user has the permission through their roles
            foreach ($user->roles as $role) {
                if ($role->permissions->contains('code', $ability)) {
                    return true;
                }
            }

            return null;
        });
    }
}
