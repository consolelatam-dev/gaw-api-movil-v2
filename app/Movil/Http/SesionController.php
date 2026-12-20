<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\CerrarSesion;
use App\Movil\Nucleo\Sesiones\IniciarSesion;
use App\Movil\Nucleo\Sesiones\Token;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;
use Illuminate\Http\Request;

class SesionController
{
    public function entrar(Request $request, IniciarSesion $iniciarSesion)
    {
        $correo = $request->input('correo');
        // Se llama "password" porque gaw les quita los espacios a los demás campos
        $clave = $request->input('password');
        if (!is_string($correo) || !is_string($clave) || $correo === '' || $clave === '') {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        $sesion = $iniciarSesion->ejecutar($correo, $clave);

        return response()->json([
            'token' => $sesion['token'],
            'vence_en' => $sesion['venceEn']->format(DateTimeInterface::ATOM),
            'usuario' => $this->datosDe($sesion['usuario']),
        ], 201);
    }

    public function ver(Request $request)
    {
        $sesion = $request->attributes->get(ExigirSesion::SESION);

        return response()->json([
            'vence_en' => $sesion['venceEn']->format(DateTimeInterface::ATOM),
            'usuario' => $this->datosDe($sesion['usuario']),
        ]);
    }

    public function cerrar(Request $request, CerrarSesion $cerrarSesion)
    {
        $cerrarSesion->ejecutar(Token::huella($request->bearerToken()));

        return response('', 204);
    }

    private function datosDe(Usuario $usuario)
    {
        return [
            'id' => $usuario->id,
            'nombres' => $usuario->nombres,
            'apellidos' => $usuario->apellidos,
            'correo' => $usuario->correo,
            'rol' => $usuario->rol(),
        ];
    }
}
