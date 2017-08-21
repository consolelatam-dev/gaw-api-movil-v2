<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            $role = Auth::user()->role;
            $arraydatos = array();
            if($role == 1 || $role == 2)
            {
                $arraydatos = $this->dashboardadmin();  
            }
            else if($role == 3)
            {
                $arraydatos = $this->dashboarddocente();
            }
            else if($role == 5 || $role == 6)
            {
                $this->message = "estudiante o encargado";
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
                        $totalCobros += $detalle->monto * $detalle->cantidad;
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
            else if(Auth::user()->role == 2)
            {
                $this->message = "secretaria";
            }
            else if(Auth::user()->role == 3)
            {
                $this->message = "docente";
            }
            else if(Auth::user()->role == 4)
            {
                $this->message = "conserje";
            }
            else if(Auth::user()->role == 5)
            {
                $this->message = "estudiante o encargado";
            }
            else
            {
                throw new \Exception("No tiene autorizado esta aqui");              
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

    }

    private function dashboardEncargado(){
   
    }
}
