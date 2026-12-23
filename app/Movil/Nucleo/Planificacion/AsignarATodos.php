<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Decisión B de la W-12: asigna la tarea a todos los de la sección que no la tienen. Repetirlo no hace nada. */
class AsignarATodos
{
    private $loSuyo;
    private $planificacion;

    public function __construct(LoSuyo $loSuyo, Planificacion $planificacion)
    {
        $this->loSuyo = $loSuyo;
        $this->planificacion = $planificacion;
    }

    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $hoy)
    {
        $this->loSuyo->unidadDeTarea($usuario, $tareaId, $hoy);
        $this->planificacion->asignarATodos($tareaId);
    }
}
