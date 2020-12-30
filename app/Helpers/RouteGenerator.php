<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

/**
 * Provides a group of helpers for make routes easily
 */
class RouteGenerator
{
    /**
     * @deprecated
     */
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
        return $url . '/{' . camel_case($model) . '}';
    }

    public function mobileResource($model, $options = null)
    {
        $model = class_basename($model);
        $pluralModel = str_plural($model);

        $controller = isset($options['controller'])
            ? $options['controller']
            : $model . 'Controller@';

        $except = isset($options['except'])
            ? $options['except']
            : [];

        $merge = isset($options['merge'])
            ? $options['merge']
            : null;

        $methods = [
            'index' => function () use ($controller) {
                Route::post($method = 'index', $controller . $method)->name($method);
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
            'prefix' => snake_case($pluralModel, '-'),
            'as' => camel_case($pluralModel) . '.'
        ], function () use ($methods, $except, $merge) {
            foreach ($methods as $key => $method) {
                if (!in_array($key, $except)) {
                    $method();
                }
            }

            if (!is_null($merge)) {
                $merge();
            }
        });
    }
}
