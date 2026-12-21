<?php

namespace App\Movil\Nucleo\Entregas;

use App\Movil\Nucleo\Cursos\Entrega;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
use Exception;

/** Reglas 59 a 66 de la etapa 7: el alumno cambia el archivo de una entrega sin calificar ni vencida. */
class CambiarEntrega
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
        $tarea = $this->tareaQueSePuedeCambiar($usuario, $tareaId, $ahora);
        $this->archivos->revisar($archivo, $topeDelServidor);

        // Subir el nuevo, cambiar la fila y recién entonces borrar el viejo: nunca se pierde la entrega (regla 64)
        $nueva = $this->archivos->subir($tarea, $archivo, $ahora);
        $this->reemplazar($usuario, $tarea, $nueva, $archivo->tipo, $ahora);

        return new CambioDeEntrega(new Entrega(2, null, $ahora, $nueva), $this->borrarAnterior($tarea, $nueva));
    }

    private function tareaQueSePuedeCambiar(Usuario $usuario, $tareaId, DateTimeInterface $ahora)
    {
        $tarea = $this->buscarTarea->ejecutar($usuario, $tareaId, $ahora);
        if ($tarea->calificada()) {
            throw new Rechazo(Rechazo::YA_CALIFICADA);
        }
        if (!$tarea->yaEntregada()) {
            throw new Rechazo(Rechazo::SIN_ENTREGA);
        }
        // Aunque acepte atrasos: una entrega a tiempo no puede pasar a ser atrasada (regla 61)
        if ($tarea->vence && $ahora > $tarea->vence) {
            throw new Rechazo(Rechazo::YA_VENCIO);
        }

        return $tarea;
    }

    private function reemplazar(Usuario $usuario, TareaPorEntregar $tarea, $nueva, $tipo, DateTimeInterface $ahora)
    {
        try {
            $reemplazada = $this->entregas->reemplazarEntrega($tarea->asignacionId, $tarea->direccion, $nueva, $tipo, $ahora);
        } catch (Exception $falla) {
            $this->borrarNueva($tarea, $nueva);
            throw $falla;
        }
        if ($reemplazada) {
            return;
        }
        // Algo cambió mientras se subía: o la calificaron o entró otro cambio antes (regla 66)
        $this->borrarNueva($tarea, $nueva);
        $ahoraEsta = $this->buscarTarea->ejecutar($usuario, $tarea->id, $ahora);
        throw new Rechazo($ahoraEsta->calificada() ? Rechazo::YA_CALIFICADA : Rechazo::ENTREGA_CAMBIADA);
    }

    /** Si el nuevo cayó en el mismo lugar que el viejo (mismo nombre en el mismo segundo), borrarlo se llevaría la entrega. */
    private function borrarNueva(TareaPorEntregar $tarea, $nueva)
    {
        if ($nueva !== $tarea->direccion) {
            $this->archivos->borrar($nueva);
        }
    }

    /**
     * El cambio ya quedó guardado: si el archivo viejo no se puede borrar, no se le dice al alumno que falló (regla 65).
     *
     * @return Exception|null la falla, para que quede en el registro
     */
    private function borrarAnterior(TareaPorEntregar $tarea, $nueva)
    {
        if ($tarea->direccion === null || $tarea->direccion === $nueva) {
            return null;
        }
        try {
            $this->archivos->borrar($tarea->direccion);

            return null;
        } catch (Exception $falla) {
            return $falla;
        }
    }
}
