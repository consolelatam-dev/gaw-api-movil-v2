<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Faltas;
use App\FaltaDetalles;
use App\FichaInscripciones;
use App\User;
use App\Ciclos;
use App\CicloGrados;
use App\DocenteCursos;
use App\UserParents;
use Auth;
use Carbon\Carbon;
use Validator;

use Hashids;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Exception;

class ApiMovilController extends Controller
{
	private $message = '';
	private $result = false;
	private $records = array();
	private $statusCode = 200;
    private $descripcion = "";
    private $strategy;

    private function getStrategy($userId, $role)
    {
        switch ($role) {
            case 1:
                # admin...
                return true;
                break;
            case 3:
                # teacher...
                $cycles = CicloGrados::where('ciclo_id', Ciclos::currentCycle()->id)->pluck('id');
                $courses = DocenteCursos::where('user_id', $userId)
                    ->whereIn('ciclo_grado_id', $cycles)
                    ->get();
                
                if (count($courses) == 0) {
                    throw new Exception("El docente no tiene asignado cursos en este ciclo, acceso denegado", 1);
                }
                return $courses;
                break;
            case 5:
                # student...
                $cycles = CicloGrados::fromCurrentCycle()->pluck('id');
                $inscription = FichaInscripciones::where('estudiante_id', $userId)
                    ->whereIn('ciclo_grado_id', $cycles)->get();
                if (count($inscription) == 0) {
                    throw new Exception("El alumno no está inscrito en este ciclo");
                }
                return $inscription;
                break;
            case 6:
                # parent...
                $relations = UserParents::where('parent_id', $userId)->pluck('user_id');
                $childs = User::whereIn('id', $relations)->get();
                if (count($childs) == 0) {
                    throw new Exception('El encargado no tiene alumnos inscritos');
                }
                return $childs;
                break;
            default:
                return false;
                break;
        }
    }

