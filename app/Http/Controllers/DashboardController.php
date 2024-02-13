<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

use App\Users;
use App\FichaInscripciones;
use App\Cajas;
use App\CajaSesiones;
use App\Recibos;
use App\Asistencias;
use App\CicloGrados;
use App\Ciclos;
use App\DocenteCursos;
use App\Faltas;
use App\Notas;

use Carbon\Carbon;

use Auth;

class DashboardController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;
    private $request = array();

    public function dashboard(Request $request){
        try
        {
            $this->request = $request;
            $arraydatos = array();
            if(Auth::user()->isAdmin() || Auth::user()->isSecretary())
            {
                $arraydatos = $this->dashboardadmin();  
            }
            else if(Auth::user()->isTeacher())
            {
                $arraydatos = $this->dashboarddocente();
            }
            else if(Auth::user()->isStudent()){
                $arraydatos = $this->dashboardEstudiante();
            }
            else if(Auth::user()->isParent())
            {
                $arraydatos = $this->dashboardEncargado();
            }

            if(count($arraydatos) > 0){            
                $this->records = $arraydatos;
                $this->message = 'Resumen del sistema.';
                $this->result = true;
                $this->statusCode = 200;
            }else{
                $this->message = "No se encontraron datos";
                $this->result = true;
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

    private function dashboardadmin(){
            $fecha = empty($this->request->fecha) ? Carbon::now()->format('Y-m-d') : Carbon::createFromFormat('d-m-Y', $this->request->fecha)->format('Y-m-d');

            $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
            $decimal = new \NumberFormatter('es_GT', \NumberFormatter::DECIMAL);

            $fechainicio = $fecha." 00:00:00";
            $fechafin= $fecha." 23:59:59";
            $datos = array();
            $cobros = 0;
            $totalCobros = 0;
            $asistencias = 0;
            $cajerosAlta = $cajerosBaja = $cajerosActivos = $cajerosHibernando = 0;
            $estudiantesActivos = $estudiantesBaja = $estudiantesExpulsados = 0;

            if(Auth::user()->role == 1)
            {
                $recibos = Recibos::whereBetween('created_at',[$fechainicio,$fechafin])->where('estado',1)->with('detallerecibo')->get();
                $asistencias = Asistencias::whereBetween('fechahora',[$fechainicio,$fechafin])->count();

                foreach ($recibos as $key => $recibo) 
                {
                    ++$cobros;
                    foreach ($recibo->detallerecibo as $key => $detalle) 
                    {
                        $totalCobros += ($detalle->monto * $detalle->cantidad) + $detalle->monto_mora;
                    }
                }

                $cajerosAlta = Cajas::where('estado','<',2)->count();
                $cajerosBaja = Cajas::where('estado',2)->count();
                $cajerosActivos = Cajas::where('sesion_activa','>',0)->count();
                $cajerosHibernando = CajaSesiones::where('estado', 1)->count();

                $ciclo = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
                if($ciclo)
                {
                    $grados = CicloGrados::where('ciclo_id', $ciclo->id)->get();
                    foreach ($grados as $key => $grado) 
                    {
                        $estudiantesActivos += FichaInscripciones::whereRaw('ciclo_grado_id = ? AND estado = 1',[$grado->id])->count();

                        $estudiantesBaja += FichaInscripciones::whereRaw('ciclo_grado_id = ? AND estado = 2',[$grado->id])->count();

                        $estudiantesExpulsados += FichaInscripciones::whereRaw('ciclo_grado_id = ? AND estado = 3',[$grado->id])->count();
                    }
                }
            }
            else if(Auth::user()->isSecretary())
            {
                $recibos = Recibos::whereBetween('created_at',[$fechainicio,$fechafin])->whereEstado(1)->with('detallerecibo')->whereHas('cajasesion', function($query){
                    $query->whereCajaUserId(Auth::user()->id);})->get();
                $asistencias = Asistencias::whereBetween('fechahora',[$fechainicio,$fechafin])->count();
                
                foreach ($recibos as $key => $recibo) 
                {
                    ++$cobros;
                    $totalCobros += $recibo->total_receipt;
                }
            }
            else if(Auth::user()->isTeacher())
            {
                $this->message = "docente";
            }
            else if(Auth::user()->isDoorman())
            {
                $this->message = "conserje";
            }
            else if(Auth::user()->isStudent())
            {
                $this->message = "estudiante o encargado";
            }
            else
            {
                throw new \Exception("No tiene autorizado estar aqui");              
            }
            
            $datos = [
                'cobros' => $cobros,
                'total_cobros' => $moneda->formatCurrency($totalCobros, 'GTQ'),
                'asistencias' => $asistencias,
                'cajeros_alta' => $cajerosAlta,
                'cajeros_baja' => $cajerosBaja,
                'cajeros_activos' => $cajerosActivos,
                'cajeros_hibernando' => $cajerosHibernando,
                'estudiantes_activos' => $estudiantesActivos,
                'estudiantes_baja' => $estudiantesBaja,
                'estudiantes_expulsados' => $estudiantesExpulsados
            ];


            return $datos;

    }

    private function dashboarddocente(){
        $fecha = empty($this->request->fecha) ? Carbon::now()->format('Y-m-d') : Carbon::createFromFormat('d-m-Y', $this->request->fecha)->format('Y-m-d');

        $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
        $decimal = new \NumberFormatter('es_GT', \NumberFormatter::DECIMAL);

        $fechainicio = $fecha." 00:00:00";
        $fechafin= $fecha." 23:59:59";



        $totalgrados = 0;
        $totalcursos = 0;
        $totalestudiantes = 0;
        $totalfaltas = 0;
        $totalnotas = 0;
        $totalinasistencias = 0;

        $totalfaltas += Faltas::where('user_id',Auth::user()->id)->count();
        $ciclo = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
        if($ciclo)
        {
            $grados = CicloGrados::where('ciclo_id', $ciclo->id)->get();
            if(count($grados)){

                foreach ($grados as $key => $grado) 
                {
                    $cursos = DocenteCursos::where('user_id',Auth::user()->id)->where('ciclo_grado_id',$grado->id)->get();
                    $estudiantesxgrado = FichaInscripciones::whereRaw('ciclo_grado_id = ? AND estado = 1',[$grado->id])->count();
                    if(count($cursos) > 0){
                        $totalgrados++;
                        $totalcursos += count($cursos);
                        $totalestudiantes += $estudiantesxgrado;
                    }
                }
            }
        }

        return array(
            'total_grados' => $totalgrados,
            'total_cursos' => $totalcursos,
            'total_estudiantes' => $totalestudiantes,
            'total_faltas' => $totalfaltas
            );
    }

    private function dashboardEstudiante(){
        $fecha = empty($this->request->fecha) ? Carbon::now()->format('Y-m-d') : Carbon::createFromFormat('d-m-Y', $this->request->fecha)->format('Y-m-d');

        $ciclo = (empty($this->request->ciclo) || $this->request->ciclo == 0 )? Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail() : Ciclos::find($this->request->ciclo);
        $semestrereporte = empty($this->request->semestre) ? 1 : $this->request->semestre;
        $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
        $decimal = new \NumberFormatter('es_GT', \NumberFormatter::DECIMAL);

        $fechainicio = $fecha." 00:00:00";
        $fechafin= $fecha." 23:59:59";
        if($ciclo)
        {
            $grados = CicloGrados::with('grado')->where('ciclo_id', $ciclo->id)->get();
            $datosgrado = array();
            $ficha = array();
            foreach ($grados as $key => $grado) 
            {
                $estudiantesActivos = FichaInscripciones::with('cargost')->whereRaw('ciclo_grado_id = ? AND estado = ? AND estudiante_id = ?',[$grado->id,1,$this->request->user()->id])->first();

                if($estudiantesActivos){
                    $datosgrado = $grado;
                    $ficha = $estudiantesActivos;
                    break;
                }
            }
            if($ficha){
                $consultanotas = Notas::with('docentecurso','fichaestudiante')->where('ficha_inscripcion_id',$ficha->id)->get();
                $consultaasistencia = Asistencias::whereBetween('fechahora',[$fechainicio,$fechafin])->where('ficha_inscripcion_id',$ficha->id)->get();
                $consultafaltas = Faltas::with('registro','resolvio','detalles','faltassanciones')->where('ficha_inscripcion_id',$ficha->id)->get();


                $notas = array();
                $asistencias = array();
                $faltas = array();
                $cargosestudiante = new Collection();
                
                if(!empty($consultanotas) && count($consultanotas) > 0){        
                    foreach ($consultanotas as  $nota){
                        if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $semestrereporte){
                            array_push($notas,array(
                                'curso' => $nota->docentecurso->curso->nombre,
                                'docente' => ( !empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),                                 
                                'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
                                'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
                                'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
                                'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4)
                            ));
                        }
                    }
                }
                if(count($ficha->cargost)){
                    if(count($ficha->cargost) > 0){
                        foreach ($ficha->cargost as $pago) {
                            $cargo = !is_null($pago->cargo) ? $pago->cargo : $pago->cargo_grado->cargo;
                            $array = [
                                'estado' => $pago->estado,
                                'descripcion' => $cargo->descripcion,
                                'mes_pago' => $cargo->mes_pago,
                                'tipo_cargo' => $cargo->tipo_cargo,
                            ];
                            $cargosestudiante->push($array);
                        }
                    }
                }
                if(count($consultaasistencia)){
                    foreach ($consultaasistencia as $key => $asistencia){
                        array_push($asistencias, array(
                            'id' => $asistencia->id,
                            'observaciones' => $asistencia->observaciones,
                            'estado' => $asistencia->estado,
                            'fechahora' => Carbon::parse($asistencia->fechahora)->format('d-m-Y H:i:s')
                        ));
                    }
                }

                if(count($consultafaltas)){
                    foreach ($consultafaltas as $key => $falta) {
                        $registro = (empty($falta->registro) ? "N/T" : $falta->registro->nombre_completo);
                        $resolvio = (empty($falta->resolvio) ? "N/T" : $falta->resolvio->nombre_completo);
                        array_push($faltas,array(
                            'descripcion' => (empty($falta->descripcion) ? "N/T" : $falta->descripcion),
                            'resolucion' => (empty($falta->resolucion) ? "N/T" : $falta->resolucion),
                            'registro' => $registro,
                            'resolvio' => $resolvio
                        ));
                    }
                }
                return array(
                    'grado' => $datosgrado['gradocompleto'],
                    'grado_nivel' => $datosgrado['grado']['nivel'],
                    'gradoes_semestral' => $datosgrado['grado']['es_semestral'],
                    'cantidad_ingreso_notas' => $datosgrado['grado']['cantidad_ingreso_notas'],
                    'carnet' => (is_null(Auth::user()->carnet) ? "N/T" : Auth::user()->carnet),
                    'notas' => $notas,
                    'cargos' => $cargosestudiante->sortBy('mes_pago')->values()->all(),
                    'asistencias' => $asistencias,
                    'faltas'=> $faltas,
                    'redondear_notas' => Session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] === "TRUE" ? 1 : 0,
                    'solvente' => $this->estaSolvente($ciclo, Auth::user()),
                );
            }
        }
    }

    private function dashboardEncargado(){
         $fecha = empty($this->request->fecha) ? Carbon::now()->format('Y-m-d') : Carbon::createFromFormat('d-m-Y', $this->request->fecha)->format('Y-m-d');

        $ciclo = (empty($this->request->ciclo) || $this->request->ciclo == 0 )? Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail() : Ciclos::find($this->request->ciclo);
        $semestrereporte = empty($this->request->semestre) ? 1 : $this->request->semestre;
        $idestudiante = $this->request->idestudiante;


        $moneda = new \NumberFormatter('es_GT',  \NumberFormatter::CURRENCY);
        $decimal = new \NumberFormatter('es_GT', \NumberFormatter::DECIMAL);

        $fechainicio = $fecha." 00:00:00";
        $fechafin= $fecha." 23:59:59";
        if($ciclo)
        {
            $grados = CicloGrados::with('grado')->where('ciclo_id', $ciclo->id)->get();
            $datosgrado = array();
            $ficha = array();
            foreach ($grados as $key => $grado) 
            {
                $estudiantesActivos = FichaInscripciones::with('cargost')->whereRaw('ciclo_grado_id = ? AND estado = ? AND estudiante_id = ?',[$grado->id,1,$idestudiante])->first();

                if($estudiantesActivos){
                    $datosgrado = $grado;
                    $ficha = $estudiantesActivos;
                    break;
                }
            }
            if($ficha){
                $consultanotas = Notas::with('docentecurso','fichaestudiante')->where('ficha_inscripcion_id',$ficha->id)->get();
                $consultaasistencia = Asistencias::whereBetween('fechahora',[$fechainicio,$fechafin])->where('ficha_inscripcion_id',$ficha->id)->get();
                $consultafaltas = Faltas::with('registro','resolvio','detalles','faltassanciones')->where('ficha_inscripcion_id',$ficha->id)->get();


                $notas = array();
                $asistencias = array();
                $faltas = array();
                $cargosestudiante = new Collection();
                
                if(!empty($consultanotas) && count($consultanotas) > 0){        
                    foreach ($consultanotas as  $nota){
                        if($nota->docentecurso->estado == 1 && $nota->docentecurso->periodo == $semestrereporte){
                            array_push($notas,array(
                                'curso' => $nota->docentecurso->curso->nombre,
                                'docente' => ( !empty($nota->docentecurso->docente) ? $nota->docentecurso->docente->first_name .' '.$nota->docentecurso->docente->last_name : 'S/A'),                                 
                                'nota1' => (is_null($nota->nota1) ? 0  : $nota->nota1),
                                'nota2' => (is_null($nota->nota2) ? 0  : $nota->nota2),
                                'nota3' => (is_null($nota->nota3) ? 0  : $nota->nota3),
                                'nota4' => (is_null($nota->nota4) ? 0  : $nota->nota4)
                            ));
                        }
                    }
                }
                if(count($ficha->cargost)){
                    if(count($ficha->cargost) > 0){
                        foreach ($ficha->cargost as $pago) {
                            $cargo = !is_null($pago->cargo) ? $pago->cargo : $pago->cargo_grado->cargo;
                            $array = [
                                'estado' => $pago->estado,
                                'descripcion' => $cargo->descripcion,
                                'mes_pago' => $cargo->mes_pago,
                                'tipo_cargo' => $cargo->tipo_cargo,
                            ];
                            $cargosestudiante->push($array);
                        }
                    }
                }
                if(count($consultaasistencia)){
                    foreach ($consultaasistencia as $key => $asistencia){
                        array_push($asistencias, array(
                            'id' => $asistencia->id,
                            'observaciones' => $asistencia->observaciones,
                            'estado' => $asistencia->estado,
                            'fechahora' => Carbon::parse($asistencia->fechahora)->format('d-m-Y H:i:s')
                        ));
                    }
                }

                if(count($consultafaltas)){
                    foreach ($consultafaltas as $key => $falta) {
                        $registro = (empty($falta->registro) ? "N/T" : $falta->registro->nombre_completo);
                        $resolvio = (empty($falta->resolvio) ? "N/T" : $falta->resolvio->nombre_completo);
                        array_push($faltas,array(
                            'descripcion' => (empty($falta->descripcion) ? "N/T" : $falta->descripcion),
                            'resolucion' => (empty($falta->resolucion) ? "N/T" : $falta->resolucion),
                            'registro' => $registro,
                            'resolvio' => $resolvio
                        ));
                    }
                }
                return array(
                    'grado' => $datosgrado['gradocompleto'],
                    'grado_nivel' => $datosgrado['grado']['nivel'],
                    'gradoes_semestral' => $datosgrado['grado']['es_semestral'],
                    'cantidad_ingreso_notas' => $datosgrado['grado']['cantidad_ingreso_notas'],
                    'carnet' => (is_null(Auth::user()->carnet) ? "N/T" : Auth::user()->carnet),//$ficha->carnet,
                    'notas' => $notas,
                    'cargos' => $cargosestudiante->sortBy('mes_pago')->values()->all(),
                    'asistencias' => $asistencias,
                    'faltas'=> $faltas
                );
            }
        }
    }

    private function estaSolvente($ciclo, $user) {
        try {
            if(!$ciclo) return false;

            $grados = CicloGrados::with('grado')->where('ciclo_id', $ciclo->id)->get();
            $ficha = array();

            foreach ($grados as $grado) {
                $estudiantesActivos = FichaInscripciones::with('cargost')
                    ->whereRaw(
                        'ciclo_grado_id = ? AND estado = ? AND estudiante_id = ?',
                        [$grado->id, 1, $user->id]
                    )->first();

                if($estudiantesActivos) {
                    $ficha = $estudiantesActivos;
                    break;
                }
            }

            if(!$ficha) return false;

            $cargosestudiante = new Collection();

            if(count($ficha["cargost"]) <= 0) return false;

            foreach ($ficha["cargost"] as $pago) {
                $cargo = !is_null($pago->cargo) ? $pago->cargo : $pago->cargo_grado->cargo;
                $array = [
                    'estado' => $pago->estado,
                    'descripcion' => $cargo->descripcion,
                    'mes_pago' => $cargo->mes_pago,
                    'tipo_cargo' => $cargo->tipo_cargo,
                ];
                $cargosestudiante->push($array);
            }
            
            $cargosEstudianteOrdenados = $cargosestudiante->sortBy('mes_pago')->values()->all();

            foreach ($cargosEstudianteOrdenados as $cargoEstudiante) {
                if($cargoEstudiante['mes_pago'] == Carbon::now()->month &&
                 $cargoEstudiante['tipo_cargo'] == 1 &&
                 $cargoEstudiante['estado'] == 1
                ) {
                    return true;
                }
            }

            return false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
