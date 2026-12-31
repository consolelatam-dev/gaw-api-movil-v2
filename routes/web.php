<?php
if (version_compare(PHP_VERSION, '7.2.0', '>=')) {
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING ^ E_DEPRECATED);
}

use App\Http\Middleware\DocenteMiddleware;
use App\Http\Middleware\SoloDisciplina;
use App\Movil\Http\NoGuardarCopia;
use App\Movil\Http\SoloAdministracion;
use App\Movil\Http\SoloSecretaria;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
 */
#Route::get("take/attendance/{id}", function () {return view("attendance");});


Route::get('/', function () {
    if(Auth::check() && Auth::user()->isAssistant()) {
        return view('assists');
    } else if (Auth::check() && Session()->has('PARAMETROS')) {
        return view('index');
    } else {
        return view('login');
    }

});

Route::group(['prefix' => 'api/config'], function () {
    Route::post('login', 'EntrarController@entrar');
    Route::get('logout', 'EntrarController@salir');
});

Route::post('clave', '\App\Movil\Http\ClaveEnLaWebController@pedir');
Route::get('clave/{token}', '\App\Movil\Http\ClaveEnLaWebController@ver')->where('token', '[0-9a-f]{64}');
Route::post('clave/{token}', '\App\Movil\Http\ClaveEnLaWebController@elegir')->where('token', '[0-9a-f]{64}');

