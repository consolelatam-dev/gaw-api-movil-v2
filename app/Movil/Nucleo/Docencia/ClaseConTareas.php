<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Cursos\Unidad;

/** Una clase del docente: un curso, como "Ciencias Naturales", en un grado, como "Primero Básico A", con sus unidades abiertas. */
class ClaseConTareas
{
    public $id;
    /** El del curso */
    public $nombre;
    /** @var Grado */
    public $grado;
    /** @var Unidad[] de la primera a la última */
    public $unidades;
    /** @var ResumenDeUnidad[] por id de unidad. Una unidad sin tareas no está */
    private $resumenes;

    public function __construct($id, $nombre, Grado $grado, array $unidades, array $resumenes)
    {
        $this->id = (int) $id;
        $this->nombre = $nombre;
        $this->grado = $grado;
        $this->unidades = array_values($unidades);
        $this->resumenes = $resumenes;
    }

    public function porCalificar(Unidad $unidad)
    {
        return isset($this->resumenes[$unidad->id]) ? $this->resumenes[$unidad->id]->porCalificar : 0;
    }

    /** @return Unidad|null la más avanzada con una tarea que ya abrió. Si no hay ninguna, la primera */
    public function unidadInicial()
    {
        foreach (array_reverse($this->unidades) as $unidad) {
            if (isset($this->resumenes[$unidad->id]) && $this->resumenes[$unidad->id]->empezo) {
                return $unidad;
            }
        }

        return $this->unidades ? $this->unidades[0] : null;
    }
}
