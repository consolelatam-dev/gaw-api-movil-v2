<?php

namespace App\Movil\Http;

use App\Movil\Nucleo\Rechazo;
use Exception;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ErroresDeV2
{
    const RECHAZOS = [
        Rechazo::DATOS_INVALIDOS => [422, 'Revisa los datos e intenta de nuevo.'],
        Rechazo::CREDENCIALES_INCORRECTAS => [401, 'Correo o contraseña incorrectos.'],
        Rechazo::ROL_SIN_ACCESO => [403, 'Tu cuenta no usa esta app. Entra desde la página web.'],
        Rechazo::DEMASIADOS_INTENTOS => [429, 'Demasiados intentos. Espera un minuto y prueba de nuevo.'],
        Rechazo::SESION_INVALIDA => [401, 'Tu sesión terminó. Vuelve a entrar.'],
        Rechazo::CODIGO_NO_SIRVE => [404, 'Ese código no sirve. Pide otro en secretaría.'],
        Rechazo::CORREO_INVALIDO => [422, 'Escribe tu correo completo, con @.'],
        Rechazo::CORREO_OCUPADO => [409, 'Ese correo ya es de otra cuenta. Usa otro o pide ayuda en secretaría.'],
        Rechazo::CLAVE_CORTA => [422, 'Usa al menos 8 caracteres en tu contraseña.'],
        Rechazo::SIN_DERECHO_A_CODIGO => [422, 'Solo alumnos y encargados activan su cuenta con un código.'],
        Rechazo::SECCION_NO_EXISTE => [404, 'Esa sección ya no existe. Vuelve a elegirla.'],
        Rechazo::NADIE_SIN_CODIGO => [409, 'En esta sección no hay códigos por generar.'],
        Rechazo::SIN_CODIGO_DE_COLEGIO => [409, 'Falta configurar el código del colegio. Avisa a soporte.'],
        Rechazo::SIN_PERMISO => [403, 'Tu cuenta no puede ver esto.'],
        Rechazo::ALUMNO_NO_ENCONTRADO => [404, 'No encontramos a ese alumno entre los tuyos.'],
        Rechazo::UNIDAD_NO_ENCONTRADA => [404, 'No encontramos esa unidad entre tus cursos.'],
        Rechazo::TAREA_NO_ENCONTRADA => [404, 'No encontramos esa tarea entre tus cursos.'],
        Rechazo::VERSION_VIEJA => [426, 'Actualiza la app para seguir.'],
        Rechazo::TEMA_NO_ENCONTRADO => [404, 'No encontramos ese tema entre tus cursos.'],
        Rechazo::TITULO_VACIO => [422, 'Escribe un título.'],
        Rechazo::TEXTO_LARGO => [422, 'El texto es más largo de lo permitido.'],
        Rechazo::TEXTO_CON_EMOJI => [422, 'Quita los emojis: el sistema del colegio no los acepta.'],
        Rechazo::TITULO_REPETIDO => [409, 'Ya existe un tema con ese título en esta unidad.'],
        Rechazo::PUNTOS_INVALIDOS => [422, 'Revisa los puntos.'],
        Rechazo::UNIDAD_SIN_ESPACIO => [409, 'Los temas de esta unidad sumarían más de lo permitido.'],
        Rechazo::TEMA_SIN_ESPACIO => [409, 'Las tareas de este tema sumarían más de lo que vale el tema.'],
        Rechazo::MENOS_QUE_SUS_TAREAS => [409, 'Sus tareas ya suman más que eso.'],
        Rechazo::MENOS_QUE_UNA_NOTA => [409, 'Ya hay una nota más alta que eso.'],
        Rechazo::VENCE_EN_EL_PASADO => [422, 'Esa fecha ya pasó. Elige una futura.'],
        Rechazo::VENCE_ANTES_DE_ABRIR => [422, 'Debe vencer después de abrir.'],
        Rechazo::TODAVIA_NO_ABRE => [409, 'Esta tarea todavía no abre.'],
        Rechazo::FUERA_DE_FECHA => [409, 'Ya pasó la fecha límite y no se aceptan atrasos. Habla con tu docente.'],
        Rechazo::YA_ENTREGADA => [409, 'Esta tarea ya está entregada.'],
        Rechazo::ARCHIVO_MUY_GRANDE => [413, 'El archivo pesa más de lo permitido. Elige uno más liviano.'],
        Rechazo::ARCHIVO_NO_ACEPTADO => [422, 'Ese tipo de archivo no se acepta. Puede ser imagen, PDF, Word, Excel o texto.'],
        Rechazo::SIN_ENTREGA => [409, 'Todavía no entregaste esta tarea.'],
        Rechazo::YA_CALIFICADA => [409, 'Tu docente ya calificó esta tarea: la entrega ya no se puede cambiar.'],
        Rechazo::YA_VENCIO => [409, 'Ya pasó la fecha límite: la entrega ya no se puede cambiar.'],
        Rechazo::ENTREGA_CAMBIADA => [409, 'Tu entrega cambió mientras enviabas. Vuelve a abrir la tarea.'],
        Rechazo::ALUMNO_SIN_ENTREGA => [409, 'Este alumno todavía no entrega esta tarea.'],
        Rechazo::NOTA_INVALIDA => [422, 'Revisa la nota: está fuera de lo permitido.'],
        Rechazo::NOTA_CAMBIADA => [409, 'Alguien cambió esta nota mientras escribías. Revisa la que quedó.'],
        Rechazo::CLASE_NO_ENCONTRADA => [404, 'No encontramos esa clase entre tus cursos.'],
        Rechazo::NOTAS_CERRADAS => [409, 'Estas notas ya se cerraron en la web: no se pueden cambiar.'],
        Rechazo::COMENTARIO_VACIO => [422, 'Escribe tu comentario.'],
        Rechazo::CLAVE_LARGA => [422, 'Usa como máximo 64 caracteres en tu contraseña.'],
        // 422 y no 401: para la app, un 401 quiere decir que la sesión terminó
        Rechazo::CLAVE_ACTUAL_INCORRECTA => [422, 'La contraseña actual no es correcta.'],
        Rechazo::CLAVE_REPETIDA => [422, 'La contraseña nueva debe ser distinta de la actual.'],
        Rechazo::SIN_CUENTA_EN_LA_WEB => [404, 'No hay una cuenta de la web con ese correo.'],
        Rechazo::DEMASIADOS_ENLACES => [429, 'Ya se pidieron 3 enlaces para esta cuenta. Espera una hora.'],
        Rechazo::CORREO_NO_ENVIADO => [502, 'El correo no pudo salir. Intenta más tarde o avisa a soporte.'],
        Rechazo::ENLACE_NO_SIRVE => [404, 'Este enlace ya no sirve. Pide otro.'],
        Rechazo::NOMBRE_VACIO => [422, 'Escribe tus nombres y tus apellidos.'],
        Rechazo::FALTA_LA_CLAVE => [422, 'Para cambiar tu correo, escribe tu contraseña actual.'],
        Rechazo::CHAT_APAGADO => [404, 'Tu colegio no tiene el chat encendido.'],
        Rechazo::CONVERSACION_NO_ENCONTRADA => [404, 'No encontramos esa conversación entre las tuyas.'],
        Rechazo::CONVERSACION_CERRADA => [409, 'Esta conversación quedó solo para leer.'],
        Rechazo::MENSAJE_VACIO => [422, 'Escribe tu mensaje.'],
        Rechazo::MOTIVO_CORTO => [422, 'Escribe el motivo, con al menos 10 letras.'],
        Rechazo::REVISION_VENCIDA => [409, 'Ya pasó una hora desde que la abriste. Ábrela de nuevo, con su motivo.'],
        Rechazo::SIN_TIEMPO_REAL => [404, 'Tu colegio no tiene avisos al instante.'],
    ];

    public function respuesta(Exception $excepcion)
    {
        if ($excepcion instanceof Rechazo) {
            return $this->rechazo($excepcion);
        }

        if ($excepcion instanceof NotFoundHttpException) {
            return $this->error(404, 'ruta_no_encontrada', 'No encontramos lo que buscas.');
        }

        if ($excepcion instanceof MethodNotAllowedHttpException) {
            return $this->error(405, 'metodo_no_permitido', 'Algo salió mal. Revisa si hay una actualización de la app.')
                // El estándar HTTP pide decir qué métodos sí se aceptan
                ->withHeaders($excepcion->getHeaders());
        }

        if ($excepcion instanceof HttpException && $excepcion->getStatusCode() === 503) {
            return $this->error(503, 'en_mantenimiento', 'Estamos en mantenimiento. Intenta de nuevo en unos minutos.');
        }

        return $this->errorInterno($excepcion);
    }

    private function rechazo(Rechazo $rechazo)
    {
        list($estado, $mensaje) = self::RECHAZOS[$rechazo->motivo()];
        $extra = ($rechazo->campo() === null ? [] : ['campo' => $rechazo->campo()]) + $rechazo->datos();
        $respuesta = $this->error($estado, $rechazo->motivo(), $mensaje, $extra);

        if ($rechazo->esperarSegundos() !== null) {
            $respuesta->header('Retry-After', $rechazo->esperarSegundos());
        }

        return $respuesta;
    }

    /**
     * La app muestra la referencia y con ella se encuentra la falla en el registro.
     * El detalle nunca viaja en la respuesta.
     */
    private function errorInterno(Exception $excepcion)
    {
        $referencia = bin2hex(random_bytes(4));

        Log::error("Error en /mobile/v2, referencia {$referencia}", [
            'excepcion' => get_class($excepcion),
            'lugar' => $excepcion->getFile() . ':' . $excepcion->getLine(),
        ]);

        return $this->error(
            500,
            'error_interno',
            'Tuvimos un problema. Intenta de nuevo en unos minutos.',
            ['referencia' => $referencia]
        );
    }

    private function error($estado, $codigo, $mensaje, array $extra = [])
    {
        return response()->json(['error' => ['codigo' => $codigo, 'mensaje' => $mensaje] + $extra], $estado);
    }
}
