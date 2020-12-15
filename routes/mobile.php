<?php

use App\Http\Controllers\AuthMobileController;
use Illuminate\Support\Facades\Route;

Route::get('atest', function() {
    return [
        'message' => 'Consulta satisfactoria',
        'resolved' => true
    ];
});

Route::group([
    'middleware' => 'mobile',
], function($router) {
    Route::post('login', 'AuthMobileController@login');
});