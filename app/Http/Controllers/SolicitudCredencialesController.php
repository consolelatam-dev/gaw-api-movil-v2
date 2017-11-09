<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SolicitudCredenciales;
use App\Http\Requests\SolicitudCredencialesRequest;
use Carbon\Carbon;
class SolicitudCredencialesController extends Controller
{
   private $result = false;
   private $message = "";
   private $records = array();
   private $statusCode = 200;


   public function CrearSolicitud(SolicitudCredencialesRequest $request){
   		try {
			\DB::beginTransaction();
	        $codigo = strtoupper(str_random(4));
				
			$fn = ucfirst($request->first_name);
			$ln = ucfirst($request->last_name);	        		
	        $mesc = Carbon::now()->format('m');
	        $diac = Carbon::now()->format('d');

	        $codigo_solicitud = $fn."".$mesc."".$codigo."".$ln."".$diac;

            $data = [
                'codigo' => $codigo_solicitud,
            ];

         /*Mail::to($usuario->email, $request->first_name)
            ->send(new CajaEmail($data));*/
			$nuevasolicitud = SolicitudCredenciales::create([		
		    	'codigo_solicitud' => $codigo_solicitud,
		    	'tipousuario' => $request->tipousuario,
		    	'first_name' => $request->first_name,
		    	'last_name' => $request->last_name,
		    	'email' => $request->email,
		    	//'fecha_nacimiento' => $request->fecha_nacimiento,
		    	'telefonos' => $request->telefonos,
		    	'identificacion' => $request->identificacion,
		    	'estado' => $request->estado,
		    	'comentario_usuario' => $request->comentario_usuario,
		    	'comentario_admin' => $request->comentario_admin
			]);

			if($nuevasolicitud){
				\DB::commit();
				$this->result = true;
				$this->message = "Su solicitud fue entregada en admistración exitosamente";
				$this->records = $nuevasolicitud;
				$this->statusCode = 200;
			}else{
				\DB::rollback();
				$this->result = false;
				$this->message = "No se pudo crear su solicitud";
				$this->statusCode = 200;
			}
   		} catch (Exception $e) {
   			\DB::rollback();
   			$this->result = false;
   			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
   			$this->statusCode = 200;
   		}
   		finally{

   		}
   }

}
