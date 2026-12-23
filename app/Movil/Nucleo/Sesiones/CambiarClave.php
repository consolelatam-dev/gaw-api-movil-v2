<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;

/** Cambiar la contraseña desde la app (B-27, reglas 6 a 10) y desde la web (W-18, reglas 10 a 16). */
class CambiarClave
{
    private $cuentas;
    private $comprobarClave;

    public function __construct(Cuentas $cuentas, ComprobarClave $comprobarClave)
    {
        $this->cuentas = $cuentas;
        $this->comprobarClave = $comprobarClave;
    }

    /** @param string $huella la de la sesión de este teléfono: es la única que queda abierta */
    public function ejecutar(Usuario $usuario, $huella, $actual, $nueva)
    {
        Clave::revisarNueva($nueva, 'clave_nueva');
        $this->comprobarClave->ejecutar($usuario, $actual);
        if ($actual === $nueva) {
            throw Rechazo::enCampo(Rechazo::CLAVE_REPETIDA, 'clave_nueva');
        }

        $cifrada = password_hash($nueva, PASSWORD_BCRYPT);
        $this->cuentas->cambiarClave($usuario->id, $cifrada, $huella, new DateTimeImmutable());
    }
}
