<?php

namespace Admin\Providers;

use Illuminate\Support\Facades\Blade;

class AdminServiceProvider extends \Illuminate\Support\ServiceProvider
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
        $this->loadRoutesFrom(__DIR__.'/../Routes/read-route.php');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'admin');
        Blade::anonymousComponentPath(__DIR__.'/../Resources/views/components', 'admin');
        
    }
}