<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SolicitudCredenciales;
use App\Http\Requests\SolicitudCredencialesRequest;
use Carbon\Carbon;
use Hashids;
use Datatables;
use App\User;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;

class SolicitudCredencialesController extends Controller
{
   private $result = false;
   private $message = "";
   private $records = array();
   private $statusCode = 200;

    public function show($idsolicitud){
    	try {
			
			$id = Hashids::decode($idsolicitud)[0];
			$consultarSolicitud =  SolicitudCredenciales::find($id);

			if($consultarSolicitud){
				$this->result = true;
				$this->message = "Su solicitud fue entregada en admistración exitosamente";
				$this->records = $consultarSolicitud;
				$this->statusCode = 200;
			}else{
				\DB::rollback();
				$this->result = false;
				$this->message = "No se pudo crear su solicitud";
				$this->statusCode = 200;
			}
   		} catch (Exception $e) {
   			$this->result = false;
   			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
   			$this->statusCode = 200;
   		}
   		finally{
   			$response = [
   				'result' => $this->result,
   				'message' => $this->message,
   				'records' => $this->records
   			];

   			return response()->json($response,$this->statusCode);
   		}
    }

	public function getSolicitudes(Request $request){

	        \DB::statement(\DB::raw('set @rownum=0'));
	        $solicitud = SolicitudCredenciales::select(
	                \DB::raw('@rownum  := @rownum  + 1 AS rownum'),
	                'id',
	                'codigo_solicitud',
	                'tipousuario',
	                'first_name',
	                'last_name',
	                'email',
	                'fecha_nacimiento',
	                'telefonos',
	                'identificacion',
	                'estado',
	                'comentario_usuario'
	            )->orderBy('id','asc')->get();

	        $datatables =  Datatables::of($solicitud)
	            ->addColumn('tipo_usuario',function($tipo){
	                return  ($tipo->tipousuario == 1 ? "Estudiante" : "Encargado");
	            })
	            ->addColumn('nombre_completo',function($nombre){
	            	return $nombre->first_name ." ".$nombre->last_name;	
	            })
	            ->addColumn('action', function($tipo){
	                $uuid = Hashids::encode($tipo->id);
	                $seguimiento = '<a class="btn btn-success push-5-r push-10 btn-dar_seguimiento"  title="Dar seguimiento a solicitud"  data-idregistro="'.$uuid.'"><i class="fa fa-send"></i></a>';
	                return $seguimiento;
	            });
	        if ($keyword = $request->get('search')['value']) {
	            $datatables->filterColumn('rownum', 'whereRaw', '@rownum  + 1 like ?', ["%{$keyword}%"]);
	        }
	        return $datatables->make(true);
	}


