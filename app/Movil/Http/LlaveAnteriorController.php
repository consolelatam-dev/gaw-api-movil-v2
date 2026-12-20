<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Rechazo;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Provisional: lo que guardan el alumno (entregar) y el docente (temas, tareas y notas) sigue en /mobile,
 * que no acepta la sesión de v2. Con ella, la app pide aquí una llave de /mobile sin volver a preguntar
 * la contraseña. Se borra cuando todo eso pase a v2.
 */
class LlaveAnteriorController
{
    public function crear(Request $request)
    {
        $usuario = $request->attributes->get(ExigirSesion::SESION)['usuario'];
        if (!in_array($usuario->rol(), ['alumno', 'docente'], true)) {
            throw new Rechazo(Rechazo::SIN_PERMISO);
        }

        $cuenta = User::findOrFail($usuario->id);
        $token = Auth::guard('mobile')->login($cuenta);
        // /mobile solo acepta la última llave que quedó guardada aquí
        $cuenta->remember_token = $token;
        $cuenta->save();

        return response()->json(['token' => $token]);
    }
}
