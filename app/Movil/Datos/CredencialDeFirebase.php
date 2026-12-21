<?php

namespace App\Movil\Datos;

use RuntimeException;

/**
 * El archivo con el que Google reconoce a este servidor. Va fuera del repositorio: el .env solo dice dónde está.
 * Los errores dicen qué le pasa al archivo, nunca qué contiene.
 */
class CredencialDeFirebase
{
    /** @return array lo que trae el archivo, ya revisado */
    public static function leer($ruta)
    {
        if (!$ruta) {
            throw new RuntimeException('Falta conectar Firebase (MOVIL_FIREBASE_CREDENCIAL): los avisos de pago no pueden salir.');
        }
        if (!is_file($ruta) || !is_readable($ruta)) {
            throw new RuntimeException("La credencial de Firebase no existe o no se puede leer: $ruta");
        }

        $datos = json_decode(file_get_contents($ruta), true);
        foreach (['project_id', 'client_email', 'private_key'] as $campo) {
            if (empty($datos[$campo]) || !is_string($datos[$campo])) {
                throw new RuntimeException("A la credencial de Firebase le falta $campo: $ruta");
            }
        }
        if (!openssl_pkey_get_private($datos['private_key'])) {
            throw new RuntimeException("La llave de la credencial de Firebase está dañada: $ruta");
        }

        return $datos;
    }
}
