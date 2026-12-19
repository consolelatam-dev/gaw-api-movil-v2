<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use App\Movil\Nucleo\Notas\CursoConNotas;
use App\Movil\Nucleo\Notas\VerNotas;
use DateTimeImmutable;
use Illuminate\Http\Request;

class AlumnosController
{
    public function listar(Request $request, ConsultarAlumnos $consultarAlumnos)
    {
        $alumnos = $consultarAlumnos->ejecutar($this->usuario($request), new DateTimeImmutable());

        return response()->json(['alumnos' => array_map(function (Alumno $alumno) {
            return ['id' => $alumno->id, 'nombres' => $alumno->nombres, 'apellidos' => $alumno->apellidos];
        }, $alumnos)]);
    }

    public function notas(Request $request, VerNotas $verNotas, $alumnoId)
    {
        $resultado = $verNotas->ejecutar($this->usuario($request), $alumnoId, new DateTimeImmutable());
        $inscripcion = $resultado['inscripcion'];

        return response()->json([
            'ciclo' => $inscripcion->ciclo,
            'grado' => $inscripcion->grado,
            'unidades' => $inscripcion->unidades,
            'bloqueadas' => $inscripcion->bloqueada,
            'cursos' => array_map(function (CursoConNotas $curso) {
                return ['nombre' => $curso->nombre, 'notas' => $curso->notas, 'promedio' => $curso->promedio()];
            }, $resultado['cursos']),
        ]);
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
