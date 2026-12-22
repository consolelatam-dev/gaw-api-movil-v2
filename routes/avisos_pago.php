<?php

use App\Movil\Http\ConAvisosDePago;
use Illuminate\Support\Facades\Route;

Route::get('pantalla', 'AvisosDePagoController@pantalla');
Route::get('familias', 'AvisosDePagoController@familias');
Route::get('envio', 'AvisosDePagoController@envio')->middleware(ConAvisosDePago::class);
Route::post('/', 'AvisosDePagoController@avisar')->middleware(ConAvisosDePago::class);
