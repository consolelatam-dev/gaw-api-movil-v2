<?php

namespace App\Helpers\Routing;

use Illuminate\Support\Facades\Route;

/**
 * Provides a group of helpers for make routes easily
 */
class RouteGenerator
{
    /**
     * REST API Router
     *
     * Create and return an group of base routes from an API REST
     *
     * @param \App\Helpers\Routing\RouterContext $controllerOrContext The controller asociated
     * @param array $options explicit parameters of behavior
     * @return \Illuminate\Routing\Router
     **/
    public function apiResource($controllerOrContext, $options = null)
    {
        $options = $options instanceof RouterOptions
            ? $options
            : new RouterOptions($options);

        $context = $controllerOrContext instanceof RouterContext
            ? $controllerOrContext
            : new RouterContext($controllerOrContext);

        $predefinedMethods = [
            'index' => function () use ($context) {
                $param = new RouteParameter('index', $context);
                Route::get($param->getRoute(false, false), $param->getControllerFunction())
                    ->name($param->function);
            },
            'show' => function () use ($context) {
                $param = new RouteParameter('show', $context);
                Route::get($param->getRoute(true, false), $param->getControllerFunction())
                    ->name($param->function);
            },
            'store' => function () use ($context) {
                $param = new RouteParameter('store', $context);
                Route::post($param->getRoute(false, false), $param->getControllerFunction())
                    ->name($param->function);
            },
            'update' => function () use ($context) {
                $param = new RouteParameter('update', $context);
                Route::put($param->getRoute(true, false), $param->getControllerFunction())
                    ->name($param->function);
            },
            'destroy' => function () use ($context) {
                $param = new RouteParameter('destroy', $context);
                Route::delete($param->getRoute(true, false), $param->getControllerFunction())
                    ->name($param->function);
            }
        ];
        $prefix = $context->model->urlConvention();
        return Route::group([
            'prefix' => $prefix,
            'as' => $context->model->routeNameConvention() . '.'
        ], function () use ($options, $predefinedMethods) {

            foreach ($predefinedMethods as $key => $method) {
                in_array($key, $options->except) ?: $method();
            }

            $append = $options->append;
            is_null($append) ?: $append();
        });
    }
}
