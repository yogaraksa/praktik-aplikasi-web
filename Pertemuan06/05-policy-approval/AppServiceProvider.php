<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gate = aturan sederhana tanpa model. Dipakai di Blade: @can('manage-class')
        Gate::define('manage-class', fn (User $user) => $user->isPjKelas());
    }
}
