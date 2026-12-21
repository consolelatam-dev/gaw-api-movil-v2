<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Cursos\Tarea;
use App\Movil\Nucleo\Cursos\VerCursos;
use App\Movil\Nucleo\Cursos\VerTemas;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Los cursos del alumno. */
class CursosController
{
    use MuestraCursos;

    public function listar(Request $request, VerCursos $verCursos)
    {
        $resultado = $verCursos->ejecutar($this->usuario($request), new DateTimeImmutable());
        $inscripcion = $resultado['inscripcion'];

        return response()->json([
            'ciclo' => $inscripcion ? $inscripcion->ciclo : null,
            'grado' => $inscripcion ? ['id' => $inscripcion->gradoId, 'nombre' => $inscripcion->grado] : null,
            'cursos' => $this->cursos($resultado['cursos']),
        ]);
    }

    public function temas(Request $request, VerTemas $verTemas, $unidadId)
    {
        $temas = $verTemas->ejecutar($this->usuario($request), $unidadId, new DateTimeImmutable());

        return response()->json($this->temasCon($temas, function (Tarea $tarea) {
            // Solo llega su propia entrega: puede abrir su archivo (regla 57)
            $entrega = $tarea->entrega ? $this->entrega($tarea->entrega) + ['direccion' => $tarea->entrega->direccion] : null;

            return $this->tarea($tarea) + ['entrega' => $entrega];
        }));
    }
}
