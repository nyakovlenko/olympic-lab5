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
        \Illuminate\Support\Facades\Gate::define('create-game', fn(\App\Models\User $user) => true);
        \Illuminate\Support\Facades\Gate::define('manage-game', fn(\App\Models\User $user, \App\Models\OlympicGame $game) => !$game->trashed() && ($user->is_admin || $user->id === $game->user_id));
        \Illuminate\Support\Facades\Gate::define('restore-game', fn(\App\Models\User $user, \App\Models\OlympicGame $game) => $user->is_admin && $game->getOriginal('deleted_at') !== null);
        \Illuminate\Support\Facades\Gate::define('purge-game', fn(\App\Models\User $user, \App\Models\OlympicGame $game) => $user->is_admin && $game->trashed());
    }
}
