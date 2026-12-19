<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\Sesiones\LimiteDeIntentos;
use Illuminate\Cache\RateLimiter;

/** Cuenta por correo y no por IP: todo un colegio puede salir a internet con la misma IP. */
class LimiteDeIntentosEnCache implements LimiteDeIntentos
{
    const INTENTOS = 5;
    const MINUTOS = 1;

    private $contador;

    public function __construct(RateLimiter $contador)
    {
        $this->contador = $contador;
    }

    public function segundosDeEspera($correo)
    {
        if (!$this->contador->tooManyAttempts($this->clave($correo), self::INTENTOS, self::MINUTOS)) {
            return 0;
        }

        return max(1, $this->contador->availableIn($this->clave($correo)));
    }

    public function anotarFallo($correo)
    {
        $this->contador->hit($this->clave($correo), self::MINUTOS);
    }

    public function olvidar($correo)
    {
        $this->contador->clear($this->clave($correo));
    }

    private function clave($correo)
    {
        return 'movil-v2-entrar:' . sha1(mb_strtolower($correo));
    }
}
