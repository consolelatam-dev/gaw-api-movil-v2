<?php

namespace App\Movil\Http;

use Closure;

/**
 * Las conversaciones son privadas y casi todos los alumnos son menores: las revisa solo un administrador.
 * El filtro "admin" de gaw muestra la página de error, pero contesta 200.
 */
class SoloAdministracion
{
    public function handle($request, Closure $next)
    {
        if (!$request->user()->isAdmin()) {
            abort(403);
        }

        // gaw tiene apagada la protección CSRF. Sin este encabezado, que otra página no puede agregar,
        // se podrían registrar revisiones a nombre del administrador sin que lo note
        if (!$request->isMethod('GET') && !$request->ajax()) {
            abort(403);
        }

        return $next($request);
    }
}
