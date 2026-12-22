<?php

namespace App\Movil\Http;

use Closure;

/**
 * Con el interruptor encendido, /mobile deja de atender a la app Flutter: la reconoce porque no manda su
 * número de versión. No es seguridad, ese número se puede inventar: solo separa una app de la otra.
 */
class ApagarAppAnterior
{
    /** La llama el servidor del chat, que la web todavía usa. */
    const SIEMPRE_ATIENDE = 'mobile/user-status';

    /**
     * Aquí la app Flutter lee cualquier estado que no sea 200 como datos incorrectos. Con 200 y sin los campos
     * que espera, dice que el servicio no está disponible.
     */
    const CULPAN_A_LOS_DATOS = ['mobile/login', 'mobile/change-password'];

    public function handle($request, Closure $next)
    {
        if (!self::estaEncendido() || $this->esLaAppNueva($request) || $request->is(self::SIEMPRE_ATIENDE)) {
            return $next($request);
        }

        $estado = $request->is(...self::CULPAN_A_LOS_DATOS) ? 200 : 503;

        // Sin "result" ni "records": con ellos, la app Flutter diría que la contraseña se cambió
        return response()->json(['error' => [
            'codigo' => 'app_anterior_apagada',
            'mensaje' => 'Esta versión de la app ya no funciona. Actualízala en Play Store.',
        ]], $estado);
    }

    /** Solo con un sí claro (true, 1, on, yes): ante la duda, la app Flutter sigue funcionando. */
    public static function estaEncendido()
    {
        return filter_var(config('movil.apagar_app_anterior'), FILTER_VALIDATE_BOOLEAN);
    }

    private function esLaAppNueva($request)
    {
        return ctype_digit((string) $request->header(ExigirVersion::CABECERA));
    }
}
