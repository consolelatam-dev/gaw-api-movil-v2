<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\CajasRequestStore;

use Illuminate\Support\Facades\Crypt;

use Auth;
use App\Cajas;
use App\User;
use App\CajaSesiones;
use App\Recibos;
use App\Mail\CajaUsuario as CajaEmail;
use Mail;
use Carbon\Carbon;
use Datatables;
use Hashids;
use App\PrintTransacciones;



class CajasController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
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
    public function store(CajasRequestStore $request)
    {
       try
        {
            \DB::beginTransaction();

            if(Auth::user()->role == 1)
            {
                $user_id = Hashids::decode($request->user_id)[0];
                $usuario = User::find($user_id);
                if(empty($usuario))
                {
                    throw new \Exception("No existe el usuario.");                  
                }
                else if($usuario->role < 1 || $usuario->role > 2)
                {
                    throw new \Exception("Solo los administradores y secretarias se les puede asignar caja");                 
                }
                else
                {
                    $codigo = strtoupper(str_random(6));
                    $clave = str_random(6);

                    $data = [
                        'codigo' => $codigo,
                        'clave' => $clave
                    ];

                    Mail::to($usuario->email, $usuario->first_name)
                    ->send(new CajaEmail($data));

                    $caja = new Cajas();
                    $caja->user_id = $usuario->id;
                    $caja->autorizado_por = Auth::user()->id;
                    $caja->codigo = $codigo;
                    $caja->clave = Crypt::encrypt($clave);
                    $caja->estado = 0;
                    $caja->save();
                    \DB::commit();
                    $this->records = $caja;
                    $this->message = "La caja se asignó correctamente.";
                    $this->result = true;
                    $this->statusCode = 200;
                }
            }
            else
            {
                \DB::rollback();
                $this->message = 'Usted no es administrador no puede autorizar caja al usuario.';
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

    /**
     * Restore Password caja a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function restaurarClave($user_id)
    {
       try
        {
            \DB::beginTransaction();

            if(Auth::user()->role < 3)
            {
                $id = Hashids::decode($user_id)[0];

                $usuario = User::find($id);
                $caja = Cajas::find($id);

                $clave = str_random(6);

                $data = [
                    'codigo' => $caja->codigo,
                    'clave' => $clave
                ];

                Mail::to($usuario->email, $usuario->first_name)
                ->send(new CajaEmail($data));

                $caja->clave = Crypt::encrypt($clave);
                $caja->save();
                \DB::commit();
                $this->records = $caja;
                $this->message = "Restauro clave de caja correctamente.";
                $this->result = true;
                $this->statusCode = 200;
            }
            else
            {
                \DB::rollback();
                $this->message = 'Usted no es administrador no puede restaurar la clave de caja del usuario.';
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



    /**
     * Activar Desactivar caja a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function activarDesativarCaja($user_id)
    {
       try
        {
            $id = Hashids::decode($user_id)[0];
            \DB::beginTransaction();

            if(Auth::user()->role < 3)
            {
                //$caja = Cajas::find($id);
                $caja = Cajas::where('user_id',$id)->first();
                if($caja->estado == 0)
                {
                    $caja->estado = 2;
                    $caja->save();
                    \DB::commit();
                    $this->records = $caja;
                    $this->message = "Se dio de baja la caja al usuario.";
                    $this->result = true;
                    $this->statusCode = 200;
                    
                }  
                else if($caja->estado == 1) 
                {
                    \DB::rollback();
                    $this->message = "La caja esta abierta para dar de baja al usuario debera hacer el corte de caja.";
                    $this->result = false;
                    $this->statusCode = 200;
                }
                else if($caja->estado == 2)
                {
                    $caja->estado = 0;
                    $caja->save();
                    \DB::commit();
                    $this->records = $caja;
                    $this->message = "Se le activo de nuevo la caja al usuario.";
                    $this->result = true;
                    $this->statusCode = 200;
                }
            }
            else
            {
                \DB::rollback();
                $this->message = 'Usted no es administrador no puede restaurar la clave de caja del usuario.';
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


    public function cerrarCaja(Request $request, $user_id)
    {
       try
        {
            \DB::beginTransaction();

            if(Auth::user()->role < 3)
            {
                $id = Hashids::decode($user_id)[0];
                $caja = Cajas::find($id);
                //$caja = Cajas::where('user_id',$id)->first();

                $sesion = CajaSesiones::find($caja->sesion_activa);

                if($sesion)
                {
                    $sesion->observaciones_cerro = $request->input('observaciones_cerro', "");
                    $sesion->fecha_hora_cerro = Carbon::now();
                    $sesion->diferencia = $sesion->efectivo_cerro - $sesion->efectivo_abrio;
                    $sesion->ip_cerro =  $request->input("ip_cerro","");//\Request::ip();
                    $sesion->latitud_cerro = $request->input("latitud_cerro","");
                    $sesion->longitud_cerro = $request->input("longitud_cerro","");
                    $sesion->estado = 3;
                    $sesion->save();

                    $caja->sesion_activa = 0;
                    $caja->estado = 0;
                    $caja->save();


                    session()->forget('cajero');
                
                    
                    $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
                    $arreglorecibos = Recibos::with('detalle','estudiante')->where('caja_sesion_id',$sesion->id)->orderBy('created_at','desc')->get();


                    if(!empty($request->imprimirrecibos)){
                        if(count($arreglorecibos) > 0){
                            foreach ($arreglorecibos as $key => $value) {
                                $updatedStatus = PrintTransacciones::where('cod_transaccion',$value->id)->first();
                                if($updatedStatus){
                                    $updatedStatus->update([
                                        'estado' => 1
                                    ]);
                                }
                            }

                        }
                    }
                    
                

                    $cajasesion = array(
                        'sessionappconnect' => env('APP_CLIENT').'_'.Hashids::encode($sesion->id),
                        'cantidad_accesos' => $sesion->cantidad_accesos,
                        'diferencia' =>     (!is_null($sesion->diferencia) ? $moneda->formatCurrency($sesion->diferencia, 'GTQ') : $moneda->formatCurrency(0,'GTQ')),
                        'efectivo_abrio' => (!is_null($sesion->efectivo_abrio) ? $moneda->formatCurrency($sesion->efectivo_abrio, 'GTQ') : $moneda->formatCurrency(0, 'GTQ')),
                        'efectivo_cerro' => (!is_null($sesion->efectivo_cerro) ? $moneda->formatCurrency($sesion->efectivo_cerro, 'GTQ') : $moneda->formatCurrency(0, 'GTQ')), 
                        'estado' => $sesion->estado,
                        'fecha_hora_abrio' => Carbon::createFromFormat('Y-m-d H:i:s', $sesion->fecha_hora_abrio)->toDateTimeString(),
                        'fecha_hora_cerro' => (!is_null($sesion->fecha_hora_cerro) ? Carbon::createFromFormat('Y-m-d H:i:s', $sesion->fecha_hora_cerro)->toDateTimeString() : ''), 
                        'no_transacciones' => $sesion->no_transacciones,
                        'observaciones_abrio' => $sesion->observaciones_abrio,
                        'observaciones_cerro' => $sesion->observaciones_cerro,
                        'recibos' => $arreglorecibos
                    );

                    \DB::commit();
                    $this->records = $cajasesion;
                    $this->message = "La Caja se cerro correctamente.";
                    $this->result = true;
                    $this->statusCode = 200;   
                }
                else
                {
                    \DB::rollback();
                    $this->message = 'No existe caja activa .';
                    $this->result = false;
                    $this->statusCode = 200;
                }
            }
            else
            {
                \DB::rollback();
                $this->message = 'Usted no es administrador no puede restaurar la clave de caja del usuario.';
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


    public function cierreCajas()
    {
       try
        {
            \DB::beginTransaction();

            if(Auth::user()->role == 1)
            {
                $se_cerraron_las_cajas = false;
                $cajas = Cajas::whereRaw('sesion_activa > 0 AND estado = 1')->get();
                
                if(count($cajas)> 0)                    
                {
                    foreach ($cajas as $key => $caja) 
                    {
                        $sesion = CajaSesiones::find($caja->sesion_activa);
                        $sesion->observaciones_cerro = "Cerrado por el administrador - todas las cajas";
                        $sesion->fecha_hora_cerro = Carbon::now();
                        $sesion->diferencia = $sesion->efectivo_cerro - $sesion->efectivo_abrio;
                        $sesion->ip_cerro = \Request::ip();
                        $sesion->estado = 3;
                        $sesion->save();

                        $caja->sesion_activa = 0;
                        $caja->estado = 0;
                        $caja->save();   


                        if($caja)
                            $se_cerraron_las_cajas = true;
                    }

                    if($se_cerraron_las_cajas)
                    {
                        \DB::commit();
                        $this->message = "Las Cajas se cerraron correctamente.";
                        $this->result = true;
                        $this->statusCode = 200;
                    }
                    else
                    {
                        \DB::rollback();
                        $this->message = "Ocurrio un error cerrando las cajas.";
                        $this->result = false;
                        $this->statusCode = 200;
                    }
                }
                else
                {
                    \DB::rollback();
                    $this->message = "No hay cajas abiertas.";
                    $this->result = false;
                    $this->statusCode = 200; 
                }
            }
            else
            {
                \DB::rollback();
                $this->message = 'Solo el Administrador puede hacer el cierre/corte de caja.';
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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

    public function getCajas(Request $request)
    {
        \DB::statement(\DB::raw('set @rownum=0'));
        
        $cajas = Cajas::with('cajero','asigno')->select()->get();
        
        return Datatables::of($cajas)
        ->addColumn('nombre_completo',function($caja){ 
            return (!empty($caja->cajero) ? $caja->cajero->nombre_completo : ' ');
        })
        ->addColumn('nombre_completoautorizo',function($caja){ 
                return (!empty($caja->asigno->first_name) ? $caja->asigno->nombre_completo : ' ');
        })
        ->addColumn('estado',function($caja){
            $estado = '';
            switch($caja->estado)
            {
                case 0:
                    $estado = '<label class="label label-info">Cerrada</label>';
                break;
                case 1:
                    $estado  = '<label class="label label-success">Activa</label>';
                break;
                case 2:
                     $estado = '<label class="label label-danger">Inactiva</label>';
            }
            return $estado;
        })
        ->addColumn('fecha_autorizacion', function($caja){
            return Carbon::createFromFormat('Y-m-d H:i:s', $caja->created_at)->format('d-m-Y H:i:s');
        })
        ->addColumn('acciones',function($caja){
            $manejarestado = '';
           switch($caja->estado)
           {
                case 0:
                    $manejarestado = '<a class="btn btn-warning push-5-r push-10 btn-activarodesactivarcaja" title="Desahabilitar Caja" data-estado="0" data-user_id="'.Hashids::encode($caja->user_id).'" data-><i class="fa fa-eye"></i></a>';
                break;
                case 1:
                    $manejarestado = '<a class="btn btn-warning push-5-r push-10 disabled" data-><i class="fa fa-eye"></i></a>';
                break;
                case 2:
                    $manejarestado = '<a class="btn btn-success push-5-r push-10 btn-activarodesactivarcaja" title="Habilitar Caja" data-estado="2" data-user_id="'.Hashids::encode($caja->user_id).'"><i class="fa fa-eye-slash"></i></a>';
                break;
           }
           
            $restaurarclave = '<a class="btn btn-info push-5-r push-10 btn-restaurarclavecajero" title="Restaurar clave" data-user_id="'.Hashids::encode($caja->user_id).'"><i class="si si-key"></i></a>';
           return  $manejarestado .  ' ' .$restaurarclave;
        })
        ->addColumn('detalle', function($caja){
            $detalle = '<a class="btn btn-info push-5-r push-10 btn-detalle" title="Sesiones de caja" data-url="paginate/getsesionescaja/'.$caja->user_id.'" data-user_id="'.$caja->user_id.'"><i class="fa fa-chevron-circle-down"></i></a>';
            return $detalle;
        })
        ->make(true);

    }

    public function getSesion($id)
    {
        $sesiones = CajaSesiones::where('caja_user_id', $id)
            ->orderBy('id','DESC')
            ->get();

        return Datatables::of($sesiones)
        ->addColumn('fecha_inicio_sesion', function($sesion){
            return Carbon::createFromFormat('Y-m-d H:i:s', $sesion->fecha_hora_abrio)->format('d-m-Y H:i:s');
        })
        ->addColumn('estado',function($sesion){
            switch ($sesion->estado) {
                case 1:
                        $estado = '<label class="label label-warning">Hibernado</label>';
                    break;
                case 2 :
                        $estado = '<label class="label label-success">Disponible</label>';
                    break;
                case 3 :
                        $estado = '<label class="label label-danger">Cierre</label>';
                    break;
            }
            return $estado;
        })
        ->addColumn('acciones',function($sesion){
            // if($sesion->estado != 3)
                //$cerrar_caja  = '<a class="btn btn-xs btn-success btn-cerrarcajaporsesion" data-user_id="'.Hashids::encode($sesion->caja_user_id).'"><i class="si si-lock"></i></a>';
           // else
             //   $cerrar_caja  = '<a class="btn btn-xs btn-success disabled" ><i class="si si-lock"></i></a>';
            $informacion_sesion = '<a class="btn btn-primary push-5-r push-10 btn-verrecibossesion" title="Información de la sesión" data-user_id="'.Hashids::encode($sesion->id).'"><i class="si si-info"></i></a>';
            return  $informacion_sesion;
        })    
        ->make(true);
    }

    
    public function estadoCaja()
    {
        return Cajas::where('user_id',Auth::user()->id)->first();
    }


    public function ObtenerInformacionCajaDeUsuario()
    {
            
       try
        {
               $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
               $cajero = User::where('role','<',3)->with('caja')->find(Auth::user()->id);
               if($cajero)
               {
                   $arreglousuario =  array('nombre_completo' => $cajero->nombre_completo,
                                            'email' => $cajero->email,
                                            'telefonos' => $cajero->telefonos,
                                            'genero' => $cajero->genero,
                                            'id' => Hashids::encode($cajero->id));

                   $arreglorecibos = Recibos::with('detalle','estudiante')->where('caja_sesion_id',$cajero->caja->sesion->id)->orderBy('created_at','desc')->get();

                        
                   $arreglosesion = array('cantidadaccesos' => $cajero->caja->sesion->cantidad_accesos,
                                          'fechahorainiciosesion' => $cajero->caja->sesion->fecha_hora_abrio,
                                          'numerotransacciones' => $cajero->caja->sesion->no_transacciones,
                                          'efectivoabrio' => $moneda->formatCurrency($cajero->caja->sesion->efectivo_abrio,"GTQ"),
                                          'efectivocerro' => $moneda->formatCurrency($cajero->caja->sesion->efectivo_cerro,"GTQ"),
                                          'recibos' => $arreglorecibos);
                    $arreglocaja = array('codigo' => $cajero->caja->codigo,'sesionactiva' => $arreglosesion);
                    $arreglofinal = array('usuario' => $arreglousuario,
                                      'caja' => $arreglocaja);


                    $this->message = "Se consulto correctamente";
                    $this->result = true;
                    $this->records = $arreglofinal;   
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


    public function ConsultarTodosLosCajeros()
    {

       try
        {
            
            $cajas = Cajas::with('cajero')->get();

            if($cajas->count() > 0){   
                
                $arreglocajeros = array();

                foreach ($cajas as $key => $value) {
                    array_push($arreglocajeros,array(
                            'id' => Hashids::encode($value->cajero->id),
                            'nombre_completo' => $value->cajero->first_name ." ".$value->cajero->last_name
                        ));
                }
                if(count($arreglocajeros) > 0)
                {
                    $this->message = "Cajeros obtenidos correctamente";
                    $this->result = true;
                    $this->statusCode = 200;
                    $this->records = $arreglocajeros;    
                }
                else
                {
                    $this->message = 'No se obtuvo ningun registro';
                    $this->result = false;
                    $this->statusCode = 200;       
                }

            }
            else{
                $this->message = 'No eixsten cajas';
                $this->result = false;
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

    public function cambiarClave(Request $request)
    {
       try
        {
            \DB::beginTransaction();

            if(Auth::user()->role < 3)
            {
                $cajero = Cajas::find(Auth::user()->id);

                $clave_actual = Crypt::decrypt($cajero->clave);

                if($clave_actual == $request->clavevieja && $cajero->estado < 2 )
                {

                    $cajero->clave = Crypt::encrypt($request->clavenueva);
                    $cajero->save();

                    $sesion = CajaSesiones::where('id', session()->get('cajero')->caja->sesion_activa)->first();
                    $sesion->estado = 1;
                    $sesion->save();

                    $cajero = User::where('role','<',3)->with('caja')->find(Auth::user()->id);
                    session()->put('cajero',$cajero);

                    \DB::commit();
                    $this->records = $cajero;
                    $this->message = "Se cambio correctamente su clave.";
                    $this->result = true;
                    $this->statusCode = 200;
                }
                else
                {
                    throw new \Exception("La clave actual es incorrecta");
                }
            }
            else
            {
                throw new \Exception("Usted no tiene permisos para cambiar la clave del cajero.");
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
