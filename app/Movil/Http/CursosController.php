<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Cursos\Tarea;
use App\Movil\Nucleo\Cursos\Tema;
use App\Movil\Nucleo\Cursos\Unidad;
use App\Movil\Nucleo\Cursos\VerCursos;
use App\Movil\Nucleo\Cursos\VerTemas;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Http\Request;

class CursosController
{
    public function listar(Request $request, VerCursos $verCursos)
    {
        $resultado = $verCursos->ejecutar($this->usuario($request), new DateTimeImmutable());
        $inscripcion = $resultado['inscripcion'];

        return response()->json([
            'ciclo' => $inscripcion ? $inscripcion->ciclo : null,
            'grado' => $inscripcion ? ['id' => $inscripcion->gradoId, 'nombre' => $inscripcion->grado] : null,
            'cursos' => array_map(function (Curso $curso) {
                return [
                    'id' => $curso->id,
                    'nombre' => $curso->nombre,
                    'unidades' => array_map(function (Unidad $unidad) {
                        return ['id' => $unidad->id, 'nombre' => $unidad->nombre];
                    }, array_values($curso->unidades)),
                ];
            }, $resultado['cursos']),
        ]);
    }

    public function temas(Request $request, VerTemas $verTemas, $unidadId)
    {
        $temas = $verTemas->ejecutar($this->usuario($request), $unidadId, new DateTimeImmutable());

        return response()->json(['temas' => array_map(function (Tema $tema) {
            return [
                'id' => $tema->id,
                'titulo' => $tema->titulo,
                'descripcion' => $tema->descripcion,
                'puntos' => $tema->puntos,
                'tareas' => array_map([$this, 'tarea'], array_values($tema->tareas)),
            ];
        }, $temas)]);
    }

    private function tarea(Tarea $tarea)
    {
        return [
            'id' => $tarea->id,
            'titulo' => $tarea->titulo,
            'instrucciones' => $tarea->instrucciones,
            'valor' => $tarea->valor,
            'abre' => $this->fecha($tarea->abre),
            'vence' => $this->fecha($tarea->vence),
            'acepta_atrasos' => $tarea->aceptaAtrasos,
            'entrega' => $tarea->entrega ? $this->entrega($tarea->entrega) : null,
        ];
    }

    private function entrega(Entrega $entrega)
    {
        return [
            'estado' => $entrega->estado,
            'nota' => $entrega->nota,
            'entregada_el' => $this->fecha($entrega->entregadaEl),
            'archivo' => $entrega->archivo,
        ];
    }

    private function fecha(DateTimeInterface $fecha = null)
    {
        return $fecha ? $fecha->format(DATE_ATOM) : null;
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
