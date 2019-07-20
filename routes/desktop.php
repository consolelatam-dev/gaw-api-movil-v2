<?php

Route::post('asistencias','ApiDeskController@cargarAsistencias');
Route::group(['prefix' => 'pos'],function(){
	Route::resource('ciclos','CiclosController');
	Route::get('buscarestudiante','FichaInscripcionesController@BuscarFichasPorCiclosGrado');
	Route::get('cargosficha/{id}','ApiDeskController@cargosFicha');
	Route::get('informacionsesioncaja/{id}','ApiDeskController@informacionSesionCaja');
	Route::post('abrircaja','ApiDeskController@abrirCaja');
	Route::post('crearcobro','ApiDeskController@CrearCobro');
});
