<?php

namespace App\Movil\Nucleo\Avisos;

use App\Movil\Nucleo\Inicio\ResumenDeHijo;
use DateTimeInterface;

/** Una fila de la pantalla: un encargado con los hijos que deben algo vencido. */
class FamiliaQueDebe
{
    /** @var Encargado|null null si el alumno no tiene a nadie marcado como encargado */
    public $encargado;
    /** @var ResumenDeHijo[] */
    public $hijos = [];
    /** Debe algo del ciclo de este año, y no solo de años anteriores. */
    public $deEsteAnio = false;

    public function __construct(Encargado $encargado = null)
    {
        $this->encargado = $encargado;
    }

    public function agregar(ResumenDeHijo $hijo, $deEsteAnio)
    {
        $this->hijos[] = $hijo;
        $this->deEsteAnio = $this->deEsteAnio || $deEsteAnio;
    }

    public function cobrosVencidos()
    {
        return array_sum(array_column($this->hijos, 'cobrosVencidos'));
    }

    public function centavosVencidos()
    {
        return array_sum(array_column($this->hijos, 'centavosVencidos'));
    }

    public function sePuedeAvisar(DateTimeInterface $ahora)
    {
        return $this->encargado !== null && $this->encargado->sePuedeAvisar($ahora);
    }
}
