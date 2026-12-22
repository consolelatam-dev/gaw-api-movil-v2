<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;

use App\Faltas;
use App\TipoFaltas;
use App\FaltaSanciones;
use App\FaltaDetalles;
use App\Disciplina\PermisoDeDisciplina;
use App\Fotos\FotoRechazada;
use App\Fotos\Fotos;
use App\CicloGrados;
use Datatables;
use Hashids;
use Carbon\Carbon;
use Auth;
class FaltasController extends Controller
{
    const RESUELTA = 'La falta se resolvio correctamente';

    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
    private $fotos;
    private $permiso;

    public function __construct(Fotos $fotos, PermisoDeDisciplina $permiso)
    {
        $this->fotos = $fotos;
        $this->permiso = $permiso;
    }

    public function getFaltas(Request $request){
		$ciclogrados = CicloGrados::with('fichas')->where('ciclo_id',session()->get('ciclosesiondisciplina')->id)->get();


		$collectionfaltas =array();
		$rownum = 0;
        foreach ($ciclogrados as $key => $grado) 
        {

            if(count($grado->fichas)>0)
            {
                foreach ($grado->fichas as $key => $ficha) 
                {
                	$last_name = empty($ficha->estudiante->last_name) ? "" : " ".$ficha->estudiante->last_name;
                    $first_name = empty($ficha->estudiante->first_name) ? "" : $ficha->estudiante->first_name;
                	if(count($ficha->faltas) > 0){
                		foreach ($ficha->faltas as $falta) {
                			if($falta->estado == $request->estado){

								$registro =  !empty($falta->registro) ? $falta->registro->last_name." ".$falta->registro->first_name : ' ';
								$resolvio =  !empty($falta->resolvio) ? $falta->resolvio->last_name." ".$falta->resolvio->first_name : ' ';
								$arr = [
									'id' => $falta->id,
									'rownum' => ++$rownum,
									'estudiante' => $last_name." ".$first_name,
									'registro' => $registro,
									'tipo_falta_id' => $falta->tipo_falta_id,
									'descripcion' => $falta->descripcion,
									'resolucion' => $falta->resolucion,
									'resolvio' => $resolvio,
									'fechahora' => !empty($falta->fechahora) ?  Carbon::createFromFormat('Y-m-d H:i:s', $falta->fechahora)->toDateTimeString() : Carbon::createFromFormat('Y-m-d H:i:s', $falta->created_at)->toDateTimeString(),
									'estado' => $falta->estado,
									//'created_at' => $falta->created_at 
								];
								if($this->permiso->ve(Auth::user(), $falta)){
									array_push($collectionfaltas,$arr);
								}
							}
                		}
                	}
                }
            }    
        }

		$coll =  collect($collectionfaltas)->sortByDesc('fechahora');	 
        $datatables =  Datatables::of($coll->values())
            ->addColumn('action', function($falta){
                $uuid = Hashids::encode($falta['id']);
                switch($falta['estado']){
                	case 1 :
                	if($this->permiso->resuelve(Auth::user())){
                		$asignar = '<a class="btn btn-success push-5-r push-10 btn-darseguimieno" title="Resolver la falta" data-idregistro="'.$uuid.'"><i class="fa fa-eye"></i></a>';
                	}else{
                		$asignar = '<h3><label class="label label-info ">En espera a seguimiento</label></h3>';
                	}

                	break;
                	case 2 : case 3 :
                		$asignar = '<a class="btn btn-info push-5-r push-10 btn-verboleta" title="Ver boleta de la falta" data-idregistro="'.$uuid.'"><i class="si si-doc"></i></a>';
                	break;
                }
                return $asignar;
            });
        if ($keyword = $request->get('search')['value']) {
            $datatables->filterColumn('estudiante', 'like', "%".$keyword."%");
        }
        return $datatables->make(true);
    }