   public function CrearSolicitud(SolicitudCredencialesRequest $request){
   		try {
			\DB::beginTransaction();
	        $codigo = strtoupper(str_random(4));
				
			$fn = ucfirst($request->first_name);
			$ln = ucfirst($request->last_name);	        		
	        $mesc = Carbon::now()->format('m');
	        $diac = Carbon::now()->format('d');



	        $codigo_solicitud = $fn[0]."".$mesc."".$codigo."".$ln[0]."".$diac;

            $data = [
                'codigo' => $codigo_solicitud,
            ];

         /*Mail::to($usuario->email, $request->first_name)
            ->send(new CajaEmail($data));*/
			//$fecha_nacimiento = empty($request->fecha_nacimiento) ? $registro->fecha_nacimiento : Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
			$nuevasolicitud = SolicitudCredenciales::create([
				'estado' => 0,		
		    	'codigo_solicitud' => $codigo_solicitud,
		    	'tipousuario' => $request->tipousuario,
		    	'first_name' => $request->first_name,
		    	'last_name' => $request->last_name,
		    	'email' => $request->email,
		    	'fecha_nacimiento' => Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d'),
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
   			$response = [
   				'result' => $this->result,
   				'message' => $this->message,
   				'records' => $this->records
   			];

   			return response()->json($response,$this->statusCode);
   		}
   }


   public function resolverSolicitud(Request $request){
   		try {
			\DB::beginTransaction();

			$id = Hashids::decode($request->idsolicitud)[0];
			$idusuarioasignar = Hashids::decode($request->idusuarioasignar)[0];
			$idusuarioresolvio = $request->user()->id;



			$solicitud = SolicitudCredenciales::find($id);


			if($solicitud){
				switch ($request->estadosolicitud) {
					case 0:
						$updateSolicitud = $solicitud->update([
    						'usuario_resolvio' => $idusuarioresolvio, 
							'estado' => 0,
							'comentario_admin' => (!empty($request->comentario_admin) ? $request->comentario_admin : "Por favor especifique más detalles en su comentario , nombre de un hijo, etc . ".$solicitud->first_name) 
						]);
						if($updateSolicitud){
							\DB::commit();
							$this->result = true;
							$this->message = "Se informo un comentario al usuario";
							$this->statusCode = 200;
						}else{
							\DB::rollback();
							$this->result = false;
							$this->message = "No se pudo comentar al usuario";
							$this->statusCode = 200;
						}

					break; 
					case 1:
						$updateSolicitud = $solicitud->update([
							'usuario_asignado' => $idusuarioasignar,
    						'usuario_resolvio' => $idusuarioresolvio, 
							'estado' => 1,
							'comentario_admin' => (!empty($request->comentario_admin) ? $request->comentario_admin : "Se le dio un usuario correctamente ".$solicitud->first_name) 
						]);

						if($updateSolicitud){
							\DB::commit();
							$this->result = true;
							$this->message = "Se asigno el usuario exitosamente";
							$this->statusCode = 200;
						}else{
							\DB::rollback();
							$this->result = false;
							$this->message = "No se pudo asignar el usuario";
							$this->statusCode = 200;
						}
	                   /* Mail::to($usuario->email, $usuario->first_name)
	                    ->send(new CajaEmail($data));*/
					break;
					case 2:
					 $updateSolicitud =	$solicitud->update([
    						'usuario_resolvio' => $idusuarioresolvio,
							'estado' => 2,
							'comentario_admin' => (!empty($request->comentario_admin) ? $request->comentario_admin : "Estimado ".$solicitud->first_name."Lamentamos informarle que su solicitud fue rechazada.") 
						]);

						if($updateSolicitud){
							\DB::commit();
							$this->result = true;
							$this->message = "Se anulo la solicitud exitosamente";
							$this->statusCode = 200;
						}else{
							\DB::rollback();
							$this->result = false;
							$this->message = "No se pudo anular la solicitud";
							$this->statusCode = 200;
						}
					break;
				}

			}else{
				\DB::rollback();
				$this->result = false;
				$this->message = "No existe la solicitud";
				$this->statusCode = 200;
			}

	        
   		} catch (Exception $e) {
			\DB::rollback();
   			$this->result = false;
   			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
   			$this->statusCode = 200;
   		}
   		finally{
   			$response = [
   				'result' => $this->result,
   				'message' => $this->message,
   				'records' => $this->records
   			];

   			return response()->json($response,$this->statusCode);
   		}

   }


   public function BuscarCoincidenciasEnUsuarios(Request $request,$idhash){
   		try {		
				$id = Hashids::decode($idhash)[0];
				$consultarSolicitud =  SolicitudCredenciales::find($id);

				$rolbusqueda = (($consultarSolicitud->tipousuario == 1) ? 5 : 6);

				$buscarUsuarios= User::whereRaw('(first_name  = ? OR last_name = ? OR  telefonos = ? OR cui = ?  OR carnet = ?  OR email = ? ) AND role = ?',[$consultarSolicitud->first_name,$consultarSolicitud->last_name, $consultarSolicitud->telefonos, $consultarSolicitud->identificacion, $consultarSolicitud->identificacion,$consultarSolicitud->email, $rolbusqueda])->take(10)->get();

				$arr_return = $this->PaginarColecciones($request,collect($buscarUsuarios)->toArray());
				if(count($arr_return) > 0){
					$this->result = true;
					$this->message = "Su solicitud fue entregada en admistración exitosamente";
					$this->records = $arr_return;
					$this->statusCode = 200;
				}else{
					$this->result = false;
					$this->message = "No se pudo crear su solicitud";
					$this->statusCode = 200;
				}
   		} catch (Exception $e) {
   			$this->result = false;
   			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
   			$this->statusCode = 200;
   		}
   		finally{
   			$response = [
   				'result' => $this->result,
   				'message' => $this->message,
   				'records' => $this->records
   			];

   			return response()->json($response,$this->statusCode);
   		}
   }


   public function buscarEstudiantesXFiltros(Request $request){
   		try {		
   			$rolbusqueda = (($request->tipousuario == 1) ? 5 : 6);
			$busqueda = array();
			switch ($request->tipobusqueda) {
				case 1:
					$busqueda = User::whereRaw('(cui = ?  OR carnet = ?) AND role = ?',[$request->busqueda,$request->busqueda, $rolbusqueda])->get();
					//$busqueda = User::where('cui',$request->busqueda)->where('role',$rolbusqueda)->orWhere('carnet',$request->busqueda)->get();
				break;
				case 2:
					$busqueda = User::where('email', $request->busqueda)->where('role',$rolbusqueda)->get();
				break;
				case 3:
					$busqueda = User::where(\DB::raw("CONCAT(last_name,' ',first_name)"),"LIKE","%".$request->busqueda."%")->where('role',$rolbusqueda)->get();
				break;
			}

			$arr_return = $this->PaginarColecciones($request,collect($busqueda)->toArray());
			if(count($arr_return) > 0){
                    $this->result = true;
                    $this->message = "Usuarios encontrados con exito  !";
                    $this->records = $arr_return;
                    $this->statusCode = 200;
            }else{
                $this->result = false;
                $this->message = "No se encontro ningún resultado en la busqueda!";
            }
   		} catch (Exception $e) {
   			$this->result = false;
   			$this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error !';
   			$this->statusCode = 200;
   		}
   		finally{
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
