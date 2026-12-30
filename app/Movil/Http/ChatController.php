<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Chat\AbrirConversacion;
use App\Movil\Nucleo\Chat\Contacto;
use App\Movil\Nucleo\Chat\ConversacionEnLista;
use App\Movil\Nucleo\Chat\EnviarMensaje;
use App\Movil\Nucleo\Chat\MarcarLeido;
use App\Movil\Nucleo\Chat\Mensaje;
use App\Movil\Nucleo\Chat\PedirPase;
use App\Movil\Nucleo\Chat\VerContactos;
use App\Movil\Nucleo\Chat\VerConversaciones;
use App\Movil\Nucleo\Chat\VerMensajes;
use App\Movil\Nucleo\Chat\VerSinLeer;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Http\Request;

class ChatController
{
    use CuerpoJson;

    public function sinLeer(Request $request, VerSinLeer $verSinLeer)
    {
        $chat = $verSinLeer->ejecutar($this->usuario($request));

        return response()->json([
            'activo' => $chat['activo'],
            'sin_leer' => $chat['sinLeer'],
            'tiempo_real' => $chat['tiempoReal'],
        ]);
    }

    public function pase(Request $request, PedirPase $pedirPase)
    {
        return response()->json($pedirPase->ejecutar($this->usuario($request), $this->pedido($request)));
    }

    public function lista(Request $request, VerConversaciones $verConversaciones)
    {
        $usuario = $this->usuario($request);
        $pagina = $verConversaciones->ejecutar($usuario, $request->query('antes_de'), new DateTimeImmutable());

        return response()->json([
            'chats' => array_map(function (ConversacionEnLista $chat) use ($usuario, $pagina) {
                return [
                    'id' => $chat->id,
                    'curso' => $chat->curso,
                    'grado' => $chat->grado,
                    'ciclo' => $chat->ciclo,
                    'con' => $chat->con,
                    'sin_leer' => $chat->sinLeer,
                    'solo_lectura' => !in_array($chat->id, $pagina['abiertas'], true),
                    'ultimo' => $this->mensaje($chat->ultimo, $usuario->id),
                ];
            }, $pagina['chats']),
            'hay_mas' => $pagina['hayMas'],
        ]);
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

    public function mensajes(Request $request, VerMensajes $verMensajes, $chatId)
    {
        $usuario = $this->usuario($request);
        $pagina = $verMensajes->ejecutar(
            $usuario, $chatId, $request->query('antes_de'), $request->query('despues_de'), new DateTimeImmutable()
        );

        return response()->json([
            'mensajes' => array_map(function (Mensaje $mensaje) use ($usuario) {
                return $this->mensaje($mensaje, $usuario->id);
            }, $pagina->mensajes),
            'hay_mas' => $pagina->hayMas,
            'solo_lectura' => $pagina->soloLectura,
        ]);
    }

    public function enviar(Request $request, EnviarMensaje $enviarMensaje, $chatId)
    {
        $usuario = $this->usuario($request);
        $envio = $enviarMensaje->ejecutar($usuario, $chatId, $this->pedido($request), new DateTimeImmutable());

        return response()->json($this->mensaje($envio['mensaje'], $usuario->id), $envio['nuevo'] ? 201 : 200);
    }

    public function leido(Request $request, MarcarLeido $marcarLeido, $chatId)
    {
        $marcarLeido->ejecutar($this->usuario($request), $chatId, $this->pedido($request));

        return response('', 204);
    }

    private function mensaje(Mensaje $mensaje, $usuarioId)
    {
        return [
            'id' => $mensaje->id,
            'texto' => $mensaje->texto,
            'fecha' => $mensaje->fecha->format(DateTimeInterface::ATOM),
            'mio' => $mensaje->autorId === (int) $usuarioId,
        ];
    }

    private function usuario(Request $request)
    {
        return $request->attributes->get(ExigirSesion::SESION)['usuario'];
    }
}
