<?php

Route::post('login','ApiMovilController@login');
Route::group(['prefix' => 'disciplina'], function(){
	Route::post('crearfalta','ApiMovilController@CrearFalta');
});