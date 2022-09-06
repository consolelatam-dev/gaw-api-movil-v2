<?php

namespace App\Fel;

class ReceptorFel
{
    public static function correoReceptor($correo)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.CORREO'];
        }
        if ($correo == '' || $correo == null) {
            return session()->get('PARAMETROS')['RECEPTOR.CORREO'];
        }
        return $correo;
    }

    public static function nitReceptor($nit)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.NIT'];
        }
        if ($nit == '' || $nit == null) {
            return session()->get('PARAMETROS')['RECEPTOR.NIT'];
        }
        return self::cleanNit($nit);
    }

    public static function nombreReceptor($nombre)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.NOMBRE'];
        }
        if ($nombre == '' || $nombre == null) {
            return session()->get('PARAMETROS')['RECEPTOR.NOMBRE'];
        }
        return $nombre;
    }

    public static function direccionReceptor($direccion)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.DIRECCION'];
        }
        if ($direccion == '' || $direccion == null) {
            return session()->get('PARAMETROS')['RECEPTOR.DIRECCION'];
        }
        return $direccion;
    }

    public static function codigoPostalReceptor($codigoPostal)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.CODIGO_POSTAL'];
        }
        if ($codigoPostal == '' || $codigoPostal == null) {
            return session()->get('PARAMETROS')['RECEPTOR.CODIGO_POSTAL'];
        }
        return $codigoPostal;
    }

    public static function municipioReceptor($municipio)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.MUNICIPIO'];
        }
        if ($municipio == '' || $municipio == null) {
            return session()->get('PARAMETROS')['RECEPTOR.MUNICIPIO'];
        }
        return $municipio;
    }

    public static function departamentoReceptor($departamento)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.DEPARTAMENTO'];
        }
        if ($departamento == '' || $departamento == null) {
            return session()->get('PARAMETROS')['RECEPTOR.DEPARTAMENTO'];
        }
        return $departamento;
    }

    public static function paisReceptor($pais)
    {
        if (session()->get('PARAMETROS')['RECEPTOR.TODOS_CF'] == "TRUE") {
            return session()->get('PARAMETROS')['RECEPTOR.PAIS'];
        }
        if ($pais == '' || $pais == null) {
            return session()->get('PARAMETROS')['RECEPTOR.PAIS'];
        }

        return 'GT';
    }

    public static function cleanNit($nit)
    {
        if ($nit == "C/F") {
            return "CF";
        } else if (strpos($nit, "-")) {
            $reemplazo = str_replace('-', '', $nit);

            return $reemplazo;
        }
        return $nit;
    }

    public static function motivoAnulacion($motivo)
    {
        if ($motivo == '' || $motivo == null) {
            return session()->get('PARAMETROS')['ANULACION.MOTIVO'];
        }

        return $motivo;
    }
}
