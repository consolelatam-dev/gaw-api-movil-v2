<?php

namespace App\Movil\Http;

use Closure;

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
