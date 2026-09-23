<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\TournamentMatch;
use App\Observers\TournamentMatchObserver;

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
        TournamentMatch::observe(TournamentMatchObserver::class);
    }
}
