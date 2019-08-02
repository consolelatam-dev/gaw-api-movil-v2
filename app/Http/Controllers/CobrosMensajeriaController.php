<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CicloGrados;
use App\FichaInscripcionCargos;
use Hashids;
use App\User;
use Nexmo;
use Illuminate\Support\Facades\Session;
use App\Ciclos;
use Carbon\Carbon;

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
            $grados = CicloGrados::with('grado','seccion','fichas')->where('ciclo_id', $this->idCiclo())->get();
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
                                if($ficha->estudiante->manager() && $ficha->estudiante->manager()->telefonos){
                                    $tienetelefono = true;
                                    $phones = explode(",",$ficha->estudiante->manager()->telefonos);
                                    $botontelefono = '<button class="btn btn-success botoncambiarnumerotelefono" title="Editar datos del encargado"   value="'.Hashids::encode($ficha->estudiante->manager()->id).'">'.$phones[0].'</button>'; 

                                    $checkboxtienetelefono = '<label class="css-input css-checkbox css-checkbox-info">'.
                                   '<input type="checkbox"  disabled="" data-deuda="'.(int)$totalDeuda.'" class="agregarcontenidosdinamicos" data-idencargado="'.Hashids::encode($ficha->estudiante->manager()->id).'"><span></span>'.
                                    '</label>';
                                }else{
                                    if($ficha->estudiante->manager()){
                                        $botontelefono = '<button class="btn btn-danger botoncambiarnumerotelefono" title="Editar datos del encargado"  value="'.Hashids::encode($ficha->estudiante->manager()->id).'">N/T</button>'; 
                                    } else{
                                        $botontelefono = '<button class="btn btn-danger botoncambiarnumerotelefono disabled" title="Editar datos del encargado" value="null">N/T</button>'; 
                                    }
                                    $checkboxtienetelefono = '<span class="text-danger"><i class="fa fa-remove "></i></span>';
                                }
                                
                                array_push($array_fichas, array(
                                    'ficha_id' => $ficha->id,
                                    'estudiante' => $ficha->estudiante->nombre_completo,
                                    'encargado' => $ficha->estudiante->manager() ? $ficha->estudiante->manager()->nombre_completo : '',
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

    private function idCiclo(){
        if(Session()->has('ciclo') && Session()->get('ciclo')->id != null){
            return session()->get('ciclo')->id;
        }
        return $this->getCicloActual()->id;
    }

    private function getCicloActual(){
        return Ciclos::where('ciclo', Carbon::now()->format('Y'))->first();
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
