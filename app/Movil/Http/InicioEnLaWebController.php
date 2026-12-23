<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Inicio\VerInicioDelDocente;
use App\Movil\Nucleo\Inicio\VerMiAsistencia;
use DateTimeImmutable;
use Illuminate\Http\Request;

/** Los Inicios del docente y del alumno en la web (W-16). Lo que depende del ciclo va en NotasDelAlumnoEnLaWebController. */
class InicioEnLaWebController
{
    use PedidoDeLaWeb;

    public function docente(Request $request, VerInicioDelDocente $verInicio)
    {
        $totales = $verInicio->ejecutar($this->usuario($request), new DateTimeImmutable());

        return response()->json([
            'grados' => $totales->grados,
            'cursos' => $totales->cursos,
            'estudiantes' => $totales->estudiantes,
            'faltas' => $totales->faltas,
        ]);
    }

    public function asistencia(Request $request, VerMiAsistencia $verAsistencia)
    {
        $asistencia = $verAsistencia->ejecutar($this->usuario($request), $request->query('fecha'), new DateTimeImmutable());

        return response()->json([
            'entrada' => $this->hora($asistencia->entrada),
            'salida' => $this->hora($asistencia->salida),
        ]);
    }

    private function hora($cuando)
    {
        return $cuando ? (new DateTimeImmutable($cuando))->format('d-m-Y H:i:s') : null;
    }
}
