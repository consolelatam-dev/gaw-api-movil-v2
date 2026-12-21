<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Avisos\VerBandeja;
use App\Movil\Nucleo\Inicio\ResumenDeHijo;
use App\Movil\Nucleo\Inicio\VerInicio;
use DateTimeImmutable;
use Illuminate\Http\Request;

class InicioController
{
    public function ver(Request $request, VerInicio $verInicio, VerBandeja $verBandeja)
    {
        $usuario = $request->attributes->get(ExigirSesion::SESION)['usuario'];
        $hijos = $verInicio->ejecutar($usuario, new DateTimeImmutable());

        return response()->json([
            'hijos' => array_map(function (ResumenDeHijo $hijo) {
                return [
                    'id' => $hijo->alumno->id,
                    'nombres' => $hijo->alumno->nombres,
                    'cobros_vencidos' => $hijo->cobrosVencidos,
                    'centavos_vencidos' => $hijo->centavosVencidos,
                    'vencido_desde' => $hijo->vencidoDesde,
                ];
            }, $hijos),
            // Viaja aquí y no en una ruta aparte: Inicio ya se pide cada vez que se abre la app (regla 11)
            'avisos_sin_leer' => $verBandeja->sinLeer($usuario),
        ]);
    }
}
