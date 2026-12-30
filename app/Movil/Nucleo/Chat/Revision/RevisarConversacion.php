<?php

namespace App\Movil\Nucleo\Chat\Revision;

use App\Movil\Nucleo\Chat\Conversacion;
use App\Movil\Nucleo\Chat\Conversaciones;
use App\Movil\Nucleo\Chat\Mensajes;
use App\Movil\Nucleo\Chat\PaginaDeMensajes;
use App\Movil\Nucleo\Chat\PuertaDelChat;
use App\Movil\Nucleo\IdDePagina;
use App\Movil\Nucleo\Planificacion\Textos;
use App\Movil\Nucleo\Rechazo;
use DateTimeInterface;

/** Un administrador lee una conversación ajena. Para el alumno y el docente no cambia nada. */
class RevisarConversacion
{
    const POR_PAGINA = 30;
    const MOTIVO_MINIMO = 10;
    const MOTIVO_MAXIMO = 255;
    /** Mientras tanto se pueden ver los mensajes anteriores sin repetir el motivo. */
    const DURA_SEGUNDOS = 3600;

    private $puerta;
    private $conversaciones;
    private $revisiones;
    private $mensajes;

    public function __construct(
        PuertaDelChat $puerta, Conversaciones $conversaciones, Revisiones $revisiones, Mensajes $mensajes
    ) {
        $this->puerta = $puerta;
        $this->conversaciones = $conversaciones;
        $this->revisiones = $revisiones;
        $this->mensajes = $mensajes;
    }

    /**
     * Primero guarda la revisión y después lee: si la lectura falla, igual queda registrado que se intentó.
     * No debe ir dentro de una transacción, que desharía el registro.
     *
     * @return array ['revision' => int, 'alumno' => int, 'pagina' => PaginaDeMensajes]
     */
    public function abrir($administradorId, $conversacionId, $motivo, DateTimeInterface $ahora)
    {
        $this->puerta->revisarEncendido();
        $conversacion = $this->conversaciones->buscar($conversacionId);
        if (!$conversacion) {
            throw new Rechazo(Rechazo::CONVERSACION_NO_ENCONTRADA);
        }
        $revisionId = $this->revisiones->guardar($conversacion->id, $administradorId, $this->motivo($motivo), $ahora);

        return ['revision' => $revisionId] + $this->pagina($conversacion, null);
    }

    /**
     * @param string $antesDe como llegó en la dirección
     * @return array ['alumno' => int, 'pagina' => PaginaDeMensajes]
     */
    public function anteriores($administradorId, $revisionId, $antesDe, DateTimeInterface $ahora)
    {
        $this->puerta->revisarEncendido();
        $revision = $this->revisiones->buscar($revisionId);
        if (!$revision || $revision->administradorId !== (int) $administradorId) {
            throw new Rechazo(Rechazo::CONVERSACION_NO_ENCONTRADA);
        }
        if ($ahora->getTimestamp() - $revision->fecha->getTimestamp() > self::DURA_SEGUNDOS) {
            throw new Rechazo(Rechazo::REVISION_VENCIDA);
        }
        $antesDe = IdDePagina::leer($antesDe, 'antes_de');
        if ($antesDe === null) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'antes_de');
        }

        return $this->pagina($this->conversaciones->buscar($revision->conversacionId), $antesDe);
    }

    private function pagina(Conversacion $conversacion, $antesDe)
    {
        // Se pide uno de más: si llega, quedan otros
        $filas = $this->mensajes->anteriores($conversacion->id, $antesDe, self::POR_PAGINA + 1);

        return ['alumno' => $conversacion->alumnoId, 'pagina' => new PaginaDeMensajes(
            array_reverse(array_slice($filas, 0, self::POR_PAGINA)), count($filas) > self::POR_PAGINA, true
        )];
    }

    private function motivo($valor)
    {
        $motivo = Textos::revisado($valor === null ? '' : $valor, 'motivo', self::MOTIVO_MAXIMO);
        // Los espacios y los caracteres invisibles no cuentan: con ellos se llegaría al mínimo sin escribir nada
        if (mb_strlen(preg_replace('/[\s\p{Z}\p{C}]+/u', '', $motivo), 'UTF-8') < self::MOTIVO_MINIMO) {
            throw Rechazo::enCampo(Rechazo::MOTIVO_CORTO, 'motivo');
        }

        return $motivo;
    }
}
