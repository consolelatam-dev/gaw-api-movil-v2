<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Chat\AbrirConversacion;
use App\Movil\Nucleo\Chat\Contacto;
use App\Movil\Nucleo\Chat\VerContactos;
use App\Movil\Nucleo\Chat\VerSinLeer;
use DateTimeImmutable;
use Illuminate\Http\Request;

class ChatController
{
    use CuerpoJson;

    public function sinLeer(Request $request, VerSinLeer $verSinLeer)
    {
        $chat = $verSinLeer->ejecutar($this->usuario($request));

        return response()->json(['activo' => $chat['activo'], 'sin_leer' => $chat['sinLeer']]);
    }

    public function contactos(Request $request, VerContactos $verContactos)
    {
        $usuario = $this->usuario($request);
        $contactos = $verContactos->ejecutar($usuario, $request->query('clase'), new DateTimeImmutable());

        return response()->json(['contactos' => array_map(function (Contacto $contacto) use ($usuario) {
            return [
                'clase' => $contacto->claseId,
                'alumno' => $contacto->alumnoId,
                'nombre' => $contacto->nombrePara($usuario->id),
                'curso' => $contacto->curso,
                'chat' => $contacto->chatId,
            ];
        }, $contactos)]);
    }

    public function abrir(Request $request, AbrirConversacion $abrirConversacion)
    {
        $chat = $abrirConversacion->ejecutar($this->usuario($request), $this->pedido($request), new DateTimeImmutable());

        return response()->json(['id' => $chat['id']], $chat['nueva'] ? 201 : 200);
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
