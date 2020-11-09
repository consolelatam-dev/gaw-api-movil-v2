<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'service', 'namespace' => '\Api\Service\Printer'], function () {
    Route::post('printing', 'PrintController');
    Route::post('printing/receipt/{id}', 'PrintedReceiptController');
});


Route::group(['prefix' => 'mobile', 'namespace' => '\Api\Mobile', 'middleware' => 'api'], function () {
    Route::post('onlyinvoke', 'LoginController');
});