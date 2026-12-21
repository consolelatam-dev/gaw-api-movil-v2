<?php

namespace App\Movil\Nucleo\Planificacion;

/** Un tema como está guardado, con lo que valen sus tareas. Sirve para revisar si algo cabe. */
class TemaPlaneado
{
    public $id;
    public $titulo;
    public $puntos;
    /** @var int[] lo que vale cada tarea en centésimas, por id de tarea */
    public $tareas;

    public function __construct($id, $titulo, $puntos, array $tareas = [])
    {
        $this->id = (int) $id;
        $this->titulo = trim($titulo);
        $this->puntos = (int) $puntos;
        $this->tareas = $tareas;
    }

    /** @param int|null $sinTarea la que se está editando: su valor viejo no cuenta */
    public function sumaDeTareas($sinTarea = null)
    {
        $tareas = $this->tareas;
        unset($tareas[$sinTarea]);

        return array_sum($tareas);
    }
}
