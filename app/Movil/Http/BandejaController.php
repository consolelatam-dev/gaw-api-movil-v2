<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Avisos\AvisoRecibido;
use App\Movil\Nucleo\Avisos\VerBandeja;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Http\Request;

class BandejaController
{
    public function ver(Request $request, VerBandeja $verBandeja)
    {
        $bandeja = $verBandeja->ejecutar($this->usuario($request));

        return response()->json([
            'avisos' => array_map(function (AvisoRecibido $aviso) {
                $mensaje = $aviso->mensaje();

                return [
                    'id' => $aviso->id,
                    'tipo' => $aviso->tipo,
                    'titulo' => $mensaje->titulo,
                    'texto' => $mensaje->texto,
                    'enviado_en' => $aviso->enviadoEn->format(DateTimeInterface::ATOM),
                    'leido' => $aviso->leido,
                ];
            }, $bandeja['avisos']),
            'sin_leer' => $bandeja['sinLeer'],
        ]);
    }

    public function marcarLeidos(Request $request, VerBandeja $verBandeja)
    {
        $verBandeja->marcarLeidos($this->usuario($request), $request->input('hasta'), new DateTimeImmutable());

        return response('', 204);
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
