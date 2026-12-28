<?php

namespace App\Movil\Nucleo\Pagos;

use DateTimeInterface;

class SolvenciaDelCiclo
{
    /** @var Cobro[] del más viejo al más nuevo, igual que los demás */
    public $vencidos = [];
    /** @var Cobro[] al final, los que no tienen fecha límite */
    public $porVencer = [];
    /** @var Cobro[] */
    public $pagados = [];

    /** @param Cobro[] $cobros del vencimiento más viejo al más nuevo */
    public function __construct(array $cobros, $ciclo, DateTimeInterface $hoy)
    {
        $sinFecha = [];
        foreach ($cobros as $cobro) {
            if ($cobro->ciclo !== (int) $ciclo) {
                continue;
            }
            if ($cobro->pagado) {
                $this->pagados[] = $cobro;
            } elseif ($cobro->vencido($hoy)) {
                $this->vencidos[] = $cobro;
            } elseif ($cobro->vence === null) {
                $sinFecha[] = $cobro;
            } else {
                $this->porVencer[] = $cobro;
            }
        }
        $this->porVencer = array_merge($this->porVencer, $sinFecha);
    }
}
