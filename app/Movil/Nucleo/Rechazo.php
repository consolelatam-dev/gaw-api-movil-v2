<?php

namespace App\Movil\Nucleo;

use Exception;

/**
 * Una regla no dejó seguir. No es una falla: por eso no va al registro de errores.
 * El motivo es el código que recibe la app; cómo se traduce a HTTP se decide en ErroresDeV2.
 */
class Rechazo extends Exception
{
    const DATOS_INVALIDOS = 'datos_invalidos';
    const CREDENCIALES_INCORRECTAS = 'credenciales_incorrectas';
    const ROL_SIN_ACCESO = 'rol_sin_acceso';
    const DEMASIADOS_INTENTOS = 'demasiados_intentos';
    const SESION_INVALIDA = 'sesion_invalida';
    const CODIGO_NO_SIRVE = 'codigo_no_sirve';
    const CORREO_INVALIDO = 'correo_invalido';
    const CORREO_OCUPADO = 'correo_ocupado';
    const CLAVE_CORTA = 'clave_corta';
    const SIN_DERECHO_A_CODIGO = 'sin_derecho_a_codigo';
    const SECCION_NO_EXISTE = 'seccion_no_existe';
    const NADIE_SIN_CODIGO = 'nadie_sin_codigo';
    const SIN_CODIGO_DE_COLEGIO = 'sin_codigo_de_colegio';
    const SIN_PERMISO = 'sin_permiso';
    const ALUMNO_NO_ENCONTRADO = 'alumno_no_encontrado';
    const UNIDAD_NO_ENCONTRADA = 'unidad_no_encontrada';
    const TAREA_NO_ENCONTRADA = 'tarea_no_encontrada';
    const VERSION_VIEJA = 'version_vieja';

    private $motivo;
    private $esperarSegundos;

    public function __construct($motivo, $esperarSegundos = null)
    {
        parent::__construct($motivo);
        $this->motivo = $motivo;
        $this->esperarSegundos = $esperarSegundos;
    }

    public function motivo()
    {
        return $this->motivo;
    }

    public function esperarSegundos()
    {
        return $this->esperarSegundos;
    }
}
