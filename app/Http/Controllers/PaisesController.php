<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Paises;

use App\Http\Requests\PaisesRequestStore;
use App\Http\Requests\PaisesRequestUpdate;

class PaisesController extends Controller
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
            $registros = Paises::all();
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
    public function store(PaisesRequestStore $request)
    {
       try
        {
            \DB::beginTransaction();

            $nuevoRegistro = new Paises();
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
            $registro = Paises::find($id);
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
    public function update(PaisesRequestUpdate $request, $id)
    {
       try
        {
            \DB::beginTransaction();
            $registro = Paises::find($id);
            if(empty($registro))
            {
                \DB::rollback();
                $this->result = false;
                $this->message = 'El registro no existe.';
                $this->statusCode = 422;
            }
            else
            {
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
            $registro = Paises::find($id);
            if(empty($registro))
            {
                \DB::rollback();
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 422;
            }
            else
            {
                $registro->delete();
                \DB::commit();
                $this->message = 'Registro eliminado correctamente.';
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
}