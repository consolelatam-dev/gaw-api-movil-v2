<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Rechazo;
use Closure;

/**
 * Pide actualizar a las versiones de la app que ya no sirven. Ante la duda deja pasar: sin mínima
 * configurada, o sin un número en la petición, no se bloquea a nadie.
 */
class ExigirVersion
{
    const CABECERA = 'App-Version';

    public function handle($request, Closure $next)
    {
        $minima = (int) config('movil.version_minima');
        $version = (string) $request->header(self::CABECERA);

        if (ctype_digit($version) && (int) $version < $minima) {
            throw new Rechazo(Rechazo::VERSION_VIEJA);
        }

        return $next($request);
    }
}
