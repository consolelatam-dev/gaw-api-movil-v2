<?php

use App\Movil\Http\ExigirSesion;
use Illuminate\Support\Facades\Route;

Route::get('estado', function () {
    return response()->json(['estado' => 'ok']);
});

Route::post('sesiones', 'SesionController@entrar');
Route::post('activaciones/consulta', 'ActivacionController@consultar');
Route::post('activaciones', 'ActivacionController@activar');

Route::group(['middleware' => ExigirSesion::class], function () {
    Route::get('sesion', 'SesionController@ver');
    Route::delete('sesion', 'SesionController@cerrar');
    Route::post('sesion/llave-anterior', 'LlaveAnteriorController@crear');
    Route::put('dispositivo', 'DispositivoController@elegir');
    Route::get('inicio', 'InicioController@ver');
    Route::get('alumnos', 'AlumnosController@listar');
    Route::get('alumnos/{alumno}/notas', 'AlumnosController@notas')->where('alumno', '[0-9]+');
    Route::get('alumnos/{alumno}/pagos', 'AlumnosController@pagos')->where('alumno', '[0-9]+');
    Route::get('cursos', 'CursosController@listar');
    Route::get('unidades/{unidad}/temas', 'CursosController@temas')->where('unidad', '[0-9]+');
    Route::get('docente/cursos', 'DocenteController@cursosQueDa');
    Route::get('docente/unidades/{unidad}/temas', 'DocenteController@temas')->where('unidad', '[0-9]+');
    Route::get('docente/tareas/{tarea}/entregas', 'DocenteController@entregas')->where('tarea', '[0-9]+');
});
