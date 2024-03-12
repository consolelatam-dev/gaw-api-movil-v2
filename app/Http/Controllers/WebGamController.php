<?php

namespace App\Http\Controllers;

use App\CicloGrados;
use App\Ciclos;
use App\DocenteCursos;
use App\FichaInscripciones;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class WebGamController extends Controller {
    private $statusCode;
    private $result;
    private $message;
    private $records;

    public function gradesTeacherPerCycle() {
        try {
            $grados = new Collection();
            $docente = Auth::user()->id;
            $ciclo = Ciclos::currentCycle()->id;
                
            CicloGrados::select(DB::raw('ciclo_grados.*'))
                ->where('ciclo_id', $ciclo)
                ->join('docente_cursos', function ($join) use ($docente) {
                    $join->on('docente_cursos.ciclo_grado_id', '=', 'ciclo_grados.id')
                        ->where('docente_cursos.user_id', $docente);
                })
                ->groupBy('ciclo_grados.id')
                ->each(function (CicloGrados $grado) use ($grados, $docente) {
                    $docenteCursos = DocenteCursos::docenteCursosGrado($docente, $grado->id);
        
                    $cursos = $docenteCursos->map(function($docenteCurso) {
                        $curso = new stdClass();
                        $curso = $docenteCurso->curso;
                        $curso->unidades = $docenteCurso->courseUnits;
                        return $curso;
                    });
        
                    $grados->push([
                        'cicloId' => $grado->ciclo_id,
                        'id' => $grado->grado->id,
                        'seccion' => $grado->seccion_id,
                        'nivel' => $grado->grado->nivel,
                        'name' => $grado->gradocompleto,
                        'cursos' => $cursos,
                    ]);
                });
            
                $this->statusCode = 200;
                $this->result     = true;
                $this->message    = 'grados';
                $this->records    = $grados;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    public function studentCoursePerCycle() {
        try {
            $cicloId = Ciclos::currentCycle()->id;
                        $usuario = Auth::user();
            $fichas = FichaInscripciones::whereEstudianteId($usuario->id)
                ->whereHas('cicloGrado.ciclo', function($query) use ($cicloId) {
                    $query->whereId($cicloId);
                })
                ->with(['cicloGrado', 'notas'])
                ->take(1)
                ->get();
    
            $ficha = $fichas[0];
            $grados = [];
            $cursos = [];

            foreach ($ficha->notas as $nota) {
                $curso = [
                    'id' => $nota->docentecurso->curso->id,
                    'nombre' => $nota->docentecurso->curso->nombre,
                    'descripcion' => $nota->docentecurso->curso->descripcion,
                    'activo' => $nota->docentecurso->curso->activo,
                    'created_at' => (string) $nota->docentecurso->curso->created_at,
                    'updated_at' => (string) $nota->docentecurso->curso->updated_at,
                    'deleted_at' => $nota->docentecurso->curso->deleted_at ? (string) $nota->docentecurso->curso->deleted_at : null,
                    'afecta_promedio' => $nota->docentecurso->curso->afecta_promedio,
                    'id_hash' => $nota->docentecurso->curso->id_hash,
                    'unidades' => $nota->docentecurso->courseUnits,
                ];
                array_push($cursos, $curso);
            }
    
            $grado = [
                'id' => $ficha->ciclogrado->grado_id,
                'nivel' => $ficha->ciclogrado->grado->nivel,
                'name' => $ficha->ciclogrado->gradocompleto,
                'cursos' => $cursos,
            ];
    
            array_push($grados, $grado);

            $this->statusCode = 200;
            $this->result     = true;
            $this->message    = 'cursos';
            $this->records    = $grados;
        } catch (\Exception $e) {
            $this->statusCode = 400;
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Por el momento no es posible acceder al sistema.';
            $this->records    = [];
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
