<?php

namespace App\Providers;

use App\Movil\Http\ExigirVersion;
use App\Movil\Http\SoloSecretaria;
use App\Movil\Http\SoltarConexion;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        $this->mapConfigRoutes();

        $this->mapDesktopRoutes();

        $this->mapMobileV2Routes();

        $this->mapAppAnteriorRoutes();

        $this->mapAccesoAppRoutes();

        $this->mapAvisosDePagoRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::group([
            'middleware' => 'web',
            'namespace' => $this->namespace,
        ], function ($router) {
            require base_path('routes/web.php');
        });
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::group([
            'middleware' => 'api',
            'namespace' => $this->namespace,
            'prefix' => 'api',
        ], function ($router) {
            require base_path('routes/api.php');
        });
    }

    /**
     * Define the "config" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapConfigRoutes()
    {
        Route::group([
            'middleware' => 'config',
            'namespace' => $this->namespace,
            'prefix' => 'config',
        ], function ($router) {
            require base_path('routes/config.php');
        });
    }

    /**
     * Define the "desktop" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapDesktopRoutes()
    {
        Route::group([
            'middleware' => 'desktop',
            'namespace' => $this->namespace,
            'prefix' => 'desktop',
        ], function ($router) {
            require base_path('routes/desktop.php');
        });
    }

    protected function mapMobileV2Routes()
    {
        Route::group([
            'middleware' => [SoltarConexion::class, ExigirVersion::class],
            'namespace' => 'App\Movil\Http',
            'prefix' => 'mobile/v2',
        ], function($router) {
            require base_path('routes/mobile_v2.php');
        });
    }

    protected function mapAppAnteriorRoutes()
    {
        Route::any('mobile/{ruta}', 'App\Movil\Http\ApagarAppAnterior@avisar')
            ->where('ruta', '(?!v2(?:/|$)).*');
    }

    protected function mapAccesoAppRoutes()
    {
        Route::group([
            'middleware' => ['web', 'auth', SoloSecretaria::class],
            'namespace' => 'App\Movil\Http',
            'prefix' => 'acceso-app',
        ], function($router) {
            require base_path('routes/acceso_app.php');
        });
    }

    protected function mapAvisosDePagoRoutes()
    {
        Route::group([
            'middleware' => ['web', 'auth', SoloSecretaria::class],
            'namespace' => 'App\Movil\Http',
            'prefix' => 'avisos-pago',
        ], function($router) {
            require base_path('routes/avisos_pago.php');
        });
    }
}
