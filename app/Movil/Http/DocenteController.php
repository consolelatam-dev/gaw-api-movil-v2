<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Docencia\EntregaDeAlumno;
use App\Movil\Nucleo\Docencia\Grado;
use App\Movil\Nucleo\Docencia\TareaConResumen;
use App\Movil\Nucleo\Docencia\VerEntregas;
use App\Movil\Nucleo\Docencia\VerGrados;
use App\Movil\Nucleo\Docencia\VerTemasConResumen;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Los cursos que da un docente. */
class DocenteController
{
    use MuestraCursos;

    public function cursosQueDa(Request $request, VerGrados $verGrados)
    {
        $resultado = $verGrados->ejecutar($this->usuario($request), new DateTimeImmutable());

        return response()->json([
            'ciclo' => $resultado['ciclo'],
            'grados' => array_map(function (Grado $grado) {
                return ['id' => $grado->id, 'nombre' => $grado->nombre, 'cursos' => $this->cursosConClase($grado->cursos)];
            }, $resultado['grados']),
        ]);
    }

    public function temas(Request $request, VerTemasConResumen $verTemas, $unidadId)
    {
        $temas = $verTemas->ejecutar($this->usuario($request), $unidadId, new DateTimeImmutable());

        return response()->json($this->temasCon($temas, function (TareaConResumen $de) {
            return $this->tarea($de->tarea) + ['asignados' => $de->asignados, 'entregaron' => $de->entregaron];
        }));
    }

    public function entregas(Request $request, VerEntregas $verEntregas, $tareaId)
    {
        $entregas = $verEntregas->ejecutar($this->usuario($request), $tareaId, new DateTimeImmutable());

        return response()->json(['entregas' => array_map(function (EntregaDeAlumno $de) {
            $alumno = $de->alumno;

            return [
                'alumno' => ['id' => $alumno->id, 'nombres' => $alumno->nombres, 'apellidos' => $alumno->apellidos],
                'entrega' => $this->entrega($de->entrega) + ['direccion' => $de->entrega->direccion],
            ];
        }, $entregas)]);
    }

    /** Lo mismo que ve el alumno, más la clase: con ella se piden las notas. */
    private function cursosConClase(array $cursos)
    {
        $cursos = array_values($cursos);

        return array_map(function (Curso $curso, array $comoJson) {
            return $comoJson + ['clase' => $curso->clase];
        }, $cursos, $this->cursos($cursos));
    }
}
