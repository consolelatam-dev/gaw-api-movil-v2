<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class PuertaDeConversacion
{
    private $puerta;
    private $conversaciones;
    private $contactos;

    public function __construct(PuertaDelChat $puerta, Conversaciones $conversaciones, Contactos $contactos)
    {
        $this->puerta = $puerta;
        $this->conversaciones = $conversaciones;
        $this->contactos = $contactos;
    }

    /**
     * Una ajena contesta lo mismo que una que no existe.
     *
     * @return Conversacion
     */
    public function buscar(Usuario $usuario, $conversacionId)
    {
        $this->puerta->revisar($usuario);
        $conversacion = $this->conversaciones->buscar($conversacionId);
        if (!$conversacion || !$conversacion->esDe($usuario->id)) {
            throw new Rechazo(Rechazo::CONVERSACION_NO_ENCONTRADA);
        }

        return $conversacion;
    }

    /** Se escribe mientras los dos sigan siendo contactos. Si la clase cambió de docente, el anterior solo lee. */
    public function dejaEscribir(Conversacion $conversacion, DateTimeInterface $ahora)
    {
        $contacto = $this->contactos->buscar(
            $conversacion->claseId, $conversacion->alumnoId, (int) $ahora->format('Y')
        );

        return $contacto !== null && $contacto->docenteId === $conversacion->docenteId;
    }
}
