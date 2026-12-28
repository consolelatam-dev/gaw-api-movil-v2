<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\ConPlazo;
use DateTimeInterface;

class TareaPorEntregar
{
    use ConPlazo;

    public $id;
    /** El id de la asignación (assigned_tasks), no el de la tarea. */
    public $asignacionId;
    public $numeroDeEstado;
    /** El año del curso: un inscrito en el año siguiente guarda en la carpeta de ese año. */
    public $ciclo;
    public $gradoId;
    public $seccionId;
    public $cursoId;
    public $direccion;

    public function __construct(
        $id,
        $asignacionId,
        $numeroDeEstado,
        $aceptaAtrasos,
        $ciclo,
        $gradoId,
        $seccionId,
        $cursoId,
        DateTimeInterface $abre = null,
        DateTimeInterface $vence = null,
        $direccion = null
    ) {
        $this->id = (int) $id;
        $this->asignacionId = (int) $asignacionId;
        $this->numeroDeEstado = (int) $numeroDeEstado;
        $this->aceptaAtrasos = (bool) $aceptaAtrasos;
        $this->ciclo = (int) $ciclo;
        $this->gradoId = (int) $gradoId;
        $this->seccionId = (int) $seccionId;
        $this->cursoId = (int) $cursoId;
        $this->abre = $abre;
        $this->vence = $vence;
        $this->direccion = (string) $direccion === '' ? null : $direccion;
    }

    /** gaw guarda 2 (entregada) y 3 (calificada). */
    public function yaEntregada()
    {
        return in_array($this->numeroDeEstado, [2, 3], true);
    }

    public function calificada()
    {
        return $this->numeroDeEstado === 3;
    }

    /** La misma carpeta que usa /mobile, para que la web la encuentre igual. */
    public function carpeta()
    {
        return "tasks/ciclo-{$this->ciclo}/grado-{$this->gradoId}/seccion-{$this->seccionId}/curso-{$this->cursoId}";
    }
}
