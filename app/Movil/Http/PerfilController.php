<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Perfil\VerPerfil;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\CambiarClave;
use App\Movil\Nucleo\Sesiones\Token;
use DateTimeImmutable;
use Illuminate\Http\Request;

class PerfilController
{
    public function ver(Request $request, VerPerfil $verPerfil)
    {
        $usuario = $this->usuario($request);
        $perfil = $verPerfil->ejecutar($usuario, new DateTimeImmutable());

        return response()->json([
            'nombres' => $usuario->nombres,
            'apellidos' => $usuario->apellidos,
            'correo' => $usuario->correo,
            'rol' => $usuario->rol(),
            'grado' => $perfil['grado'],
            'hijos' => array_map(function (Alumno $hijo) {
                return ['nombres' => $hijo->nombres, 'apellidos' => $hijo->apellidos];
            }, $perfil['hijos']),
        ]);
    }

    public function cambiarClave(Request $request, CambiarClave $cambiarClave)
    {
        // Se lee el JSON tal como llegó: gaw les quita los espacios de los extremos a los campos
        // (TrimStrings), y en una contraseña los espacios cuentan.
        $datos = json_decode($request->getContent(), true);
        $actual = isset($datos['clave_actual']) ? $datos['clave_actual'] : null;
        $nueva = isset($datos['clave_nueva']) ? $datos['clave_nueva'] : null;
        if (!is_string($actual) || !is_string($nueva) || $actual === '') {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }

        $huella = Token::huella($request->bearerToken());
        $cambiarClave->ejecutar($this->usuario($request), $huella, $actual, $nueva);

        return response('', 204);
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
