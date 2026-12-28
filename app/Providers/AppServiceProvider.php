<?php

namespace App\Providers;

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
        \Illuminate\Pagination\Paginator::useTailwind();

        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->isSuperAdmin() || $user->hasPermission($ability) ? true : null;
        });

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $view->with('siteSettings', \App\Models\Setting::allCached());
        });
    }
}