    public function show($idfalta){
		$this->exigirQueLaVea($idfalta);
		$veTodo = $this->permiso->resuelve(Auth::user());

		try{
        		$id = Hashids::decode($idfalta)[0];

				$falta = Faltas::with('ficha','registro','resolvio','detalles','faltassanciones')->find($id);

				$tipofaltas = TipoFaltas::all();



				$estudiante = $falta->ficha->estudiante;

				// La boleta del docente no muestra el historial ni al encargado: tampoco se le mandan
				$historial = $veTodo ? $falta->ficha->faltas : [];
				$encargado = $veTodo ? $estudiante->manager() : null;

				$faltas = array();
				foreach($historial as $foul){
					if($foul->id != $falta->id){
						$uuid = Hashids::encode($foul->id);
						$item = [
							'foul' => $foul->descripcion,
							'resolve' => $foul->isPending() ? $foul->status() : $foul->resolvio->nombre_completo,
							'status' => $foul->status(),
							'show' => $foul->isPending() ? '<a class="btn btn-success push-5-r push-10 btn-show-falta" title="Resolver falta" data-idregistro="'.$uuid.'"><i class="fa fa-eye"></i></a>' : '<a class="btn btn-info push-5-r push-10 btn-show-boleta" title="Ver boleta de la falta" data-idregistro="'.$uuid.'"><i class="si si-doc"></i></a>'
							
						];
						array_push($faltas, $item);
					}
				}

				$arrestudiante = [
					'estudiante' => [
						'carnet' => $estudiante->carnet ?: '',
						'nombres' => $estudiante->nombre_completo,
						'direccion' => $estudiante->full_address ,
						'telefonos' => $estudiante->phones,
						'email'    => $estudiante->email ?: ''
					],
					'encargado' => [
						'nombres' => $encargado ? $encargado->nombre_completo : '',
						'direccion' => $encargado ? $encargado->direccion : '',
						'telefonos' => $encargado ? $encargado->phones : '',
						'email' => $encargado ? $encargado->email : ''
					],
					'historialfaltas' => $faltas
				];
				$detalles = array();

				if(!empty($falta->detalles) && count($falta->detalles)>0){
					foreach ($falta->detalles as $key => $value) {
						array_push($detalles,array(
							'archivo' => $value->archivo
						));
					}
				}

				$informacionfalta = [

					'descripcion' => $falta->descripcion,
					'resolucion' =>  $falta->resolucion,
					'es_reincidente' => $falta->es_reincidente,
					'estado' => $falta->estado,
					'registro' => [
						'nombres' => !empty($falta->registro) ? $falta->registro->last_name." ".$falta->registro->first_name  : 'N/T',
					],
					'resolvio' => [
						'nombres' => !empty($falta->resolvio) ? $falta->resolvio->last_name." ".$falta->resolvio->first_name  : 'N/T'
					],
					'detalles' => $detalles
				];

				$tiposanciones = array('asignadas' => array() , 'sinasignar' => array());
				if(count($tipofaltas) > 0){
					foreach ($tipofaltas as $key => $value) {
							$existesancion = FaltaSanciones::where('falta_id',$id)->where('tipo_falta_id',$value->id)->first();

							if($existesancion){
								array_push($tiposanciones['asignadas'],array(
									'id' => Hashids::encode($value->id),
									'descripcion' => $value->descripcion,
									'sancion' => $value->sancion,
									'nivel' => $value->nivel
								));
							}
							else{
								array_push($tiposanciones['sinasignar'],array(
									'id' => Hashids::encode($value->id),
									'descripcion' => $value->descripcion,
									'sancion' => $value->sancion,
									'nivel' => $value->nivel
								));
							}
					}
				}

				


				$arregloestudiante = array('informacionestudiante' => $arrestudiante , 'informacionfalta' => $informacionfalta,'tiposanciones' => $tiposanciones);

				if(!empty($arregloestudiante) && count($arregloestudiante) > 0){				
					$this->result = true;
					$this->message = "Se consulto exitosamente !";
					$this->statusCode = 200;
					$this->records = $arregloestudiante;
				}else{
					$this->result = false;
					$this->message = "No se pudo consultar";
					$this->statusCode = 200;
				}
        } 
        catch (\Exception $e) {
            $this->statusCode = 200;
            $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->result = false;
        } 
        finally {
            $response = [
                'result' => $this->result,
                'message' => $this->message,
                'records' => $this->records
            ];
            return response()->json($response, $this->statusCode);
        }
    }


