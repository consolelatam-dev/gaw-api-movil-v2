<?php

namespace App\Movil\Nucleo\Notas;

use App\Movil\Nucleo\Alumnos\ConsultarAlumnos;
use DateTimeInterface;

/** De qué ciclo se muestran las notas cuando nadie eligió uno. Lo usan la app y la web, para que abran en el mismo. */
class ElegirInscripcion
{
    /**
     * @param Inscripcion[] $inscripciones de la más nueva a la más vieja
     * @return Inscripcion|null null si no tiene ninguna reciente
     */
    public function ejecutar(array $inscripciones, DateTimeInterface $hoy)
    {
        $recientes = $this->recientes($inscripciones, $hoy);

        return $recientes ? $this->elegir($recientes, (int) $hoy->format('Y')) : null;
    }

    /** gaw deja activas las inscripciones viejas: sin esto, quien vuelve al colegio vería las notas de hace años. */
    private function recientes(array $inscripciones, DateTimeInterface $hoy)
    {
        $desdeCiclo = ConsultarAlumnos::desdeCiclo($hoy);

        return array_filter($inscripciones, function (Inscripcion $inscripcion) use ($desdeCiclo) {
            return $inscripcion->ciclo >= $desdeCiclo;
        });
    }

    /**
     * La más reciente que ya empezó y tiene alguna nota. Si ninguna tiene, la más reciente que ya empezó,
     * y si el alumno solo está inscrito para el año siguiente, esa.
     */
    private function elegir(array $inscripciones, $anio)
    {
        $empezadas = array_filter($inscripciones, function (Inscripcion $inscripcion) use ($anio) {
            return $inscripcion->ciclo <= $anio;
        });
        foreach ($empezadas as $inscripcion) {
            if ($inscripcion->tieneNotas) {
                return $inscripcion;
            }
        }

        return $empezadas ? reset($empezadas) : end($inscripciones);
    }
}
