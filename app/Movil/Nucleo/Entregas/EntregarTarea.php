<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
use Exception;

/** Reglas 47 a 56 de la etapa 7: el alumno entrega una tarea. */
class EntregarTarea
{
    private $buscarTarea;
    private $entregas;
    private $archivos;

    public function __construct(BuscarTareaDelAlumno $buscarTarea, Entregas $entregas, ArchivoDeEntrega $archivos)
    {
        $this->buscarTarea = $buscarTarea;
        $this->entregas = $entregas;
        $this->archivos = $archivos;
    }

    /**
     * @param ArchivoRecibido|null $archivo null si el pedido no traía archivo
     * @param int $topeDelServidor lo que deja pasar PHP en este servidor
     */
    public function ejecutar(Usuario $usuario, $tareaId, $archivo, $topeDelServidor, DateTimeInterface $ahora)
    {
        $tarea = $this->tareaQueSePuedeEntregar($usuario, $tareaId, $ahora);
        $this->archivos->revisar($archivo, $topeDelServidor);

        // Primero el archivo y después la base: nunca queda "entregada" sin archivo (regla 55)
        $direccion = $this->archivos->subir($tarea, $archivo, $ahora);
        try {
            $marcada = $this->entregas->marcarEntregada($tarea->asignacionId, $direccion, $archivo->tipo, $ahora);
        } catch (Exception $falla) {
            $this->archivos->borrar($direccion);
            throw $falla;
        }
        if (!$marcada) {
            $this->archivos->borrar($direccion);
            throw new Rechazo(Rechazo::YA_ENTREGADA);
        }

        return new Entrega(2, null, $ahora, $direccion);
    }

    private function tareaQueSePuedeEntregar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $tarea = $this->buscarTarea->ejecutar($usuario, $tareaId, $ahora);
        if ($tarea->abre && $ahora < $tarea->abre) {
            throw new Rechazo(Rechazo::TODAVIA_NO_ABRE);
        }
        if ($tarea->yaEntregada()) {
            throw new Rechazo(Rechazo::YA_ENTREGADA);
        }
        if ($tarea->vence && $ahora > $tarea->vence && !$tarea->aceptaAtrasos) {
            throw new Rechazo(Rechazo::FUERA_DE_FECHA);
        }

        return $tarea;
    }
}
