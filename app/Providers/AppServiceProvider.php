<?php

namespace App\Providers;


use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\PaymentGateway::class,
            \App\Services\FakePaymentGateway::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Le super-admin a tous les droits : on court-circuite toutes les vérifications
        Gate::before(function (User $user, string $ability) {
            return $user->isSuperAdmin() ? true : null; // null = on laisse les autres règles décider
        });

        Gate::define('manage-content', fn (User $user) => $user->isAdmin());
        Gate::define('place-orders', fn (User $user) => $user->hasRole(Role::User, Role::Admin));

    }
}
