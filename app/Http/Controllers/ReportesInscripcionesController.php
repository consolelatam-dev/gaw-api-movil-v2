<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FichaInscripciones;
use App\CicloGrados;
use App\Reportes\ReportePdf;
use Excel;
use PDF;
use Hashids;
use Carbon\Carbon;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Jsonable;

class ReportesInscripcionesController extends Controller
{
    const FILAS_POR_TABLA = 500;

    private $messaje = '';
    private $result = false;
    private $records = array();
    private $statusCode = 200;

    protected $filtroReporte = '';
    protected $ordenFiltro   = '';

	 public function reporteexcelinscripciones(Request $request){
       $registros = $this->ConsultaReportes($request);
           Excel::create('Reporte ' .date('d - m - Y') , function($excel) use ($registros) {
     
                $excel->sheet('Reporte ' .date('d - m - Y') , function($sheet) use ($registros)  {
                    $sheet->loadView('layouts.reportes.inscripciones.excelreporte', array('inscripciones' => $registros));
                });
            })->export('xls');
    }

     public function reportepdfinscripciones(Request $request){
      ini_set('memory_limit', '256M');
      ini_set("max_execution_time", 70);
      return (new ReportePdf('Letter'))->respuesta($this->partesDelPdf($this->ConsultaReportes($request)), 'Reporte'.date('d-m-Y'));
    }

    private function partesDelPdf($registros){
      yield view('layouts.reportes.inscripciones.pdf.encabezado', ['cantidad' => count($registros)])->render();
      $desde = 1;
      foreach (array_chunk($registros, self::FILAS_POR_TABLA) as $inscripciones) {
        yield view('layouts.reportes.inscripciones.pdf.tabla', compact('inscripciones', 'desde'))->render();
        $desde += count($inscripciones);
      }
      yield view('layouts.reportes.inscripciones.pdf.pie')->render();
    }

   	public function reportesDataTable(Request $request)
   	{
   		try
   		{
   			$registros = $this->PaginarColecciones($request,$this->ConsultaReportes($request));

   			if(count($registros)>0)
   			{
   				$this->records = $registros;
   				$this->message = "Registros consultados exitosamente.";
   				$this->result = true;
   				$this->statusCode = 200;
   			}
   			else
   			{
   				$this->message = "No existen registros.";
   				$this->result = false;
   				$this->statusCode = 200;
   			}
   		}
   		catch (\Exception $e) 
     {
         $this->message = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
         $this->result = false;
         $this->statusCode = 500;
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


    public function PaginarColecciones($request,$colleccion){
        $page =  (!empty($request['page']) ? $request['page'] : 1);
        $perPage = 120;
        $offset = ($page * $perPage) - $perPage; 

        return new LengthAwarePaginator(
          array_slice($colleccion, $offset, $perPage, true), 
          count($colleccion),
          $perPage, 
          $page, 
          ['path' => $request->url(), 'query' => $request->query()] 
        );
      }

      
    private function ordenarConFiltrosConsultaReporte($arreglo){
        $coll = array();
        switch ($this->filtroReporte) {
          case 1:
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('estudiante');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('estudiante');
              break;
            }
          break;
          case 2:
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('carnet');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('carnet');
              break;
            }
          break;
          case 3:
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('fecha');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('fecha');
              break;
            }
          break;
          case 4:
            switch ($this->ordenFiltro) {
              case 1:
                $coll = collect($arreglo)->sortBy('edad_estudiante');
              break;
              case 2:
                $coll = collect($arreglo)->sortByDesc('edad_estudiante');
              break;
            }
          break;
        }
        return (array)$arrayDatosFiltrados = $coll->values()->all();
    }



     private function ConsultaReportes($request){
          $this->filtroReporte = $request->filtroreporte;
          $this->ordenFiltro   = $request->ordenfiltro;

          $fichas = $this->consultaFiltrada($request)->get()->map(function ($ficha) {
              return $this->filaDelReporte($ficha);
          });
          return $this->ordenarConFiltrosConsultaReporte($fichas->all());
     }

    private function consultaFiltrada($request){
        $consulta = FichaInscripciones::with('estudiante.parents','ciclogrado_reporte','registro')->orderBy('created_at','desc');
        $this->filtrarPorFechas($consulta, $request);
        $this->filtrarPorGrado($consulta, $this->decodificar($request->ciclo), $this->decodificar($request->grado), (int) $request->nivel);

        $columnas = [
            'estudiante_id' => $this->decodificar($request->idestudiante),
            'user_id' => $this->decodificar($request->inscribio),
            'es_becado' => (int) $request->es_becado,
            'estado' => (int) $request->estado,
        ];
        foreach ($columnas as $columna => $valor) {
            if ($valor !== 0) {
                $consulta->where($columna, $valor);
            }
        }
        return $consulta;
    }

    private function filtrarPorFechas($consulta, $request){
        if (!empty($request->fecha_inicio)) {
            $consulta->where('created_at', '>=', Carbon::createFromFormat('d-m-Y', $request->fecha_inicio)->format('Y-m-d')." 00:00:00");
        }
        if (!empty($request->fecha_fin)) {
            $consulta->where('created_at', '<=', Carbon::createFromFormat('d-m-Y', $request->fecha_fin)->format('Y-m-d')." 23:59:59");
        }
    }

    private function filtrarPorGrado($consulta, $ciclo, $grado, $nivel){
        if ($ciclo === 0 && $grado === 0 && $nivel === 0) {
            return;
        }
        $consulta->whereIn('ciclo_grado_id', function ($cicloGrados) use ($ciclo, $grado, $nivel) {
            $cicloGrados->select('cg.id')->from('ciclo_grados as cg')
                        ->join('grados as g', 'g.id', '=', 'cg.grado_id')
                        ->whereNull('cg.deleted_at');
            if ($ciclo !== 0) { $cicloGrados->where('cg.ciclo_id', $ciclo); }
            if ($grado !== 0) { $cicloGrados->where('cg.id', $grado); }
            if ($nivel !== 0) { $cicloGrados->where('g.nivel', $nivel); }
        });
    }

    private function filaDelReporte($ficha){
        $estudiante = $ficha->estudiante;
        $grado = $ficha->ciclogrado_reporte;
        $encargado = $this->encargadoDe($estudiante);
        return array(
            'id' => $ficha->id,
            'carnet' => $estudiante['carnet'] ?: 'N/T',
            'esbecado' => $ficha->es_becado,
            'estado' => $ficha->estado,
            'estudiante' => $estudiante['nombre_completo'],
            'edad_estudiante' => $estudiante['edad'],
            'encargado' => $encargado ? $encargado->nombre_completo : '',
            'grado' => $grado['grado']['nombre']." ".$grado['seccion']['letra']." ".$grado['grado']['descripcion_nivel']." ".$grado['ciclo']['ciclo'],
            'inscribio' => $ficha->registro['nombre_completo'],
            'fecha' => Carbon::createFromFormat('Y-m-d H:i:s', $ficha->created_at)->toDateTimeString()
        );
    }

    private function encargadoDe($estudiante){
        if (!$estudiante->isStudent()) {
            return null;
        }
        $familiares = $estudiante->parents;
        $familiar = $familiares->where('es_encargado', 1)->first() ?: $familiares->first();
        return $familiar ? $familiar->parent : null;
    }

    private function decodificar($hash){
        return empty($hash) ? 0 : Hashids::decode($hash)[0];
    }

}
