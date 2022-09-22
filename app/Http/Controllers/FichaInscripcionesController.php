<?php

namespace App\Http\Controllers;

use App\CicloGradoCargos;
use App\CicloGrados;
use App\DocenteCursos;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\FichaTraslados;
use App\Http\Requests\EditarInscripcionRequest;
use App\Http\Requests\InscribirEstudianteRequest;
use App\Http\Requests\NewStudentAndInscriptionRequest;
use App\Notas;
use App\Recibos;
use App\User;
use Auth;
use Carbon\Carbon;
use Gate;
use Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use App\Traits\LogFichaStoreTrait;
use App\UserParents;

class FichaInscripcionesController extends Controller
{
    use LogFichaStoreTrait;
    private $message             = '';
    private $result              = false;
    private $records             = array();
    private $statusCode          = 200;
    private $message_editarficha = "";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        return FichaInscripciones::all();
    }

    public function inscribirEstudiante(InscribirEstudianteRequest $request)
    {
        try
        {
            \DB::beginTransaction();
            $estudiante_id = Hashids::decode($request->estudiante_id)[0];
            if (Auth::user()->role > 0 && Auth::user()->role < 3) {
                $estudiante = User::with('fichas')->find($estudiante_id);
                if (count($estudiante->fichas) > 0) {
                    $grado_inscribir                         = CicloGrados::with('grado', 'seccion')->find($request->ciclo_grado_id);
                    $permitir_inscripcion                    = true;
                    $cantidadinscripcionxciclofichasemestral = 0;

                    if ($grado_inscribir) {

                        foreach ($estudiante->fichas as $key => $ficha) {

                            $yatienefichaenelciclo = (!empty($ficha->ciclo_grado));
                            if ($grado_inscribir->cant_estudiantes >= $grado_inscribir->limite_estudiantes) {
                                $this->message        = "Esta seccion ya no tiene cupos.";
                                $permitir_inscripcion = false;
                            } else if ($estudiante->role != 5) {
                                $this->message        = "Solo esta permitido inscribir estudiantes.";
                                $permitir_inscripcion = false;
                            } else if ($grado_inscribir->estado == 0) {
                                $this->message        = "Este grado no esta activo.";
                                $permitir_inscripcion = false;
                            } else if ($grado_inscribir->grado->acepta_menores == 0 && $estudiante->edad < 18) {
                                $this->message        = "No se puede inscribir porque el grado no acepta menores de edad.";
                                $permitir_inscripcion = false;
                            }
                            /*else if($grado_inscribir->grado->es_semestral == 0 && $ficha->gradoa->grado->es_semestral == 1)
                            {
                            $this->message = "Solo puede inscribirse en un grado semestral.";
                            $permitir_inscripcion = false;
                            }*/
                            else if ($this->cargosPendientes($estudiante_id)) {
                                $this->message        = "No se puede inscribir porque aun tiene pendiente pagos de ciclos anteriores.";
                                $permitir_inscripcion = false;
                            }
                            /*else if($grado_inscribir->ciclo_id == $ficha->ciclo_grado->ciclo_id && $ficha->ciclo_grado->grado->es_semestral == 0)
                            {
                            $this->message = "Ya esta inscrito en este ciclo y su ficha no es semestral.";
                            }*/
                            else {
                                if ($yatienefichaenelciclo) {
                                    if ($grado_inscribir->ciclo_id == $ficha->ciclo_grado->ciclo_id) {
                                        $this->message        = "ya esta inscrito en este ciclo.";
                                        $permitir_inscripcion = false;
                                    }
                                }
                            }
                            /*if($yatienefichaenelciclo){
                        if($grado_inscribir->ciclo_id == $ficha->ciclo_grado->ciclo_id && $ficha->ciclo_grado->grado->es_semestral ==1 && $ficha->estado != 4){
                        $cantidadinscripcionxciclofichasemestral++;
                        }
                        }*/

                        }

                        if ($cantidadinscripcionxciclofichasemestral >= 2) {
                            $this->message        = "El estudiante ya se inscribio mas de dos veces en el ciclo.";
                            $permitir_inscripcion = false;
                        }

                        if ($permitir_inscripcion) {
                            $inscripcion                 = new FichaInscripciones();
                            $inscripcion->estudiante_id  = $estudiante_id;
                            $inscripcion->user_id        = Auth::user()->id;
                            $inscripcion->ciclo_grado_id = $request->ciclo_grado_id;
                            $inscripcion->es_becado      = $request->input('es_becado', 0);
                            $inscripcion->estado         = 1;
                            $inscripcion->save();

                            $docentecursos = DocenteCursos::where('ciclo_grado_id', $request->ciclo_grado_id)
                                ->where('estado', 1)
                                ->get();

                            if (count($docentecursos) > 0) {
                                foreach ($docentecursos as $doc => $curso) {
                                    $nota = Notas::create([
                                        'ficha_inscripcion_id' => $inscripcion->id,
                                        'docente_curso_id'     => $curso->id,
                                    ]);
                                }
                            }

                            $cargosGrado = CicloGradoCargos::whereRaw('ciclo_id = ? AND grado_id = ? AND estado = ?', [$grado_inscribir->ciclo_id, $grado_inscribir->grado_id, 1])->with('cargo')->get();

                            foreach ($cargosGrado as $key => $value) {

                                $cargosFicha                        = new FichaInscripcionCargos();
                                $cargosFicha->ficha_inscripcion_id  = $inscripcion->id;
                                $cargosFicha->ciclo_grado_cargo_id  = $value->id;
                                $cargosFicha->monto                 = $request->es_becado == 1 ? ($value->cargo->aplica_becados == 1 ? $value->cargo->monto_becado : $value->monto) : $value->monto;
                                $cargosFicha->estado                = 0;
                                $cargosFicha->fecha_limite_pago     = ($value->ciclo->ciclo . "-" . $value->cargo->concatMonthAndDayLatePayment());
                                $cargosFicha->frecuencia_aplicada   = $value->cargo->frecuencia_moratoria;
                                $cargosFicha->monto_mora_aplicada   = $value->cargo->monto_frecuencia;
                                $cargosFicha->save();
                            }
                            $no_estudiante = $grado_inscribir->cant_estudiantes + 1;

                            $grado_inscribir->cant_estudiantes = $no_estudiante;
                            $grado_inscribir->save();

                            $datosFicha = FichaInscripciones::with('estudiante', 'registro', 'grado', 'cargos')->find($inscripcion->id);

                            $moneda = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);

                            $cargos = array();
                            if (!empty($datosFicha->cargos) && count($datosFicha->cargos) > 0) {
                                foreach ($datosFicha->cargos as $key => $value) {
                                    array_push($cargos, array(
                                        'descripcion' => $value->cargo_grado->cargo->descripcion,
                                        'monto'       => $moneda->formatCurrency($value->monto, 'GTQ'), /*($datosFicha->es_becado == 1 ? ($value->cargo_grado->cargo->aplica_becados == 1 ? $moneda->formatCurrency($value->cargo_grado->cargo->monto_becado, 'GTQ') : $moneda->formatCurrency($value->cargo_grado->monto, 'GTQ') ) : $moneda->formatCurrency($value->cargo_grado->monto, 'GTQ')),*/
                                        'mes_pago' => $value->cargo_grado->cargo->mes_pago,
                                    ));
                                }
                            }

                            $coleccioncargos = collect($cargos)->sortBy('mes_pago');

                            $arrayreturn = array(
                                'registro'   => $datosFicha->registro->first_name . " " . $datosFicha->registro->last_name,
                                'estudiante' => array(
                                    'nombres'   => $datosFicha->estudiante->nombre_completo,
                                    'direccion' => (!empty($datosFicha->estudiante->direccion) ? $datosFicha->estudiante->direccion : 'N/T'),
                                    'telefonos' => $datosFicha->estudiante->phones,
                                    'edad'      => (!empty($datosFicha->estudiante->edad) ? $datosFicha->estudiante->edad : 'N/T'),
                                    'email'     => (!empty($datosFicha->estudiante->email) ? $datosFicha->estudiante->email : 'N/T'),
                                ),
                                'encargado'  => array(
                                    'nombres'   => $datosFicha->estudiante->manager() ? $datosFicha->estudiante->manager()->nombre_completo : '',
                                    'direccion' =>  $datosFicha->estudiante->manager() ? $datosFicha->estudiante->manager()->direccion : '',
                                    'telefonos' =>  $datosFicha->estudiante->manager() ? $datosFicha->estudiante->manager()->phones : array(),

                                ),
                                'grado'      => array(
                                    'nombre'  => $datosFicha->grado->grado->nombre,
                                    'seccion' => $datosFicha->grado->seccion->letra,
                                    'nivel'   => $datosFicha->grado->grado->descripcion_nivel,
                                ),
                                'cargos'     => $coleccioncargos->values()->all(),
                            );

                            \DB::commit();
                            $this->records    = $arrayreturn;
                            $this->message    = "Inscripcion satisfactoria.";
                            $this->result     = true;
                            $this->statusCode = 200;
                            $this->ActivityLog($inscripcion->id, 'Inscripción del estudiante.', true);
                        } else {
                            \DB::rollback();
                            $this->message    = $this->message;
                            $this->result     = false;
                            $this->statusCode = 200;
                        }
                    } else {
                        \DB::rollback();
                        $this->message    = "No existe el grado.";
                        $this->result     = false;
                        $this->statusCode = 200;
                    }

                } else {
                    $grado_inscribir = CicloGrados::with('grado', 'seccion')->find($request->ciclo_grado_id);
                    if ($grado_inscribir->cant_estudiantes >= $grado_inscribir->limite_estudiantes) {
                        \DB::rollback();
                        $this->message    = "Esta seccion ya no tiene cupos.";
                        $this->result     = false;
                        $this->statusCode = 200;
                    } else if ($estudiante->role != 5) {
                        \DB::rollback();
                        $this->message    = "Solo esta permitido inscribir estudiantes.";
                        $this->result     = false;
                        $this->statusCode = 200;
                    } else if ($grado_inscribir->estado == 0) {
                        \DB::rollback();
                        $this->message    = "Este grado no esta activo.";
                        $this->result     = false;
                        $this->statusCode = 200;
                    } else if ($grado_inscribir->grado->acepta_menores == 0 && $estudiante->edad < 18) {
                        \DB::rollback();
                        $this->message    = "No se puede inscribir porque el grado no acepta menores de edad.";
                        $this->result     = false;
                        $this->statusCode = 200;
                    } else {
                        $inscripcion                 = new FichaInscripciones();
                        $inscripcion->estudiante_id  = $estudiante_id;
                        $inscripcion->user_id        = Auth::user()->id;
                        $inscripcion->ciclo_grado_id = $request->ciclo_grado_id;
                        $inscripcion->es_becado      = $request->input('es_becado', 0);
                        $inscripcion->estado         = 1;
                        $inscripcion->save();

                        $docentecursos = DocenteCursos::where('ciclo_grado_id', $request->ciclo_grado_id)
                            ->where('estado', 1)
                            ->get();
                        if ($docentecursos->count() > 0) {
                            foreach ($docentecursos as $doc => $curso) {
                                $nota = Notas::create([
                                    'ficha_inscripcion_id' => $inscripcion->id,
                                    'docente_curso_id'     => $curso->id,
                                ]);
                            }
                        }

                        $cargosGrado = CicloGradoCargos::whereRaw('ciclo_id = ? AND grado_id = ? AND estado = ?', [$grado_inscribir->ciclo_id, $grado_inscribir->grado_id, 1])->with('cargo')->get();

                        if (count($cargosGrado) > 0) {
                            foreach ($cargosGrado as $key => $value) {

                                $cargosFicha                       = new FichaInscripcionCargos();
                                $cargosFicha->ficha_inscripcion_id = $inscripcion->id;
                                $cargosFicha->ciclo_grado_cargo_id = $value->id;
                                $cargosFicha->monto                = $request->es_becado == 1 ? ($value->cargo->aplica_becados == 1 ? $value->cargo->monto_becado : $value->monto) : $value->monto;
                                $cargosFicha->estado               = 0;
                                $cargosFicha->fecha_limite_pago     = ($value->ciclo->ciclo . "-" . $value->cargo->concatMonthAndDayLatePayment());
                                $cargosFicha->frecuencia_aplicada   = $value->cargo->frecuencia_moratoria;
                                $cargosFicha->monto_mora_aplicada   = $value->cargo->monto_frecuencia;
                                $cargosFicha->save();
                            }
                        }

                        $no_estudiante                     = $grado_inscribir->cant_estudiantes + 1;
                        $grado_inscribir->cant_estudiantes = $no_estudiante;
                        $grado_inscribir->save();

                        $datosFicha = FichaInscripciones::with('estudiante', 'registro', 'grado', 'cargos')->find($inscripcion->id);

                        $moneda = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);

                        $cargos = array();
                        if (!empty($datosFicha->cargos) && count($datosFicha->cargos) > 0) {
                            foreach ($datosFicha->cargos as $key => $value) {
                                array_push($cargos, array(
                                    'descripcion' => $value->cargo_grado->cargo->descripcion,
                                    'monto'       => $moneda->formatCurrency($value->monto, 'GTQ'), /*($datosFicha->es_becado == 1 ? ($value->cargo_grado->cargo->aplica_becados == 1 ? $moneda->formatCurrency($value->cargo_grado->cargo->monto_becado, 'GTQ') : $moneda->formatCurrency($value->cargo_grado->monto, 'GTQ') ) : $moneda->formatCurrency($value->cargo_grado->monto, 'GTQ')),*/
                                    'mes_pago' => $value->cargo_grado->cargo->mes_pago,
                                ));
                            }
                        }

                        $coleccioncargos = collect($cargos)->sortBy('mes_pago');

                        $arrayreturn = array(
                            'registro'   => $datosFicha->registro->first_name . " " . $datosFicha->registro->last_name,
                            'estudiante' => array(
                                'nombres'   => $datosFicha->estudiante->nombre_completo,
                                'direccion' => (!empty($datosFicha->estudiante->direccion) ? $datosFicha->estudiante->direccion : 'N/T'),
                                'telefonos' => $datosFicha->estudiante->phones,
                                'edad'      => (!empty($datosFicha->estudiante->edad) ? $datosFicha->estudiante->edad : 'N/T'),
                                'email'     => (!empty($datosFicha->estudiante->email) ? $datosFicha->estudiante->email : 'N/T'),
                            ),
                            'encargado'  => array(
                                'nombres'   => $datosFicha->estudiante->manager() ? $datosFicha->estudiante->manager()->nombre_completo : '',
                                'direccion' =>  $datosFicha->estudiante->manager() ? $datosFicha->estudiante->manager()->direccion : '',
                                'telefonos' =>  $datosFicha->estudiante->manager() ? $datosFicha->estudiante->manager()->phones : array(),

                            ),
                            'grado'      => array(
                                'nombre'  => $datosFicha->grado->grado->nombre,
                                'seccion' => $datosFicha->grado->seccion->letra,
                                'nivel'   => $datosFicha->grado->grado->descripcion_nivel,
                            ),
                            'cargos'     => $coleccioncargos->values()->all(),
                        );

                        \DB::commit();
                        $this->records    = $arrayreturn;
                        $this->message    = "Inscripcion satisfactoria.";
                        $this->result     = true;
                        $this->statusCode = 200;
                        $this->ActivityLog($inscripcion->id, 'Inscripción del estudiante.', true);
                    }
                }
            } else {
                \DB::rollback();
                $this->message    = "Solo administradores y secretarias tiene autorizado inscribir estudiantes.";
                $this->result     = false;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function newStudentAndInscription(NewStudentAndInscriptionRequest $request){
        try{
            \DB::beginTransaction();

            if(! FichaInscripciones::usersAllowInscriptions()){
                return $this->message = "Solo administradores y secretarias pueden inscribir.";
            }

            $parents = json_decode($request->parents, true);
            if(!$parents){
                return $this->message = 'Asociar un encargado al estudiante.';
            }

            $student                        = new User();
            $student->municipio_id          = $request->municipio_id;
            $student->first_name            = $request->first_name;
            $student->last_name             = $request->last_name;
            $student->email                 = (empty($request->email) || $request->email == "") ? null : $request->email;
            $student->fecha_nacimiento      = Carbon::createFromFormat('d-m-Y', $request->fecha_nacimiento)->format('Y-m-d');
            $student->telefonos             = $request->telefonos;
            $student->direccion             = $request->direccion;
            $student->genero                = $request->genero;
            $student->generarCarnetUsuario();
            $student->role                  = 5; 
            $student->save();

            if(!$student){
                return $this->message = "Ocurrio un error almacenando los datos del estudiante.";
            }

            foreach($parents as $parent ){
                $parentStudent                  = new UserParents();
                $parentStudent->user_id         = $student->id;
                $parentStudent->parent_id       = User::getUserByUuid($parent['uuid'])->id;
                $parentStudent->parentesco      = $parent['relationship'];
                $parentStudent->es_encargado    = $parent['isManager'];
                $parentStudent->observaciones   = $parent['isManager'] ? "Encargado(a) de alumno(a)" : "Familiar de alumno(a)";
                $parentStudent->save();
            }

            $groupSelected = CicloGrados::with('grado', 'seccion')->find($request->ciclo_grado_id);
            
            if ($groupSelected->notPlacesOnGroup()){
                return $this->message    = "Esta seccion ya no tiene cupos.";
            }
            
            if(!$student->isStudent()){
                return $this->message    = "Solo esta permitido inscribir estudiantes.";
            }

            if(!$groupSelected->isEnabled()){
                return $this->message    = "Este grado no esta activo.";
            }

            if(!$groupSelected->grado->acceptedYoung() && $student->isYoung()){
                return $this->message    = "No se puede inscribir porque el grado no acepta menores de edad.";
            }
            
            $inscription                 = new FichaInscripciones();
            $inscription->estudiante_id  = $student->id;
            $inscription->user_id        = Auth::user()->id;
            $inscription->ciclo_grado_id = $request->ciclo_grado_id;
            $inscription->es_becado      = $request->input('es_becado', 0);
            $inscription->estado         = 1;
            $inscription->save();

            $courses = DocenteCursos::where('ciclo_grado_id', $request->ciclo_grado_id)
                                        ->where('estado', 1)
                                            ->get();

            if($courses){
                foreach ($courses as  $course) {
                    Notas::create([
                        'ficha_inscripcion_id' => $inscription->id,
                        'docente_curso_id'     => $course->id,
                    ]);
                }
            }  
            
            $payments = CicloGradoCargos::whereRaw('ciclo_id = ? AND grado_id = ? AND estado = ?', [$groupSelected->ciclo_id, $groupSelected->grado_id, 1])->with('cargo')->get();

            if ($payments) {
                foreach ($payments as  $pay) {
                    $paymentStudent                       = new FichaInscripcionCargos();
                    $paymentStudent->ficha_inscripcion_id = $inscription->id;
                    $paymentStudent->ciclo_grado_cargo_id = $pay->id;
                    $paymentStudent->monto                = $request->es_becado == 1 ? ($pay->cargo->aplica_becados == 1 ? $pay->cargo->monto_becado : $pay->monto) : $pay->monto;
                    $paymentStudent->estado               = 0;
                    $paymentStudent->fecha_limite_pago     = ($pay->ciclo->ciclo . "-" . $pay->cargo->concatMonthAndDayLatePayment());
                    $paymentStudent->frecuencia_aplicada   = $pay->cargo->frecuencia_moratoria;
                    $paymentStudent->monto_mora_aplicada   = $pay->cargo->monto_frecuencia;
                    $paymentStudent->save();
                }
            }

            $groupSelected->addStudentOnClass();
            $groupSelected->save();
            

            $dataInscription = FichaInscripciones::with('estudiante', 'registro', 'grado', 'cargos')
                                                    ->find($inscription->id);                                     
            $currency = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);
            
            $pays = array();
            if (!empty($dataInscription->cargos) && count($dataInscription->cargos) > 0) {
                foreach ($dataInscription->cargos as $key => $value) {
                    array_push($pays, array(
                        'descripcion'   => $value->cargo_grado->cargo->descripcion,
                        'monto'         => $currency->formatCurrency($value->monto, 'GTQ'), 
                        'mes_pago'      => $value->cargo_grado->cargo->mes_pago,
                    ));
                }
            }

            $collectPays = collect($pays)->sortBy('mes_pago');

            $arrayPays = array(
                    'registro'      => $dataInscription->registro->nombre_completo,
                    'estudiante'    => array(
                    'nombres'       => $dataInscription->estudiante->nombre_completo,
                    'direccion'     => $dataInscription->estudiante->direccion ?: '',
                    'telefonos'     => $dataInscription->estudiante->phones,
                    'edad'          => $dataInscription->estudiante->edad ?: 0, 
                    'email'         => $dataInscription->estudiante->email ?  '<a href="mailto:'.$dataInscription->estudiante->email.'">'.$dataInscription->estudiante->email."</a>" : 'N/T'
                ),
                'encargado'  => array(
                    'nombres'       => $dataInscription->estudiante->manager() ? $dataInscription->estudiante->manager()->nombre_completo : '',
                    'direccion'     =>  $dataInscription->estudiante->manager() ? $dataInscription->estudiante->manager()->direccion : '',
                    'telefonos'     =>  $dataInscription->estudiante->manager() ? $dataInscription->estudiante->manager()->phones : array()
                ),
                'grado'      => array(
                    'nombre'        => $dataInscription->grado->grado->nombre,
                    'seccion'       => $dataInscription->grado->seccion->letra,
                    'nivel'         => $dataInscription->grado->grado->descripcion_nivel,
                ),
                'cargos'     => $collectPays->values()->all(),
            );

            \DB::commit();
            $this->records    = $arrayPays;
            $this->message    = "Inscripcion satisfactoria.";
            $this->result     = true;
            $this->statusCode = 200;
            $this->ActivityLog($inscription->id, 'Inscripción del estudiante.', true);

        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function EditarInscripcionEstudiante(EditarInscripcionRequest $request)
    {
        try
        {
            \DB::beginTransaction();
            if (Auth::user()->role > 0 && Auth::user()->role < 3) {
                $id    = Hashids::decode($request->idficha)[0];
                $ficha = FichaInscripciones::with('solo_estudiante')->find($id);
                if ($ficha) {
                    $estudiante = User::find($ficha->estudiante_id);

                    if ($request->ciclo_grado_id == $ficha->ciclo_grado_id) {
                        if ($request->estado == 3) {
                            if ($this->expulsado($ficha)) {
                                $ficha->estado = 3;
                                $ficha->save();
                                \DB::commit();
                                $this->message    = "Se expulso correctamente el estudiante.";
                                $this->result     = true;
                                $this->statusCode = 200;
                                $this->ActivityLog($ficha['id'], 'Se expulso correctamente el estudiante. Observaciones: '.$request->observaciones_edicion_ficha, false);
                            } else {
                                \DB::rollback();
                                $this->message    = $this->message_editarficha;
                                $this->result     = false;
                                $this->statusCode = 200;
                            }
                        } else {
                            if ((!empty($request->es_becado) || $request->es_becado == 1) && $ficha->es_becado == 0) {
                                if ($this->darBeca($ficha)) {
                                    $ficha->es_becado = 1;
                                    $ficha->save();
                                    \DB::commit();
                                    $this->message    = "Se le asigno beca a la ficha.";
                                    $this->result     = true;
                                    $this->statusCode = 200;
                                    $this->ActivityLog($ficha['id'], 'Se le asigno beca a la ficha. Observaciones: '.$request->observaciones_edicion_ficha, false);
                                } else {
                                    \DB::rollback();
                                    $this->message    = $this->message_editarficha;
                                    $this->result     = false;
                                    $this->statusCode = 200;
                                }
                            } else if ((empty($request->es_becado) || $request->es_becado != 1) && $ficha->es_becado == 1) {
                                if ($this->quitarBeca($ficha)) {
                                    $ficha->es_becado = 0;
                                    $ficha->save();
                                    \DB::commit();
                                    $this->message    = "Se le elimino la beca a la ficha.";
                                    $this->result     = true;
                                    $this->statusCode = 200;
                                    $this->ActivityLog($ficha['id'], 'Se le elimino la beca a la ficha. Observaciones: '.$request->observaciones_edicion_ficha, false);
                                } else {
                                    \DB::rollback();
                                    $this->message    = $this->message_editarficha;
                                    $this->result     = false;
                                    $this->statusCode = 200;
                                }
                            } else {
                                $ficha->estado = $request->input('estado', $ficha->estado);
                                $ficha->save();
                                \DB::commit();
                                $this->message    = "Se edito correctamente la ficha.";
                                $this->result     = true;
                                $this->statusCode = 200;
                                $this->ActivityLog($ficha['id'], 'Se edito correctamente la ficha. Observaciones: '.$request->observaciones_edicion_ficha, false);
                            }
                        }
                    } else {
                        if ($this->cambioGrado($request->all(), $ficha)) {
                            \DB::commit();
                            $this->message    = "Se cambio de grado correctamente a la ficha.";
                            $this->result     = true;
                            $this->statusCode = 200;
                            $this->ActivityLog($ficha['id'], 'Se cambio de grado correctamente a la ficha. Observaciones: '.$request->observaciones_edicion_ficha, false);
                        } else {
                            \DB::rollback();
                            $this->message    = $this->message_editarficha;
                            $this->result     = false;
                            $this->statusCode = 200;
                        }
                    }
                } else {
                    \DB::rollback();
                    $this->message    = "No existe la ficha";
                    $this->result     = false;
                    $this->statusCode = 200;
                }
            } else {
                \DB::rollback();
                $this->message    = "Solo administradores y secretarias tiene autorizado editar la inscripcion de estudiantes.";
                $this->result     = false;
                $this->statusCode = 200;
            }

        } catch (\Exception $e) {
            \DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 200;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    private function expulsado($ficha)
    {
        $editado = false;
        $cargos  = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ? AND estado = 0', [$ficha->id])->get();

        foreach ($cargos as $key => $value) {
            $cargo         = FichaInscripcionCargos::find($value->id);
            $cargo->estado = 2;
            $cargo->save();

            if ($cargo) {
                $editado = true;
            }

        }

        if ($editado) {
            return true;
        } else {
            $this->message_editarficha = "No fue posible expulsar al estudiante";
            return false;
        }
    }

    private function darBeca($ficha)
    {
        $editado = false;
        $cargos  = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ? AND estado = 0', [$ficha->id])->with('cargo_grado')->get();

        foreach ($cargos as $key => $value) {
            $cargo        = FichaInscripcionCargos::find($value->id);
            $cargo->monto = $value->cargo_grado->cargo->aplica_becados == 1 ? $value->cargo_grado->cargo->monto_becado : $cargo->monto;
            $cargo->save();

            if ($cargo) {
                $editado = true;
            }

        }

        if ($editado) {
            return true;
        } else {
            $this->message_editarficha = "No fue posible dar beca al estudiante";
            return false;
        }
    }

    private function quitarBeca($ficha)
    {
        $editado = false;
        $cargos  = FichaInscripcionCargos::whereRaw('ficha_inscripcion_id = ? AND estado = 0', [$ficha->id])->with('cargo_grado')->get();

        foreach ($cargos as $key => $value) {
            $cargo        = FichaInscripcionCargos::find($value->id);
            $cargo->monto = $value->cargo_grado->monto;
            $cargo->save();

            if ($cargo) {
                $editado = true;
            }

        }

        if ($editado) {
            return true;
        } else {
            $this->message_editarficha = "No fue posible dar beca al estudiante";
            return false;
        }
    }

    private function cambioGrado($request, $ficha)
    {
        $mensajeerror    = '';
        $grado_inscribir = CicloGrados::with('grado', 'seccion', 'ciclo')->find($request['ciclo_grado_id']);
        $grado_salio     = CicloGrados::with('grado', 'seccion', 'ciclo')->find($ficha->ciclo_grado_id);

        $datosficha = FichaInscripciones::find($ficha->id);

        //while(!) algoritmo para recorrer los pagos realizddos, mientras la ficha anterior exista en cambio grado , ir recorriendo los pagos . hasta que termine el hilo.

        $permitir_inscripcion = false;
        if ($grado_inscribir->cant_estudiantes >= $grado_inscribir->limite_estudiantes) {
            $this->message_editarficha = "Esta seccion ya no tiene cupos.";
            return false;
        } else if ($grado_inscribir->estado == 0) {
            $this->message_editarficha = "Este grado no esta activo.";
            return false;

        } else if ($grado_inscribir->grado->acepta_menores == 0 && $ficha->solo_estudiante->edad < 18) {
            $this->message_editarficha = "No se puede inscribir porque el grado no acepta menores de edad.";
            return false;
        } else {

            $verificarfichacambiodegrado = $ficha->id;
            $cargospagados               = [];
            $sihayficha                  = false;
            do {
                $consoultarcargos = FichaInscripcionCargos::with('cargo', 'cargo_grado')->where('ficha_inscripcion_id', $verificarfichacambiodegrado)->get();

                if (count($consoultarcargos) > 0) {
                    foreach ($consoultarcargos as $key => $value) {
                        $cargo = (!empty($value->cargo) ? $value->cargo : $value->cargo_grado->cargo);

                        if ($value->estado == 1 || $value->estado == 4 || $value->estado == 5) {
                            array_push($cargospagados, array(
                                'ciclo_grado_cargo_id' => $value->ciclo_grado_cargo_id,
                                'cargo_id'             => $value->cargo_id,
                                'mes_pago'             => $cargo->mes_pago,
                                'tipo_cargo'           => $cargo->tipo_cargo,
                            ));
                        } else {
                            $eliminar = FichaInscripcionCargos::find($value->id)->delete();
                        }
                    }
                }
                $habiacambiadogrado = FichaTraslados::where('ficha_inscripcion_id_destino', $verificarfichacambiodegrado)->first();
                if ($habiacambiadogrado) {
                    $verificarfichacambiodegrado = $habiacambiadogrado->ficha_inscripcion_id_origen;
                    $sihayficha                  = true;
                } else {
                    $sihayficha = false;
                }

            } while ($sihayficha);
            $nuevaInscripcion                 = new FichaInscripciones();
            $nuevaInscripcion->estudiante_id  = $ficha->solo_estudiante->id;
            $nuevaInscripcion->user_id        = Auth::user()->id;
            $nuevaInscripcion->ciclo_grado_id = $grado_inscribir->id;
            $nuevaInscripcion->es_becado      = (!empty($request['es_becado']) ? $request['es_becado'] : 0);
            $nuevaInscripcion->estado         = 1;
            $nuevaInscripcion->save();

            $cargosGrado = CicloGradoCargos::whereRaw('ciclo_id = ? AND grado_id = ? AND estado = ?', [$grado_inscribir->ciclo_id, $grado_inscribir->grado_id, 1])->with('cargo')->get();

            if (count($cargosGrado) > 0) {

                foreach ($cargosGrado as $key => $carggrado) {

                    $coincidencia = false;
                    if (count($cargospagados) > 0) {
                        foreach ($cargospagados as $pagados) {
                            if ($carggrado->cargo->mes_pago == $pagados['mes_pago'] && $carggrado->cargo->tipo_cargo == $pagados['tipo_cargo']) {
                                $coincidencia = true;
                                break;
                            }
                        }
                    }
                    if (!$coincidencia) {
                        FichaInscripcionCargos::create([
                            'ficha_inscripcion_id'  => $nuevaInscripcion->id,
                            'ciclo_grado_cargo_id'  => $carggrado->id,
                            'monto'                 => (!empty($request['es_becado']) ? ($carggrado->cargo->aplica_becados == 1 ? $carggrado->cargo->monto_becado : $carggrado->monto) : $carggrado->monto),
                            'estado'                => 0,
                            'fecha_limite_pago'     => ($carggrado->ciclo->ciclo . "-" . $carggrado->cargo->concatMonthAndDayLatePayment()),
                            'frecuencia_aplicada'   => $carggrado->cargo->frecuencia_moratoria,
                            'monto_mora_aplicada'   => $carggrado->cargo->monto_frecuencia,
                        ]);
                        /*if($primercargodelgradoeseneroofrebrero && ($grado_salio->grado->es_semestral==1 && $grado_inscribir->grado->es_semestral==1 )  && $carggrado->cargo->mes_pago <=6)
                        {
                        $cargisficha = FichaInscripcionCargos::create([
                        'ficha_inscripcion_id' => $nuevaInscripcion->id,
                        'ciclo_grado_cargo_id' => $carggrado->id,
                        'monto' => (!empty($request['es_becado']) ? ($carggrado->cargo->aplica_becados == 1 ? $carggrado->cargo->monto_becado : $carggrado->monto) : $carggrado->monto),
                        'estado' => 0
                        ]);
                        }
                        else if(!$primercargodelgradoeseneroofrebrero && ($grado_salio->grado->es_semestral==1 && $grado_inscribir->grado->es_semestral==1) && $carggrado->cargo->mes_pago >=7){ //salio de un grado semestral a otro semestral y es del segundo bimestre
                        FichaInscripcionCargos::create([
                        'ficha_inscripcion_id' => $nuevaInscripcion->id,
                        'ciclo_grado_cargo_id' => $carggrado->id,
                        'monto' => (!empty($request['es_becado']) ? ($carggrado->cargo->aplica_becados == 1 ? $carggrado->cargo->monto_becado : $carggrado->monto) : $carggrado->monto),
                        'estado' => 0
                        ]);
                        }
                        else if($primercargodelgradoeseneroofrebrero && ($grado_salio->grado->es_semestral==1 && $grado_inscribir->grado->es_semestral==0)){ //sale de semestral a un grado normal.
                        FichaInscripcionCargos::create([
                        'ficha_inscripcion_id' => $nuevaInscripcion->id,
                        'ciclo_grado_cargo_id' => $carggrado->id,
                        'monto' => (!empty($request['es_becado']) ? ($carggrado->cargo->aplica_becados == 1 ? $carggrado->cargo->monto_becado : $carggrado->monto) : $carggrado->monto),
                        'estado' => 0
                        ]);

                        }
                        else if($primercargodelgradoeseneroofrebrero && ($grado_salio->grado->es_semestral==0 && $grado_inscribir->grado->es_semestral==1) && $carggrado->cargo->mes_pago <=6){ //sale de un grado normal y se inscribe en uno fin de semana por madurez
                        FichaInscripcionCargos::create([
                        'ficha_inscripcion_id' => $nuevaInscripcion->id,
                        'ciclo_grado_cargo_id' => $carggrado->id,
                        'monto' => (!empty($request['es_becado']) ? ($carggrado->cargo->aplica_becados == 1 ? $carggrado->cargo->monto_becado : $carggrado->monto) : $carggrado->monto),
                        'estado' => 0
                        ]);

                        }
                        else if($grado_salio->grado->es_semestral == 0 && $grado_inscribir->grado->es_semestral==0){

                        }*/

                        /**/
                        /*else if($grado_salio->grado->es_semestral==0) {
                    $cargisficha = FichaInscripcionCargos::create([
                    'ficha_inscripcion_id' => $nuevaInscripcion->id,
                    'ciclo_grado_cargo_id' => $carggrado->id,
                    'monto' => (!empty($request['es_becado']) ? ($carggrado->cargo->aplica_becados == 1 ? $carggrado->cargo->monto_becado : $carggrado->monto) : $carggrado->monto),
                    'estado' => 0
                    ]);
                    }*/
                    }
                }
            }

            $fichatraslado = FichaTraslados::create([
                'ficha_inscripcion_id_origen'  => $ficha->id,
                'ficha_inscripcion_id_destino' => $nuevaInscripcion->id,
                'user_id'                      => Auth::user()->id,
            ]);

            $docentecursos = DocenteCursos::where('ciclo_grado_id', $request['ciclo_grado_id'])
                ->where('estado', 1)
                ->get();

            if (count($docentecursos) > 0) {
                foreach ($docentecursos as $doc => $curso) {
                    $nota = Notas::create([
                        'ficha_inscripcion_id' => $nuevaInscripcion->id,
                        'docente_curso_id'     => $curso->id,
                    ]);
                }
            }

            $datosficha->update([
                'estado' => 4,
            ]);

            $no_estudiantes_grado_salio = $grado_salio->cant_estudiantes - 1;
            $grado_salio->update([
                'cant_estudiantes' => $no_estudiantes_grado_salio,
            ]);
            $no_estudiante_grado_inscribir = $grado_inscribir->cant_estudiantes + 1;

            $grado_inscribir->update([
                'cant_estudiantes' => $no_estudiante_grado_inscribir,
            ]);

            if ($fichatraslado) {
                return true;
            } else {
                $this->message_editarficha = "No se pudo cambiar de grado al estudiante.";
                return false;
            }
        }

    }

    public function getInscripcionYHistorialRecibos(Request $request, $id)
    {
        try
        {

            $moneda = new \NumberFormatter('es_GT', \NumberFormatter::CURRENCY);

            $ficha               = FichaInscripciones::with('estudiante', 'ciclo_grado', 'notas', 'registro','log')->find(Hashids::decode($id))[0];
            $estudiante          = $ficha->estudiante;
            $nivelgrado          = $ficha->ciclo_grado->grado->nivel;
            $registro            = $ficha->registro;
            $imprimirFicha       = false;
            $noReciboInscripcion = "No pagado";
            $valorInscripcion    = "0";
            $mensualidad         = "0";
            $fechaInscripcion    = "01/01/2018";

            $ciclogrado             = CicloGrados::with('ciclo', 'grado', 'seccion')->find($ficha->ciclo_grado_id);
            $fichainscripcioncargos = FichaInscripcionCargos::with('cargo_grado', 'cargo')->where('ficha_inscripcion_id', $ficha->id)->get();
            $ficharecibos           = Recibos::with('cajasesion', 'detalle')->where('estado', 1)->where('ficha_inscripcion_id', $ficha->id)->get();

            $notas = Notas::with('docentecurso', 'fichaestudiante')->where('ficha_inscripcion_id', $ficha->id)->get();

            $cargosestudiante = array();
            foreach ($fichainscripcioncargos as $key => $value) {
                if ($value->cargo_grado != null) {
                    if ($nivelgrado == $value->cargo_grado->cargo->nivel_aplica) {
                        array_push($cargosestudiante,
                            array(
                                'cargo' => $value->cargo_grado->cargo->descripcion,
                                'monto' => $moneda->formatCurrency($value->monto, 'GTQ'),
                                'status' => $value->status));
                    } else if ($value->cargo != null) {
                        if ($nivelgrado == $value->cargo->nivel_aplica) {
                            array_push($cargosestudiante, array(
                                'cargo' => $value->cargo->descripcion,
                                'monto' => $moneda->formatCurrency($value->monto, 'GTQ'),
                                'status' => $value->status));
                        }
                    }
                }

            }
            
            $pagosyrecibosrealizados = array();
            foreach ($ficharecibos as $key => $value) {
                $nombreCajero      = ucfirst($value->cajasesion->caja->cajero->first_name);
                $apellidoCajero    = ucfirst($value->cajasesion->caja->cajero->last_name);
                $sesionActiva      = $value->caja_sesion_id;
                $cajero            = $nombreCajero[0] . strtok($apellidoCajero, " ") . $sesionActiva;
                $detalle           = array();
                $sumatoriasubtotal = 0;
                $vuelto            = (!empty($value->vuelto)) ? $value->vuelto : 0;
                foreach ($value->detalle as $llave => $valor) {
                    $subTotal = ( ($valor['monto'] * $valor['cantidad']) + $valor['monto_mora'] );
                    $sumatoriasubtotal += $subTotal;
                    $arrdetalle = array(
                        'cargo'    => (is_null($valor['ficha_cargo']['cargo_grado']) ? $valor['ficha_cargo']['cargo']['descripcion'] : $valor['ficha_cargo']['cargo_grado']['cargo']['descripcion']),
                        'monto'    => $moneda->formatCurrency($valor['monto'], 'GTQ'),
                        'cantidad' => $valor['cantidad'],
                        'mora_aplicada' => $valor['mora_aplicada'],
                        'monto_mora' => $moneda->formatCurrency($valor['monto_mora'], 'GTQ'),
                        'subtotal' => $moneda->formatCurrency($subTotal, 'GTQ'),
                    );
                    array_push($detalle, $arrdetalle);

                }

                foreach($value->detalle as $inscripcion){
                    if($inscripcion['ficha_cargo']['cargo']){
                        if($inscripcion['ficha_cargo']['cargo']['tipo_cargo'] === 2){
                            $imprimirFicha       = true;
                            $noReciboInscripcion = $value->no_recibo;
                            $valorInscripcion    = $moneda->formatCurrency($inscripcion['monto'], 'GTQ');
                            $fechaInscripcion    = Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('d/m/Y');
                            break;
                        }
                    }
                }

                foreach($value->detalle as $mes){
                    if($mes['ficha_cargo']['cargo_grado']){
                        if($mes['ficha_cargo']['cargo_grado']['cargo']){
                            if($mes['ficha_cargo']['cargo_grado']['cargo']['tipo_cargo'] === 1){
                                $mensualidad = $moneda->formatCurrency($mes['monto'], 'GTQ');
                                break;
                            }
                        }
                    }
                }

                $arrayrec = array(
                    'carnet'              => $estudiante->carnet,
                    'grado'               => $ciclogrado->grado->nombre . " " . $ciclogrado->seccion->letra . " " . $ciclogrado->grado->descripcion_nivel,
                    'no_recibo'           => $value->no_recibo,
                    'cajero'              => $cajero,
                    'estudiante'          => $estudiante->nombre_completo, 
                    'estudiantedireccion' => $estudiante->direccion,
                    'estudiantetelefono'  => $estudiante->phones,
                    'caja_sesion_id'      => $value->caja_sesion_id,
                    'fecha'               => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('d-m-Y H:i:s'),
                    'sumatoriasubtotal'   => $moneda->formatCurrency($sumatoriasubtotal, 'GTQ'),
                    'vuelto'              => $moneda->formatCurrency($vuelto, 'GTQ'),
                    'total'               => $moneda->formatCurrency(($vuelto - $sumatoriasubtotal), 'GTQ'),
                    'certificate'         => $value->certificate,
                    'uuid'                => $value->uuid,
                    'serie'               => $value->serie,
                    'numero'              => $value->numero,
                    'link_fel'            => session()->get('PARAMETROS')['CERTIFICADOR.INFILE.URL.DOCUMENTO'].$value->uuid,
                    'nombre_comercial'    => session()->get('PARAMETROS')['NOMBRE_COMERCIAL'],
                    'nombre_emisor'       => session()->get('PARAMETROS')['NOMBRE_COMERCIAL'],
                    'direccion_comercial' => session()->get('PARAMETROS')['DIRECCION'].', '.session()->get('PARAMETROS')['MUNICIPIO'].', '.session()->get('PARAMETROS')['DEPARTAMENTO'],
                    'certificador'        => session()->get('PARAMETROS')['CERTIFICADOR.INFILE.NOMBRE'],
                    'nit_certificador'    => session()->get('PARAMETROS')['CERTIFICADOR.INFILE.NIT'],
                    'detalles'            => (count($detalle) > 0 ? $detalle : array()),
                );

                array_push($pagosyrecibosrealizados, $arrayrec);
            }

            $datos = array(
                'estudiante'            => array(
                    'identification'            => $estudiante->carnet,
                    'avatar'                    => $estudiante->path_profile,
                    'nombre_completo'           => $estudiante->nombre_completo,
                    'telefonos'                 => $estudiante->phones,
                    'direccion'                 => $estudiante->full_address,
                    'date_born'                 => Carbon::createFromFormat('Y-m-d', $estudiante->fecha_nacimiento)->format('d/m/Y'),
                    'edad'                      => $estudiante->edad,
                    'email'                     => $estudiante->email ?  '<a href="mailto:'.$estudiante->email.'">'.$estudiante->email.'</a>' : 'N/T',
                    'mother'                    => $estudiante->mother() ? $estudiante->mother()->nombre_completo : '',
                    'father'                    => $estudiante->father() ? $estudiante->father()->nombre_completo : '',
                    'manager'                   => $estudiante->manager() ? $estudiante->manager()->nombre_completo : '',
                    'manager_address'           => $estudiante->manager() ? $estudiante->manager()->full_address : '',
                    'manager_phones'            => $estudiante->manager() ? $estudiante->manager()->phones : '',
                    'manager_relationship'      => $estudiante->descriptionRelationship() ?: '',
                    'manager_email'             => $estudiante->manager() ? ($estudiante->manager()->email ? '<a href="mailto:'.$estudiante->manager()->email.'">'.$estudiante->manager()->email.'</a>' : '') : '',
                    'registro'                  => $registro->short_name
                ),
                'grado'                 => array(
                    'ciclo'             => $ciclogrado->ciclo->ciclo,
                    'grado'             => $ciclogrado->grado->nombre,
                    'descripcion_nivel' => $ciclogrado->grado->descripcion_nivel,
                    'seccion'           => $ciclogrado->seccion->letra,
                ),
                'cargos_estudiante'     => $cargosestudiante,
                'imprimir_ficha'        => $imprimirFicha,
                'no_recibo_inscripcion' => $noReciboInscripcion,
                'valor_inscripcion'     => $valorInscripcion,
                'mensualidad'           => $mensualidad,
                'fecha_inscripcion'     => $fechaInscripcion,
            );

            $informacionestudianteynota = array();
            $notas                      = array();
            if (!empty($ficha->notas) && count($ficha->notas) > 0) {
                foreach ($ficha->notas as $nota) {
                    if ($nota->docentecurso->estado == 1) {
                        array_push($notas, array(
                            'curso'   => $nota->docentecurso->curso->nombre,
                            'docente' => (!empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name . ' ' . $nota->docentecurso->docente->last_name : 'S/A'),
                            'nota1'   => (is_null($nota->nota1) ? 0 : $nota->nota1),
                            'nota2'   => (is_null($nota->nota2) ? 0 : $nota->nota2),
                            'nota3'   => (is_null($nota->nota3) ? 0 : $nota->nota3),
                            'nota4'   => (is_null($nota->nota4) ? 0 : $nota->nota4),
                        ));
                    }
                }
                if (count($notas) > 0) {
                    $informacionestudianteynota = array(
                        'gradonombre'            => $ciclogrado->grado->nombre . " " . $ciclogrado->seccion->letra . " " . $ciclogrado->grado->descripcion_nivel . " " . $ciclogrado->ciclo->ciclo,
                        'gradonivel'             => $ciclogrado->grado->nivel,
                        'gradoes_semestral'      => $ciclogrado->grado->es_semestral,
                        'cantidad_ingreso_notas' => $ciclogrado->grado->cantidad_ingreso_notas,
                        'fichacarnet'            => $ficha->solo_estudiante->carnet,
                        'fichanombre'            => $ficha->solo_estudiante->first_name . " " . $ficha->solo_estudiante->last_name,
                        'notas'                  => $notas,
                    );
                }
            }

            $bitacora = array();

            if($ficha->log){
                foreach ($ficha->log as $key => $log) {
                    $i = [
                        'user' => $log->user->nombre_completo,
                        'description' => $log->description,
                        'system' => $log->is_system,
                        'created_at' => $log->created_at
                    ];
                    array_push($bitacora, $i);
                }
            }

            $arreglodatos = array(
                    'uuid' => $id,
                    'informacionfichaygrado' => $datos, 
                    'historialrecibos' => $pagosyrecibosrealizados, 
                    'nota' => $informacionestudianteynota,
                    'bitacora' => $bitacora,
                    'parametros' => Session('PARAMETROS')
                );

            $this->message    = "Datos consultados exitosamente !";
            $this->result     = true;
            $this->records    = $arreglodatos;
            $this->statusCode = 200;
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    private function cargosPendientes($estudiante_id)
    {
        $estudiante = User::with('fichas')->find($estudiante_id);
        $aun_debe   = false;
        foreach ($estudiante->fichas as $key => $ficha) {
            foreach ($ficha->cargos as $key => $cargo) {
                if ($cargo->estado == 0) {
                    $aun_debe = true;
                }

            }
        }
        return $aun_debe;
    }

    public function getFichaInscripciones(Request $request)
    {

        try
        {

            $id          = session()->get('ciclo')->id;
            $estudiantes = array();
            if(!$request->tipobusqueda){
                return $this->message = 'Es obligatorio enviar el tipo de busqueda';
            }

            switch ($request->tipobusqueda) {
                case 1:
                    $grados = CicloGrados::with(['fichasimple' => function ($query) use ($request) {
                        $query->whereHas('solo_estudiante', function ($con) use ($request) {
                            $con->whereRaw('role = 5 AND (first_name LIKE ? OR last_name LIKE ?)', ['%'.$request->busqueda.'%', '%'.$request->busqueda.'%']);
                        })->orderBy('created_at', 'DESC' )->take(5);
                    }])->where('ciclo_id', $id)->get();
                    break;
                case 2:
                    $grados = CicloGrados::with(['fichasimple' => function ($query) use ($request) {
                        $query->whereHas('solo_estudiante', function ($con) use ($request) {
                            $con->where("carnet", "=", $request->busqueda);
                        });
                    }])->where('ciclo_id', $id)->get();
                    break;
            }

            foreach ($grados as $key => $value) {
                if (count($value->fichasimple) > 0) {
                    foreach ($value->fichasimple as $ficha) {

                        $idficha       = Hashids::encode($ficha->id);
                        $botonesaccion = '';
                        $spanesbecado  = '';
                        $textoestado   = '';
                        //botones acciones
                        if ($ficha->estado == 4) {
                            $editar = '<a class="btn btn-info push-5-r push-10 disabled"><i class="fa fa-pencil"></i></a>';
                        } else {
                            $editar = '<a class="btn btn-info push-5-r push-10 btn-editar-inscripcion" href="#modal-editar" data-toggle="modal" data-idficha="' . $idficha . '"><i class="fa fa-pencil"></i></a>';
                        }

                        if (Gate::allows('content-admin')) {
                            $cargos = '<a class="btn btn-primary  push-5-r push-10 btn-cargos-inscripcion" data-idficha="' . $idficha . '"><i class="si si-basket"></i></a>';
                        } else {
                            $cargos = '';
                        }

                        if ($ficha->estado == 2 || $ficha->estado == 3 || $ficha->estado == 4) {
                            $pagos = '<a class="btn btn-success push-5-r push-10 disabled"><i class="fa fa-money"></i></a>';
                        } else {
                            $pagos = '<a class="btn btn-success push-5-r push-10 btn-cobrar"  data-idestudiante="' . $idficha . '"><i class="fa fa-money"></i></a>';
                        }

                        $datos = '<a class="btn btn-warning push-5-r push-10 btn-datos-inscripcion" href="#modal-eliminar" data-toggle="modal" data-idficha="' . $idficha . '"><i class="fa fa-eye"></i></a>';
                        if (Session()->has('cajero') && Session()->get('cajero')->caja != null) {
                            if (session()->get('cajero')->caja->sesion->estado == 2) {
                                $botonesaccion = $editar . " " . $pagos . " " . $datos . " " . $cargos;
                            } else {
                                $botonesaccion = $editar . " " . $datos . " " . $cargos;
                            }

                        } else {
                            $botonesaccion = $editar . " " . $datos . " " . $cargos;
                        }

                        //fin botones acción

                        //span es becado
                        switch ($ficha->es_becado) {
                            case 1:
                                $spanesbecado = '<span style="border-bottom:2px #46c37b dashed;">Si</span>';
                                break;
                            case 0:
                                $spanesbecado = '<span style="border-bottom:2px #efa231 dashed;">No</span>';
                                break;
                        }
                        //fin es becado

                        //texto estado
                        switch ($ficha->estado) {
                            case 1:
                                $textoestado = "<label class='label label-success'>Activo</label>";
                                break;
                            case 2:
                                $textoestado = "<label class='label label-warning'>De baja</label>";
                                break;
                            case 3:
                                $textoestado = "<label class='label label-danger'>Expulsado</label>";
                                break;
                            case 4:
                                $textoestado = "<label class='label label-primary'>Cambio grado</label>";
                                break;

                        } //fin texto estado.

                        array_push($estudiantes, array(
                            'carnet'        => $ficha->estudiante->carnet ?: 'N/T',
                            'es_becado'     => $ficha->es_becado,
                            'estudiante_id' => Hashids::encode($ficha->estudiante_id),
                            'ficha_id'      => Hashids::encode($ficha->id),
                            'estudiante'    => $ficha->estudiante->nombre_completo  ?: 'N/D',
                            'grado'         => $value->gradocompleto,
                            'es_becado'     => $spanesbecado,
                            'estado'        => $textoestado,
                            'accion'        => $botonesaccion,
                        ));
                    }
                }
            }

            if (count($estudiantes) > 0) {
                $this->result     = true;
                $this->message    = "Las fichas se consultaron .";
                $this->statusCode = 200;
                $this->records    = $estudiantes;
            } else {
                $this->result     = false;
                $this->message    = "No se encontraron estudiantes.";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }

    }

    public function getFichasinscripcionesXCicloDisciplina(Request $request)
    {
        try
        {

            $grados = CicloGrados::with('grado', 'seccion', 'fichas')->where('ciclo_id', session()->get('ciclosesiondisciplina')->id)->get();

            $fichas = new Collection;
            foreach ($grados as $key => $grado) {

                if (count($grado->fichas) > 0) {
                    foreach ($grado->fichas as $key => $ficha) {
                        if ($ficha->estado == 1) {

                            $parent = $ficha->estudiante->manager() ? $ficha->estudiante->manager()->nombre_completo : '';

                            $Item = [
                                'carnet'        => $ficha->estudiante->carnet,
                                'estudiante_id' => Hashids::encode($ficha->estudiante_id),
                                'ficha_id'      => Hashids::encode($ficha->id),
                                'estudiante'    => $ficha->estudiante->nombre_completo,
                                'grado'         => $grado->grado->nombre . " " . $grado->seccion->letra . " " . $grado->grado->descripcion_nivel,
                                'encargado'     => $parent,
                                'inscribio'     => $ficha->registro->nombre_completo,
                                'estado'        => $ficha->estado,
                            ];
                            $fichas->push($Item);
                        }
                    }
                }
            }

            if (count($fichas) > 0) {
                $respuesta        = $fichas->sortBy('estudiante');
                $this->result     = true;
                $this->message    = "Las fichas se consultaron correctamente.";
                $this->statusCode = 200;
                $this->records    = $respuesta->values()->all();
            } else {
                $this->result     = false;
                $this->message    = "No se encontraron fichas.";
                $this->statusCode = 200;

            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function fichaEstudiante($id)
    {
        try
        {
            $id       = Hashids::decode($id)[0];
            $registro = FichaInscripciones::with('solo_estudiante')->find($id);

            if (empty($registro)) {
                $this->message    = 'No existe el registro.';
                $this->result     = false;
                $this->statusCode = 422;
            } else {
                $this->records    = $registro;
                $this->message    = 'Consulta satisfactoria.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function studentsByCicloGrado($id)
    {
        try
        {
            $idCicloGrado = ($id == "0") ? 0 : Hashids::decode($id)[0];
            $students = new Collection();

            if($idCicloGrado > 0){
                FichaInscripciones::whereHas('solo_estudiante')->whereCicloGradoId($idCicloGrado)->each(function(FichaInscripciones $ficha) use ($students){
                    $students->push([
                        'id' => $ficha->id_hash,
                        'name' => $ficha->solo_estudiante->nombre_completo
                    ]);
                });
            }

            $this->result = $students->count() > 0 ? true : false;
            $this->message = $this->result ? "Consulta exitosa" : "No hay registros";
            $this->statusCode = 200;
            $this->records = $students->sortBy('name')->values()->all();
            
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function BuscarFichasPorCiclosGrado(Request $request)
    {
        try
        {

            $id          = $request->idciclo;
            $estudiantes = array();
            switch ($request->tipobusqueda) {
                case 1:
                    $grados = CicloGrados::with(['grado', 'seccion', 'fichasimple' => function ($query) use ($request) {
                        $query->whereHas('solo_estudiante', function ($con) use ($request) {
                            $con->where(\DB::raw("CONCAT(last_name,' ',first_name)"), "LIKE", "%" . $request->busqueda . "%");
                        });
                    }])->where('ciclo_id', $id)->get();
                    break;
                case 2:
                    $grados = CicloGrados::with(['grado', 'seccion', 'fichasimple' => function ($query) use ($request) {
                        $query->whereHas('solo_estudiante', function ($con) use ($request) {
                            $con->where('carnet', "=", $request->busqueda);
                        });
                    }])->where('ciclo_id', $id)->get();
                    break;
            }

            foreach ($grados as $key => $value) {
                if (count($value->fichasimple) > 0) {
                    foreach ($value->fichasimple as $ficha) {
                        if ($ficha->estado == 1) {
                            array_push($estudiantes, array(
                                'id'              => Hashids::encode($ficha->id),
                                'carnet'          => $ficha->solo_estudiante->carnet,
                                'es_becado'       => $ficha->es_becado,
                                'gradoestudiante' => $value->gradocompleto,
                                'estudiante'      => array(
                                    'nombre_completo' => $ficha->solo_estudiante->nombre_completo,
                                ),
                            ));
                        }
                    }
                }
            }

            if (count($estudiantes) > 0) {
                $this->result     = true;
                $this->message    = "Las fichas se consultaron .";
                $this->statusCode = 200;
                $this->records    = $estudiantes;
            } else {
                $this->result     = false;
                $this->message    = "No se encontraron fichas.";
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }

    }
    private function array_sort_by(&$arrIni, $col, $order = SORT_ASC)
    {
        $arrAux = array();
        foreach ($arrIni as $key => $row) {
            $arrAux[$key] = is_object($row) ? $arrAux[$key] = $row->$col : $row[$col];
            $arrAux[$key] = strtolower($arrAux[$key]);
        }
        array_multisort($arrAux, $order, $arrIni);
    }

    private function ActivityLog($ficha, $description, $system){
        $data = [
            'id' => $ficha,
            'description' => $description,
            'system' => $system
        ];
        $this->setLog($data);
    }
}
