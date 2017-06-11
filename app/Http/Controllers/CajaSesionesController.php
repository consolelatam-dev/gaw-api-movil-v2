<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\AbrirCajaRequest;

use Illuminate\Support\Facades\Crypt;

use Auth;
use Carbon\Carbon;
use App\Cajas;
use App\CajaSesiones;
use App\User;
use Hashids;



class CajaSesionesController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 500;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($idsesion)
    {
        try 
        {
            $id = Hashids::decode($idsesion)[0];
            $registro = CajaSesiones::find($id);
            if(empty($registro))
            {
                $this->message = 'No existe el registro.';
                $this->result = false;
                $this->statusCode = 200;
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
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function abrirCaja(AbrirCajaRequest $request)
    {
       try
        {
            \DB::beginTransaction();
            if(Auth::user()->role > 0 && Auth::user()->role < 3)
            {
                $cajero = Cajas::where('user_id', Auth::user()->id)->first();
                if(empty($cajero))
                {
                    \DB::rollback();
                    $this->message = "Usted no tiene autorización para abrir caja.";
                    $this->result = false;
                    $this->statusCode = 200;
                }
                else if($cajero->estado == 2)
                {
                    \DB::rollback();
                    $this->message = "Se le ha desactivado su caja, contacte con el administrador.";
                    $this->result = false;
                    $this->statusCode = 200; 
                }
                else
                {
                    $clave = Crypt::decrypt($cajero->clave);
                    if($request->codigo == $cajero->codigo && $request->clave == $clave )
                    {
                        if($cajero->estado == 1)
                        {
                            $sesionactiva = CajaSesiones::find($cajero->sesion_activa);
                            $sesionactiva->cantidad_accesos = $sesionactiva->cantidad_accesos + 1;
                            $sesionactiva->ip_abrio = \Request::ip();
                            $sesionactiva->estado = 2;
                            $sesionactiva->save();

                            $cajero = User::where('role','<',3)->with('caja')->find(Auth::user()->id);
                            session()->put('cajero',$cajero);

                            \DB::commit();
                            $this->records = $cajero;
                            $this->message = "Bienvenid@ de nuevo, ".Auth::user()->first_name;
                            $this->result = true;
                            $this->statusCode = 200;
                        }
                        else if($cajero->estado == 0)
                        {
                            $cajasesion = new CajaSesiones();
                            $cajasesion->caja_user_id = Auth::user()->id;
                            $cajasesion->efectivo_abrio = empty($request->efectivo_abrio) ? 0 : $request->efectivo_abrio;
                            $cajasesion->observaciones_abrio = $request->input("observaciones_abrio","");
                            $cajasesion->fecha_hora_abrio = Carbon::now();
                            $cajasesion->cantidad_accesos = 1;
                            $cajasesion->ip_abrio = \Request::ip();
                            $cajasesion->estado = 2;
                            $cajasesion->save();

                            $cajero->sesion_activa = $cajasesion->id;
                            $cajero->estado = 1;
                            $cajero->save();

                            $cajero = User::where('role','<',3)->with('caja')->find(Auth::user()->id);
                            session()->put('cajero',$cajero);

                            \DB::commit();
                            $this->records = $cajero;
                            $this->message = "Bienvenid@, ".Auth::user()->first_name;
                            $this->result = true;
                            $this->statusCode = 200;
                        }
                    }
                    else
                    {
                        \DB::rollback();
                        $this->message = "Sus credenciales no son correctas.";
                        $this->result = false;
                        $this->statusCode = 200;
                    }
                }
            }
            else
            {
                \DB::rollback();
                $this->message = "Solo administradores y secretarias tiene autorizado abrir caja.";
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

    public function hibernarSesionCaja()
    {
        try
        {
            if(session()->exists('cajero'))
            {
                $sesion = CajaSesiones::where('id', session()->get('cajero')->caja->sesion_activa)->first();

                \DB::beginTransaction();

                $sesion->estado = 1;
                $sesion->save();

                $cajero = User::where('role','<',3)->with('caja')->find(Auth::user()->id);
                session()->put('cajero',$cajero);

                \DB::commit();
                $this->records = $sesion;
                $this->message = "Cerro sesión exitosamente.";
                $this->result = true;
                $this->statusCode = 200;

            }
            else
            {
                \DB::rollback();
                $this->message = "No tiene una sesion disponible.";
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
}
