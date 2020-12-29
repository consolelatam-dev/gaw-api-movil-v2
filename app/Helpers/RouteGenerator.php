<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

/**
 * Provides a group of helpers for make routes easily
 */
class RouteGenerator
{
    public function controllerToString($controllerClass, $functionName = null)
    {
        $base = '\\' . $controllerClass . '@';
        return isset($functionName) ? $base . $functionName : $base;
    }

    /**
     * Route with an model parameter
     *
     * Make an url with an model for bindings
     *
     * @param string $url The url before the model binding
     * @param string $model Model for binding
     * @return string
     * @throws conditon
     **/
    public function modelBinding($url, $model)
    {
        return $url . '/{' . $model . '}';
    }

    public function mobileResource($controller, $model, $prefix, $options = null)
    {
        $controller = $this->controllerToString($controller);

        $methods = [
            'index' => function () use ($controller) {
                Route::post($method = 'index', $controller . 'index')->name($method);
            },
            'show' => function () use ($controller, $model) {
                Route::post($this->modelBinding($method = 'show', $model), $controller . $method)->name($method);
            },
            'store' => function () use ($controller) {
                Route::post($method = 'store', $controller . $method)->name($method);
            },
            'update' => function () use ($controller, $model) {
                Route::patch($this->modelBinding($method = 'update', $model), $controller . $method)->name($method);
            },
            'destroy' => function () use ($controller, $model) {
                Route::delete($this->modelBinding($method = 'destroy', $model), $controller . $method)->name($method);
            }
        ];

        return Route::group([
            'prefix' => $prefix,
            'as' => $prefix . '.'
        ], function () use ($methods, $options) {
            foreach ($methods as $key => $method) {
                if (!in_array($key, isset($options['except']) ? $options['except'] : [])) {
                    $method();
                }
            }

            if (isset($options['append'])) {
                $options['append']();
            }
        });
    }
}
