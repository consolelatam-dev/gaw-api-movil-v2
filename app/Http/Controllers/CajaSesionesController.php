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


use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;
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

            $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
            
            $id = Hashids::decode($idsesion)[0];
            $registro = CajaSesiones::find($id);
            if(empty($registro))
            {   
                $this->result = false;
                $this->message = 'No existe el registro.';
                $this->statusCode = 200;
            }
            else
            {
                $cajasesion = array(
                    'id' => $registro->id,
                    'backup_abrio' => $registro->backup_abrio,
                    'backup_cerro' => $registro->backup_cerro,
                    'caja_user_id' => $registro->caja_user_id,
                    'cantidad_accesos' => $registro->cantidad_accesos,
                    'created_at' => Carbon::createFromFormat('Y-m-d H:i:s', $registro->created_at)->toDateTimeString(),
                    'updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $registro->updated_at)->toDateTimeString(),
                    'diferencia' =>     (!is_null($registro->diferencia) ? $moneda->formatCurrency($registro->diferencia, 'GTQ') : $moneda->formatCurrency(0,'GTQ')),
                    'efectivo_abrio' => (!is_null($registro->efectivo_abrio) ? $moneda->formatCurrency($registro->efectivo_abrio, 'GTQ') : $moneda->formatCurrency(0, 'GTQ')),
                    'efectivo_cerro' => (!is_null($registro->efectivo_cerro) ? $moneda->formatCurrency($registro->efectivo_cerro, 'GTQ') : $moneda->formatCurrency(0, 'GTQ')), 
                    'estado' => $registro->estado,
                    'fecha_hora_abrio' => Carbon::createFromFormat('Y-m-d H:i:s', $registro->fecha_hora_abrio)->toDateTimeString(),
                    'fecha_hora_cerro' => (!is_null($registro->fecha_hora_cerro) ? Carbon::createFromFormat('Y-m-d H:i:s', $registro->fecha_hora_cerro)->toDateTimeString() : ''), 
                    'ip_abrio' => $registro->ip_abrio,
                    'ip_cerro' => $registro->ip_cerro,
                    'latitud_abrio' => $registro->latitud_abrio,
                    'latitud_cerro' => $registro->latitud_cerro,
                    'longitud_abrio' => $registro->longitud_abrio,
                    'longitud_cerro' => $registro->longitud_cerro,
                    'no_transacciones' => $registro->no_transacciones,
                    'observaciones_abrio' => $registro->observaciones_abrio,
                    'observaciones_cerro' => $registro->observaciones_cerro,
                );
                 $this->result = true;
                 $this->message = 'Consulta satisfactoria.';
                 $this->records = $cajasesion;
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
                            $cajasesion->ip_abrio =  $request->input("ip_abrio","");//\Request::ip();
                            $cajasesion->latitud_abrio = $request->input("latitud_abrio","");
                            $cajasesion->longitud_abrio = $request->input("longitud_abrio","");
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


    public function paginateSesionesPorCajero(Request $request){
        try {
            
                $sesiones = CajaSesiones::where('caja_user_id',$request->user()->id)
                                         ->orderBy('id','desc')
                                         ->select(['id','fecha_hora_abrio','fecha_hora_cerro','no_transacciones','estado'])
                                         ->get();

                $arr_return = $this->PaginarColecciones($request,collect($sesiones)->toArray());
                if(count($arr_return) > 0){
                    $this->result = true;
                    $this->message = "Sesiones consultadas con exito !";
                    $this->records = $arr_return;
                    $this->statusCode = 200;
                }else{
                    $this->result = false;
                    $this->message = "No se pudo consultar las sesiones !";
                }
        } catch (\Exception $e) {
            $this->result = false;
            $this->message = env('APP_DEBUG') ?  $e->getMessage() : 'Ocurrio un error' ;
            $this->statusCode = 200;
        }
        finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];

            return response()->json($response,$this->statusCode);
        }

    }



    public function PaginarColecciones($request,$colleccion){
        $page =  (!empty($request['page']) ? $request['page'] : 1);
        $perPage = 10; //numero de pagina
        $offset = ($page * $perPage) - $perPage; 

        return new LengthAwarePaginator(
            array_slice($colleccion, $offset, $perPage, true), 
            count($colleccion),
            $perPage, 
            $page, 
            ['path' => $request->url(), 'query' => $request->query()] 
        );
    }
}
