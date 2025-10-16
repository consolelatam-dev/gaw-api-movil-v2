<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hashids;
use Datatables;
use App\Notas;
use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripciones;
use App\Grados;
use App\CicloGradoCargos;
use App\Cargos;
use App\Http\Requests\CicloGradosRequest;
use Auth;
use Illuminate\Support\Collection;
use App\CourseUnit;
use Log;

use App\repositories\RecuperacionesRepository;

class CicloGradosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 500;

    private $recuperacionesRepository;

    public function __construct(RecuperacionesRepository $recuperacionesRepository)
    {
        $this->recuperacionesRepository = $recuperacionesRepository;
    }

    public function index()
    {
        try {
            $registro = CicloGrados::with('ciclo', 'grado', 'seccion')->get();
            if (empty($registro)) {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            } else {
                $this->records = $registro;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getGradosXCiclo(Request $request, $id)
    {

        $query = CicloGrados::with('grado', 'ciclo', 'seccion')->where('ciclo_id', Hashids::decode($id)[0])->get();

        $grados = new Collection;
        if (count($query) > 0) {
            $cont = 1;
            foreach ($query as $key => $value)
                $grados->push([
                    'id' => $value->id,
                    'rownum' => $cont,
                    'gradocompleto' => $value->gradocompleto,
                    'limite_estudiantes' => $value->limite_estudiantes,
                    'visibilidad' => $value->visibilidad,
                    'estado' => $value->estado,
                    'ciclo' => $value->ciclo,
                    'grado' => $value->grado,
                    'seccion' => $value->seccion,
                ]);
            $cont++;
        }
        $newcoll = $grados->sortBy('gradocompleto');
        $datatables  = Datatables::of($newcoll)
            ->addColumn('visibilidad', function ($cicl) {
                $id = Hashids::encode($cicl['id']);
                $columna = ($cicl['estado'] == 1 ? '<label class="label label-success">Habilitado</label>' : '<label class="label label-warning">Desabilitado</label>');
                return $columna;
            })
            ->addColumn('cargos', function ($cicl) {
                return "<h3><a class='label label-info cargo_grados_ciclo' data-grado=" . Hashids::encode($cicl['grado']['id']) . " data-ciclo=" . Hashids::encode($cicl['ciclo']['id']) . ">Cargos</a></h3>";
            })
            ->addColumn('acciones', function ($cicl) {
                $id = Hashids::encode($cicl['id']);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="' . $id . '"><i class="fa fa-pencil"></i></a>';
                $send   = '<a class="btn btn-danger push-5-r push-10 btn-eliminar"  data-idregistro="' . $id . '"><i class="fa fa-times"></i></a>';
                return $editar . $send;
            });

        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum + 1 like ?', ["%{$keyword}%"]);
        }

        return $datatables->make(true);
    }

    public function consultarGradosxCiclo(Request $request, $id)
    {
        try {
            $consulta =  CicloGrados::with('grado', 'ciclo', 'seccion')->where('ciclo_id', Hashids::decode($id)[0])->get();
            if (count($consulta) > 0) {
                $this->records = $consulta;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200;
            } else {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function show($id)
    {
        try {
            $registro = CicloGrados::find(Hashids::decode($id))[0];
            if (empty($registro)) {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            } else {
                $this->records = $registro;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function store(CicloGradosRequest $request)
    {
        try {
            \DB::beginTransaction();
            $existegradosxciclo = CicloGrados::where('ciclo_id', Hashids::decode($request->ciclo_id)[0])
                ->where('grado_id', $request->grado_id)
                ->where('seccion_id', $request->seccion_id)
                ->count();
            if ($existegradosxciclo > 0) {
                throw new \Exception("Ya existe el grado en este ciclo .");
            } else {
                $nuevociclogrados = CicloGrados::create([
                    'ciclo_id' => Hashids::decode($request->ciclo_id)[0],
                    'grado_id' => $request->grado_id,
                    'seccion_id' => $request->seccion_id,
                    'limite_estudiantes' => empty($request->limite_estudiantes) ? 40 : $request->limite_estudiantes,
                    'estado'  => empty($request->estado) ? 0 : $request->estado,
                ]);

                if ($nuevociclogrados) {
                    $grado = Grados::find($request->grado_id);

                    $cargos = Cargos::whereRaw('activo = 1 AND tipo_cargo = 1 AND es_promocion = 0 AND es_cargo = 1 AND nivel_aplica = ? ', [$grado->nivel])->orderBy('mes_pago', 'asc')->get();

                    if ($cargos->count() > 0) {
                        foreach ($cargos as $key => $value) {
                            $existegrado = CicloGradoCargos::whereRaw('ciclo_id = ? AND grado_id = ? AND cargo_id = ?', [Hashids::decode($request->ciclo_id)[0], $request->grado_id, $value->id])->count();

                            if ($existegrado <= 0) {
                                CicloGradoCargos::create([
                                    'ciclo_id' => Hashids::decode($request->ciclo_id)[0],
                                    'grado_id' => $request->grado_id,
                                    'cargo_id' => $value->id,
                                    'monto' => $value->monto,
                                    'estado' => 1
                                ]);
                            }
                        }
                    }
                    \DB::commit();
                    $this->message = "El registro se almaceno correctamente.";
                    $this->result = true;
                    $this->records = $nuevociclogrados;
                    $this->statusCode = 200;
                } else {
                    throw new \Exception("No se pudo guardar.");
                }
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = $e->getMessage();
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            return response()->json(array(
                'message' => $this->message,
                'result'  => $this->result,
                'records' => $this->records
            ), $this->statusCode);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            \DB::beginTransaction();

            $iddecodificado = Hashids::decode($id)[0];
            $ciclodecodificado = Hashids::decode($request->ciclo_id)[0];
            $registro = CicloGrados::find($iddecodificado);
            if ($registro) {
                $validarregistro = CicloGrados::where('id', '!=', $iddecodificado)
                    ->where('ciclo_id', '=', $ciclodecodificado)
                    ->where('grado_id', '=', $request->grado_id)
                    ->where('seccion_id', '=', $request->seccion_id)
                    ->first();
                if ($validarregistro) {
                    throw new Exception("Ya existe un grado con las mismas caracteristicas ");
                } else {
                    $updateregistro = $registro->update([
                        'ciclo_id' => $ciclodecodificado,
                        'grado_id' => $request->grado_id,
                        'seccion_id' => $request->seccion_id,
                        'limite_estudiantes' => $request->limite_estudiantes,
                        'estado' =>  empty($request->estado) ? 0 : $request->estado,
                    ]);

                    if ($updateregistro) {
                        \DB::commit();
                        $this->message = "registro Actualizado exitosamente";
                        $this->records = $registro;
                        $this->result = true;
                        $this->statusCode = 200;
                    } else {
                        throw new \Exception("No se pudo actualizar el registro ");
                    }
                }
            } else {
                throw new \Exception("No existe el registro");
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function destroy($idciclogrado)
    {
        try {
            \DB::beginTransaction();
            $id = Hashids::decode($idciclogrado)[0];

            $registro = CicloGrados::find($id);

            if ($registro) {
                $docentecursos = DocenteCursos::where('ciclo_grado_id', $id)->count();
                $fichas = FichaInscripciones::where('ciclo_grado_id', $id)->count();

                if ($docentecursos <= 0 && $fichas <= 0) {

                    $successdelete = $registro->delete();
                    if ($successdelete) {
                        \DB::commit();
                        $this->message = "Registro eliminado exitosamente.";
                        $this->result = true;
                        $this->statusCode = 200;
                    } else {
                        \DB::rollback();
                        $this->message = "El grado no se puede eliminar. Comuniquese con los desarrolladores";
                        $this->result = false;
                        $this->statusCode = 200;
                    }
                } else {
                    \DB::rollback();
                    $this->message = "El grado no se puede eliminar. Puede que hayan estudiantes inscritos .";
                    $this->result = false;
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->message = "No existe el registro .";
                $this->result = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function ConsultarTodosLosGradosdeunCiclo($id)
    {
        try {
            $registro = CicloGrados::with('ciclo', 'grado', 'seccion', 'docentecursos')
                ->where('ciclo_id', '=', $id)->get();

            if ($registro->count() > 0) {
                $this->message = "Los registros se consultaron exitosamente.";
                $this->result  = true;
                $this->records = $registro;
                $this->statusCode = 200;
            } else {
                throw new \Exception("No se pudo consultar los registros.");
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function gradosActivos($ciclo)
    {
        try {
            $idCiclo = Hashids::decode($ciclo)[0];

            $grados = array();

            if (Auth()->user()->isTeacher()) {
                $grados = CicloGrados::groupByCicloAndDocente($idCiclo, Auth()->user()->id);
            } else {
                $grados = CicloGrados::groupByCiclo($idCiclo);
            }

            $this->records = $grados;
            $this->result = $grados->count() > 0 ? true : false;
            $this->message =  $this->result ? "Consulta exitosa" : "Sin registros";
            $this->statusCode = 200;
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function docenteCursosByCicloGrado($id){
        try {
            $idCicloGrado = Hashids::decode($id)[0];
            $docenteCursos = new Collection();

            if(Auth::user()->isTeacher()){
                CicloGrados::with(['docentecursospordocente' => function($query) use($docenteCursos){
                    $query->whereNotNull('user_id')->each(function(DocenteCursos $dC) use ($docenteCursos){
                        $docenteCursos->push([
                            'id_docente_curso' => $dC->id_hash,
                            'course_name' => $dC->curso->nombre
                        ]);
                    });
                }])->find($idCicloGrado);

            } else {
                CicloGrados::with(['docentecursos' => function($query) use($docenteCursos){
                    $query->whereNotNull('user_id')->each(function(DocenteCursos $dC) use ($docenteCursos){
                        $docenteCursos->push([
                            'id_docente_curso' => $dC->id_hash,
                            'course_name' => $dC->curso->nombre
                        ]);
                    });
                }])->find($idCicloGrado);
            }
            
            $this->result = $docenteCursos->count() > 0 ? true : false;
            $this->records = $docenteCursos;
            $this->message =  $this->result ? "Consulta exitosa" : "Sin registros";
            $this->statusCode = 200;

        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function ConsultarPaginateCicloGradosXciclo($id)
    {
        try {
            $idGrado = Hashids::decode($id)[0];

            $canAdminDocenteCurso = DocenteCursos::canAdmin();
            $canAddEditNotas = false;
            $grado = [];
            $btnAssignCourses = $btnNotasRecuperacion =  $btnNotas = $btnAddDocente = "";
            
            if(Auth::user()->isTeacher()){
                $registro = CicloGrados::with('docentecursospordocente','fichasActivas')->find($idGrado);
                $docenteCursos = $registro->docentecursospordocente;
            } else {
                $registro = CicloGrados::with('docentecursos','fichasActivas')->find($idGrado);
                $docenteCursos = $registro->docentecursos;
            }
            
            if ($registro) {
                $arraycursos = array();
                
                if ($docenteCursos) {
                    foreach ($docenteCursos as $docenteCurso) {
                        if ($docenteCurso->estado == 1) {

                            $canAddEditNotas = ( DocenteCursos::isTeacherCourse(Auth::user()->id, $docenteCurso->curso_id) || Auth::user()->isAdmin() );
                            if($canAddEditNotas){

                                $cantStudentLostCourse = 0;

                                if( count($registro->fichasActivas) > 0 ){
                                    $registro->fichasActivas->each(function($ficha) use (&$docenteCurso, &$cantStudentLostCourse) {
                                        
                                        $studentReproachCourse = Notas::studentReproachCourse($ficha->id,$docenteCurso->id);
                                        if($studentReproachCourse){
                                            $cantStudentLostCourse++;
                                        }
                                    });
                                }
                                
                                $btnNotasRecuperacion = "";
                                if($cantStudentLostCourse > 0){
                                    $btnNotasRecuperacion = "<button  title='Asignar Recuperaciones -> "  . $docenteCurso->curso->nombre . ", Perdieron: "  . $cantStudentLostCourse . "' class='badge btn btn-danger btn-notas-recuperacion' value=" . $docenteCurso->id_hash . "><i class='si si-notebook'></i></button>";
                                    $cantStudentLostCourse = 0;
                                }

                                $btnNotas =  $docenteCurso->user_id ? "<button title='Asignar notas -> "  . ($docenteCurso->curso->nombre) . "' class='badge btn btn-success btn-assign-notas' data-grado='". $registro->gradocompleto ."' data-curso='" . $docenteCurso->curso->nombre . "' value=" . $docenteCurso->id_hash . "><i class='si si-notebook'></i></button>" : "";
                            }

                            if ($canAdminDocenteCurso) {
                                $btnAddDocente =  (($docenteCurso->user_id == "NULL" || $docenteCurso->user_id == null) ?
                                    "<button title='Asignar docente -> "  . ($docenteCurso->curso->nombre) . "' class='badge btn btn-success btn-assign-docente-curso' data-curso='" . $docenteCurso->curso->nombre . "' value=" . $docenteCurso->id_hash . "><i class='si si-user-follow'></i></button>"
                                    : "<button  title='Editar docente -> "  . ($docenteCurso->curso->nombre) . "' class='badge btn btn-info btn-edit-docente-curso' data-curso='" . $docenteCurso->curso->nombre . "' value=" . $docenteCurso->id_hash . ">" . "<i class='si si-user-following'></i></button>");
                            }

                            $teacher = ( $docenteCurso->user_id && $docenteCurso->docente ) ? '<span class="label label-info">'.$docenteCurso->docente->nombre_completo .'</span>' : '<span class="label label-warning"> Asignación de docente pendiente</span>';
                            
                            array_push($arraycursos, array(
                                'id' => $docenteCurso->id_hash,
                                'docente' => $docenteCurso->user_id,
                                'teacher_name' => $teacher,
                                'curso' => $docenteCurso->curso,
                                'periodo' => $docenteCurso->periodo,
                                'estado' => $docenteCurso->estado,
                                'boton' => $btnNotasRecuperacion . ' ' . $btnNotas . ' ' . $btnAddDocente
                            ));
                        }
                    }
                }

                if ($canAdminDocenteCurso) {
                    $btnAssignCourses = "<button class='button btn-assign-courses' data-idgrado='" . $id . "'><i class='fa fa-list-alt fa-2x'></i></button>";
                }

                $grado = [
                    'id' => $id,
                    'grado' => $registro->gradocompleto,
                    'es_semestral' => $registro->grado->es_semestral,
                    'btn_assign_class' => $btnAssignCourses,
                    'cursos' => $arraycursos
                ];
            }


            $this->result = $grado ? true : false;
            $this->records =  $grado;
            $this->message =  $this->result ? "Los registros se consultaron exitosamente." : "No se encontro nigun registro.";
            $this->statusCode = 200;
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function gradosByCicloAndNivel(Request $request)
    {
        try {
            
           
            $ciclo = ($request->idciclo == "0") ? 0 : Hashids::decode($request->idciclo)[0];

            
            $nivel = $request->nivelaplica;


            if($ciclo > 0 && $nivel == 0){
                $grados = CicloGrados::groupByCiclo($ciclo);
            }

            if($ciclo > 0 && $nivel > 0){
                $grados = CicloGrados::groupByCicloAndNivel($ciclo, $nivel);
            }

            if($ciclo == 0 && $nivel > 0){
                $grados = CicloGrados::groupByNivel($nivel);
            }
            
            if($ciclo == 0 && $nivel == 0){
                $grados = CicloGrados::groupAllActive();
            }

            $this->result = $grados->count() > 0 ?  true : false;
            $this->message = $this->result ? "Consulta exitosa" : "No existen registros";
            $this->records = $grados->values()->all();
            $this->statusCode = 200;

        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }



    public function grados()
    {
        try {
            $registros = CicloGrados::with('ciclo', 'grado', 'seccion')->whereRaw('ciclo_id = ? AND estado = 1', [session()->get('ciclo')->id])->get();

            if ($registros->count() > 0) {
                $this->message = "Los registros se consultaron exitosamente.";
                $this->result  = true;
                $this->records = $registros;
                $this->statusCode = 200;
            } else {
                $this->message = "No hay grados para este ciclo.";
                $this->result  = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function obtenerSesionCargosxgrado(Request $request)
    {
        try {
            if ($request->session()->has('cargosxgradoensesion')) {
                $request->session()->forget('cargosxgradoensesion');
            }


            $cicl = CicloGrados::with('ciclo', 'grado', 'seccion')->where('ciclo_id', Hashids::decode($request->idciclo)[0])
                ->where('grado_id', Hashids::decode($request->idgrado)[0])->first();

            if ($cicl) {
                $datossecion =  array(
                    'grado' =>  $cicl->grado->nombre . " " . $cicl->grado->descripcion_nivel . " " . $cicl->ciclo->ciclo,
                    'idciclo' => $request->idciclo,
                    'idgrado' => $request->idgrado,
                    'nivelgrado' => Hashids::encode($cicl->grado->nivel)
                );


                $request->session()->put('cargosxgradoensesion', $datossecion);

                if ($request->session()->has('cargosxgradoensesion')) {
                    $this->message = "sesion iniciada correctamente";
                    $this->records = $datossecion;
                    $this->result = true;
                    $this->statusCode = 200;
                } else {
                    throw new \Exception("No se inicio la sesion");
                }
            } else {
                throw new \Exception("No existe el ciclo");
            }
        } catch (Exception $e) {
            $this->message = $e->getMessage();
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response, $this->statusCode);
        }
    }

    public function convertirnivelaclasesmixtup($nivel)
    {
        switch ($nivel) {
            case 1:
                return "preprimaria";
                break;
            case 2:
                return "primaria";
                break;
            case 3:
                return "basicomatutino";
                break;
            case 4:
                return "basicovespertino";
                break;
            case 5:
                return "diversificadomatutino";
                break;
            case 6:
                return "diversificadovespertino";
                break;
            case 7:
                return "basiconormalfindesemana";
                break;
            case 8:
                return "basicopormadurezfindesemana";
                break;
            case 9:
                return "diversificadonormalfindesemana";
                break;
            case 10:
                return "diversificadopormadurezfindesemana";
                break;
            case 11:
                return "diversificadojornadadoble";
                break;
        }
    }


    public function loadUnitCourses($cicloId){
        try{
            $cicloGrados = CicloGrados::whereCicloId($cicloId)->whereEstado(1)->get();
            Log::info("cicloGrados[".$cicloGrados->count()."]");
            foreach ($cicloGrados as $cicloGrado) {
                $noNotas = $cicloGrado->grado->cantidad_ingreso_notas;
                Log::info("notas[".$noNotas."] grado[".$cicloGrado->grado->id."]");
                $docenteCursos = DocenteCursos::whereCicloGradoId($cicloGrado->id)->get();
                Log::info("docenteCursos[".$docenteCursos->count()."] grado[".$cicloGrado->grado->id."]");
                foreach ($docenteCursos as $docenteCurso) {
                    $countCourseUnit = CourseUnit::whereTeacherCourseId($docenteCurso->id)->count();
                    Log::info("countCourseUnit[".$countCourseUnit."]");
                    if($countCourseUnit == 0){
                        \DB::beginTransaction();
                        $courseUnitSave = 0;
                        for ($i=0; $i < $noNotas; $i++) { 
                            Log::info("add unit course[".($i+1)."] docenteCurso[".$docenteCurso->id."]");
                            $courseUnit = new CourseUnit();
                            $courseUnit->teacher_course_id = $docenteCurso->id;
                            $courseUnit->name = "Unidad ". ($i + 1);
                            $courseUnit->value = 100;
                            $courseUnit->percentage = (100 / $noNotas);
                            $courseUnit->open = 1;
                            $courseUnit->save();
                            if($courseUnit){
                                $courseUnitSave++;
                            }
                        }
                        if($courseUnitSave === $noNotas){
                            Log::info('commit');
                            \DB::commit();
                        } else {
                            Log::info('rollback');
                            throw new \Exception("No se pudo guardar la unidad al docente curso ==> ".$docenteCurso->id);
                        }
                    }
                }
            }
            $this->message = "Datos almacenados correctamente";
            $this->result = true;
            $this->statusCode = 200;

        } catch (\Exception $e) {
            \DB::rollback();
            $this->message = $e->getMessage();
            $this->result = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response, $this->statusCode);
        }
    }
}
