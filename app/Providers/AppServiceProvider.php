<?php

namespace App\Providers;

use App\Establecimiento\NivelesDelCliente;
use App\Version\CommitDesplegado;
use Illuminate\Support\Facades\Response;
use Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Validator::extend('alpha_spaces', function ($attribute, $value) {
            return preg_match('/^[\pL\s]+$/u', $value);
        });

        View::composer(['script', 'layouts.*'], function ($view) {
            $parametros = session('PARAMETROS');
            $view->with('usaMagisterioBilingue', NivelesDelCliente::usaMagisterioBilingue($parametros));
            $view->with('ultimoNivel', NivelesDelCliente::ultimo($parametros));
        });

        Response::macro('success', function ($payload, $message = null) {
            return Response::make([
                'success' => true,
                'payload' => $payload,
                'error' => $message,
                'updated_token' => request('updated_token')
            ]);
        });

        Response::macro('error', function($message, $code = 500) {
            return Response::make([
                'success' => false,
                'payload' => null,
                'error' => $message,
                'updated_token' => request('updated_token')
            ], $code);
        });
	if (config('app.env') === 'production') {
        	URL::forceSchema('https');
    	}
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(CommitDesplegado::class, function () {
            return new CommitDesplegado(base_path('.git'));
        });
    }
}
