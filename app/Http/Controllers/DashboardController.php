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


use Carbon\Carbon;
use Auth;

class DashboardController extends Controller
{
    private $message = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;

    public function dashboard(Request $request)
    {
    	try
    	{
    		$fecha = empty($request->fecha) ? Carbon::now()->format('Y-m-d') : Carbon::createFromFormat('d-m-Y', $request->fecha)->format('Y-m-d');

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

    			/*$dia1 = strtotime(Carbon::now()->subDays(7)." 00:00:00");
    			$dia2 = strtotime(Carbon::now()->format('Y-m-d') ." 23:59.59");
    			$dias = 0;
    			$diasSemana = array('Lun','Mar','Mie','Jue','Vie','Sab','Dom');
    			for ($i=$dia1;$i<=$dia2;$i+=86400)
    			{
    			}*/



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
    		$this->records = $datos;
    		$this->message = 'Resumen del sistema.';
    		$this->result = true;
    		$this->statusCode = 200;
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
}
