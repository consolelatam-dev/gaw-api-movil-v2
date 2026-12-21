<?php

namespace App\Movil\Nucleo\Docencia;

use App\Movil\Nucleo\Rechazo;

/** Lee el cuerpo que manda la app al cargar notas de unidad. Solo revisa la forma, no a quién pertenecen. */
class PedidoDeNotas
{
    /** Más que cualquier sección: 36 alumnos como máximo en la demo. */
    const MAXIMO_DE_ALUMNOS = 200;
    const NOTA_MAXIMA = 100;

    /**
     * @return array alumno => ['nota' => int|null, 'anterior' => int|null]
     */
    public static function leer(array $pedido)
    {
        $notas = isset($pedido['notas']) ? $pedido['notas'] : null;
        if (!is_array($notas) || !$notas || count($notas) > self::MAXIMO_DE_ALUMNOS || array_values($notas) !== $notas) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'notas');
        }

        $leidas = [];
        foreach ($notas as $una) {
            $alumno = is_array($una) && isset($una['alumno']) ? $una['alumno'] : null;
            if (!is_int($alumno) || $alumno <= 0 || isset($leidas[$alumno])) {
                throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'alumno');
            }
            $leidas[$alumno] = ['nota' => self::nota($una, $alumno), 'anterior' => self::anterior($una)];
        }

        return $leidas;
    }

    /** Regla 17: entera de 0 a 100. Null la borra (regla 18), pero tiene que venir escrito. */
    private static function nota(array $una, $alumno)
    {
        $nota = array_key_exists('nota', $una) ? $una['nota'] : false;
        if ($nota !== null && (!is_int($nota) || $nota < 0 || $nota > self::NOTA_MAXIMA)) {
            throw Rechazo::conDatos(Rechazo::NOTA_INVALIDA, ['campo' => 'nota', 'alumno' => $alumno]);
        }

        return $nota;
    }

    /** La que veía el docente. Null o sin mandar: no tenía. */
    private static function anterior(array $una)
    {
        $anterior = isset($una['nota_anterior']) ? $una['nota_anterior'] : null;
        if ($anterior !== null && !is_int($anterior)) {
            throw Rechazo::enCampo(Rechazo::DATOS_INVALIDOS, 'nota_anterior');
        }

        return $anterior;
    }
}
