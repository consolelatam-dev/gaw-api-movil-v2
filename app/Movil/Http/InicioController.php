<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Inicio\ResumenDeHijo;
use App\Movil\Nucleo\Inicio\VerInicio;
use DateTimeImmutable;
use Illuminate\Http\Request;

class InicioController
{
    public function ver(Request $request, VerInicio $verInicio)
    {
        $usuario = $request->attributes->get(ExigirSesion::SESION)['usuario'];

        return response()->json(['hijos' => array_map(function (ResumenDeHijo $hijo) {
            return [
                'id' => $hijo->alumno->id,
                'nombres' => $hijo->alumno->nombres,
                'cobros_vencidos' => $hijo->cobrosVencidos,
                'centavos_vencidos' => $hijo->centavosVencidos,
                'vencido_desde' => $hijo->vencidoDesde,
            ];
        }, $verInicio->ejecutar($usuario, new DateTimeImmutable()))]);
    }
}
