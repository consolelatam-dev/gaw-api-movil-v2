<?php

namespace App\Movil\Nucleo\Docencia;

use DateTimeInterface;

/** Donde se guardan las notas de unidad que carga el docente (etapa 6, B-25). */
interface CargaDeNotas
{
    /** Todo lo que pase dentro se guarda junto o no se guarda nada (regla 20). */
    public function transaccion(callable $trabajo);

    /**
     * Solo dentro de transaccion(). La clase con sus alumnos activos y sus notas, bloqueadas hasta que termine:
     * dos guardados a la vez en la misma clase van uno detrás del otro.
     *
     * @return ClaseConNotas|null null si no es una clase activa suya de ese año
     */
    public function claseBloqueada($docenteId, $ciclo, $claseId);

    /**
     * Pone las notas de una unidad. Al alumno que no tenga fila de notas se le crea.
     *
     * @param array $cambios [AlumnoConNotas, nota nueva o null], solo de esa clase
     */
    public function guardar(ClaseConNotas $clase, $unidad, array $cambios, DateTimeInterface $ahora);
}
