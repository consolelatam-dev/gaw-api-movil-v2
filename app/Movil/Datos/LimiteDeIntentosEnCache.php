<?php

namespace App\Movil\Datos;

use App\Movil\Nucleo\LimiteDeIntentos;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Str;

/** Deja intentar [intentos] veces cada [minutos]. [accion] separa los contadores: entrar, activar, enlace. */
class LimiteDeIntentosEnCache implements LimiteDeIntentos
{
    private $contador;
    private $accion;
    private $intentos;
    private $minutos;

    public function __construct(RateLimiter $contador, $accion, $intentos, $minutos = 1)
    {
        $this->contador = $contador;
        $this->accion = $accion;
        $this->intentos = $intentos;
        $this->minutos = $minutos;
    }

    public function segundosDeEspera($quien)
    {
        if (!$this->contador->tooManyAttempts($this->clave($quien), $this->intentos, $this->minutos)) {
            return 0;
        }

        return max(1, $this->contador->availableIn($this->clave($quien)));
    }

    public function anotarFallo($quien)
    {
        $this->contador->hit($this->clave($quien), $this->minutos);
    }

    public function olvidar($quien)
    {
        $this->contador->clear($this->clave($quien));
    }

    /** Sin tildes ni mayúsculas, como compara MySQL: "rósa@..." encuentra la cuenta de "rosa@...", así que cuentan juntos. */
    private function clave($quien)
    {
        return "movil-v2-{$this->accion}:" . sha1(mb_strtolower(Str::ascii($quien)));
    }
}
