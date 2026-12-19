<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\LimiteDeIntentos;
use Illuminate\Cache\RateLimiter;

/** Deja fallar [intentos] veces por minuto. [accion] separa los contadores: entrar, activar. */
class LimiteDeIntentosEnCache implements LimiteDeIntentos
{
    const MINUTOS = 1;

    private $contador;
    private $accion;
    private $intentos;

    public function __construct(RateLimiter $contador, $accion, $intentos)
    {
        $this->contador = $contador;
        $this->accion = $accion;
        $this->intentos = $intentos;
    }

    public function segundosDeEspera($quien)
    {
        if (!$this->contador->tooManyAttempts($this->clave($quien), $this->intentos, self::MINUTOS)) {
            return 0;
        }

        return max(1, $this->contador->availableIn($this->clave($quien)));
    }

    public function anotarFallo($quien)
    {
        $this->contador->hit($this->clave($quien), self::MINUTOS);
    }

    public function olvidar($quien)
    {
        $this->contador->clear($this->clave($quien));
    }

    private function clave($quien)
    {
        return "movil-v2-{$this->accion}:" . sha1(mb_strtolower($quien));
    }
}
