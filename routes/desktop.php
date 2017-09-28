<?php

Route::post('asistencias','ApiDesktopController@cargarAsistencias');
Route::group(['prefix' => 'pos'],function(){
	Route::resource('ciclos','CiclosController');
	Route::get('buscarestudiante','FichaInscripcionesController@BuscarFichasPorCiclosGrado');
	Route::get('cargosficha/{id}','ApiDesktopController@cargosFicha');
	Route::get('informacionsesioncaja/{id}','ApiDesktopController@informacionSesionCaja');
	Route::post('abrircaja','ApiDesktopController@abrirCaja');
	Route::post('crearcobro','ApiDesktopController@CrearCobro');
});
