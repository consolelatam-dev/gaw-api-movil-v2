<?php

namespace App\Movil\Nucleo\Avisos;

use DateTimeInterface;

/** Quiénes deben y quién responde por ellos. Cuánto deben lo dice Pagos, igual que en la app. */
interface Deudores
{
    /**
     * Alumnos con algo vencido, que tienen una inscripción activa en el ciclo $desdeCiclo o en uno posterior.
     *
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
