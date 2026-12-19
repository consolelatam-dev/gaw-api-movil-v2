<?php

namespace App\Movil;

use App\Movil\Datos\CuentasEnMySql;
use App\Movil\Datos\LimiteDeIntentosEnCache;
use App\Movil\Datos\SesionesEnMySql;
use App\Movil\Nucleo\Sesiones\Cuentas;
use App\Movil\Nucleo\Sesiones\LimiteDeIntentos;
use App\Movil\Nucleo\Sesiones\Sesiones;
use Illuminate\Support\ServiceProvider;

/** Une cada interfaz del núcleo con la clase que la cumple. */
class MovilServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(Cuentas::class, CuentasEnMySql::class);
        $this->app->bind(Sesiones::class, SesionesEnMySql::class);
        $this->app->bind(LimiteDeIntentos::class, LimiteDeIntentosEnCache::class);
    }
}
