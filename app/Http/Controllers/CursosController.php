<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Cursos;
use App\DocenteCursos;
use App\Http\Requests\CursosRequestStore;
use App\Http\Requests\CursosRequestUpdate;

use Datatables;
use Hashids;
class CursosController extends Controller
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
            $registros = Cursos::all();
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
    public function store(CursosRequestStore $request)
    {
       try
        {
            \DB::beginTransaction();

            $nuevoRegistro = new Cursos();
            $nuevoRegistro->fill($request->all());
            $nuevoRegistro->save();

            if(!$nuevoRegistro)
            {
                throw new \Exception("No fue posible almacenar el registro.");                    
            }
            else
            {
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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try 
        {
            $registro = Cursos::find(Hashids::decode($id))[0];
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
    public function update(CursosRequestUpdate $request, $id)
    {
       try
        {
            \DB::beginTransaction();
            $registro = Cursos::find(Hashids::decode($id))[0];
            if(empty($registro))
            {
                \DB::rollback();
                $this->result = false;
                $this->message = 'El registro no existe.';
                $this->statusCode = 422;
            }
            else
            {
                $registro->nombre = $request->input('nombre', $registro->nombre);
                $registro->descripcion = $request->input('descripcion', $registro->descripcion);
                $registro->activo = $request->input('activo', $registro->activo);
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($idcurso)
    {
        try 
        {

            \DB::beginTransaction();
            $id = Hashids::decode($idcurso)[0];
            $registro = Cursos::find($id);
            if($registro){
                $docentecurso = DocenteCursos::where('curso_id',$id)->count();
                if($docentecurso<=0){
                    $registro->delete();
                    \DB::commit();
                    $this->message = 'Curso eliminado correctamente.';
                    $this->result = true;
                    $this->statusCode = 200;
                }else{
                    \DB::rollback();
                    $this->message = 'No se puede eliminar el curso " '.$registro->nombre.'" . Puede que ya este asignado a un docente y grado.';
                    $this->result = false;
                    $this->statusCode = 422;
                }
            }else{
                \DB::rollback();
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
        } 
        catch (\Exception $e) 
        {
            \DB::rollback();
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

    public function getCursos(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $cursos = Cursos::select(
                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
                'id',
                'nombre',
                'descripcion',
                'activo'
            )->get();

        $datatables =  Datatables::of($cursos)

            ->addColumn('visibilidad',function($curs){
                $id = Hashids::encode($curs->id);
                $columna = ($curs->activo == 1 ? '<a class="label label-success" data-idregistro="'.$id.'">Habilitado</a>' : '<a class="label label-warning" data-idregistro="'.$id.'">Desabilitado</a>'); 
                
                return $columna;
            })
            ->addColumn('action', function($curs){
                $uuid = Hashids::encode($curs->id);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }


    public function obtenerSesionDocenteCursos(Request $request, $id)
    {
        try 
        {
            if($request->session()->has('docentecursosensesion'))
            {
                $request->session()->forget('docentecursosensesion');
            }
            $ciclosgrado = Cursos::find(Hashids::decode($id))[0];
            
            if($ciclosgrado)
            {
              $datossesion =  array(
                        'id' => $id,
                        'nombre' => $ciclosgrado->nombre
                    );


                $request->session()->put('docentecursosensesion',$datossesion);
                
                if($request->session()->has('docentecursosensesion'))
                {
                    $this->message = "sesion iniciada correctamente";
                    $this->records = $request->session()->get('docentecursosensesion');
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




}