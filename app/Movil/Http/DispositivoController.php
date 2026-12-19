<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Avisos\ElegirAvisos;
use App\Movil\Nucleo\Sesiones\Token;
use DateTimeImmutable;
use Illuminate\Http\Request;

class DispositivoController
{
    public function elegir(Request $request, ElegirAvisos $elegirAvisos)
    {
        $elegirAvisos->ejecutar(
            $request->attributes->get(ExigirSesion::SESION)['usuario'],
            Token::huella($request->bearerToken()),
            $request->input('direccion'),
            $request->input('recibe'),
            new DateTimeImmutable()
        );

        return response('', 204);
    }
}
