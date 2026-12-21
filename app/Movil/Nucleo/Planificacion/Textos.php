<?php

namespace App\Movil\Nucleo\Planificacion;

use App\Movil\Nucleo\Rechazo;

/**
 * Reglas 26 y 31: lo que cabe en las columnas de temas y tareas. Desde la B-21b, la web y /mobile usan los mismos
 * topes: si cambian aquí, cambian en todos lados.
 */
class Textos
{
    const TITULO = 128;
    const DESCRIPCION = 2000;
    /** La base es utf8 de 3 bytes: un carácter de 4 bytes, como un emoji, no cabe. */
    const CUATRO_BYTES = '/[\x{10000}-\x{10FFFF}]/u';

    /** @return string el título sin espacios al principio ni al final */
    public static function titulo($valor)
    {
        $titulo = self::revisado($valor, 'titulo', self::TITULO);
        if ($titulo === '') {
            throw Rechazo::enCampo(Rechazo::TITULO_VACIO, 'titulo');
        }

        return $titulo;
    }

    /** @return string|null null si viene vacío */
    public static function opcional($valor, $campo)
    {
        if ($valor === null) {
            return null;
        }
        $texto = self::revisado($valor, $campo, self::DESCRIPCION);

        return $texto === '' ? null : $texto;
    }

    /**
     * Lo comparten los comentarios (regla 90 de la etapa 7): la misma base, los mismos límites.
     *
     * @return string sin espacios al principio ni al final; puede quedar vacío
     */
    public static function revisado($valor, $campo, $maximo)
    {
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8')) {
            throw new Rechazo(Rechazo::DATOS_INVALIDOS);
        }
        $texto = trim($valor);
        if (preg_match(self::CUATRO_BYTES, $texto)) {
            throw Rechazo::enCampo(Rechazo::TEXTO_CON_EMOJI, $campo);
        }
        if (mb_strlen($texto, 'UTF-8') > $maximo) {
            throw Rechazo::enCampo(Rechazo::TEXTO_LARGO, $campo);
        }

        return $texto;
    }
}
