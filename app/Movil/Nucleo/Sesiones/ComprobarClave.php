<?php

namespace App\Movil\Nucleo\Sesiones;

use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Rechazo;

/**
 * Pide otra vez la contraseña a quien ya tiene la sesión abierta. Los fallos cuentan para el mismo límite que
 * entrar: si no, una sesión olvidada serviría para adivinar la contraseña sin freno.
 */
class ComprobarClave
{
    private $cuentas;
    private $limite;

    public function __construct(Cuentas $cuentas, LimiteDeIntentos $limite)
    {
        $this->cuentas = $cuentas;
        $this->limite = $limite;
    }

    public function ejecutar(Usuario $usuario, $clave)
    {
        $espera = $this->limite->segundosDeEspera($usuario->correo);
        if ($espera > 0) {
            throw new Rechazo(Rechazo::DEMASIADOS_INTENTOS, $espera);
        }

        $cifrada = $this->cuentas->claveCifrada($usuario->id);
        if (!$cifrada || !password_verify($clave, $cifrada)) {
            $this->limite->anotarFallo($usuario->correo);
            throw Rechazo::enCampo(Rechazo::CLAVE_ACTUAL_INCORRECTA, 'clave_actual');
        }

        $this->limite->olvidar($usuario->correo);
    }
}
