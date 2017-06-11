<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Asistencias;

use Carbon\Carbon;

class ReportesController extends Controller
{
    private $result = false;
    private $message = '';
    private $records = array();
    private $statusCode = 200;

    public function asistencias(Request $request)
    {
    	$consulta = array();
    	$fechainicio = empty($request->fechainicio) ? false : Carbon::createFromFormat('d-m-Y')->format('Y-m-d');
    	$fechafin = empty($request->fechafin) ? false : Carbon::createFromFormat('d-m-Y')->format('Y-m-d');
    	$ficha_id = empty($request->ficha_id) ? false : $request->ficha_id;
    	$ciclo_grado_id = empty($request->ciclo_grado_id) ? false : $request->ciclo_grado_id;

    	if( !$fechafin && !$ficha_id && !$ciclo_grado_id )
    	{
    		$consulta = Asistencias::with('ficha')->get();
    	}
    	else if( !$ficha_id && !$ciclo_grado_id )
    	{
    		$consulta = Asistencias::with('ficha')->whereBetween('fechahora',[$fechainicio." 00:00:00", $fechafin." 23:59:59"])->get();
    	}
    	else if( !$fechafin && !$ciclo_grado_id )
    	{
    		$consulta = Asistencias::with('ficha')->where('ficha_inscripcion_id', $ficha_id)->get();
    	}
    	else if( !$fechafin && !$ficha_id )
    	{
    		$consulta = Asistencias::with('ficha')->where('ficha_inscripcion_id', $ficha_id)->get();
    	}

    	return $consulta;

    }
}
