<?php

namespace App\Movil\Http;

use Closure;

/**
 * Apache guarda la conexión de cada teléfono unos segundos, por si pide algo más, y mientras tanto ese lugar no lo
 * usa nadie. Los lugares son pocos: con muchas familias a la vez se acaban aunque el servidor esté libre.
 */
class SoltarConexion
{
    public function handle($request, Closure $next)
    {
        $respuesta = $next($request);
        $respuesta->headers->set('Connection', 'close');

        return $respuesta;
    }
}
