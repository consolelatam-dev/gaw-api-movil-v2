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
    const TODAVIA_NO_ABRE = 'todavia_no_abre';
    const FUERA_DE_FECHA = 'fuera_de_fecha';
    const YA_ENTREGADA = 'ya_entregada';
    const ARCHIVO_MUY_GRANDE = 'archivo_muy_grande';
    const ARCHIVO_NO_ACEPTADO = 'archivo_no_aceptado';
    const SIN_ENTREGA = 'sin_entrega';
    const YA_CALIFICADA = 'ya_calificada';
    const YA_VENCIO = 'ya_vencio';
    const ENTREGA_CAMBIADA = 'entrega_cambiada';
    const ALUMNO_SIN_ENTREGA = 'alumno_sin_entrega';
    const NOTA_INVALIDA = 'nota_invalida';
    const NOTA_CAMBIADA = 'nota_cambiada';
    const CLASE_NO_ENCONTRADA = 'clase_no_encontrada';
    const NOTAS_CERRADAS = 'notas_cerradas';
    const COMENTARIO_VACIO = 'comentario_vacio';
    const CLAVE_LARGA = 'clave_larga';
    const CLAVE_ACTUAL_INCORRECTA = 'clave_actual_incorrecta';
    const CLAVE_REPETIDA = 'clave_repetida';
    const SIN_CUENTA_EN_LA_WEB = 'sin_cuenta_en_la_web';
    const DEMASIADOS_ENLACES = 'demasiados_enlaces';
    const CORREO_NO_ENVIADO = 'correo_no_enviado';
    const ENLACE_NO_SIRVE = 'enlace_no_sirve';
    const NOMBRE_VACIO = 'nombre_vacio';
    const FALTA_LA_CLAVE = 'falta_la_clave';
    const CHAT_APAGADO = 'chat_apagado';
    const CONVERSACION_NO_ENCONTRADA = 'conversacion_no_encontrada';
    const CONVERSACION_CERRADA = 'conversacion_cerrada';
    const MENSAJE_VACIO = 'mensaje_vacio';
    const MOTIVO_CORTO = 'motivo_corto';
    const REVISION_VENCIDA = 'revision_vencida';
    const SIN_TIEMPO_REAL = 'sin_tiempo_real';

    private $motivo;
    private $esperarSegundos;
    private $campo;
    private $datos = [];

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

    /** @param array $datos lo que la app necesita para explicar el rechazo, como el tamaño máximo */
    public static function conDatos($motivo, array $datos)
    {
        $rechazo = new self($motivo);
        $rechazo->datos = $datos;

        return $rechazo;
    }

    public function datos()
    {
        return $this->datos;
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
