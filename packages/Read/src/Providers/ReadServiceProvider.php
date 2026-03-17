<?php

namespace Read\Providers;

use Illuminate\Support\Facades\Blade;

class ReadServiceProvider extends \Illuminate\Support\ServiceProvider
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
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'read');
        Blade::anonymousComponentPath(__DIR__.'/../Resources/views/components', 'read');
        
    }
}