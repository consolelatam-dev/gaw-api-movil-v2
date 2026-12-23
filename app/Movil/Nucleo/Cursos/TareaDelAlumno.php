<?php

namespace App\Movil\Nucleo\Cursos;

use DateTimeInterface;

/** Una tarea como la ve el alumno en la web: de qué curso y unidad es, en qué va y qué puede hacer con ella. */
class TareaDelAlumno
{
    const NO_ASIGNADA = 'no_asignada';
    const PROXIMA = 'proxima';
    const PENDIENTE = 'pendiente';
    /** Venció, pero acepta atrasos. */
    const ATRASADA = 'atrasada';
    const VENCIDA = 'vencida';

    /** @var Tarea */
    public $tarea;
    /** El curso en esa sección (docente_cursos): dos cursos pueden llamarse igual. */
    public $grupoId;
    public $curso;
    public $unidad;
    public $tema;
    /** El id de assigned_tasks, con el que la web abre el archivo. Null si no se la asignaron. */
    public $asignacionId;

    public function __construct(Tarea $tarea, $grupoId, $curso, $unidad, $tema, $asignacionId)
    {
        $this->tarea = $tarea;
        $this->grupoId = (int) $grupoId;
        $this->curso = trim($curso);
        $this->unidad = trim($unidad);
        $this->tema = trim($tema);
        $this->asignacionId = $asignacionId === null ? null : (int) $asignacionId;
    }

    /** Los de aquí, o los de Entrega cuando ya entregó: "entregada" y "calificada". */
    public function estado(DateTimeInterface $ahora)
    {
        $entrega = $this->tarea->entrega;
        if (!$entrega) {
            return self::NO_ASIGNADA;
        }
        if ($entrega->estado !== Entrega::SIN_ENTREGAR) {
            return $entrega->estado;
        }
        if ($this->tarea->todaviaNoAbre($ahora)) {
            return self::PROXIMA;
        }
        if ($this->tarea->yaNoSeEntrega($ahora)) {
            return self::VENCIDA;
        }

        return $this->tarea->vencio($ahora) ? self::ATRASADA : self::PENDIENTE;
    }

    public function puedeEntregar(DateTimeInterface $ahora)
    {
        return in_array($this->estado($ahora), [self::PENDIENTE, self::ATRASADA], true);
    }

    /** Aunque acepte atrasos, después de vencida ya no se cambia: una entrega a tiempo no puede pasar a ser atrasada. */
    public function puedeCambiar(DateTimeInterface $ahora)
    {
        return $this->estado($ahora) === Entrega::ESTADOS[2] && !$this->tarea->vencio($ahora);
    }
}
