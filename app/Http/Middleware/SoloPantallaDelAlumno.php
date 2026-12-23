<?php

namespace App\Http\Middleware;

use Closure;

/** Las rutas viejas de Tareas que todavía usa la pantalla del alumno y su encargado. Se borran con ella en la W-14. */
class SoloPantallaDelAlumno
{
    const ALUMNO = 5;
    const ENCARGADO = 6;

    public function handle($request, Closure $next)
    {
        if (!in_array((int) $request->user()->role, [self::ALUMNO, self::ENCARGADO], true)) {
            abort(403);
        }

        return $next($request);
    }
}
