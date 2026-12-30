<?php

return [

    /*
    | El código que las familias escriben en la app para llegar a este colegio. Lo asigna
    | Xecasoft en el servidor de códigos. Sale en la hoja impresa: sin él no se genera.
    */
    'codigo_colegio' => env('MOVIL_CODIGO_COLEGIO'),

    /*
    | La versión más vieja de la app que todavía sirve (su versionCode, un número entero). A las
    | anteriores se les pide actualizar. Vacío: no se bloquea a nadie. Subirla solo cuando la
    | versión nueva ya esté al 100 % en Play Store.
    */
    'version_minima' => env('MOVIL_VERSION_MINIMA'),

    /*
    | El interruptor que deja sin servicio a la app Flutter. Con true, /mobile solo atiende a la app nueva
    | y al chat. Vacío o false: todo sigue igual. Encenderlo solo cuando la app nueva esté al 100 % en
    | Play Store y casi nadie use la anterior. Se puede volver atrás en cualquier momento.
    | También decide cómo se guardan las entregas de tareas: con true, privadas (se abren con un enlace que vence). Con
    | false, públicas, porque la app Flutter las abre por su dirección fija.
    */
    'apagar_app_anterior' => env('MOVIL_APAGAR_APP_ANTERIOR'),

    /*
    | Los avisos de pago a la app. Vacío o false: Cobranza muestra quién debe, pero sin el botón de avisar, y el
    | programador de tareas no envía. Encenderlo solo con Firebase conectado: sin él, el envío falla cada minuto.
    */
    'avisos_de_pago' => filter_var(env('MOVIL_AVISOS_DE_PAGO'), FILTER_VALIDATE_BOOLEAN),

    /*
    | Dónde está la credencial de Firebase de este colegio: la ruta completa de un archivo JSON, fuera de la carpeta
    | de gaw. El archivo es secreto: con él se pueden enviar avisos. Nunca va en el repositorio.
    */
    'firebase_credencial' => env('MOVIL_FIREBASE_CREDENCIAL'),

    /*
    | El chat entre alumnos y docentes, en la app. Vacío o false: nadie lo ve. Encenderlo solo después de crear sus
    | tablas (database/sql/movil/5-chat.sql). Apagarlo no borra ningún mensaje.
    | Encendido, el programador de tareas avisa los mensajes nuevos: necesita la credencial de Firebase, o falla cada minuto.
    */
    'chat' => filter_var(env('MOVIL_CHAT'), FILTER_VALIDATE_BOOLEAN),

    /*
    | El socket, para que los mensajes del chat lleguen al instante. Sin los tres datos, o con una clave de menos de 32
    | caracteres, el chat funciona sin él. La clave es secreta y es la misma del socket (REVERB_APP_SECRET).
    | servidor: por dónde llega gaw, como http://127.0.0.1:8080. direccion: por dónde llega la app, con wss://.
    */
    'tiempo_real' => [
        'clave' => env('MOVIL_TIEMPO_REAL_CLAVE'),
        'servidor' => env('MOVIL_TIEMPO_REAL_SERVIDOR'),
        'direccion' => env('MOVIL_TIEMPO_REAL_DIRECCION'),
    ],

    /* Solo en local: cómo se llega al almacén de archivos desde afuera de Docker. En un servidor va vacío. */
    'almacen_visible' => env('MOVIL_ALMACEN_VISIBLE'),

    /* Solo en local: la dirección de un Google simulado. En un servidor va vacío, o los avisos no salen. */
    'firebase_simulado' => env('MOVIL_FIREBASE_SIMULADO'),

];
