<?php

namespace App\Movil\Nucleo\Activacion;

/** Quién está en cada sección y quién es su encargado. */
interface Inscritos
{
    /** @return Seccion|null */
    public function seccion($seccionId);

    /** @return Familia[] solo alumnos activos, por apellido */
    public function familias($seccionId);

    /** @return Persona[] alumnos y encargados que coinciden con todas las palabras */
    public function buscar($texto, $limite);

    /** @return Persona|null solo si es alumno o encargado */
    public function persona($usuarioId);
}
