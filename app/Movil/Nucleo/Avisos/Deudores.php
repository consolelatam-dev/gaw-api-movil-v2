<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

interface Deudores
{
    /**
     * @return Alumno[]
     */
    public function conAlgoVencido($desdeCiclo, DateTimeInterface $hoy);

    /** @return int[] los ciclos en los que esos mismos alumnos deben algo vencido */
    public function ciclosConAlgoVencido($desdeCiclo, DateTimeInterface $hoy);

    /**
     * @param int[] $alumnosIds
     * @return array por id de alumno, sus Encargado[]. Quien no tiene encargado no aparece
     */
    public function encargadosDe(array $alumnosIds);
}