Route::group(['middleware' => 'auth'], function () {

    Route::group(['prefix' => 'paginate'], function () {

        Route::group(['middleware' => ['admin']], function () {
            Route::get('secretarias', 'UserController@getSecretarias');
            Route::get('admin', 'UserController@getAdmin');
            Route::get('getcajas', 'CajasController@getCajas');
            Route::get('getadminysecretariassincaja', 'UserController@getAdminYSecretariasSinCajas');
        });
        Route::group(['middleware' => ['usuariosregistradores']], function () {
            Route::get('ciclos', 'AsignacionMasivaController@getCiclos');

            Route::get('getsesionescaja/{id}', 'CajasController@getSesion');
            Route::get('estudiantes', 'UserController@getEstudiantes');
            Route::get('listadodeinscripcion', 'UserController@getEstudiantesInscripcion');
            Route::get('encargados', 'UserController@getEncargados');
            Route::get('encargadoInscripcion', 'UserController@getEncargadosInscripcion');
            Route::get('profesores', 'UserController@getProfesores');
            Route::get('secciones', 'SeccionesController@getSecciones');
            Route::get('grados', 'GradosController@getGrados');
            Route::get('departamentos', 'DepartamentosController@getDepartamentos');
            Route::get('municipios', 'MunicipiosController@getMunicipios');
            Route::get('cargos', 'CargosController@getCargos');
            Route::get('cursos', 'CursosController@getCursos');
            Route::get('inscripciones', 'FichaInscripcionesController@getFichaInscripciones');
            Route::get('getgradosxciclo/{id}', 'CicloGradosController@getGradosXCiclo');
            Route::get('getcargosxgradoxciclo', 'CicloGradoCargosController@getCargosxGradoxCiclo');
            Route::get('getdocentecursos/{id}', 'DocenteCursosController@getDocenteCursos');
            Route::get('gettipofaltas', 'TipoFaltasController@getTipoFaltas');
        });
        Route::get('getfrases', 'FrasesController@getFrases')->middleware(SoloSecretaria::class);
        Route::get('getfaltas', 'FaltasController@getFaltas')->middleware(SoloDisciplina::class);

    });

    Route::group(['prefix' => 'reporte'], function () {

        Route::group(['middleware' => ['usuariosregistradores']], function () {

            Route::get('cobros-report', 'ReportesCobrosController@cobrosReport');
            Route::get('cobros-export-excel', 'ReportesCobrosController@cobrosExportExcel');
            Route::get('cobros-export-pdf', 'ReportesCobrosController@cobrosExportPdf');
            Route::get('reporteinscripciones', 'ReportesInscripcionesController@reportesDataTable');
            Route::get('reporteexcelinscripciones', 'ReportesInscripcionesController@reporteexcelinscripciones');
            Route::get('reportepdfinscripciones', 'ReportesInscripcionesController@reportepdfinscripciones');
            Route::get('reporteasistencias', 'ReportesAsistenciasController@reportesDataTable');
            Route::get('reporteexcelasistencias', 'ReportesAsistenciasController@reporteexcelasistencias');
            Route::get('reportepdfasistencias', 'ReportesAsistenciasController@reportepdfasistencias');
            Route::get('reporteconsolidadonotas', 'ReporteConsolidadosController@ConsolidadosNotas');
            Route::post('reporteconsolidadonotasweb', 'ReporteConsolidadosController@consolidadosNotasWeb');
            Route::get('reporteexcelconsolidadonotas', 'ReporteConsolidadosController@reporteexcelconsolidados');
            Route::get('reporteexcelconsolidadonotasweb', 'ReporteConsolidadosController@reporteExcelConsolidadosWeb');
            Route::get('reportepdfconsolidados', 'ReporteConsolidadosController@reportepdfconsolidados');
            Route::get('reportepdfconsolidadosweb', 'ReporteConsolidadosController@reportePDFConsolidadosWeb');

            Route::get('reporteconsolidadocargos', 'ReporteConsolidadosPagosController@consultaConsolidado');
            Route::get('reporteexcelconsolidadocargos', 'ReporteConsolidadosPagosController@reporteExcel');

            Route::get('reportenotasalumnosxbimestres', 'ReporteNotasController@ConsultaNotasAlumnosYBimestres');
            Route::post('reportenotasalumnosxbimestresweb', 'ReporteNotasController@consultaNotasAlumnosYBimestresWeb');
            Route::get('reportepdfnotasalumnosxbimestres', 'ReporteNotasController@ReportePDFNotasAlumnosYBimestres');
            Route::get('reportepdfnotasalumnosxbimestresweb', 'ReporteNotasController@ReportePDFNotasAlumnosYBimestresWeb');

            Route::post('obtenerreporteconsolidadonotasordenadoporcurso', 'ReporteConsolidadosController@obtenerReporteConsolidadoNotasOrdenadoPorCurso');
            Route::post('reportepdfsolvenciasestudiantes', 'ReporteSolvenciasController@reportePDFSolvenciasEstudiantes');
        });
    });

    Route::group(['prefix' => 'graficas'], function () {
        Route::group(['middleware' => ['usuariosregistradores']], function () {
            Route::get('graficacuadrodehonor', 'GraficasCuadroDeHonorController@ConsultarProbableCuadroDeHonor');
        });
    });

    Route::group(['prefix' => 'ws/web'], function () {
        Route::group(['middleware' => ['admin']], function () {
            Route::get('estadocaja', 'CajasController@estadoCaja');
            Route::post('restaurarclavecaja/{id}', 'CajasController@restaurarClave');
            Route::post('activardesactivarcaja/{id}', 'CajasController@activarDesativarCaja');
            Route::post('cierrecajas', 'CajasController@cierreCajas');
            Route::get('cajeros', 'CajasController@cajeros');
        });

        Route::group(['middleware' => ['usuariosregistradores']], function () {
            Route::post('registrarusuariosistema', 'UserController@storeUserSystem');
            Route::post('registrarestudiante', 'UserController@storeUserStudent');
            Route::post('registroencargado', 'UserController@storeUserParent');
            Route::get('usuariosporrol/{rol}', 'UserController@usuariosXrol');
            Route::get('filtroinscripcionestudiante', 'UserController@filtroInscripcionEstudiante');
            Route::get('datosestudiante/{id}', 'UserController@datosEstudiante');
            Route::get('student/{id}', 'UserController@studentWithParents');
            Route::get('consultarusuariosqueinscribieron', 'UserController@ConsultarUsuariosQueInscribieron');
            Route::get('consultarestudiantesquetienenfichas', 'UserController@ConsultarEstudiantesQueTienenFichas');
            Route::get('consultarinformacionusuariocompleto/{id}', 'UserController@consultarInformacionUsuarioCompleto');
            Route::post('editar_usuario/{id}', 'UserController@actualizarInformacionPorusuarios');

            Route::post('asignacionmasiva', 'AsignacionMasivaController@nuevoCiclo');
            Route::post('activarmensualidades', 'AsignacionMasivaController@activarCambiarMontoMensualidades');
            Route::post('asignarcargosgrados', 'AsignacionMasivaController@asignarCargosGrados');
            Route::get('showciclos/{id}', 'AsignacionMasivaController@showCiclos');
            Route::post('abrircaja', 'CajaSesionesController@abrirCaja');
            Route::get('hibernarsesioncaja', 'CajaSesionesController@hibernarSesionCaja');
            Route::get('paginatesesionesxcajero', 'CajaSesionesController@paginateSesionesPorCajero');

            Route::post('cerrarcaja/{id}', 'CajasController@cerrarCaja');
            Route::post('cambiarclave', 'CajasController@cambiarClave');
            Route::get('obtenerinformacioncajausuario', 'CajasController@ObtenerInformacionCajaDeUsuario');

            Route::post('inscribirestudiante', 'FichaInscripcionesController@inscribirEstudiante');
            Route::post('new-student-and-inscription', 'FichaInscripcionesController@newStudentAndInscription');
            Route::post('editarinscripcion', 'FichaInscripcionesController@EditarInscripcionEstudiante');
            Route::get('fichaestudiante/{id}', 'FichaInscripcionesController@fichaEstudiante');
            Route::get('getinscripcionyhistorialrecibos/{id}', 'FichaInscripcionesController@getInscripcionYHistorialRecibos');
            Route::get('students-ciclo-grado/{id}', 'FichaInscripcionesController@studentsByCicloGrado');

            Route::get('obtenersesionciclo/{id}', 'CiclosController@obtenerSesionCiclo');
            Route::get('obtenersesionciclocargosxgrado/{id}', 'CiclosController@obtenerSesionCiclocargosxgrado');
            Route::post('cambiarciclosesion/{id}', 'CiclosController@cambiarCicloSesion');
            Route::get('obtenersesioncargosxgrado', 'CicloGradosController@obtenerSesionCargosxgrado');
            Route::get('consultartodoslosgradosdeunciclo/{id}', 'CicloGradosController@ConsultarTodosLosGradosdeunCiclo');
            Route::get('grados', 'CicloGradosController@grados');
            Route::get('grados-by-ciclo-nivel', 'CicloGradosController@gradosByCicloAndNivel');
            Route::get('cargosficha/{id}', 'FichaInscripcionCargosController@cargosFicha');
            Route::post('cargosfichaeditar/{id}', 'FichaInscripcionCargosController@cargosFichaEditar');
            Route::get('eliminarcargoxfichaestudiante/{id}', 'FichaInscripcionCargosController@EliminarCargosXfichaEstudiante');
            Route::get('getcargosxfichaestudiante/{id}', 'FichaInscripcionCargosController@getCargosXfichaEstudiante');

            Route::get('consultararreglocursosparaasignacioncursosagradosxgrado/{id}', 'DocenteCursosController@ConsultarArregloCursosParaAsignacioncursosagradosXGrado');
            Route::get('cursos-asignados-grado/{id}', 'DocenteCursosController@cursosAsignadosGrado');
            Route::post('cambiarestadocurso/{id}', 'DocenteCursosController@CambiarEstadoCursos');
            Route::post('asignardocenteacuso/{idcurso}', 'DocenteCursosController@AsignarDocenteACurso');
            Route::get('cargosnopromo', 'CargosController@cargosNoPromo');
            Route::get('cargospornivelgrado/{nivel}', 'CargosController@CargosPorNivelGrado');
            Route::get('obtenersesiondocentecursos/{id}', 'CursosController@obtenerSesionDocenteCursos');
            Route::post('crearcobro', 'RecibosController@CrearCobro');
            Route::get('obtenercicloactivoencargosxgradoxciclo', 'CicloGradoCargosController@ObtenerCicloActivoEnCargosXGradoXCiclo');
            Route::get('consultargradosxciclo/{id}', 'CicloGradosController@consultarGradosxCiclo');
            Route::get('consultarcargosxcicloygrado', 'CicloGradoCargosController@ConsultarCargosXCicloYGrado');
            Route::post('cambiarmontosxciclogrado', 'CicloGradoCargosController@CambiarMontosXCicloGrado');
            Route::get('consultarcargosxgrado/{id}', 'CicloGradoCargosController@ConsultarCargosXGrado');

            Route::get('consultarrecibosxfichaestudiante/{id}', 'RecibosController@RecibosXFicha');
            Route::post('anularrecibo', 'RecibosController@AnularRecibo');
            Route::get('consultarrecibosxsesioncaja/{id}', 'RecibosController@ConsultarRecibosXSesionCaja');

            Route::get('buscarestudiantessolventes', 'SolvenciasController@ConsultarAlumnosSolventesActual');
            Route::post('imprimirrecibosxsesion', 'RecibosController@imprimirRecibosXSesion');

            Route::get('parent/{id}', 'UserController@parentWithStudents');
            Route::post('parents-from-student', 'UserController@assocStudentFromParents');
            Route::post('student/{student}/parent/{parent}/delete', 'UserController@deleteParentFromStudent');
            Route::get('ficha-inscripcion/{id}/document-word', 'FichaInscripcionOficialController@getFichaTemplateWord');
        });

        Route::group(['middleware' => ['notas']], function () {
            Route::post('asignarnotas', 'NotasController@AsignarNotas');
            Route::post('finalizaringresonotasbimestres', 'NotasController@FinalizarIngresoBimestres');
            Route::get('students-reproach-course/{idDocenteCurso}', 'RecuperacionesController@studentsReproachCourse');
            Route::post('asignar-notas-recuperaciones', 'RecuperacionesController@asignarNotasRecuperaciones');
            Route::post('cerrar-recuperaciones', 'RecuperacionesController@cerrarRecuperaciones');
            Route::get('courses-reproach-student/{enrollment}', 'RecuperacionesController@coursesReproachByStudent');
            Route::get('teacher-coures-ciclo-grado/{id}', 'CicloGradosController@docenteCursosByCicloGrado');
        });

        Route::group(['middleware' => [SoloSecretaria::class]], function () {
            Route::get('buscarestudiante', 'FichaInscripcionesController@BuscarFichasPorCiclosGrado');
            Route::post('enlace-de-clave', '\App\Movil\Http\ClaveEnLaWebController@pedirParaOtro');
            Route::post('parametros-ajustes', 'ParametrosController@ajustes');
            Route::post('parametros-update', 'ParametrosController@update');
            //FEL
            Route::post('certificar-recibo/{id}', 'FelController@certificar');
            Route::post('load-course-unit/{cicloId}', 'CicloGradosController@loadUnitCourses');
        });

        Route::get('consultarnotasxcurso/{id}', 'NotasController@ConsultarNotasXCurso');

        Route::group(['middleware' => [SoloDisciplina::class]], function () {
            Route::post('cambiarciclosesiondisciplina/{id}', 'CiclosController@cambiarCicloSesionDisciplina');
            Route::post('resolverfalta/{id}', 'FaltasController@ResolverFalta');
            Route::get('fichasinscripcionesporciclodisciplina', 'FaltasController@alumnos');
        });

        Route::post('obtenersesiondatosestablecimiento', 'ConfiguracionSistemaController@obtenerSesionDatosEstablecimiento');

        Route::get('consultarpaginateciclosgradosxciclo/{id}', 'CicloGradosController@ConsultarPaginateCicloGradosXciclo');
        Route::get('ciclosactivos', 'CiclosController@ObtenerCiclosActivos');
        Route::post('mi-cuenta', '\App\Movil\Http\CuentaEnLaWebController@editar');
        Route::post('mi-cuenta/clave', '\App\Movil\Http\CuentaEnLaWebController@cambiarClave');
        Route::get('dashboard', 'DashboardController@dashboard');

        //solvencia

        Route::post('cambiarciclosesionsolvencia/{id}', 'CiclosController@cambarCicloSesionSolvencia');

        //grados activos
        Route::get('grados-activos/{ciclo}', 'CicloGradosController@gradosActivos');

        Route::post('parametros', 'ParametrosController@get');

        // WEB GAM MOBILE
        Route::group(['prefix' => 'tareas-docente', 'middleware' => [DocenteMiddleware::class]], function () {
            Route::get('clases', '\App\Movil\Http\TareasEnLaWebController@clases');
            Route::get('unidades/{unidad}/temas', '\App\Movil\Http\TareasEnLaWebController@temas')->where('unidad', '[0-9]+');
            Route::post('unidades/{unidad}/temas', '\App\Movil\Http\PlanificacionEnLaWebController@crearTema')->where('unidad', '[0-9]+');
            Route::put('temas/{tema}', '\App\Movil\Http\PlanificacionEnLaWebController@editarTema')->where('tema', '[0-9]+');
            Route::post('temas/{tema}/tareas', '\App\Movil\Http\PlanificacionEnLaWebController@crearTarea')->where('tema', '[0-9]+');
            Route::put('tareas/{tarea}', '\App\Movil\Http\PlanificacionEnLaWebController@editarTarea')->where('tarea', '[0-9]+');
            Route::get('tareas/{tarea}', '\App\Movil\Http\EntregasEnLaWebController@ver')->where('tarea', '[0-9]+');
            Route::put('tareas/{tarea}/entregas/{alumno}/nota', '\App\Movil\Http\EntregasEnLaWebController@calificar')->where(['tarea' => '[0-9]+', 'alumno' => '[0-9]+']);
            Route::get('tareas/{tarea}/entregas/{alumno}/archivo', '\App\Movil\Http\EntregasEnLaWebController@archivo')->where(['tarea' => '[0-9]+', 'alumno' => '[0-9]+']);
            Route::get('tareas/{tarea}/comentarios', '\App\Movil\Http\EntregasEnLaWebController@comentarios')->where('tarea', '[0-9]+');
            Route::post('tareas/{tarea}/comentarios', '\App\Movil\Http\EntregasEnLaWebController@comentar')->where('tarea', '[0-9]+');
            Route::get('tareas/{tarea}/alumnos', '\App\Movil\Http\PlanificacionEnLaWebController@alumnos')->where('tarea', '[0-9]+');
            Route::put('tareas/{tarea}/alumnos', '\App\Movil\Http\PlanificacionEnLaWebController@asignarATodos')->where('tarea', '[0-9]+');
            Route::put('tareas/{tarea}/alumnos/{alumno}', '\App\Movil\Http\PlanificacionEnLaWebController@asignar')->where(['tarea' => '[0-9]+', 'alumno' => '[0-9]+']);
        });
        // Solo el alumno: el núcleo rechaza a los demás roles
        Route::group(['prefix' => 'tareas-alumno'], function () {
            Route::get('tareas', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@listar');
            Route::get('unidades/{unidad}/temas', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@temas')->where('unidad', '[0-9]+');
            Route::get('tareas/{tarea}', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@ver')->where('tarea', '[0-9]+');
            Route::post('tareas/{tarea}/entrega', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@entregar')->where('tarea', '[0-9]+');
            Route::post('tareas/{tarea}/entrega/cambio', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@cambiar')->where('tarea', '[0-9]+');
            Route::get('tareas/{tarea}/comentarios', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@comentarios')->where('tarea', '[0-9]+');
            Route::post('tareas/{tarea}/comentarios', '\App\Movil\Http\TareasDelAlumnoEnLaWebController@comentar')->where('tarea', '[0-9]+');
        });
        Route::get('notas-alumno', '\App\Movil\Http\NotasDelAlumnoEnLaWebController@ver');
        Route::get('asistencia-alumno', '\App\Movil\Http\InicioEnLaWebController@asistencia');
        Route::get('inicio-docente', '\App\Movil\Http\InicioEnLaWebController@docente');
        Route::get('entregas/{asignacion}/archivo', '\App\Movil\Http\ArchivosController@enLaWeb')->where('asignacion', '[0-9]+');
        Route::group(['prefix' => 'chat-revision', 'middleware' => [SoloAdministracion::class]], function () {
            Route::get('pantalla', '\App\Movil\Http\RevisionDeChatsController@pantalla');
            Route::get('alumnos', '\App\Movil\Http\RevisionDeChatsController@alumnos');
            Route::get('alumnos/{alumno}', '\App\Movil\Http\RevisionDeChatsController@conversaciones')->where('alumno', '[0-9]{1,9}');
            Route::post('{chat}', '\App\Movil\Http\RevisionDeChatsController@abrir')->where('chat', '[0-9]{1,9}');
            Route::get('revisiones/{revision}/mensajes', '\App\Movil\Http\RevisionDeChatsController@anteriores')->where('revision', '[0-9]{1,9}');
        });
        Route::group(['prefix' => 'chats', 'middleware' => [NoGuardarCopia::class]], function () {
            Route::get('pantalla', '\App\Movil\Http\ChatEnLaWebController@pantalla');
            Route::get('sin-leer', '\App\Movil\Http\ChatEnLaWebController@sinLeer');
            Route::get('contactos', '\App\Movil\Http\ChatEnLaWebController@contactos');
            Route::post('pase', '\App\Movil\Http\ChatEnLaWebController@pase');
            Route::get('/', '\App\Movil\Http\ChatEnLaWebController@lista');
            Route::post('/', '\App\Movil\Http\ChatEnLaWebController@abrir');
            Route::get('{chat}/mensajes', '\App\Movil\Http\ChatEnLaWebController@mensajes')->where('chat', '[0-9]{1,9}');
            Route::post('{chat}/mensajes', '\App\Movil\Http\ChatEnLaWebController@enviar')->where('chat', '[0-9]{1,9}');
            Route::put('{chat}/leido', '\App\Movil\Http\ChatEnLaWebController@leido')->where('chat', '[0-9]{1,9}');
        });
        Route::get('user-chat', 'Chat\UserChatController@loggedInUserChatWeb');
        Route::post('user-contacts', 'Chat\UserChatController@chatUserContactList');
        Route::post('messages', 'MessageController@messagesBetweenTwoUsers');
        Route::post('new-message', 'MessageController@store');
        Route::post('upload-chat-image', 'Chat\UserChatController@uploadChatImage');
    });

    Route::group(['prefix' => 'crud'], function () {
        Route::group(['middleware' => ['usuariosregistradores']], function () {
            Route::resource('asistencias', 'AsistenciasController');
            Route::resource('secciones', 'SeccionesController');
            Route::resource('cajas', 'CajasController');
            Route::resource('cargos', 'CargosController');
            Route::resource('cursos', 'CursosController');
            Route::resource('departamentos', 'DepartamentosController');
            Route::resource('grados', 'GradosController');
            Route::resource('municipios', 'MunicipiosController');
            Route::resource('paises', 'PaisesController');
            Route::resource('users', 'UserController');
            Route::resource('fichainscripciones', 'FichaInscripcionesController');
            Route::resource('gradosxciclo', 'CicloGradosController');
            Route::resource('docentecursos', 'DocenteCursosController');
            Route::resource('cargosxgradoxciclo', 'CicloGradoCargosController');
            Route::resource('cajasesiones', 'CajaSesionesController');
            Route::resource('tipofalta', 'TipoFaltasController');
            Route::resource('recibos', 'RecibosController');
        });
        Route::group(['middleware' => [SoloDisciplina::class]], function () {
            Route::resource('faltas', 'FaltasController', ['only' => ['store', 'show']]);
        });
        // La lista de ciclos la usan los paneles de todos los roles
        Route::resource('ciclos', 'CiclosController', ['only' => ['index']]);
        Route::group(['middleware' => [SoloSecretaria::class]], function () {
            Route::resource('ciclos', 'CiclosController', ['only' => ['show', 'update', 'destroy']]);
            Route::resource('frases', 'FrasesController');
        });
    });

    Route::group(['prefix' => 'layouts'], function () {
        Route::group(['middleware' => ['admin']], function () {
            Route::get("admin", function () {return view("layouts.usuarios.admin.index");});
            Route::get('cajas', function () {return view('layouts.catalogos.cajas.index');});
            Route::get("secretarias", function () {return view('layouts.usuarios.secretarias.index');});
        });
        Route::group(['middleware' => ['usuariosregistradores']], function () {
            Route::get('ciclos', function () {return view('layouts.ciclos.index');});

            Route::get("inscripcion", function () {return view("layouts.gestion.inscripcion.index");});
            Route::get("caja", function () {return view("layouts.gestion.caja.index");});
            Route::get('solvencia', function () {return view('layouts.gestion.solvencia.index');});

            Route::get('cuadrodehonor', function () {return view('layouts.graficas.cuadrodehonor.index');});

            Route::get("estudiantes", function () {return view('layouts.usuarios.estudiantes.index');});
            Route::get("profesores", function () {return view('layouts.usuarios.profesores.index');});
            Route::get("encargados", function () {return view('layouts.encargados.index');});
            Route::get('secciones', function () {return view('layouts.catalogos.secciones.index');});
            Route::get('cargos', function () {return view('layouts.catalogos.cargos.index');});
            Route::get('grados', function () {return view('layouts.catalogos.grados.index');});
            Route::get('cursos', function () {return view('layouts.catalogos.cursos.index');});
            Route::get('departamentos', function () {return view('layouts.catalogos.departamentos.index');});
            Route::get('municipios', function () {return view('layouts.catalogos.municipios.index');});
            Route::get('gradosxciclo', function () {return view('layouts.catalogos.gradosxciclo.index');});
            Route::get('cargosxgrado', function () {return view('layouts.catalogos.cargosxgrado.index');});
            Route::get('docentecursos', function () {return view('layouts.catalogos.docentecursos.index');});

            Route::get('cobros', function () {return view('layouts.reportes.cobros');});
            Route::get('asistencias', function () {return view('layouts.reportes.asistencias.index');});
            Route::get('inscripciones', function () {return view('layouts.reportes.inscripciones.index');});
            Route::get('notas', function () {return view('layouts.reportes.notas.index');});
            Route::get('tipofaltas', function () {return view('layouts.catalogos.tipofaltas.index');});
            Route::get('reporteconsolidadopago', function () {
                return view('layouts.reportes.consolidado_pago.index');
            });

        });
        Route::get('frases', function () {return view('layouts.gestion.frases.index');
        })->middleware(SoloSecretaria::class);
        Route::get('disciplina', function () {return view('layouts.gestion.disciplina.index');})->middleware(SoloDisciplina::class);
        Route::get("dashboard", function () {
            $role = Auth::user()->role;
            if ($role == 1 || $role == 2) {
                return view("layouts.dashboard.usuariosregistradores");
            } else if ($role == 3) {
                return view('layouts.dashboard.usuariosdocentes');
            } else if ($role == 5) {
                return view('layouts.dashboard.usuariosestudiantes');
            } else if ($role == 6) {
                return view('layouts.dashboard.usuariosencargados');
            }
        });
        Route::get('gestiongrados', function () {return view('layouts.catalogos.gestiongrados.index');});

        //E-LEARNING

        Route::group(['prefix' => 'e_learning'], function () {
            Route::get('dashboard', function () {
                $role = Auth::user()->role;
                if ($role == 3) {
                    return view('layouts.e_learning.dashboard.usuariosdocentes');
                } else if ($role == 5) {
                    return view('layouts.e_learning.dashboard.usuariosestudiantesyencargados');
                }
            });
        });
    });

    Route::get('take/attendance/{id}', 'AsistenciasController@take');
    Route::post('take/attendance/store', 'AsistenciasController@store');

});

Route::get('version', 'VersionController@index')->name('version');

Route::get('{view}', function ($view) {
    if (Auth::guest() && $view !== 'login') {
        return redirect('/');
    }
    if (view()->exists($view)) {
        return view($view);
    }
    // Un enlace mal escrito o una imagen rota no cierra la sesión
    return redirect('/');
});
