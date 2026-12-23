<?php

namespace App\Movil\Nucleo\Inicio;

use DateTimeInterface;

/** Lo que muestran los Inicios de la web (W-16) y no está en Notas ni en Pagos. */
interface DatosDeInicio
{
    /** @return TotalesDelDocente en cero si el ciclo no existe o no da clases */
    public function totalesDelDocente($docenteId, $ciclo);

    /** @return Falta[] de la más vieja a la más nueva */
    public function faltas($inscripcionId);

    /** @return AsistenciaDelDia la primera entrada y la última salida, en cualquiera de sus inscripciones */
    public function asistencia($alumnoId, DateTimeInterface $dia);
}
