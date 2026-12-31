<?php

namespace App\Movil\Http;

use Closure;

class NoGuardarCopia
{
    public function handle($request, Closure $next)
    {
        $respuesta = $next($request);
        // Son conversaciones privadas y la computadora puede ser compartida: que el navegador no guarde copia
        $respuesta->headers->set('Cache-Control', 'no-store, private');

        return $respuesta;
    }
}
