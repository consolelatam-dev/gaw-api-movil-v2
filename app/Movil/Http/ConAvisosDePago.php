<?php

namespace App\Movil\Http;

use Closure;

/** Con los avisos de pago apagados (config/movil.php) no se pueden pedir. La pantalla sí se ve. */
class ConAvisosDePago
{
    public function handle($request, Closure $next)
    {
        if (!config('movil.avisos_de_pago')) {
            abort(404);
        }

        return $next($request);
    }
}
