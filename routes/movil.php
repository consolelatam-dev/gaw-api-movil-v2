<?php

Route::post('login','ApiMovilController@login');
Route::post('logout','ApiMovilController@logout');
Route::group(['prefix' => 'disciplina'], function(){
	Route::post('crearfalta','ApiMovilController@CrearFalta');
	Route::post('faltascreadaspordocente','ApiMovilController@FaltasCreadasPorDocente');
	Route::get('notificaciones','ApiMovilController@Notificaciones');
});