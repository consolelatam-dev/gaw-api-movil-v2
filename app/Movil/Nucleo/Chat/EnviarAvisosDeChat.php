<?php

namespace App\Movil\Nucleo\Chat;

use App\Movil\Nucleo\Avisos\Dispositivos;
use App\Movil\Nucleo\Avisos\EnviarATelefonos;
use App\Movil\Nucleo\Avisos\Enviador;
use App\Movil\Nucleo\Avisos\Mensaje as TextoDelAviso;
use DateTimeImmutable;

class EnviarAvisosDeChat
{
    const PERSONAS_POR_GRUPO = 100;
    const HORAS_DE_ATRASO = 24;
    const INTENTOS = 3;
    const ESPERAS = [1 => 5, 2 => 60];
    /** Si el proceso muere a la mitad, los avisos quedan apartados este tiempo y después otro los retoma. */
    const MINUTOS_APARTADO = 30;

    const ENVIADO = 'enviado';
    const POR_REINTENTAR = 'por_reintentar';
    const DESCARTADO = 'descartado';

    private $avisos;
    private $dispositivos;
    private $enviarATelefonos;

    public function __construct(AvisosDeChat $avisos, Dispositivos $dispositivos, EnviarATelefonos $enviarATelefonos)
    {
        $this->avisos = $avisos;
        $this->dispositivos = $dispositivos;
        $this->enviarATelefonos = $enviarATelefonos;
    }

    /** @return int[] cuántas personas terminaron de cada forma, como ['enviado' => 12, 'descartado' => 1] */
    public function ejecutar(DateTimeImmutable $ahora)
    {
        $apartadosHasta = $ahora->modify('+' . self::MINUTOS_APARTADO . ' minutes');
        $porPersona = [];
        foreach ($this->avisos->tomar(self::PERSONAS_POR_GRUPO, $ahora, $apartadosHasta) as $aviso) {
            if ($this->saleAhora($aviso, $ahora, $apartadosHasta)) {
                $porPersona[$aviso->usuarioId][] = $aviso;
            }
        }

        $direcciones = $this->dispositivos->direccionesDe(array_keys($porPersona));
        $cuenta = [];
        foreach ($porPersona as $usuarioId => $avisos) {
            $suyas = isset($direcciones[$usuarioId]) ? $direcciones[$usuarioId] : [];
            $resultado = $this->avisar($avisos, $suyas, $ahora, $apartadosHasta);
            $cuenta[$resultado] = (isset($cuenta[$resultado]) ? $cuenta[$resultado] : 0) + 1;
        }

        return $cuenta;
    }

    /** Descarta el que ya no sirve y mueve el que quedó fuera de horario, por ejemplo si el programador estuvo apagado. */
    private function saleAhora(AvisoDeChat $aviso, DateTimeImmutable $ahora, DateTimeImmutable $apartadosHasta)
    {
        $muyTarde = $aviso->desde < $ahora->modify('-' . self::HORAS_DE_ATRASO . ' hours');
        if ($muyTarde || $aviso->intentos >= self::INTENTOS) {
            $this->avisos->dejar($aviso, $apartadosHasta);

            return false;
        }
        $desde = HorarioDeAvisos::desde($ahora, $aviso->nivel);
        if ($desde > $ahora) {
            $this->avisos->dejar($aviso, $apartadosHasta, $desde, $aviso->intentos);

            return false;
        }

        return true;
    }

    /**
     * Una sola notificación por persona, aunque sean varias conversaciones.
     *
     * @param AvisoDeChat[] $avisos
     */
    private function avisar(array $avisos, array $direcciones, DateTimeImmutable $ahora, DateTimeImmutable $apartadosHasta)
    {
        $respuesta = $this->enviarATelefonos->ejecutar($direcciones, TextoDelAviso::chat());
        $quedaAlguno = false;
        foreach ($avisos as $aviso) {
            $intento = $aviso->intentos + 1;
            if ($respuesta === Enviador::NO_SE_PUDO && $intento < self::INTENTOS) {
                $desde = $ahora->modify('+' . self::ESPERAS[$intento] . ' minutes');
                $this->avisos->dejar($aviso, $apartadosHasta, HorarioDeAvisos::desde($desde, $aviso->nivel), $intento);
                $quedaAlguno = true;
            } else {
                $this->avisos->dejar($aviso, $apartadosHasta);
            }
        }
        if ($respuesta === Enviador::ACEPTADO) {
            return self::ENVIADO;
        }

        return $quedaAlguno ? self::POR_REINTENTAR : self::DESCARTADO;
    }
}
