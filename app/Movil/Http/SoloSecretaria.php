<?php

namespace App\Movil\Http;

use Closure;

/**
 * Con un código se puede tomar la cuenta de otra persona, y los avisos muestran quién debe: solo administración
 * y secretaría.
 * El filtro "usuariosregistradores" de gaw no sirve aquí porque también deja pasar al rol 7.
 */
class SoloSecretaria
{
    public function handle($request, Closure $next)
    {
        $usuario = $request->user();
        if (!$usuario->isAdmin() && !$usuario->isSecretary()) {
            abort(403);
        }

        // gaw tiene apagada la protección CSRF. Otra página no puede agregar este encabezado:
        // sin él, podría hacer que el navegador de secretaría anulara códigos o mandara avisos sin que nadie lo note
        if (!$request->isMethod('GET') && !$request->ajax()) {
            abort(403);
        }

        return $next($request);
    }
}