	public function login(Request $request)
	{

        $version = $request->version;
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required',
            //'token' => 'required',
        ]);
        if(!($validator->fails())) {
            $email = $request->input('email');
            $password = $request->input('password');        
            $token = $request->input('token');
            if(Auth::attempt(['email' => $email, 'password' => $password]))
            {   
                $useredit = User::find(Auth::user()->id);
                $useredit->token = $token;
                $useredit->save();

                try {
                    $this->strategy = $this->getStrategy($useredit->id, $useredit->role);
                    $this->message = 'Autenticado Exitosamente';
                    $this->result = true;                    
                } catch (Exception $ex) {
                    $this->strategy = [];
                    $this->message = $ex->getMessage();                    
                    $this->result = false;
                } finally {
                    $this->statusCode = 200;
                    $this->records = $useredit;
                }

                $response =
                [
                    'result'    =>  $this->result,
                    'message'   =>  $this->message,
                    'records'   =>  $this->records,
                    'strategy'  =>  $this->strategy
                ];

                return response()->json($response, $this->statusCode);
            }
            else
            {
                $this->message  = 'Datos Incorrectos';
                $this->result   = false;
                $statusCode     = 200;

                $response =
                [
                    'result'    =>  $this->result,
                    'message'   =>  $this->message,
                    'records'   =>  (object) array()
                ];

                return response()->json($response, $statusCode);             
            }
        }
        else
        {
            $this->message = implode(', ', $validator->errors()->all());
            $this->result = false;
            $statusCode = 200;


            $response =
            [
                'result'    =>  $this->result,
                'message'   =>  $this->message,
                'records'   =>  (object) array()
            ];

            return response()->json($response, $statusCode);  
        }
	}

    public function logout(Request $request)
    {
        try
        {
            $validator = Validator::make($request->all(),[
                'id' => 'required',
            ]);
            if(!($validator->fails())) {

                \DB::beginTransaction();
                $user = User::find($request->id);
                if($user)
                {
                    $user->token = NULL;
                    $user->save();

                    \DB::commit();
                    $this->result   = true;   
                    $this->message  = 'Cerro sesión exitosamente';
                    $this->statusCode = 200;
                }
                else
                {
                    \DB::rollback();
                    $this->result = false;
                    $this->message = "No se pudo cerrar la sesión , el usuario no existe o no ha iniciado sesión";
                    $this->statusCode = 200;
                }  
            }
            else
            {
                \DB::rollback();
                $this->result = false;
                $this->message = implode(', ', $validator->errors()->all());
                $this->statusCode = 200;
            }          
        } 
        catch (\Exception $e)
        {
            \DB::rollback();
            $this->statusCode = 200;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result = false;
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


    public function CrearFalta(Request $request)
    {
        try{
            \DB::beginTransaction();
            $validator = Validator::make($request->all(),[
                'carnet' => 'required',
                'user_id' => 'required',
                'descripcion' => 'required',
                'archivos' => 'image'
            ]);

            $fichainscripciones = array();

            if(!($validator->fails())) {
                $ciclo = Ciclos::where('ciclo',Carbon::now()->format('Y'))->first();

                if($ciclo){
                    $grados = CicloGrados::with('grado','fichasimple')->where('ciclo_id',$ciclo->id)->get();

                    foreach ($grados as $key => $value) {
                        if(count($value->fichasimple) > 0){
                            foreach ($value->fichasimple as  $ficha) {
                                if($ficha->estado == 1){
                                    array_push($fichainscripciones,array(
                                        'id' => $ficha->id,
                                        'carnet' => $ficha->solo_estudiante->carnet

                                    ));
                                }
                            }
                        }
                    }
                    $colecciones = collect($fichainscripciones)->where('carnet',$request->carnet);
                    $colls = $colecciones->values(); 

                    //$fichabuscar = FichaInscripciones::where('carnet',$request->carnet)->first();
                    if(count($colls) >0){
                        $nuevafalta = Faltas::create([
                            'ficha_inscripcion_id' => $colls[0]['id'],
                            'user_id' => $request->user_id,
                            'descripcion' => $request->descripcion,
                            //'fechahora' => Carbon::createFromFormat('d-m-Y', $request->fechahora)->format('Y-m-d'),
                        ]);
                        if($nuevafalta){
                            /*if(count($request->archivos) > 0 ){
                                $cantidadsubidos = 0;
                                foreach ($request->archivos as $value) {
                                    if($cantidadsubidos <=2){
                                        ++$cantidadsubidos;
                                        $temp = $value;
                                        $destino = public_path().'/disciplina';
                                        $nombre = str_random(6).$temp->getClientOriginalName();
                                        $subio = $temp->move($destino, $nombre);
                                        $detalles = FaltaDetalles::create([
                                            'falta_id' => $nuevafalta->id,
                                            'archivo' => $nombre
                                        ]);
                                    }
                                }
                            }*/
                            if($request->hasFile('archivos')){
                                $temp = $request->archivos;
                                $destino = public_path().'/disciplina';
                                $nombre = str_random(6).$temp->getClientOriginalName();
                                $subio = $temp->move($destino, $nombre);
                                $detalles = FaltaDetalles::create([
                                    'falta_id' => $nuevafalta->id,
                                    'archivo' => $nombre
                                ]);
                            }
                            $faltacreada = Faltas::with('detalles')->find($nuevafalta->id);
                            \DB::commit();
                            $this->descripcion = $faltacreada->descripcion;
                            $this->Notificaciones();

                            $this->result = true;
                            $this->message = "Se guardo la falta exitosamente !.";
                            $this->statusCode = 200;
                            $this->records =  $faltacreada; //array($faltacreada);
                        }else{
                            \DB::rollback();
                            $this->result = false;
                            $this->message = "No se pudo crear la falta ! .";
                            $this->statusCode = 200;
                        }
                            
                    }else{
                        \DB::rollback();
                        $this->result = false;
                        $this->message = "No existe el estudiante o quizá ingreso mal el carnet.";
                        $this->statusCode = 200;
                    }

                }else{
                    $this->result = false;
                    $this->message = "No existe ningún ciclo";
                    $this->statusCode = 200;
                }
            }else{
                \DB::rollback();
                $this->result = false;
                $this->message = implode(', ', $validator->errors()->all());
                $this->statusCode = 200;
            }
        } 
        catch (\Exception $e){
            \DB::rollback();
            $this->statusCode = 200;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result = false;
        } 
        finally{
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => !empty($this->records) ? $this->records : (object) array()
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function FaltasCreadasPorDocente(Request $request)
    {
        try
        {
           $ciclo = Ciclos::orderBy('ciclo','desc')->where('activo',1)->first();
           if($ciclo)
           {
                $ciclogrados = CicloGrados::with('fichas')->where('ciclo_id',$ciclo->id)->get();
                $collectionfaltas =array();
                $collectionfaltas = new Collection();
                foreach ($ciclogrados as $key => $grado) 
                {  
                    if(count($grado->fichas)>0)
                    {
                        foreach ($grado->fichas as $key => $ficha) 
                        {
                            $last_name = empty($ficha->estudiante->last_name) ? "" : " ".$ficha->estudiante->last_name;
                            $first_name = empty($ficha->estudiante->first_name) ? "" : $ficha->estudiante->first_name;
                            if(count($ficha->faltas) > 0)
                            {
                                foreach ($ficha->faltas as $falta) 
                                {
                                    if($request->user_id == $falta->user_id)
                                    {
                                        $registro =  !empty($falta->registro) ? $falta->registro->last_name." ".$falta->registro->first_name : ' ';
                                        $resolvio =  !empty($falta->resolvio) ? $falta->resolvio->last_name." ".$falta->resolvio->first_name : ' ';
                                        $estado = "";
                                        switch ($falta->estado) {
                                            case 1:
                                              $estado = "Pendiente";
                                            break;
                                            case 2:
                                              $estado = "Resuelto";
                                            break;
                                            case 3:
                                              $estado = "Anulado";
                                            break;
                                            default:
                                              $estado = "Pendiente";
                                            break;
                                        }
                                        $arr = [
                                            'falta_id' => Hashids::encode($falta->id),
                                            'estudiante' => $last_name." ".$first_name,
                                            'descripcion' => $falta->descripcion,
                                            'estado' => $falta->estado,//$estado,
                                            'fecha' => !empty($falta->fechahora) ?  Carbon::parse($falta->fechahora)->format('d-m-Y') : Carbon::parse($falta->created_at)->format('d-m-Y'), 
                                            'fechahora' => !empty($falta->fechahora) ?  Carbon::parse($falta->fechahora)->format('d-m-Y H:i:s') : Carbon::parse($falta->created_at)->format('d-m-Y H:i:s'),
                                        ];
                                        $collectionfaltas->push($arr);
                                    }
                                }
                            }
                        }
                    }  
                } 
                if(count($collectionfaltas) > 0)
                {                    
                    $this->result = true;
                    $this->message = "Se consultaron las faltas correctamente!.";
                    $this->statusCode = 200;
                    $this->records = $collectionfaltas;  
                }
                else
                {

                    $this->result = false;
                    $this->message = "No tiene faltas creadas !.";
                    $this->statusCode = 200;
                }


           }
        } 
        catch (\Exception $e){
            $this->statusCode = 200;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result = false;
        } 
        finally{
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }

    }


    public function Notificaciones()
    {
        try{
            $API_ACCESS_KEY='XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX';
            
            /*$registrationIds = array('caKMyGmImH8:APA91bE10ic9p26dEI8LodZChUJKZMhRSxL1mDFTWQW4tjErS4pccy3TQqsn8CfCym5GEsJqg9A-WOVAnGuuoHUAn8nMPuhcpqNOoz26uLfNm_SLHPuAAoSg8J3UqIwDUKyoZKVBGS4F'
            );*/

            $descripcionexp = explode(" ",$this->descripcion);
            $descripcion = "";
            if(count($descripcion) > 0){

                foreach ($descripcionexp as $key => $value) {
                   if($key <= 9){
                        $descripcion .= $value." ";
                    }
                }
                $descripcion .= "...";
            }else{
                $descripcion = "Tienes una nueva falta disponible.";
            }

            $userswithtoken = User::where("token","!=", "")->whereNotNull('token')->get();
            $registrationIds = array();
            if(count($userswithtoken) > 0){
                foreach ($userswithtoken as $key => $value) {
                    array_push($registrationIds, $value->token);
                }
            }

            $msg = [
            
            'title' => 'LS21 Disciplina',
            
            'body' => $descripcion
            
            ];
            
            
            $fields = [
            
            'registration_ids' => $registrationIds,
            
            'notification' => $msg,
            //'to' => ''
            
            ];
            
            
            $headers = [
            
            'Authorization: key=' . $API_ACCESS_KEY,
            
            'Content-Type: application/json'
            
            ];
            
            $fields2 = json_encode( $fields );
                        
            $ch = curl_init();
            
            curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
            
            curl_setopt( $ch,CURLOPT_POST, true );
            
            curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
            
            curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
            
            curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
            
            curl_setopt( $ch,CURLOPT_POSTFIELDS, $fields2);
            
            $result = curl_exec($ch );
            
            curl_close( $ch );
            
            return $result;
            echo $result;
            
           
            
            
            
//                $statusCode = 200;
//                $this->message = result;//"El registro se elimino correctamente";
//                $this->result = true;
        }
        catch (\Exception $e) 
        {
            $statusCode = 200;
            $this->message = "La push NO se envio correctamente";
            $this-> result  = true;
        }
        finally
        {
//                $response =
//                [
//                'message' => $this->message,
//                'result'  => $this->result,
//                ];
//                return response()->json($response, $statusCode);
        }
       
    }
}


