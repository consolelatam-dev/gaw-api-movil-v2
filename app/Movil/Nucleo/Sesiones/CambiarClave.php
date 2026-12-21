<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Rechazo;
use DateTimeImmutable;

/**
 * B-27, reglas 6 a 10. Los fallos cuentan para el mismo límite que entrar: si no, un teléfono
 * olvidado con la sesión abierta serviría para adivinar la contraseña sin freno.
 */
class CambiarClave
{
    private $cuentas;
    private $limite;

    public function __construct(Cuentas $cuentas, LimiteDeIntentos $limite)
    {
        $this->cuentas = $cuentas;
        $this->limite = $limite;
    }

    /** @param string $huella la de la sesión de este teléfono: es la única que queda abierta */
    public function ejecutar(Usuario $usuario, $huella, $actual, $nueva)
    {
        Clave::revisarNueva($nueva, 'clave_nueva');

        $espera = $this->limite->segundosDeEspera($usuario->correo);
        if ($espera > 0) {
            throw new Rechazo(Rechazo::DEMASIADOS_INTENTOS, $espera);
        }
        $this->comprobarActual($usuario, $actual);
        if ($actual === $nueva) {
            throw Rechazo::enCampo(Rechazo::CLAVE_REPETIDA, 'clave_nueva');
        }

        $cifrada = password_hash($nueva, PASSWORD_BCRYPT);
        $this->cuentas->cambiarClave($usuario->id, $cifrada, $huella, new DateTimeImmutable());
    }

    private function comprobarActual(Usuario $usuario, $actual)
    {
        $cifrada = $this->cuentas->claveCifrada($usuario->id);
        if (!$cifrada || !password_verify($actual, $cifrada)) {
            $this->limite->anotarFallo($usuario->correo);
            throw Rechazo::enCampo(Rechazo::CLAVE_ACTUAL_INCORRECTA, 'clave_actual');
        }

        $this->limite->olvidar($usuario->correo);
    }
}
