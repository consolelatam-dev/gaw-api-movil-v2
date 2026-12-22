<?php

namespace App\Http\Middleware;

use App\Disciplina\PermisoDeDisciplina;
use Closure;

/** Qué falta puede ver o resolver cada uno lo revisa FaltasController: aquí solo se sabe quién pide, no cuál falta. */
class SoloDisciplina
{
    private $permiso;

    public function __construct(PermisoDeDisciplina $permiso)
    {
        $this->permiso = $permiso;
    }

    public function handle($request, Closure $next)
    {
        if (!$this->permiso->entra($request->user())) {
            abort(403);
        }

        return $next($request);
    }
}
