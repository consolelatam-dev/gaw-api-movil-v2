<?php

namespace App\Movil\Http;

use Illuminate\Http\Request;

class ApagarAppAnterior
{
    /**
     * Aquí la app Flutter lee cualquier estado que no sea 200 como datos incorrectos. Con 200 y sin "result" ni
     * "records", dice que el servicio no está disponible. No agregarlos: diría que la contraseña se cambió.
     */
    const CULPAN_A_LOS_DATOS = ['mobile/login', 'mobile/change-password'];

    /** En las demás, solo con 404 la app Flutter muestra el "message" del servidor. */
    public function avisar(Request $request)
    {
        $estado = $request->is(...self::CULPAN_A_LOS_DATOS) ? 200 : 404;

        return response()->json(['message' => 'Esta versión de la app ya no funciona. Actualízala en Play Store.'], $estado);
    }

    /** Solo con un sí claro (true, 1, on, yes): ante la duda, las entregas se guardan públicas. */
    public static function estaEncendido()
    {
        return filter_var(config('movil.apagar_app_anterior'), FILTER_VALIDATE_BOOLEAN);
    }
}
