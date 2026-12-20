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
    */
    'apagar_app_anterior' => env('MOVIL_APAGAR_APP_ANTERIOR'),

];
