<?php

namespace App\Movil\Nucleo\Notas;

/**
 * Seminario y Práctica Supervisada: sus cuatro notas son fases que se suman, no unidades que se promedian.
 * Es la única definición: la usan la boleta, la tabla del docente, el panel del alumno y la app, para que digan lo mismo.
 */
class CursoEspecial
{
    /** Son cuatro aunque el grado tenga tres unidades. */
    const FASES = 4;
    const NOMBRES = ['seminario', 'práctica supervisada', 'practica supervisada'];

    /** Hacen falta las dos cosas: "Suma al promedio" apagado en Catálogos > Cursos, y uno de esos nombres. */
    public static function es($nombre, $afectaPromedio)
    {
        if ($afectaPromedio == 1) {
            return false;
        }
        foreach (self::NOMBRES as $especial) {
            if (mb_strpos(mb_strtolower($nombre, 'UTF-8'), $especial, 0, 'UTF-8') !== false) {
                return true;
            }
        }

        return false;
    }

    public static function unidades($especial, $unidadesDelGrado)
    {
        return $especial ? self::FASES : (int) $unidadesDelGrado;
    }
}
