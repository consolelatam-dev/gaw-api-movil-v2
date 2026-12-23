<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Faltas;
use App\TipoFaltas;
use App\FaltaSanciones;
use App\FaltaDetalles;
use App\Disciplina\FaltasDelCiclo;
use App\Disciplina\PermisoDeDisciplina;
use App\Fotos\FotoRechazada;
use App\Fotos\Fotos;
use App\Movil\Nucleo\Planificacion\Textos;
use Datatables;
use Hashids;
use Auth;
use Log;

class FaltasController extends Controller
{
    const RESUELTA = 'La falta se resolvio correctamente';

    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
    private $fotos;
    private $permiso;
    private $faltas;

    public function __construct(Fotos $fotos, PermisoDeDisciplina $permiso, FaltasDelCiclo $faltas)
    {
        $this->faltas = $faltas;
        $this->fotos = $fotos;
        $this->permiso = $permiso;
    }

    public function getFaltas(Request $request)
    {
        $lista = $this->faltas->lista(Auth::user(), $request->estado);

        return Datatables::of($lista)
            ->addColumn('action', function ($falta) {
                return $this->boton($falta);
            })
            // La tabla muestra estas columnas como HTML: sin esto, el navegador ejecutaría lo que alguien escribió
            ->escapeColumns(['estudiante', 'registro', 'descripcion', 'resolucion', 'resolvio'])
            ->make(true);
    }

    private function boton(array $falta)
    {
        $uuid = Hashids::encode($falta['id']);
        if ($falta['estado'] != 1) {
            return '<a class="btn btn-info push-5-r push-10 btn-verboleta" title="Ver boleta de la falta" data-idregistro="' . $uuid . '"><i class="si si-doc"></i></a>';
        }
        if ($this->permiso->resuelve(Auth::user())) {
            return '<a class="btn btn-success push-5-r push-10 btn-darseguimieno" title="Resolver la falta" data-idregistro="' . $uuid . '"><i class="fa fa-eye"></i></a>';
        }

        return '<h3><label class="label label-info ">En espera a seguimiento</label></h3>';
    }

    /** Los alumnos que se pueden elegir en "Crear faltas". */
    public function alumnos()
    {
        $alumnos = $this->faltas->alumnos();

        return response()->json([
            'result' => count($alumnos) > 0,
            'message' => count($alumnos) > 0 ? 'Las fichas se consultaron correctamente.' : 'No hay alumnos inscritos en este ciclo.',
            'records' => $alumnos,
        ]);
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
							'resolve' => $foul->isPending() || !$foul->resolvio ? $foul->status() : $foul->resolvio->nombre_completo,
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

				$asignadas = $falta->faltassanciones->pluck('tipo_falta_id')->all();
				$tiposanciones = array('asignadas' => array() , 'sinasignar' => array());
				if(count($tipofaltas) > 0){
					foreach ($tipofaltas as $key => $value) {
							if(in_array($value->id, $asignadas)){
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


    public function store(Request $request)
    {
        $guardadas = [];
        try {
            // Primero las fotos: si pesan demasiado, PHP vacía el pedido y parecería que no se eligió alumno
            $fotos = $this->fotos->recibir($request, 'archivos', 2);
            $descripcion = is_string($request->descripcion) ? trim($request->descripcion) : '';
            $ficha = is_string($request->ficha_inscripcion_id) ? Hashids::decode($request->ficha_inscripcion_id) : [];

            $motivo = $this->porQueNoSeCrea($descripcion, $ficha);
            if ($motivo) {
                return $this->responder(false, $motivo);
            }

            $falta = \DB::transaction(function () use ($ficha, $descripcion, $fotos, &$guardadas) {
                $falta = Faltas::create([
                    'ficha_inscripcion_id' => $ficha[0], 'user_id' => Auth::user()->id, 'descripcion' => $descripcion,
                ]);
                foreach ($fotos as $foto) {
                    $guardadas[] = $nombre = $this->fotos->guardar(Fotos::FALTAS, $foto);
                    FaltaDetalles::create(['falta_id' => $falta->id, 'archivo' => $nombre]);
                }

                return $falta;
            });

            return $this->responder(true, 'Se guardo la falta exitosamente !', $falta);
        } catch (FotoRechazada $e) {
            return $this->responder(false, $e->getMessage());
        } catch (\Exception $e) {
            Log::error($e);
            foreach ($guardadas as $nombre) {
                $this->fotos->borrar(Fotos::FALTAS, $nombre);
            }

            return $this->responder(false, 'No se pudo guardar la falta. Intenta de nuevo.');
        }
    }

    /** @return string|null el motivo para la pantalla, o null si se puede crear */
    private function porQueNoSeCrea($descripcion, array $ficha)
    {
        if (!$ficha) {
            return 'Elige un alumno.';
        }
        if ($descripcion === '') {
            return 'Escribe la descripción de la falta.';
        }
        if (preg_match(Textos::CUATRO_BYTES, $descripcion)) {
            return 'Quita los emojis de la descripción: el sistema del colegio no los acepta.';
        }
        if (!$this->faltas->admite($ficha[0])) {
            return 'Ese alumno no tiene una inscripción activa en el ciclo elegido. Vuelve a abrir la ventana y elígelo otra vez.';
        }

        return null;
    }

    private function responder($resultado, $mensaje, $datos = [])
    {
        return response()->json(['result' => $resultado, 'message' => $mensaje, 'records' => $datos]);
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

        if (is_string($request->resolucion) && preg_match(Textos::CUATRO_BYTES, $request->resolucion)) {
            return 'Quita los emojis de la resolución: el sistema del colegio no los acepta.';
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
