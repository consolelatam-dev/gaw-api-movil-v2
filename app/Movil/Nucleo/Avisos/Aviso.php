<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeImmutable;

/** Un aviso ya pedido: en qué va y desde cuándo se le puede mandar otro a la misma persona. */
class Aviso
{
    const PAGO_PENDIENTE = 'pago_pendiente';

    const EN_ESPERA = 'en_espera';
    const ENVIADO = 'enviado';
    const FALLO = 'fallo';
    const CANCELADO = 'cancelado';

    const DIAS_PARA_REPETIR = 7;

    public $estado;
    public $pedidoEn;
    /** @var string nombre de quien lo pidió, o vacío si su cuenta ya no existe */
    public $pedidoPor;
    /** @var DateTimeImmutable|null null si no ha salido */
    public $enviadoEn;

    public function __construct($estado, DateTimeImmutable $pedidoEn, $pedidoPor, DateTimeImmutable $enviadoEn = null)
    {
        $this->estado = $estado;
        $this->pedidoEn = $pedidoEn;
        $this->pedidoPor = trim($pedidoPor);
        $this->enviadoEn = $enviadoEn;
    }

    /**
     * Cuenta días completos: lo avisado un lunes por la tarde se puede repetir el otro lunes por la mañana.
     *
     * @return DateTimeImmutable|null null si no hay que esperar, porque ese aviso no le llegó
     */
    public function seRepiteDesde()
    {
        if (in_array($this->estado, [self::FALLO, self::CANCELADO], true)) {
            return null;
        }

        return $this->pedidoEn->modify('+' . self::DIAS_PARA_REPETIR . ' days')->setTime(0, 0);
    }
}
