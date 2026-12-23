<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Cierra las sesiones de la web que quedaron abiertas en otras computadoras cuando la contraseña cambia, sin importar
 * desde dónde: Mi cuenta, el enlace del correo, la app o secretaría (W-18, regla 16).
 *
 * La sesión guarda un resumen de la contraseña cifrada: no permite leerla, pero cambia cuando ella cambia.
 */
class CerrarSesionSiCambioLaClave
{
    const HUELLA = 'huella_de_la_clave';

    public function handle(Request $request, Closure $next)
    {
        $sesion = $request->session();
        // Se lee de la sesión y no de Auth::user(): si hay que cerrarla, nadie debe haber quedado cargado como usuario
        $id = $sesion->get(Auth::guard('web')->getName());
        if ($id) {
            $huella = self::huellaDe(DB::table('users')->where('id', $id)->value('password'));
            if (!$sesion->has(self::HUELLA)) {
                // Estaba abierta desde antes de instalar esto: se la deja seguir
                $sesion->put(self::HUELLA, $huella);
            } elseif (!hash_equals($sesion->get(self::HUELLA), $huella)) {
                $sesion->flush();
                // La pantalla de entrar que sale ahora necesita uno nuevo para poder enviar
                $sesion->regenerateToken();
            }
        }

        return $next($request);
    }

    /** Al entrar: en este navegador pudo quedar la huella de otra persona. */
    public static function recordar($sesion, $claveCifrada)
    {
        $sesion->put(self::HUELLA, self::huellaDe($claveCifrada));
    }

    private static function huellaDe($claveCifrada)
    {
        return hash('sha256', (string) $claveCifrada);
    }
}
