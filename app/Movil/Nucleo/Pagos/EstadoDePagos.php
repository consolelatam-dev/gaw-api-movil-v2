<?php

namespace App\Movil\Nucleo\Pagos;

use DateTimeInterface;

/** Los cobros de un alumno, separados por lo que significan para quien paga. */
class EstadoDePagos
{
    /** @var Cobro[] del más viejo al más nuevo */
    public $vencidos = [];
    /** @var Cobro[] solo los de la fecha más cercana: con todo el año parecería deuda */
    public $proximos = [];
    /** @var Cobro[] pendientes a los que el colegio no les puso fecha límite */
    public $sinFecha = [];
    /** @var Cobro[] del más nuevo al más viejo */
    public $pagados = [];

    /** @param Cobro[] $cobros del vencimiento más viejo al más nuevo */
    public function __construct(array $cobros, DateTimeInterface $hoy)
    {
        foreach ($cobros as $cobro) {
            if ($cobro->pagado) {
                array_unshift($this->pagados, $cobro);
            } elseif ($cobro->vence === null) {
                $this->sinFecha[] = $cobro;
            } elseif ($cobro->vencido($hoy)) {
                $this->vencidos[] = $cobro;
            } elseif (!$this->proximos || $this->proximos[0]->vence === $cobro->vence) {
                $this->proximos[] = $cobro;
            }
        }
    }

    public function centavosVencidos()
    {
        return array_sum(array_map(function (Cobro $cobro) {
            return $cobro->centavos;
        }, $this->vencidos));
    }
}
