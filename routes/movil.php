<?php

Route::post('login','ApiMovilController@login');
Route::post('logout/{id}','ApiMovilController@logout');
Route::group(['prefix' => 'disciplina'], function(){
	Route::post('crearfalta','ApiMovilController@CrearFalta');
});