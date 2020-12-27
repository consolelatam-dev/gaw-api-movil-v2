<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

function apiMobileResource($controller, $model, $prefix)
{
    $methods = ['index', 'show', 'store', 'update', 'destroy'];
    $controller = '\\' . $controller . '@';

    $methodModel = function ($indexMethod) use ($model, $methods) {
        return $methods[$indexMethod] . '/{' . $model . '}';
    };

    return Route::group([
        'prefix' => $prefix,
        'as' => $prefix . '.'
    ], function () use ($controller, $methods, $methodModel) {
        Route::post($methods[0], $controller . $methods[0])->name($methods[0]);
        Route::post($methodModel(1), $controller . $methods[1])->name($methods[1]);
        Route::post($methods[2], $controller . $methods[2])->name($methods[2]);
        Route::patch($methodModel(3), $controller . $methods[3])->name($methods[3]);
        Route::delete($methodModel(4), $controller . $methods[4])->name($methods[4]);
    });
}

Route::post('login', 'AuthMobileController@login');
Route::post('logged', 'AuthMobileController@logged');

Route::group(['middleware' => 'mobile'], function () {
    apiMobileResource(UnitController::class, 'unit', 'units');
    apiMobileResource(TopicController::class, 'topic', 'topics');
    apiMobileResource(TaskController::class, 'task', 'tasks');
});
