<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** Regla 110: el alumno abre el archivo que él entregó. */
class AbrirMiEntrega
{
    private $buscarTarea;
    private $darEnlace;

    public function __construct(BuscarTareaDelAlumno $buscarTarea, DarEnlace $darEnlace)
    {
        $this->buscarTarea = $buscarTarea;
        $this->darEnlace = $darEnlace;
    }

    /** @return EnlaceDeArchivo */
    public function ejecutar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $tarea = $this->buscarTarea->ejecutar($usuario, $tareaId, $ahora);
        if (!$tarea->yaEntregada() || $tarea->direccion === null) {
            throw new Rechazo(Rechazo::SIN_ENTREGA);
        }

        return $this->darEnlace->ejecutar($tarea->direccion, $ahora);
    }
}
