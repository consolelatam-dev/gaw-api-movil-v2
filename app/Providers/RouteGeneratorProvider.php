<?php

namespace App\Providers;

use App\Helpers\Routing\RouteGenerator;
use Illuminate\Support\ServiceProvider;

class RouteGeneratorProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(RouteGenerator::class, function() {
            return new RouteGenerator();
        });
    }
}
