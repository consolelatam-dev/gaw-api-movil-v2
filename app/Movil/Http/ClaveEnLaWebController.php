<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Claves\ElegirClave;
use App\Movil\Nucleo\Claves\PedirEnlace;
use App\Movil\Nucleo\Rechazo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Recuperar la contraseña desde la web (W-17). Los números son de las reglas aprobadas. */
class ClaveEnLaWebController
{
    /** Regla 7: sin sesión, la respuesta es la misma pase lo que pase. Si el correo falló, ya quedó en el registro. */
    public function pedir(Request $request, PedirEnlace $pedirEnlace)
    {
        try {
            $pedirEnlace->ejecutar($this->texto($request, 'correo'));
        } catch (Rechazo $rechazo) {
            if ($rechazo->motivo() === Rechazo::DATOS_INVALIDOS) {
                throw $rechazo;
            }
        }

        return response()->json(['mensaje' => 'Si el correo está registrado, te enviamos un enlace.']);
    }

    /** Regla 15: secretaría sí ve por qué no salió. */
    public function pedirParaOtro(Request $request, PedirEnlace $pedirEnlace)
    {
        $pedirEnlace->ejecutar($this->texto($request, 'correo'));

        return response()->json(['mensaje' => 'Enviamos el enlace. Vence en 1 hora.']);
    }

    public function ver(ElegirClave $elegirClave, $token)
    {
        return response()
            ->view('acceso.clave', ['sirve' => $elegirClave->sirve($token)])
            // La dirección lleva el enlace: que no quede en copias ni viaje a otra página
            ->withHeaders(['Cache-Control' => 'no-store, private', 'Referrer-Policy' => 'no-referrer']);
    }

    /** Regla 14: también se cierra la sesión de este navegador, para volver a la pantalla de entrar. */
    public function elegir(Request $request, ElegirClave $elegirClave, $token)
    {
        $elegirClave->ejecutar($token, $this->texto($request, 'password'));

        Auth::logout();
        $request->session()->flush();

        return response()->json(['mensaje' => 'Listo. Entra con tu contraseña nueva.']);
    }

    private function texto(Request $request, $campo)
    {
        $texto = $request->input($campo);
        if (!is_string($texto) || $texto === '') {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        return $texto;
    }
}
