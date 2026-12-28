<?php

namespace App\Movil\Nucleo\Inicio;

use App\Movil\Nucleo\Alumnos\Alumno;
use App\Movil\Nucleo\Pagos\EstadoDePagos;

class ResumenDeHijo
{
    public $alumno;
    public $cobrosVencidos;
    public $centavosVencidos;
    /** @var string|null fecha límite del cobro vencido más viejo, como 2026-08-05 */
    public $vencidoDesde;

    public function __construct(Alumno $alumno, EstadoDePagos $pagos)
    {
        $this->alumno = $alumno;
        $this->cobrosVencidos = count($pagos->vencidos);
        $this->centavosVencidos = $pagos->centavosVencidos();
        $this->vencidoDesde = $pagos->vencidos ? $pagos->vencidos[0]->vence : null;
    }

    public function debe()
    {
        return $this->cobrosVencidos > 0;
    }
}
