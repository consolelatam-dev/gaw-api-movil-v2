<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hashids;
use Datatables;

use App\DocenteCursos;
use App\Cursos;
use App\Notas;
use App\User;
use App\CicloGrados;

use App\Http\Requests\DocenteCursosRequestStore;
use App\Http\Requests\AsignarDocenteACursoRequest;

class DocenteCursosController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 500;

    const SEMESTRE_INVALIDO = 'El semestre debe ser 1 o 2.';

    /** Con otro valor el curso no sale en ninguna pestaña ni en la boleta. */
    private function esSemestre($valor)
    {
        return in_array($valor, [1, 2, '1', '2'], true);
    }

    public function show($id)
    {
        try 
        {
            $registro = DocenteCursos::find(Hashids::decode($id))[0];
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
    
    public function store(DocenteCursosRequestStore $request)
    {
        try 
        {
               \DB::beginTransaction();
               $cursos = json_decode($request->cursos, true);
               $idgrado = Hashids::decode($request->idgrado)[0];
               $arraycursosasignados = array(); 
                
               foreach ($cursos as  $value) {
                    // Un grado que no es semestral no manda el semestre: va en el primero
                    $semestre = isset($value['semestre']) ? $value['semestre'] : 1;
                    if(!$this->esSemestre($semestre)) throw new \Exception(self::SEMESTRE_INVALIDO);

                    $idcurso = Hashids::decode($value['id'])[0];
                    $existegradosxciclo = DocenteCursos::where('curso_id','=',$idcurso)
                                                 ->where('ciclo_grado_id','=',$idgrado)
                                                 ->count();

                    if($existegradosxciclo <= 0){
                        $nuevodocentecursos = DocenteCursos::create([
                            'curso_id' => $idcurso,
                            'ciclo_grado_id' => $idgrado,
                            'periodo' => $semestre
                        ]);

                        if($nuevodocentecursos) {
                            $alumnos = CicloGrados::with('fichas')->find($idgrado);

                            if(count($alumnos->fichas) > 0){
                                
                                foreach ($alumnos->fichas as $inscripcion) {
                                    $nuevanota = Notas::create([
                                        'ficha_inscripcion_id' => $inscripcion->id,
                                        'docente_curso_id' => $nuevodocentecursos->id
                                    ]);
                                }
                            }
                           array_push($arraycursosasignados,$nuevodocentecursos);
                        }
                    }
               }
               if(count($arraycursosasignados) > 0){                    
                     \DB::commit();
                     $this->result = true;
                     $this->message = "Los cursos se asignaron correctamente.";
                     $this->statusCode = 200;
                     $this->records = $arraycursosasignados;
               }else{
                     \DB::rollback();
                     $this->result = false;
                     $this->message = "No se pudo asignar ningún curso.";
                     $this->statusCode = 200;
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
    
    public function destroy($idcurso)
    {
        try 
        {
            \DB::beginTransaction();

            $id = Hashids::decode($idcurso)[0];
            $registro = DocenteCursos::find($id);
            if($registro)
            {
                $notas = Notas::where('docente_curso_id',$id)
                                ->count();
                
                if($notas<=0){
                    $successdestroy = $registro->delete();

                    if($successdestroy){
                        \DB::commit();
                        $this->result = true;
                        $this->message = "¡Eliminado exitosamente!.";
                        $this->statusCode = 200;
                    }else{
                        \DB::rollback();
                        $this->result = false;
                        $this->message = "No se puede eliminar. Hubo problemas al eliminar.";
                        $this->statusCode = 200;

                    }

                }else{
                    \DB::rollback();
                    $this->result = false;
                    $this->message = "No se puede eliminar. Puede que ya tenga notas asignadas.";
                    $this->statusCode = 200;
                }

            }
            else
            {
                \DB::rollback();
                $this->result = false;
                $this->message = "No existe el registro.";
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
    
    public function getDocenteCursos(Request $request,$id)
    {   
        \DB::statement(\DB::raw('set @rownum=0'));
        $query = DocenteCursos::with('ciclogrado','docente','curso')->where('curso_id',Hashids::decode($id)[0])
        ->select(
                \DB::raw('@rownum := @rownum + 1 AS rownum'),
                'docente_cursos.*'
            )->get();

        $datatables  = Datatables::of($query)
        ->addColumn('acciones',function($cicl){
            $id = Hashids::encode($cicl->id);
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

    public function ConsultarArregloCursosParaAsignacioncursosagradosXGrado($idciclogrado){
        try 
        {
            $arreglocursos = array('grado' => '', 'es_semestral' => false, 'asignadosagrado' => array() , 'sinasignar' => array());
            

            $id = Hashids::decode($idciclogrado)[0];
            $cursosactivos = Cursos::where('activo',1)->get();
            $cursosdelgrado = DocenteCursos::with('curso')->where('ciclo_grado_id',$id)->get();
            
            $cantidadcursosactivos = $cursosactivos->count();
            $cantidadcursosdelgrado = $cursosdelgrado->count();


            if($cantidadcursosactivos > 0){
                foreach ($cursosactivos as $key => $value) {
                    $seencontro = false;
                    if($cantidadcursosdelgrado > 0){
                        foreach ($cursosdelgrado as  $cursosgrado) {
                            if($cursosgrado->curso->id == $value->id){
                                array_push($arreglocursos['asignadosagrado'],array(
                                    'id' => Hashids::encode($cursosgrado->id),
                                    'nombre' => $cursosgrado->curso->nombre,
                                    'estado' => $cursosgrado->estado,
                                    'periodo' => $cursosgrado->periodo
                                ));
                                $seencontro = true;
                                break;
                            }

                        }
                    }
                    
                    if(!$seencontro){
                        array_push($arreglocursos['sinasignar'],array(
                            'id' => Hashids::encode($value->id),
                            'nombre' => $value->nombre,
                        ));
                    }
                }
                
                if(count($arreglocursos['asignadosagrado']) > 0 || count($arreglocursos['sinasignar']) >0 ){  
                    $grado =  CicloGrados::find($id);
                    $arreglocursos['grado'] = $grado->gradocompleto;
                    $arreglocursos['es_semestral'] = $grado->grado->es_semestral ? true : false;
                    $this->result = true;
                    $this->message = "Los registros se consultaron correctamente.";
                    $this->statusCode = 200;
                    $this->records = $arreglocursos;
                }else{
                    $this->result = false;
                    $this->message = "No existen registros.";
                    $this->statusCode = 200;
                }
            }else{
                    $this->result = false;
                    $this->message = "No existen cursos activos.";
                    $this->statusCode = 200;
            }
            

        } 
        catch (\Exception $e) {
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
    
    public function CambiarEstadoCursos($iddocentecurso){
        try 
        {
            \DB::beginTransaction();

            
            $id = Hashids::decode($iddocentecurso)[0];
            $registro = DocenteCursos::find($id);
            if($registro)
            {
                if($registro->estado == 1){
                    $registro->estado = 0;
                    $registro->save();
                
                    \DB::commit();
                    $this->result = true;
                    $this->message = "Se deshabilito el curso del grado.";
                    $this->statusCode = 200;
                    $this->records = $registro;

                }else{
                    $registro->estado = 1;
                    $registro->save();


                    \DB::commit();
                    $this->result = true;
                    $this->message = "Se Habilito el curso del grado.";
                    $this->statusCode = 200;
                    $this->records = $registro;
                }
            }
            else
            {               
                $this->result = false;
                $this->message = "No existe el registro.";
                $this->statusCode = 200;
                $this->records = $registro;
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

    public function AsignarDocenteACurso(AsignarDocenteACursoRequest $request,$idcurso){
        try 
        {
            \DB::beginTransaction();

            $id = Hashids::decode($idcurso)[0];

            $registro = DocenteCursos::find($id);
            $docente = User::find($request->user_id);
            if($registro)
            {
                $registro->user_id = $request->user_id;
                $updatedregistro = $registro->save();
                
                if($updatedregistro){
                    \DB::commit();
                    $this->result = true;
                    $this->message = "Se Asigno corretamente el docente".$docente->first_name." ".$docente->last_name."Al curso";
                    $this->statusCode = 200;
                    $this->records = $updatedregistro;
                }else{
                    \DB::rollback();
                    $this->result = false;
                    $this->message = "No se pudo asignar el docente".$docente->first_name." ".$docente->last_name."Al curso";
                    $this->statusCode = 200;
                }
            }
            else
            {
                \DB::rollback();
                $this->result = false;
                $this->message = "No existe el registro.";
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


    public function update(Request $request,$id)
    {
        try 
        {
            \DB::beginTransaction();

            $registro = DocenteCursos::find(Hashids::decode($id))[0];
            if(empty($registro))
            {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 200;
            }
            elseif(!$this->esSemestre($request->semestre))
            {
                \DB::rollback();
                $this->message = self::SEMESTRE_INVALIDO;
                $this->result = false;
                $this->statusCode = 200;
            }
            else
            {
                $registro->update([
                    'periodo' => $request->semestre
                ]);

                if($registro){
                    \DB::commit();
                    $this->result = true;
                    $this->message = "Los registros se consultaron correctamente.";
                    $this->statusCode = 200;
                    $this->records = $registro;
                }
                else{
                    $this->message = 'No se pudo editar.';
                    $this->result = false;
                    $this->statusCode = 200;

                }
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

    

    /*public function show($id)
    {
        try 
        {
            $registro = DocenteCursos::find(Hashids::decode($id))[0];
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
    
    public function update(Request $request,$id)
    {
        try 
        {
            \DB::beginTransaction();

            $iddecodificado = Hashids::decode($id)[0];
            $ciclodecodificado = Hashids::decode($request->curso_id)[0];
            $registro = DocenteCursos::find($iddecodificado);
            if($registro)
            {
                $validarregistro = DocenteCursos::where('id','!=',$iddecodificado)
                                              ->where('curso_id','=',$ciclodecodificado)
                                              ->where('grado_id','=',$request->grado_id)
                                              ->where('cargo_id','=',$request->cargo_id)
                                              ->first();


                if($validarregistro)
                {
                    throw new Exception("Error Processing Request", 1);
                }
                else
                {
                    $updateregistro = $registro->update([
                            'curso_id' => $ciclodecodificado,
                            'grado_id' => $request->grado_id,
                            'seccion_id' => $request->seccion_id,
                            'cargo_id' => $request->cargo_id,
                            'monto' => $request->monto,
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

    public function destroy($id)
    {
        try 
        {
            \DB::beginTransaction();

            $iddecodificado = Hashids::decode($id)[0];
            $registro = DocenteCursos::find($iddecodificado);
            if($registro)
            {
                $successdelete = $registro->delete();

                if($successdelete)
                {
                    \DB::commit();
                    $this->message = "Registro eliminado exitosamente";
                    $this->result = true;
                    $this->statusCode = 200;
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
    }*/

    public function cursosAsignadosGrado($idCicloGrado) {
        try {
            $arregloCursos = [
                'grado' => '',
                'es_semestral' => false,
                'asignadosGrado' => [],
            ];

            $id = Hashids::decode($idCicloGrado)[0];
            $cursosActivos = Cursos::where('activo', 1)->get();
            $cursosDelGrado = DocenteCursos::with('curso')->where('ciclo_grado_id', $id)->get();
            $cantidadCursosActivos = $cursosActivos->count();
            $cantidadCursosDelGrado = $cursosDelGrado->count();

            if($cantidadCursosActivos > 0) {
                foreach ($cursosActivos as $cursoActivo) {
                    if($cantidadCursosDelGrado > 0) {
                        foreach ($cursosDelGrado as $cursoDelGrado) {
                            if($cursoDelGrado->curso->id == $cursoActivo->id) {
                                array_push(
                                    $arregloCursos['asignadosGrado'], [
                                        'id' => Hashids::encode($cursoDelGrado->id),
                                        'nombre' => $cursoDelGrado->curso->nombre,
                                        'estado' => $cursoDelGrado->estado,
                                        'periodo' => $cursoDelGrado->periodo,
                                    ]
                                );
                                break;
                            }
                        }
                    }
                }

                if(count($arregloCursos['asignadosGrado']) > 0) {  
                    $grado = CicloGrados::find($id);
                    $arregloCursos['grado'] = $grado->gradocompleto;
                    $arregloCursos['es_semestral'] = $grado->grado->es_semestral ? true : false;

                    $this->result = true;
                    $this->message = "Los registros se consultaron correctamente.";
                    $this->statusCode = 200;
                    $this->records = $arregloCursos;
                } else {
                    $this->result = false;
                    $this->message = "No existen registros.";
                    $this->statusCode = 200;
                }
            } else {
                $this->result = false;
                $this->message = "No existen cursos activos.";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result = false;
            $this->statusCode = 400;
        } finally {
            return response()->json([
                    'message' => $this->message,
                    'result' => $this->result,
                    'records' => $this->records,
                ],
                $this->statusCode
            );
        }
    }
}