    public function store(Request $request){
        $guardadas = [];
        try{
            $fotos = $this->fotos->recibir($request, 'archivos', 2);

            \DB::beginTransaction();
        	$ficha_inscripcion_id = Hashids::decode($request->ficha_inscripcion_id)[0];
        	$user_id = Auth::user()->id;

			
			$nuevafalta = Faltas::create([
				'ficha_inscripcion_id' => $ficha_inscripcion_id,
				'user_id' => $user_id,
				'descripcion' => $request->descripcion,
			]);
			if($nuevafalta){
				foreach ($fotos as $foto) {
					$nombre = $this->fotos->guardar(Fotos::FALTAS, $foto);
					$guardadas[] = $nombre;
					FaltaDetalles::create(['falta_id' => $nuevafalta->id, 'archivo' => $nombre]);
				}
				\DB::commit();
				$this->result = true;
				$this->message = "Se guardo la falta exitosamente !";
				$this->statusCode = 200;
				$this->records = $nuevafalta;
			}else{
				\DB::rollback();
				$this->result = false;
				$this->message = "No se pudo crear la falta";
				$this->statusCode = 200;
			}
        }
        catch (FotoRechazada $e) {
            $this->message = $e->getMessage();
            $this->result = false;
        }
        catch (\Exception $e){
        	\DB::rollback();
        	foreach ($guardadas as $nombre) {
        		$this->fotos->borrar(Fotos::FALTAS, $nombre);
        	}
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


    /** Va fuera del try de cada método: adentro, el catch convertiría el 403 en un mensaje con estado 200. */
    private function exigirQueLaVea($idfalta){
        if ($this->permiso->resuelve(Auth::user())) {
            return;
        }

        $id = Hashids::decode($idfalta);
        $falta = $id ? Faltas::find($id[0]) : null;
        if (!$falta || !$this->permiso->ve(Auth::user(), $falta)) {
            abort(403);
        }
    }

    /** @return string el mensaje para la pantalla: RESUELTA si se guardó, o por qué no */
    private function guardarResolucion(Request $request, $id)
    {
        if (!in_array($request->estado, ['2', '3'])) {
            return 'Elige si la falta queda resuelta o anulada.';
        }

        // Con lockForUpdate, un segundo clic espera a que termine el primero y ya la encuentra resuelta
        $falta = Faltas::where('id', $id)->lockForUpdate()->first();
        if (!$falta) {
            return 'No se encontró la falta.';
        }
        if (!$falta->isPending()) {
            return $falta->isCanceled() ? 'Esta falta ya fue anulada.' : 'Esta falta ya fue resuelta.';
        }

        $sanciones = array_unique(array_column(json_decode($request->sanciones, true) ?: [], 'id'));
        foreach ($sanciones as $sancion) {
            FaltaSanciones::create(['falta_id' => $id, 'tipo_falta_id' => Hashids::decode($sancion)[0]]);
        }

        $falta->resolucion = $request->resolucion;
        $falta->estado = $request->estado;
        $falta->es_reincidente = empty($request->input('es_reincidente')) ? 0 : 1;
        $falta->usuario_resolvio = Auth::user()->id;
        $falta->save();

        return self::RESUELTA;
    }

    public function ResolverFalta(Request $request,$idfalta){
		if (!$this->permiso->resuelve(Auth::user())) {
			abort(403);
		}

		try{
        	$id = Hashids::decode($idfalta)[0];

        	$this->message = \DB::transaction(function () use ($request, $id) {
        		return $this->guardarResolucion($request, $id);
        	});
        	$this->result = $this->message === self::RESUELTA;
        	$this->records = $this->result ? Faltas::find($id) : [];
        } 
        catch (\Exception $e) {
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
}
