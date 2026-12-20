<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Cursos\Tarea;
use App\Movil\Nucleo\Cursos\Tema;
use DateTimeImmutable;

/** Convierte filas de MySQL en temas con sus tareas, para el alumno y para el docente. */
trait ArmaTemas
{
    /**
     * Cada fila es una tarea. Un tema sin tareas trae una sola fila, con la tarea en null.
     *
     * @param callable $aTarea recibe una fila y devuelve lo que se guarda en $tema->tareas
     */
    private function armarTemas(array $filas, callable $aTarea)
    {
        $temas = [];
        foreach ($filas as $fila) {
            if (!isset($temas[$fila->tema_id])) {
                $temas[$fila->tema_id] = new Tema($fila->tema_id, $fila->tema, $fila->tema_descripcion, $fila->credits);
            }
            if ($fila->id !== null) {
                $temas[$fila->tema_id]->tareas[$fila->id] = $aTarea($fila);
            }
        }

        return array_values($temas);
    }

    private function armarTarea($fila, Entrega $entrega = null)
    {
        return new Tarea(
            $fila->id,
            $fila->title,
            $fila->description,
            $fila->value,
            $fila->accept_delays,
            $this->fecha($fila->active_since),
            $this->fecha($fila->active_until),
            $entrega
        );
    }

    private function armarEntrega($fila)
    {
        return new Entrega($fila->status, $fila->score, $this->fecha($fila->delivered_at), $fila->path);
    }

    /** MySQL puede guardar "0000-00-00 00:00:00": es lo mismo que no tener fecha. */
    private function fecha($texto)
    {
        return $texto === null || strpos($texto, '0000-00-00') === 0 ? null : new DateTimeImmutable($texto);
    }
}
