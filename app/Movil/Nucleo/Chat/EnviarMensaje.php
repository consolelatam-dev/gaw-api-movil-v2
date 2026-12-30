<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\LimiteDeIntentos;
use App\Movil\Nucleo\Planificacion\Textos;
use App\Movil\Nucleo\Rechazo;
use App\Movil\Nucleo\Sesiones\Usuario;
use DateTimeImmutable;

class EnviarMensaje
{
    const MAXIMO = 1000;
    const NUMERO_UNICO = '/\A[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/i';

    private $puerta;
    private $mensajes;
    private $limite;
    private $tiempoReal;

    public function __construct(
        PuertaDeConversacion $puerta,
        Mensajes $mensajes,
        LimiteDeIntentos $limite,
        TiempoReal $tiempoReal
    ) {
        $this->puerta = $puerta;
        $this->mensajes = $mensajes;
        $this->limite = $limite;
        $this->tiempoReal = $tiempoReal;
    }

    /**
     * El reenvío de un mensaje que sí llegó contesta con el guardado, aunque la conversación ya se haya cerrado o la
     * persona esté en el límite: si no, la app mostraría como fallido algo que el otro ya leyó.
     *
     * @param array $pedido texto y numero_unico, como llegaron en el JSON
     * @return array ['mensaje' => Mensaje, 'nuevo' => bool]
     */
    public function ejecutar(Usuario $usuario, $conversacionId, array $pedido, DateTimeImmutable $ahora)
    {
        $conversacion = $this->puerta->buscar($usuario, $conversacionId);
        $texto = $this->texto($pedido);
        $numero = $this->numeroUnico($pedido);

        $enviado = $this->mensajes->conNumero($usuario->id, $numero);
        if ($enviado) {
            return ['mensaje' => $this->deEsta($conversacion, $enviado), 'nuevo' => false];
        }
        if (!$this->puerta->dejaEscribir($conversacion, $ahora)) {
            throw new Rechazo(Rechazo::CONVERSACION_CERRADA);
        }
        $espera = $this->limite->segundosDeEspera($usuario->id);
        if ($espera > 0) {
            throw new Rechazo(Rechazo::DEMASIADOS_INTENTOS, $espera);
        }

        $avisarDesde = HorarioDeAvisos::desde($ahora->modify('+1 minute'), $conversacion->nivel);
        $guardado = $this->mensajes->guardar($conversacion, $usuario->id, $texto, $numero, $ahora, $avisarDesde);
        $this->deEsta($conversacion, $guardado['mensaje']);
        if ($guardado['nuevo']) {
            $this->limite->anotarFallo($usuario->id);
            $this->tiempoReal->avisar($conversacion->elOtro($usuario->id), $conversacion->id);
        }

        return $guardado;
    }

    private function texto(array $pedido)
    {
        $texto = Textos::revisado(isset($pedido['texto']) ? $pedido['texto'] : null, 'texto', self::MAXIMO);
        // Tampoco vale uno hecho solo de espacios especiales o caracteres invisibles, que trim no quita
        if (!preg_match('/[^\s\p{Z}\p{C}]/u', $texto)) {
            throw Rechazo::enCampo(Rechazo::MENSAJE_VACIO, 'texto');
        }

        return $texto;
    }

    private function numeroUnico(array $pedido)
    {
        $numero = isset($pedido['numero_unico']) ? $pedido['numero_unico'] : null;
        if (!is_string($numero) || !preg_match(self::NUMERO_UNICO, $numero)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'numero_unico');
        }

        return strtolower($numero);
    }

    /** Un número usado en otra conversación es una falla de la app: contestar "guardado" perdería este mensaje. */
    private function deEsta(Conversacion $conversacion, Mensaje $mensaje)
    {
        if ($mensaje->conversacionId !== $conversacion->id) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'numero_unico');
        }

        return $mensaje;
    }
}
