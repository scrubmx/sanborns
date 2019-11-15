<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // \App\Models\User::class => \App\Policies\UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('viewNova', \App\Policies\ViewNovaPolicy::class);
        Gate::define('viewDashboard', \App\Policies\ViewNovaPolicy::class);

        Gate::guessPolicyNamesUsing([$this, 'guessPolicyNames']);
    }

    /**
     * Custom policy discovery logic.
     *
     * @param  string  $modelClass
     * @return string
     */
    public function guessPolicyNames(string $modelClass) : string
    {
        return 'App\\Policies\\'.class_basename($modelClass).'Policy';
    }
}
