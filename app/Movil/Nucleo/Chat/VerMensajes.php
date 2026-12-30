<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\IdDePagina;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeInterface;

class VerMensajes
{
    const POR_PAGINA = 30;

    private $puerta;
    private $mensajes;

    public function __construct(PuertaDeConversacion $puerta, Mensajes $mensajes)
    {
        $this->puerta = $puerta;
        $this->mensajes = $mensajes;
    }

    /**
     * No marca nada como leído.
     *
     * @param string|null $antesDe para ver los anteriores, como llegó en la dirección
     * @param string|null $despuesDe para traer lo nuevo, como llegó en la dirección
     * @return PaginaDeMensajes
     */
    public function ejecutar(Usuario $usuario, $conversacionId, $antesDe, $despuesDe, DateTimeInterface $ahora)
    {
        $conversacion = $this->puerta->buscar($usuario, $conversacionId);
        $antesDe = IdDePagina::leer($antesDe, 'antes_de');
        $despuesDe = IdDePagina::leer($despuesDe, 'despues_de');
        if ($antesDe !== null && $despuesDe !== null) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'antes_de');
        }

        // Se pide uno de más: si llega, quedan otros
        $filas = $despuesDe === null
            ? $this->mensajes->anteriores($conversacion->id, $antesDe, self::POR_PAGINA + 1)
            : $this->mensajes->posteriores($conversacion->id, $despuesDe, self::POR_PAGINA + 1);
        $pagina = array_slice($filas, 0, self::POR_PAGINA);

        return new PaginaDeMensajes(
            $despuesDe === null ? array_reverse($pagina) : $pagina,
            count($filas) > self::POR_PAGINA,
            !$this->puerta->dejaEscribir($conversacion, $ahora)
        );
    }
}
