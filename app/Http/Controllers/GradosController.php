<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Grados;
use Datatables;
use Hashids;
use App\Http\Requests\GradosRequestStore;
use App\Http\Requests\GradosRequestUpdate;

use App\CicloGradoCargos;
use App\CicloGrados;

class GradosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 500;

    public function index()
    {
         try 
        {
            $registros = Grados::all();
            if($registros->isEmpty())
            {
                $this->message = 'No existen registros.';
                $this->result = false;
                $this->statusCode = 422;
            }
            else
            {
                $this->records = $registros;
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(GradosRequestStore $request)
    {
       try
        {
            \DB::beginTransaction();

            $existegrado = Grados::where('nombre',$request->nombre)->where('nivel',$request->nivel)->count();

            if ($request->nivel >= 9 && $request->acepta_menores == 1) 
            {
                \DB::rollback();
                $this->message = 'El grado es por madurez, seleccione no acepta menores.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if ($request->nivel >= 9 && $request->es_semestral == 0) 
            {
                \DB::rollback();
                $this->message = 'El grado es por madurez, seleccione si es semestral.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if ($request->nivel <= 8 && $request->acepta_menores == 0) 
            {
                \DB::rollback();
                $this->message = 'El grado no es por madurez, seleccione si acepta menores.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if ($request->nivel <= 8 && $request->es_semestral == 1) 
            {
                \DB::rollback();
                $this->message = 'El grado no es por madurez, seleccione no es semestral.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if($existegrado > 0){
                \DB::rollback();
                $this->message = 'El grado ya existe en el nivel.';
                $this->result = false;
                $this->statusCode = 200;

            }

            else
            {
                $nuevoRegistro = new Grados();
                $nuevoRegistro->fill($request->all());
                $nuevoRegistro->activo = $request->input('activo', 0);
                $nuevoRegistro->acepta_menores = $request->input('acepta_menores');
                $nuevoRegistro->es_semestral = $request->input('es_semestral');
                $nuevoRegistro->save();

                \DB::commit();
                $this->records = $nuevoRegistro;
                $this->message = 'El registro se almaceno correctamente.';
                $this->result = true;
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try 
        {
            $registro = Grados::find(Hashids::decode($id))[0];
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(GradosRequestUpdate $request, $id)
    {
       try
        {
            \DB::beginTransaction();
            $registro = Grados::find(Hashids::decode($id))[0];
            
            $existegrado = Grados::where('nombre',$request->nombre)
                                  ->where('nivel',$request->nivel)
                                   ->where('id','!=',Hashids::decode($id)[0])
                                  ->count();
            if(empty($registro))
            {
                \DB::rollback();
                $this->result = false;
                $this->message = 'El registro no existe.';
                $this->statusCode = 200;
            }
            if ($request->nivel >= 9 && $request->acepta_menores == 1) 
            {
                \DB::rollback();
                $this->message = 'El grado es por madurez, seleccione no acepta menores.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if ($request->nivel >= 9 && $request->es_semestral == 0) 
            {
                \DB::rollback();
                $this->message = 'El grado es por madurez, seleccione si es semestral.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if ($request->nivel <= 8 && $request->acepta_menores == 0) 
            {
                \DB::rollback();
                $this->message = 'El grado no es por madurez, seleccione si acepta menores.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if ($request->nivel <= 8 && $request->es_semestral == 1) 
            {
                \DB::rollback();
                $this->message = 'El grado no es por madurez, seleccione no es semestral.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else if($existegrado > 0){
                \DB::rollback();
                $this->message = 'El grado ya existe en el nivel.';
                $this->result = false;
                $this->statusCode = 200;

            }
            else
            {
                $registro->nombre = $request->input('nombre', $registro->nombre);
                $registro->descripcion = $request->input('descripcion', $registro->descripcion);
                $registro->nivel = $request->input('nivel', $registro->nivel);
                $registro->activo = $request->input('activo', $registro->activo);
                $registro->acepta_menores = $request->input('acepta_menores', $registro->acepta_menores);
                $registro->es_semestral = $request->input('es_semestral', $registro->es_semestral);
                $registro->min_cursos_perder = $request->input('min_cursos_perder',$registro->min_cursos_perder);
                $registro->cantidad_ingreso_notas = $request->input('cantidad_ingreso_notas',$registro->cantidad_ingreso_notas);
                $registro->save();


                if(!$registro)
                {
                    throw new \Exception("No fue posible editar el registro.");                    
                }
                else
                {
                    \DB::commit();
                    $this->records = $registro;
                    $this->message = 'El registro se edito correctamente.';
                    $this->result = true;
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($idgrado)
    {
        try 
        {
            \DB::beginTransaction();
            $id =  Hashids::decode($idgrado)[0];
            
            $registro = Grados::find($id);
            if($registro)
            {

                $ciclogrados = CicloGrados::where('grado_id',$id)->count();
                $ciclogradocargo = CicloGradoCargos::where('grado_id',$id)->count();

                if($ciclogrados <= 0 && $ciclogradocargo <= 0){
                    $registro->delete();
                    \DB::commit();
                    $this->message = 'Grado eliminado correctamente.';
                    $this->result = true;
                    $this->statusCode = 200;
                }else{                
                    \DB::rollback();
                    $this->message = 'No se puede eliminar este grado. Puede que este asignado en un ciclo o este asignado a algún pago.';
                    $this->result = false;
                    $this->statusCode = 200;
                }
            }
            else
            {
                \DB::rollback();
                $this->message = 'No existe el registro.';
                $this->result = true;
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

    public function getGrados(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $grados = Grados::select(
                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
                'id',
                'nombre',
                'nivel',
                'activo'
            )->get();

        $datatables =  Datatables::of($grados)
            ->addColumn('nivelparseado',function($grad){
                switch ($grad->nivel) {
                    case 1:
                        return "Pre Primaria";
                        break;
                    case 2 : 
                        return "Primaria";
                        break;
                    case 3 : 
                        return "Basico Matutino";
                        break;
                    case 4 :
                        return "Basico Vespertino";
                        break;
                    case 5 :
                        return "Diversificado Matutino";
                        break;
                    case 6 :
                        return "Diversificado Vespertino";
                        break;
                    case 7 : 
                        return "Basico Normal Fin De Semana";
                        break;
                    case 8 :
                        return "Diversificado Normal Fin De Semana";
                        break;
                    case 9 :
                        return "Basico Por Madurez Fin De Semana";
                        break;
                    case 10 : 
                        return "Diversificado Por Madurez Fin De Semana";
                        break;

                }
            })
            ->addColumn('visibilidad',function($grad){
                $id = Hashids::encode($grad->id);
                $columna = ($grad->activo == 1 ? '<a class="label label-success" data-idregistro="'.$id.'">Habilitado</a>' : '<a class="label label-warning" data-idregistro="'.$id.'">Inhabilitado</a>'); 
                return $columna;
            })
            ->addColumn('action', function($admin){
                $uuid = Hashids::encode($admin->id);
                $editar = '<a class="btn btn-info btn-editar" data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }




}