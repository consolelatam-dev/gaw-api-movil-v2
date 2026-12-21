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
    const TEMA_NO_ENCONTRADO = 'tema_no_encontrado';
    const TITULO_VACIO = 'titulo_vacio';
    const TEXTO_LARGO = 'texto_largo';
    const TEXTO_CON_EMOJI = 'texto_con_emoji';
    const TITULO_REPETIDO = 'titulo_repetido';
    const PUNTOS_INVALIDOS = 'puntos_invalidos';
    const UNIDAD_SIN_ESPACIO = 'unidad_sin_espacio';
    const TEMA_SIN_ESPACIO = 'tema_sin_espacio';
    const MENOS_QUE_SUS_TAREAS = 'menos_que_sus_tareas';
    const MENOS_QUE_UNA_NOTA = 'menos_que_una_nota';
    const VENCE_EN_EL_PASADO = 'vence_en_el_pasado';
    const VENCE_ANTES_DE_ABRIR = 'vence_antes_de_abrir';

    private $motivo;
    private $esperarSegundos;
    private $campo;

    /** @param string|null $campo el dato del pedido que hay que corregir, para que la app marque ese campo */
    public function __construct($motivo, $esperarSegundos = null, $campo = null)
    {
        parent::__construct($motivo);
        $this->motivo = $motivo;
        $this->esperarSegundos = $esperarSegundos;
        $this->campo = $campo;
    }

    public static function enCampo($motivo, $campo)
    {
        return new self($motivo, null, $campo);
    }

    public function campo()
    {
        return $this->campo;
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
