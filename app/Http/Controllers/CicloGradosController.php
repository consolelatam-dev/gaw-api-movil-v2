<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hashids;
use Datatables;

use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripciones;
use App\Grados;
use App\CicloGradoCargos;
use App\Cargos;
use App\Http\Requests\CicloGradosRequest;
use Auth;
use Illuminate\Support\Collection;

use App\repositories\RecuperacionesRepository;
class CicloGradosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 500;

    private $recuperacionesRepository;

    public function __construct(RecuperacionesRepository $recuperacionesRepository){
        $this->recuperacionesRepository = $recuperacionesRepository;
    }

    public function index()
    {
        try 
        {
            $registro = CicloGrados::with('ciclo','grado','seccion')->get();           
            if(empty($registro))
            {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
            else
            {
                $this->records = $registro;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200; 
            }
        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function getGradosXCiclo(Request $request,$id)
    {   

        $query = CicloGrados::with('grado','ciclo','seccion')->where('ciclo_id',Hashids::decode($id)[0])->get();
        
        $grados = new Collection;
        if(count($query)>0){
            $cont = 1;
            foreach ($query as $key => $value) 
                $grados->push([
                    'id' => $value->id,
                    'rownum' => $cont,
                    'gradocompleto' => $value->gradocompleto,
                    'limite_estudiantes' =>$value->limite_estudiantes,
                    'visibilidad' => $value->visibilidad,
                    'estado'=> $value->estado,
                    'ciclo' => $value->ciclo,
                    'grado' => $value->grado,
                    'seccion' => $value->seccion,
                ]);
                $cont++;
            }
            $newcoll = $grados->sortBy('gradocompleto');
            $datatables  = Datatables::of($newcoll)
                ->addColumn('visibilidad',function($cicl){
                    $id = Hashids::encode($cicl['id']);
                    $columna = ($cicl['estado'] == 1 ? '<label class="label label-success">Habilitado</label>' : '<label class="label label-warning">Desabilitado</label>'); 
                    return $columna;
                })
                ->addColumn('cargos',function($cicl){
                    return "<h3><a class='label label-info cargo_grados_ciclo' data-grado=".Hashids::encode($cicl['grado']['id'])." data-ciclo=".Hashids::encode($cicl['ciclo']['id']).">Cargos</a></h3>";
                }) 
                ->addColumn('acciones',function($cicl){
                    $id = Hashids::encode($cicl['id']);
                    $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$id.'"><i class="fa fa-pencil"></i></a>';
                    $send   = '<a class="btn btn-danger push-5-r push-10 btn-eliminar"  data-idregistro="'.$id.'"><i class="fa fa-times"></i></a>';
                    return $editar . $send;
                });

            if($keyword = $request->get('search')['value'])
            {
                $datatables->filterColumn('rownum','whereRaw','@rownum + 1 like ?',["%{$keyword}%"]);
            }
            
            return $datatables->make(true);
    }

    public function consultarGradosxCiclo(Request $request,$id){
        try 
        {
            $consulta =  CicloGrados::with('grado','ciclo','seccion')->where('ciclo_id',Hashids::decode($id)[0])->get();
            if(count($consulta) > 0)
            {
                $this->records = $consulta;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200; 
            }
            else
            {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        }
        finally
        {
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
        try 
        {
            $registro = CicloGrados::find(Hashids::decode($id))[0];
            if(empty($registro))
            {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
            else
            {
                $this->records = $registro;
                $this->message = 'Consulta satisfactoria.';
                $this->result = true;
                $this->statusCode = 200; 
            }
        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        }
        finally
        {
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
        try 
        {
               \DB::beginTransaction();
                $existegradosxciclo = CicloGrados::where('ciclo_id',Hashids::decode($request->ciclo_id)[0])
                                                 ->where('grado_id',$request->grado_id)
                                                 ->where('seccion_id',$request->seccion_id)
                                                 ->count();
               if($existegradosxciclo > 0)
               {
                    throw new \Exception("Ya existe el grado en este ciclo .");
               }
               else
               {
                    $nuevociclogrados = CicloGrados::create([
                        'ciclo_id' => Hashids::decode($request->ciclo_id)[0],
                        'grado_id' => $request->grado_id,
                        'seccion_id' => $request->seccion_id,
                        'limite_estudiantes' => empty($request->limite_estudiantes) ? 40 : $request->limite_estudiantes ,
                        'estado'  => empty($request->estado) ? 0 : $request->estado,
                    ]);

                   if($nuevociclogrados)
                   {
                        $grado = Grados::find($request->grado_id);

                        $cargos = Cargos::whereRaw('activo = 1 AND tipo_cargo = 1 AND es_promocion = 0 AND es_cargo = 1 AND nivel_aplica = ? ',[$grado->nivel])->orderBy('mes_pago','asc')->get();

                        if($cargos->count()>0){
                            foreach ($cargos as $key => $value) {
                                $existegrado = CicloGradoCargos::whereRaw('ciclo_id = ? AND grado_id = ? AND cargo_id = ?',[Hashids::decode($request->ciclo_id)[0],$request->grado_id, $value->id])->count();

                                if($existegrado <= 0){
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
                   }
                   else
                   {
                    throw new \Exception("No se pudo guardar.");
                    
                   }
                }
        } 
        catch (\Exception $e) {
            \DB::rollback();
            $this->message = $e->getMessage();
            $this->result = false;
            $this->statusCode = 200;
        }
        finally {
            return response()->json(array(
                'message' => $this->message,
                'result'  => $this->result,
                'records' => $this->records
            ),$this->statusCode);
        }
    }

    public function update(Request $request,$id)
    {
        try 
        {
            \DB::beginTransaction();

            $iddecodificado = Hashids::decode($id)[0];
            $ciclodecodificado = Hashids::decode($request->ciclo_id)[0];
            $registro = CicloGrados::find($iddecodificado);
            if($registro)
            {
                $validarregistro = CicloGrados::where('id','!=',$iddecodificado)
                                              ->where('ciclo_id','=',$ciclodecodificado)
                                              ->where('grado_id','=',$request->grado_id)
                                              ->where('seccion_id','=',$request->seccion_id)
                                              ->first();
                if($validarregistro)
                {
                    throw new Exception("Ya existe un grado con las mismas caracteristicas ");
                }
                else
                {
                    $updateregistro = $registro->update([
                            'ciclo_id' => $ciclodecodificado,
                            'grado_id' => $request->grado_id,
                            'seccion_id' => $request->seccion_id,
                            'limite_estudiantes' => $request->limite_estudiantes,
                            'estado' =>  empty($request->estado) ? 0 : $request->estado,
                        ]);

                    if($updateregistro)
                    {
                        \DB::commit();
                        $this->message = "registro Actualizado exitosamente";
                        $this->records = $registro;
                        $this->result = true;
                        $this->statusCode = 200;
                    }
                    else
                    {
                        throw new \Exception("No se pudo actualizar el registro ");
                        
                    }
                }


            }
            else
            {
                throw new \Exception("No existe el registro");
                
            }
        } 
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;

        }
        finally
        {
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
        try 
        {
            \DB::beginTransaction();
            $id = Hashids::decode($idciclogrado)[0];

            $registro = CicloGrados::find($id);

            if($registro)
            {
                $docentecursos= DocenteCursos::where('ciclo_grado_id',$id)->count();
                $fichas = FichaInscripciones::where('ciclo_grado_id',$id)->count();

                if($docentecursos <= 0 && $fichas <= 0){
                    
                        $successdelete = $registro->delete();
                        if($successdelete){
                            \DB::commit();
                            $this->message = "Registro eliminado exitosamente.";
                            $this->result = true;
                            $this->statusCode = 200;
                        }else{
                            \DB::rollback();
                            $this->message = "El grado no se puede eliminar. Comuniquese con los desarrolladores";
                            $this->result = false;
                            $this->statusCode = 200;      
                        }
                }else{
                    \DB::rollback();
                    $this->message = "El grado no se puede eliminar. Puede que hayan estudiantes inscritos .";
                    $this->result = false;
                    $this->statusCode = 200;
                }
            }else{                
                \DB::rollback();
                $this->message = "No existe el registro .";
                $this->result = false;
                $this->statusCode = 200;
            }
        } 
        catch (\Exception $e) 
        {
            \DB::rollback();
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;

        }
        finally
        {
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
        try 
        {    
            $registro = CicloGrados::with('ciclo','grado','seccion','docentecursos')
                                    ->where('ciclo_id','=',$id)->get();

            if($registro->count() > 0)
            {
                $this->message = "Los registros se consultaron exitosamente.";
                $this->result  = true;
                $this->records = $registro;
                $this->statusCode = 200;
            }
            else
            {
                throw new \Exception("No se pudo consultar los registros.");
            }
        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;

        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function ConsultarPaginateCicloGradosXciclo($id){
        try 
        {    

            $esusuario =   (Auth::user()->role == 1 || Auth::user()->role == 2);
            $arraygrados = array('esusuario' => $esusuario,'grados' => array());
            
            if(Auth::user()->role == 1 || Auth::user()->role == 2){
                $registro = CicloGrados::with('ciclo','grado','seccion','docentecursos')
                                        ->where('estado',1)
                                        ->where('ciclo_id','=',$id)->get();

                if($registro->count() > 0)
                {
                    foreach ($registro as $key => $value) {
                        $arraycursos = array();
                        if(count($value->docentecursos) > 0){
                            foreach ($value->docentecursos as $cursos){
                             if($cursos->estado == 1){
                                     $botonadddocente =  (($cursos->user_id == "NULL" || $cursos->user_id == null) ? 
                                            "<button class='badge btn btn-success btn-asignar-docenteacurso' data-nombrecurso='".$cursos->curso->nombre."' value=".Hashids::encode($cursos->id)."><i class='si si-user-follow'></i></button>"
                                             : "<button class='badge btn btn-info btn-editarasignar-docenteacurso' data-nombrecurso='".$cursos->curso->nombre."' value=".Hashids::encode($cursos->id).">"."<i class='si si-user-following'></i></button>"); 

                                     $botonnotas = "<button class='badge btn btn-success btn-darnota' data-nombredocentecurso='".$cursos->curso->nombre."' data-datosdocente='".utf8_encode(json_encode(array('nombre' => (!empty($cursos->docente) ? $cursos->docente->nombrecompleto : 'Aun no se define docente'), 'puedever' => false)))."' data-datosciclogrado='".utf8_encode(json_encode(array('nombre' => $value->grado->nombre." ".$value->seccion->letra." ".$value->grado->descripcion_nivel,'nivel'  => $value->grado->nivel,'cantidad_ingreso_notas' => $value->grado->cantidad_ingreso_notas)))."' value=".Hashids::encode($cursos->id)."><i class='si si-notebook'></i></button>";


                                    array_push($arraycursos,array(
                                        'id' => Hashids::encode($cursos->id),
                                        'docente' => $cursos->user_id,
                                        'curso' => $cursos->curso,
                                        'periodo' => $cursos->periodo,
                                        'estado' => $cursos->estado,
                                        'boton' => $botonnotas.' '.$botonadddocente
                                    ));     
                              }   
                            }
                        }
                        
                        array_push($arraygrados['grados'],array(
                            'id' => Hashids::encode($value->id),
                                'grado' => array(
                                    'nombre' => $value->grado->nombre." ".$value->seccion->letra." ".$value->grado->descripcion_nivel,
                                    'nivel'  => $value->grado->nivel,
                                    'es_semestral' => $value->grado->es_semestral   
                                ),
                            'nivelgradoformateadomixtup' => $this->convertirnivelaclasesmixtup($value->grado->nivel),
                            'cursos' => $arraycursos

                        ));
                    }
                }else{
                    $this->message = "No existen grados en este ciclo.";
                    $this->result  = false;
                    $this->statusCode = 200;
                    //throw new \Exception("No se pudo consultar los registros.");
                }
            }else{
                  $ciclogrados =  DocenteCursos::select(\DB::raw('ciclo_grados.*'))
                                        ->where('user_id',Auth::user()->id)
                                        ->join('ciclo_grados', function ($join) use ($id){
                                            $join->on('docente_cursos.ciclo_grado_id', '=', 'ciclo_grados.id')->where('ciclo_grados.ciclo_id',$id);
                                        })
                                        //->join('ciclo_grados', 'ciclo_grados.id', '=', 'docente_cursos.ciclo_grado_id')
                                        ->groupBy('ciclo_grados.id')
                                        ->get();
                    
                  if(count($ciclogrados) > 0){
                        foreach ($ciclogrados as $key => $value) {
                            $arraycursos = array();
                            if($value->estado == 1){
                                $grado = CicloGrados::with('grado','seccion','ciclo')->find($value->id);
                                $docentecursos = DocenteCursos::with('docente','curso')
                                                                ->where('ciclo_grado_id',$value->id)
                                                                ->where('user_id',Auth::user()->id)
                                                                ->get();
                                if(count($docentecursos) > 0){
                                    foreach ($docentecursos as $cursos){
                                      if($cursos->estado == 1){
                                            $botonNotas = "<button class='badge btn btn-success btn-darnota' title='Dar Notas' data-nombredocentecurso='".$cursos->curso->nombre."' data-datosdocente='".utf8_encode(json_encode(array('nombre' => (!empty($cursos->docente) ? $cursos->docente->nombrecompleto : 'Aun no se define docente'), 'puedever' => true)))."' data-datosciclogrado='".utf8_encode(json_encode(array('nombre' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel,'nivel'  => $grado->grado->nivel,'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas)))."' value=".Hashids::encode($cursos->id)."><i class='si si-notebook'></i></button>";

                                                $consultarrecuperaciones = $this->recuperacionesRepository->GradoYCursosConRecuperaciones($value->id,$cursos->id);

                                                $existeperdieron = count($consultarrecuperaciones['perdieron']);
                                                $existerecuperan = count($consultarrecuperaciones['recuperacion']);

                                                $botonRecuperacion = '';
                                                /*if($existeperdieron > 0 || $existerecuperan > 0){
                                                         $botonRecuperacion = "<button  title='Dar recuperaciones total ".($existeperdieron + $existerecuperan)."' class='badge btn btn-danger btn-darrecuperacion'  data-nombredocentecurso='".$cursos->curso->nombre."' data-datosdocente='".utf8_encode(json_encode(array('nombre' => (!empty($cursos->docente) ? $cursos->docente->nombrecompleto : 'Aun no se define docente'), 'puedever' => true)))."' data-datosciclogrado='".utf8_encode(json_encode(array('id' => Hashids::encode($grado->id),'nombre' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel,'nivel'  => $grado->grado->nivel,'cantidad_ingreso_notas' => $grado->grado->cantidad_ingreso_notas)))."' value=".Hashids::encode($cursos->id)."><i class='si si-notebook'></i></button>";
                                                }*/

                                                array_push($arraycursos,array(
                                                    'id' => Hashids::encode($cursos->id),
                                                    'docente' => $cursos->user_id,
                                                    'curso' => $cursos->curso,
                                                    'periodo' => $cursos->periodo,
                                                    'estado' => $cursos->estado,
                                                    'boton' => $botonRecuperacion." ".$botonNotas,
                                                ));       
                                      } 
                                    }
                                }
                            }
                            if(count($arraycursos) > 0){
                                array_push($arraygrados['grados'],array(
                                    'id' => Hashids::encode($value->id),
                                    'grado' => array(
                                        'nombre' => $grado->grado->nombre." ".$grado->seccion->letra." ".$grado->grado->descripcion_nivel,
                                        'nivel'  => $grado->grado->nivel,
                                        'es_semestral' => $grado->grado->es_semestral   
                                    ),
                                    'nivelgradoformateadomixtup' => $this->convertirnivelaclasesmixtup($grado->grado->nivel),
                                    'cursos' => $arraycursos

                                ));
                            }
                        }
                  }else{
                        $this->message = "No existen grados en este ciclo.";
                        $this->result  = false;
                        $this->statusCode = 200;
                  }
            }

            if(count($arraygrados) > 0){
                $this->message = "Los registros se consultaron exitosamente.";
                $this->result  = true;
                $this->records = $arraygrados;
                $this->statusCode = 200;
            }else{
                $this->message = "No se encontro nigun registro.";
                $this->result  = false;
                $this->statusCode = 200;
            }
        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;

        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }
    
    public function ConsultarTodosLosGradosciclosXcicloYnivel(Request $request)
    {
        try 
        {
            $idciclo = Hashids::decode($request->idciclo)[0];
            $nivelaplica = $request->nivelaplica;
            
            $consulta = CicloGrados::with('grado','ciclo','seccion')->where('ciclo_id',$idciclo)->get();
            
            if($consulta->count() > 0){
                $arraygrados = array();

                if($nivelaplica != 0){
                    foreach ($consulta as $key => $value) {
                        if($value->grado->nivel == $nivelaplica){
                            array_push($arraygrados, array(
                                    'id' => Hashids::encode($value->id),
                                     'descripciongrado' => $value->grado->nombre ." " .$value->seccion->letra . " ".$value->grado->descripcion_nivel." ".$value->ciclo->ciclo,
                            ));
                        }       
                    }
                }
                else
                {
                    foreach ($consulta as $key => $value) {
                        array_push($arraygrados, array(
                                'id' => Hashids::encode($value->id),
                                'descripciongrado' => $value->grado->nombre ." " .$value->seccion->letra . " ".$value->grado->descripcion_nivel." ".$value->ciclo->ciclo,
                            ));
                               
                    }   
                }
                if(count($arraygrados) > 0){
                    $this->message = "Resultados obtenidos correctamente";
                    $this->result = true;
                    $this->statusCode = 200;
                    $this->records = $arraygrados;
                }
                else{
                    $this->message = "No exsiten datos";
                    $this->result = false;
                    $this->statusCode = 200;   
                }
            }else{
                $this->message = "No exsiten datos";
                $this->result = false;
                $this->statusCode = 200;   
            }

        } 
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 500;
        }
        finally
        {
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
        try
        {
            $registros = CicloGrados::with('ciclo','grado','seccion')->whereRaw('ciclo_id = ? AND estado = 1 AND limite_estudiantes > cant_estudiantes',[session()->get('ciclo')->id])->get();

            if($registros->count() > 0)
            {
                $this->message = "Los registros se consultaron exitosamente.";
                $this->result  = true;
                $this->records = $registros;
                $this->statusCode = 200;
            }
            else
            {
                $this->message = "No hay grados para este ciclo.";
                $this->result  = false;
                $this->statusCode = 200;  
            }
        }
        catch (\Exception $e) 
        {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result = false;
            $this->statusCode = 200;

        }
        finally
        {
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
        try 
        {
            if($request->session()->has('cargosxgradoensesion'))
            {
                $request->session()->forget('cargosxgradoensesion');
            }

            
            $cicl = CicloGrados::with('ciclo','grado','seccion')->where('ciclo_id',Hashids::decode($request->idciclo)[0])
                        ->where('grado_id', Hashids::decode($request->idgrado)[0])->first();

            if($cicl)
            {
              $datossecion =  array(
                        'grado' =>  $cicl->grado->nombre." ".$cicl->grado->descripcion_nivel." ".$cicl->ciclo->ciclo,
                        'idciclo' => $request->idciclo,
                        'idgrado' => $request->idgrado,
                        'nivelgrado' => Hashids::encode($cicl->grado->nivel)
                    );


                $request->session()->put('cargosxgradoensesion',$datossecion);
                
                if($request->session()->has('cargosxgradoensesion'))
                {
                    $this->message = "sesion iniciada correctamente";
                    $this->records = $datossecion;
                    $this->result = true;
                    $this->statusCode = 200;
                }
                else
                {
                    throw new \Exception("No se inicio la sesion");
                }
            }
            else
            {
                throw new \Exception("No existe el ciclo");
                
            }       
        } 
        catch (Exception $e) 
        {
              $this->message = $e->getMessage(); 
              $this->result = false;
              $this->statusCode = 200; 
        }
        finally {
            $response = [
                'message' => $this->message,
                'records' => $this->records,
                'result'  => $this->result
            ];

            return response()->json($response,$this->statusCode);
        }
    }

    public function convertirnivelaclasesmixtup($nivel)
    {
        switch ($nivel) {
            case 1:
                 return "preprimaria";
                break;
            case 2 :
                return "primaria"; 
            break;
            case 3 :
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
        }

    }


}