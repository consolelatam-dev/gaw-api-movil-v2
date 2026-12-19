<?php

use Illuminate\Support\Facades\Route;

Route::get('pantalla', 'AccesoController@pantalla');
Route::get('ciclos/{cicloId}/secciones', 'AccesoController@secciones')->where('cicloId', '[0-9]{1,9}');
Route::get('secciones/{seccionId}/familias', 'AccesoController@familias')->where('seccionId', '[0-9]{1,9}');
Route::get('personas', 'AccesoController@buscar');
Route::post('secciones/{seccionId}/hoja', 'AccesoController@generarHoja')->where('seccionId', '[0-9]{1,9}');
Route::post('personas/{usuarioId}/codigo', 'AccesoController@generarCodigo')->where('usuarioId', '[0-9]{1,9}');
