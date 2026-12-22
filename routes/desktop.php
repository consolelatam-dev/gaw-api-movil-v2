<?php

Route::post('asistencias','ApiDeskController@cargarAsistencias');
Route::group(['prefix' => 'pos'],function(){
	// Estas rutas no piden sesión: los ciclos solo se leen (S-24)
	Route::resource('ciclos','CiclosController',['only' => ['index','show']]);
	Route::get('buscarestudiante','FichaInscripcionesController@BuscarFichasPorCiclosGrado');
	Route::get('cargosficha/{id}','ApiDeskController@cargosFicha');
	Route::get('informacionsesioncaja/{id}','ApiDeskController@informacionSesionCaja');
	Route::post('abrircaja','ApiDeskController@abrirCaja');
	Route::post('crearcobro','ApiDeskController@CrearCobro');
});
