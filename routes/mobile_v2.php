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
    Route::get('perfil', 'PerfilController@ver');
    Route::put('perfil/clave', 'PerfilController@cambiarClave');
    Route::put('dispositivo', 'DispositivoController@elegir');
    Route::get('inicio', 'InicioController@ver');
    Route::get('avisos', 'BandejaController@ver');
    Route::post('avisos/leidos', 'BandejaController@marcarLeidos');
    Route::get('chats/sin-leer', 'ChatController@sinLeer');
    Route::get('chats/contactos', 'ChatController@contactos');
    Route::post('chats/pase', 'ChatController@pase');
    Route::get('chats', 'ChatController@lista');
    Route::post('chats', 'ChatController@abrir');
    Route::get('chats/{chat}/mensajes', 'ChatController@mensajes')->where('chat', '[0-9]+');
    Route::post('chats/{chat}/mensajes', 'ChatController@enviar')->where('chat', '[0-9]+');
    Route::put('chats/{chat}/leido', 'ChatController@leido')->where('chat', '[0-9]+');
    Route::get('alumnos', 'AlumnosController@listar');
    Route::get('alumnos/{alumno}/notas', 'AlumnosController@notas')->where('alumno', '[0-9]+');
    Route::get('alumnos/{alumno}/pagos', 'AlumnosController@pagos')->where('alumno', '[0-9]+');
    Route::get('cursos', 'CursosController@listar');
    Route::get('unidades/{unidad}/temas', 'CursosController@temas')->where('unidad', '[0-9]+');
    Route::post('tareas/{tarea}/entrega', 'EntregasController@entregar')->where('tarea', '[0-9]+');
    Route::post('tareas/{tarea}/entrega/cambio', 'EntregasController@cambiar')->where('tarea', '[0-9]+');
    Route::get('tareas/{tarea}/entrega/archivo', 'ArchivosController@delAlumno')->where('tarea', '[0-9]+');
    Route::get('tareas/{tarea}/comentarios', 'ComentariosController@verComoAlumno')->where('tarea', '[0-9]+');
    Route::post('tareas/{tarea}/comentarios', 'ComentariosController@comentarComoAlumno')->where('tarea', '[0-9]+');
    Route::get('docente/cursos', 'DocenteController@cursosQueDa');
    Route::get('docente/unidades/{unidad}/temas', 'DocenteController@temas')->where('unidad', '[0-9]+');
    Route::get('docente/tareas/{tarea}/entregas', 'DocenteController@entregas')->where('tarea', '[0-9]+');
    Route::get('docente/tareas/{tarea}/comentarios', 'ComentariosController@verComoDocente')->where('tarea', '[0-9]+');
    Route::post('docente/tareas/{tarea}/comentarios', 'ComentariosController@comentarComoDocente')
        ->where('tarea', '[0-9]+');
    Route::get('docente/clases/{clase}/notas', 'NotasDeClaseController@ver')->where('clase', '[0-9]+');
    Route::put('docente/clases/{clase}/notas/{unidad}', 'NotasDeClaseController@cargar')
        ->where(['clase' => '[0-9]+', 'unidad' => '[0-9]+']);
    Route::put('docente/tareas/{tarea}/entregas/{alumno}/nota', 'CalificacionController@poner')
        ->where(['tarea' => '[0-9]+', 'alumno' => '[0-9]+']);
    Route::get('docente/tareas/{tarea}/entregas/{alumno}/archivo', 'ArchivosController@delDocente')
        ->where(['tarea' => '[0-9]+', 'alumno' => '[0-9]+']);
    Route::post('docente/unidades/{unidad}/temas', 'PlanificacionController@crearTema')->where('unidad', '[0-9]+');
    Route::put('docente/temas/{tema}', 'PlanificacionController@editarTema')->where('tema', '[0-9]+');
    Route::post('docente/temas/{tema}/tareas', 'PlanificacionController@crearTarea')->where('tema', '[0-9]+');
    Route::put('docente/tareas/{tarea}', 'PlanificacionController@editarTarea')->where('tarea', '[0-9]+');
    Route::get('docente/tareas/{tarea}/alumnos', 'PlanificacionController@alumnos')->where('tarea', '[0-9]+');
    Route::put('docente/tareas/{tarea}/alumnos/{alumno}', 'PlanificacionController@asignar')
        ->where(['tarea' => '[0-9]+', 'alumno' => '[0-9]+']);
});
