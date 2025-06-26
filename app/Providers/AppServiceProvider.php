<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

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
        Blade::component('components.actions', 'actions');
        Blade::component('components.folder-card', 'folder-card');
        Blade::component('components.image-card', 'image-card');
        Blade::component('components.modal', 'modal');
    }
}
