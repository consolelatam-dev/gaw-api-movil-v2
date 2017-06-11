<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Municipios;

use App\Http\Requests\MunicipiosRequestStore;
use App\Http\Requests\MunicipiosRequestUpdate;
use Datatables;
use Hashids;
use App\User;

class MunicipiosController extends Controller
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
            $registros = Municipios::all();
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
    public function store(MunicipiosRequestStore $request)
    {
       try
        {
            \DB::beginTransaction();

            $nuevoRegistro = new Municipios();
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
            $registro = Municipios::find(Hashids::decode($id)[0]);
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
    public function update(MunicipiosRequestUpdate $request, $id)
    {
       try
        {
            \DB::beginTransaction();
            $registro = Municipios::find(Hashids::decode($id)[0]);
            if(!($registro))
            {
                \DB::rollback();
                $this->result = false;
                $this->message = 'El registro no existe.';
                $this->statusCode = 422;
            }
            else
            {
                $registro->departamento_id = $request->input('departamento_id', $registro->departamento_id);
                $registro->descripcion = $request->input('descripcion', $registro->descripcion);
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
    public function destroy($id)
    {
        try 
        {
            \DB::beginTransaction();
            $registro = Municipios::find(Hashids::decode($id)[0]);
            if(empty($registro))
            {
                \DB::rollback();
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 200;
            }
            else
            {
                $usuarios = User::where('municipio_id',$registro->id)->get();
                if(count($usuarios) > 0)
                {
                    \DB::rollback();
                    $this->message = 'No se puede eliminar, tiene usuarios  registrados con este municipio.';
                    $this->result = false;
                    $this->statusCode = 200;       
                }else{
                    $registro->delete();
                    \DB::commit();
                    $this->message = 'Registro eliminado correctamente.';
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

    public function getMunicipios(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        $seccones = Municipios::select(
                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
                'id',
                'departamento_id',
                'descripcion'
            )->get();

        $datatables =  Datatables::of($seccones)
            ->addColumn('action', function($admin){
                $uuid = Hashids::encode($admin->id);
                $editar = '<a class="btn btn-info push-5-r push-10 btn-editar"   data-idregistro="'.$uuid.'"><i class="fa fa-pencil"></i></a>';
                $eliminar = '<a class="btn btn-danger push-5-r push-10 btn-eliminar" href="#modal-eliminar" data-toggle="modal" data-idregistro="'.$uuid.'"><i class="fa fa-times"></i></a>';
                return $editar." ".$eliminar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
        }
        return $datatables->make(true);
    }

    
}