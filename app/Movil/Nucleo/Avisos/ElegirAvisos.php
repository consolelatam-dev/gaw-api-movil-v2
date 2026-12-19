<?php

namespace App\Movil\Nucleo\Avisos;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

/** El teléfono dice si quiere recibir avisos. Repetirlo no cambia nada: la app lo manda cada vez que se abre. */
class ElegirAvisos
{
    /** Las direcciones de Firebase no tienen un largo fijo. Solo se acepta texto sin espacios ni acentos. */
    const DIRECCION = '/\A[\x21-\x7E]{20,512}\z/';

    private $dispositivos;

    public function __construct(Dispositivos $dispositivos)
    {
        $this->dispositivos = $dispositivos;
    }

    public function ejecutar(Usuario $usuario, $huellaDeSesion, $direccion, $recibe, DateTimeInterface $ahora)
    {
        if ($usuario->rol() !== 'encargado') {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }
        if (!is_string($direccion) || !preg_match(self::DIRECCION, $direccion) || !is_bool($recibe)) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        if ($recibe) {
            $this->dispositivos->registrar($usuario->id, $direccion, $huellaDeSesion, $ahora);
        } else {
            // También si era de quien usaba antes el teléfono: ahora lo tiene otra persona
            $this->dispositivos->quitar($direccion);
        }
    }
}
