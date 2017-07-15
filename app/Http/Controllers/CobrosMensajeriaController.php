<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CicloGrados;
use App\FichaInscripcionCargos;
use Hashids;
use App\User;
use Nexmo;
class CobrosMensajeriaController extends Controller
{
	protected $result = false;
	protected $message = "";
	protected $records = array();
	protected $statusCode = 200;
    public function ConsultarAlumnosDeudoresPorMesPago(Request $request){
    	try
    	{ 
            $array_fichas = array();
            $grados = CicloGrados::with('grado','seccion','fichas')->where('ciclo_id', 1)->get();
            foreach ($grados as $grado) {
                if(count($grado->fichas) > 0){
                    foreach ($grado->fichas as $key => $ficha) {
                       if($ficha->estado == 1){ 
                            $totalDeuda = 0;
                            $cantidaddepagos = 0;
                            $verificaridebepago = FichaInscripcionCargos::with('cargo_grado','cargo')->where('ficha_inscripcion_id',$ficha->id)->where('estado',0)->get();
                            if(count($verificaridebepago) > 0){
                                foreach ($verificaridebepago as $key => $pago) {
                                    $pagocargo = (!empty($pago->cargo_grado) ? $pago->cargo_grado->cargo : $pago->cargo);
                                    if($pagocargo->mes_pago <= $request->meslimite){
                                        $totalDeuda += (int)$pago->monto;
                                        $cantidaddepagos++;
                                    }
                                }
                            }
                            if($totalDeuda >0){
                                $botontelefono = '';
                                $tienetelefono = false;
                                if(!empty($ficha->estudiante->encargado) && !empty($ficha->estudiante->encargado->telefonos)){
                                    $tienetelefono = true;
                                    //data-encargado="'.utf8_encode(json_encode(array('nombre' => (!empty($ficha->estudiante->encargado) ? $ficha->estudiante->encargado->nombrecompleto : 'N/T')))).'"
                                    $botontelefono = '<button class="btn btn-success col-lg-12 botoncambiarnumerotelefono"   value="'.Hashids::encode($ficha->estudiante->encargado->id).'">'.$ficha->estudiante->encargado->telefonos.'</button>'; 

                                    $checkboxtienetelefono = '<label class="css-input css-checkbox css-checkbox-info">'.
                                   '<input type="checkbox"  disabled="" data-deuda="'.(int)$totalDeuda.'" class="agregarcontenidosdinamicos" data-idencargado="'.Hashids::encode($ficha->estudiante->encargado->id).'"><span></span>'.
                                    '</label>';
                                }else{
                                    if(!empty($ficha->estudiante->encargado))
                                    $botontelefono = '<button class="btn btn-danger col-lg-12 botoncambiarnumerotelefono"  value="'.Hashids::encode($ficha->estudiante->encargado->id).'">N/T</button>'; 
                                    else
                                        $botontelefono = '<button class="btn btn-danger col-lg-12 botoncambiarnumerotelefono disabled"  value="null">N/T</button>'; 
                                    
                                    $checkboxtienetelefono = '<span class="text-danger"><i class="fa fa-remove "></i></span>';
                                }
                                $telefono_encargado = (!empty($ficha->estudiante->encargado) ? $ficha->estudiante->telefonos : 'N/T');
                                array_push($array_fichas, array(
                                    'ficha_id' => $ficha->id,
                                    'estudiante' => $ficha->estudiante->nombrecompleto,
                                    'encargado' => (!empty($ficha->estudiante->encargado) ? $ficha->estudiante->encargado->nombrecompleto : "N/T"),
                                    'tiene_telefono' => $tienetelefono,
                                    'telefono_encargado' =>$botontelefono,
                                    'checkbox_seleccionar' => $checkboxtienetelefono,
                                    'total_deuda' => (int)$totalDeuda
                                ));
                            }
                        }
                    }
                }   
                
            }
            if(count($array_fichas) > 0){
                $coll = collect($array_fichas)->sortByDesc('total_deuda');
                $this->result = true;
                $this->message ="se consultaron correctamente";
                $this->records = $coll->values()->all();
            }else{
                $this->result = false;
                $this->message ="No se encontraron registros";
            }
    	}	
    	catch(\Exception $e)
    	{
    		$this->result = false;
    		$this->message = env('APP_DEBUG') ? $e->getMessage() : "Ocurrio un error!";
    	}
    	finally
    	{
    		$response = [
    			'result' => $this->result,
    			'message' => $this->message,
    			'records' => $this->records
    		];
    		return response()->json($response,$this->statusCode);
    	}
    }

    public function EnviarMensajesAEncargados(Request $request){

        try
        {
            \DB::beginTransaction();
            $destinatarios = json_decode($request->destinatarios,true);
            $array_enviados = array();
            foreach ($destinatarios as $key => $value) {
                $usuario = User::find(Hashids::decode($value['ididencargado'])[0]);
                if($usuario){
                    $sendmessage =  Nexmo::message()->send([
                        'to' => '502'.$usuario->telefonos,
                        'from' => session()->get('datosestablecimiento')['piepagina'],
                        'text' => 'Saludos,'.session()->get('datosestablecimiento')['piepagina'].' informa que tiene pendiente de pago Q.'.$value['deuda'].' , por concepto de colegiatura.'
                    ]);
                     if($sendmessage)
                    {
                        array_push($array_enviados,array('to' => $sendmessage['to'],'message-id' => $sendmessage['message-id'],'status' => $sendmessage['status']));
                    }
                }
            }
            if(count($array_enviados) > 0){
                \DB::commit();
                $this->result = true;
                $this->message ="Se enviaron correctamente los mensajes.";
                $this->records = $array_enviados;
            }else{
                \DB::rollback();
                $this->result = false;
                $this->message = " No se enviaron correctamente los mensajes.";
            }
        }
        catch(\Exception $e)
        {
            \DB::rollback();
            $this->result = false;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->statusCode = 200;
 
        }
        finally
        {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response,$this->statusCode);

        }       
    }
}
