<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Sesiones\IdentificarUsuario;
use Closure;

/** Portero de las rutas privadas: sin un token vigente, la petición no llega al controlador. */
class ExigirSesion
{
    const SESION = 'sesionMovil';

    private $identificar;

    public function __construct(IdentificarUsuario $identificar)
    {
        $this->identificar = $identificar;
    }

    public function handle($request, Closure $next)
    {
        $sesion = $this->identificar->ejecutar($request->bearerToken());
        $request->attributes->set(self::SESION, $sesion);

        return $next($request);
    }
}
