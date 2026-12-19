<?php

use App\Movil\Http\ExigirSesion;
use Illuminate\Support\Facades\Route;

Route::get('estado', function () {
    return response()->json(['estado' => 'ok']);
});

Route::post('sesiones', 'SesionController@entrar');

Route::group(['middleware' => ExigirSesion::class], function () {
    Route::get('sesion', 'SesionController@ver');
    Route::delete('sesion', 'SesionController@cerrar');
});
