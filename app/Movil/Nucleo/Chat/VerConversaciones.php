<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\IdDePagina;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerConversaciones
{
    const POR_PAGINA = 30;

    private $puerta;
    private $conversaciones;
    private $contactos;

    public function __construct(PuertaDelChat $puerta, Conversaciones $conversaciones, Contactos $contactos)
    {
        $this->puerta = $puerta;
        $this->conversaciones = $conversaciones;
        $this->contactos = $contactos;
    }

    /**
     * @param string|null $antesDe el id del último mensaje de la última conversación que se tiene, como llegó en la dirección
     * @return array ['chats' => ConversacionEnLista[], 'abiertas' => int[] en las que se puede escribir, 'hayMas' => bool]
     */
    public function ejecutar(Usuario $usuario, $antesDe, DateTimeInterface $ahora)
    {
        $this->puerta->revisar($usuario);
        $antesDe = IdDePagina::leer($antesDe, 'antes_de');

        // Se pide una de más: si llega, quedan otras
        $filas = $this->conversaciones->deUsuario($usuario->id, $antesDe, self::POR_PAGINA + 1);
        $chats = array_slice($filas, 0, self::POR_PAGINA);

        return [
            'chats' => $chats,
            'abiertas' => $this->contactos->chatsAbiertos(array_column($chats, 'id'), (int) $ahora->format('Y')),
            'hayMas' => count($filas) > self::POR_PAGINA,
        ];
    }
}
