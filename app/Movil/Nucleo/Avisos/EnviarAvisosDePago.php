<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;

/** Saca un grupo de los avisos en espera. Se llama cada minuto. */
class EnviarAvisosDePago
{
    const POR_GRUPO = 100;
    const ABRE = 7;
    const CIERRA = 19;
    const HORAS_DE_VIDA = 24;

    const INTENTOS = 3;
    /** Minutos de espera después del primer intento y del segundo. */
    const ESPERAS = [1 => 5, 2 => 60];
    /** Si el proceso muere a la mitad, el aviso queda apartado este tiempo y después otro lo retoma. */
    const MINUTOS_APARTADO = 30;

    const POR_REINTENTAR = 'por_reintentar';

    private $avisos;
    private $dispositivos;
    private $verQuienDebe;
    private $enviador;

    public function __construct(
        Avisos $avisos,
        Dispositivos $dispositivos,
        VerQuienDebe $verQuienDebe,
        Enviador $enviador
    ) {
        $this->avisos = $avisos;
        $this->dispositivos = $dispositivos;
        $this->verQuienDebe = $verQuienDebe;
        $this->enviador = $enviador;
    }

    /** @return int[] cuántos terminaron de cada forma, como ['enviado' => 12, 'cancelado' => 1] */
    public function ejecutar(DateTimeImmutable $ahora)
    {
        // También de noche: así el colegio ve enseguida que ese aviso ya no va a salir
        $viejos = $this->avisos->darPorFallidos($ahora->modify('-' . self::HORAS_DE_VIDA . ' hours'));
        $cuenta = $viejos ? [Aviso::FALLO => $viejos] : [];
        if (!$this->esHoraDeEnviar($ahora)) {
            return $cuenta;
        }

        $grupo = $this->avisos->tomar(
            Aviso::PAGO_PENDIENTE,
            self::POR_GRUPO,
            self::INTENTOS,
            $ahora,
            $ahora->modify('+' . self::MINUTOS_APARTADO . ' minutes')
        );
        if (!$grupo) {
            return $cuenta;
        }

        $deben = $this->encargadosQueDeben($ahora);
        $direcciones = $this->dispositivos->direccionesDe(array_column($grupo, 'usuarioId'));
        foreach ($grupo as $aviso) {
            $suyas = isset($direcciones[$aviso->usuarioId]) ? $direcciones[$aviso->usuarioId] : [];
            $resultado = isset($deben[$aviso->usuarioId]) ? $this->enviar($aviso, $suyas) : Aviso::CANCELADO;
            $this->anotar($aviso, $resultado, $ahora);
            $cuenta[$resultado] = (isset($cuenta[$resultado]) ? $cuenta[$resultado] : 0) + 1;
        }

        return $cuenta;
    }

    private function esHoraDeEnviar(DateTimeImmutable $ahora)
    {
        $hora = (int) $ahora->format('G');

        return $hora >= self::ABRE && $hora < self::CIERRA;
    }

    /** @return array los ids de los encargados como claves, para buscar rápido */
    private function encargadosQueDeben(DateTimeImmutable $ahora)
    {
        $ids = [];
        foreach ($this->verQuienDebe->ejecutar($ahora) as $familia) {
            if ($familia->encargado) {
                $ids[$familia->encargado->id] = true;
            }
        }

        return $ids;
    }

    /**
     * Va a todos los teléfonos de la persona. Con que uno lo acepte ya está enviado: repetirlo por el que falló
     * haría sonar dos veces a los otros.
     */
    private function enviar(AvisoPorEnviar $aviso, array $direcciones)
    {
        $respuestas = [];
        foreach ($direcciones as $direccion) {
            $respuesta = $this->enviador->enviar($direccion, Mensaje::pagoPendiente());
            if ($respuesta === Enviador::YA_NO_EXISTE) {
                $this->dispositivos->quitar($direccion);
            }
            $respuestas[] = $respuesta;
        }

        if (in_array(Enviador::ACEPTADO, $respuestas, true)) {
            return Aviso::ENVIADO;
        }
        $puedeFuncionar = in_array(Enviador::NO_SE_PUDO, $respuestas, true);

        return $puedeFuncionar && $aviso->intento < self::INTENTOS ? self::POR_REINTENTAR : Aviso::FALLO;
    }

    private function anotar(AvisoPorEnviar $aviso, $resultado, DateTimeImmutable $ahora)
    {
        if ($resultado === self::POR_REINTENTAR) {
            $espera = self::ESPERAS[$aviso->intento];
            $this->avisos->reintentarDesde($aviso->id, $ahora->modify("+$espera minutes"));
        } else {
            $this->avisos->terminar($aviso->id, $resultado, $resultado === Aviso::ENVIADO ? $ahora : null);
        }
    }
}
