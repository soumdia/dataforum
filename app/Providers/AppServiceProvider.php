<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.dataforum');

        Gate::define('view-styleguide', static fn (?User $user): bool => $user !== null
            && $user->account_status === 'valide'
            && $user->hasVerifiedEmail()
            && $user->hasRole('admin')
        );

        Gate::define('review-submissions', static fn (?User $user): bool => $user !== null
            && $user->account_status === 'valide'
            && $user->hasVerifiedEmail()
            && $user->hasAnyRole(['admin', 'comite'])
        );
    }
}
