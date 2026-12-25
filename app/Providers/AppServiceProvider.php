<?php

namespace App\Providers;

use App\Models\Turtle;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->is_admin;
        });

        Gate::define('update', function ($user, Turtle $turtle) {
            return $user->is_admin || $turtle->user_id === $user->id;
        });

        Gate::define('delete', function ($user, Turtle $turtle) {
            return $user->is_admin || $turtle->user_id === $user->id;
        });
    }
}