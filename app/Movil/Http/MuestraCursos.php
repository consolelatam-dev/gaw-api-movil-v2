<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Cursos\Curso;
use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Cursos\Tarea;
use App\Movil\Nucleo\Cursos\Tema;
use App\Movil\Nucleo\Cursos\Unidad;
use DateTimeInterface;
use Illuminate\Http\Request;

/** Lo que se manda igual al alumno y al docente. */
trait MuestraCursos
{
    private function cursos(array $cursos)
    {
        return array_map(function (Curso $curso) {
            return [
                'id' => $curso->id,
                'nombre' => $curso->nombre,
                'unidades' => array_map(function (Unidad $unidad) {
                    return ['id' => $unidad->id, 'nombre' => $unidad->nombre];
                }, array_values($curso->unidades)),
            ];
        }, array_values($cursos));
    }

    /** @param callable $tarea convierte cada elemento de $tema->tareas */
    private function temasCon(array $temas, callable $tarea)
    {
        return ['temas' => array_map(function (Tema $tema) use ($tarea) {
            return [
                'id' => $tema->id,
                'titulo' => $tema->titulo,
                'descripcion' => $tema->descripcion,
                'puntos' => $tema->puntos,
                'tareas' => array_map($tarea, array_values($tema->tareas)),
            ];
        }, $temas)];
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
