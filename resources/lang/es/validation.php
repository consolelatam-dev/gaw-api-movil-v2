<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
     */

    'accepted'             => 'El campo :attribute debe ser aceptado.',
    'active_url'           => 'El campo :attribute no es una URL válida.',
    'after'                => 'El campo :attribute debe ser una fecha posterior a :date.',
    'alpha'                => 'El campo :attribute sólo puede contener letras.',
    'alpha_dash'           => 'El campo :attribute sólo puede contener letras, números y guiones (a-z, 0-9, -_).',
    'alpha_num'            => 'El campo :attribute sólo puede contener letras y números.',
    'array'                => 'El campo :attribute debe ser un array.',
    'before'               => 'El campo :attribute debe ser una fecha anterior a :date.',
    'between'              => [
        'numeric' => 'El campo :attribute debe ser un valor entre :min y :max.',
        'file'    => 'El archivo :attribute debe pesar entre :min y :max kilobytes.',
        'string'  => 'El campo :attribute debe contener entre :min y :max caracteres.',
        'array'   => 'El campo :attribute debe contener entre :min y :max elementos.',
    ],
    'boolean'              => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed'            => 'El campo confirmación de :attribute no coincide.',
    'date'                 => 'El campo :attribute no corresponde con una fecha válida.',
    'date_format'          => 'El campo :attribute no corresponde con el formato de fecha :format.',
    'different'            => 'Los campos :attribute y :other han de ser diferentes.',
    'digits'               => 'El campo :attribute debe ser un número de :digits dígitos.',
    'digits_between'       => 'El campo :attribute debe contener entre :min y :max dígitos.',
    'email'                => 'El campo :attribute no corresponde con una dirección de e-mail válida.',
    'filled'               => 'El campo :attribute es obligatorio.',
    'exists'               => 'El campo :attribute no existe.',
    'image'                => 'El campo :attribute debe ser una imagen.',
    'in'                   => 'El campo :attribute debe ser igual a alguno de estos valores :values',
    'integer'              => 'El campo :attribute debe ser un número entero.',
    'ip'                   => 'El campo :attribute debe ser una dirección IP válida.',
    'json'                 => 'El campo :attribute debe ser una cadena de texto JSON válida.',
    'max'                  => [
        'numeric' => 'El campo :attribute debe ser :max como máximo.',
        'file'    => 'El archivo :attribute debe pesar :max kilobytes como máximo.',
        'string'  => 'El campo :attribute debe contener :max caracteres como máximo.',
        'array'   => 'El campo :attribute debe contener :max elementos como máximo.',
    ],
    'mimes'                => 'El campo :attribute debe ser un archivo de tipo :values.',
    'min'                  => [
        'numeric' => 'El campo :attribute debe tener al menos :min.',
        'file'    => 'El archivo :attribute debe pesar al menos :min kilobytes.',
        'string'  => 'El campo :attribute debe contener al menos :min caracteres.',
        'array'   => 'El campo :attribute no debe contener más de :min elementos.',
    ],
    'not_in'               => 'El campo :attribute seleccionado es invalido.',
    'numeric'              => 'El campo :attribute debe ser un numero.',
    'present'              => 'El campo :attribute debe estar presente.',
    'regex'                => 'El formato del campo :attribute es inválido.',
    'required'             => 'El campo :attribute es obligatorio',
    'required_if'          => 'El campo :attribute es obligatorio cuando el campo :other es :value.',
    'required_with'        => 'El campo :attribute es obligatorio cuando :values está presente.',
    'required_with_all'    => 'El campo :attribute es obligatorio cuando :values está presente.',
    'required_without'     => 'El campo :attribute es obligatorio cuando :values no está presente.',
    'required_without_all' => 'El campo :attribute es obligatorio cuando ningún campo :values están presentes.',
    'same'                 => 'Los campos :attribute y :other deben coincidir.',
    'size'                 => [
        'numeric' => 'El campo :attribute debe ser :size.',
        'file'    => 'El archivo :attribute debe pesar :size kilobytes.',
        'string'  => 'El campo :attribute debe contener :size caracteres.',
        'array'   => 'El campo :attribute debe contener :size elementos.',
    ],
    'string'               => 'El campo :attribute debe contener solo caracteres.',
    'timezone'             => 'El campo :attribute debe contener una zona válida.',
    'unique'               => 'El elemento :attribute ya está en uso.',
    'url'                  => 'El formato de :attribute no corresponde con el de una URL válida.',
    "alpha_spaces"         => "El :attribute sólo puede contener letras y espacios.",

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
     */

    'custom'               => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
     */

    'attributes'           => [
        'first_name'                       => 'nombres',
        'last_name'                        => 'apellidos',
        'password'                         => 'contraseña',
        'fecha_nacimiento'                 => 'fecha de nacimiento',
        'telefonos'                        => 'telefonos',
        'direccion'                        => 'dirección',
        'cui'                              => 'codigo unico de identificación',
        'no_igss'                          => 'número de igss',
        'carnet'                           => 'carnet',
        'foto'                             => 'foto',
        'genero'                           => 'genero',
        'religion'                         => 'religión',
        'datos_varios'                     => 'datos varios',
        'role'                             => 'rol',
        'disciplina_tempt'                 => 'disciplina',
        'user_id'                          => 'usuario',
        'municipio_id'                     => 'municipio',
        'observaciones'                    => 'observaciones',
        'estado'                           => 'estado',
        'fechahora'                        => 'fecha y hora',
        'sesion_activa'                    => 'sesión activa',
        'autorizado_por'                   => 'autorizado por',
        'codigo'                           => 'código',
        'clave'                            => 'clave',
        'recibo_id'                        => 'identificación del recibo',
        'caja_sesion_id'                   => 'identificación de la sesión',
        'tipo'                             => 'tipo',
        'monto'                            => 'monto',
        'descripcion'                      => 'descripción',
        'aplica_becados'                   => 'aplica a becados',
        'monto_becado'                     => 'monto para becados',
        'mes_pago'                         => 'mes de pago',
        'tipo_cargo'                       => 'tipo de cargo',
        'activo'                           => 'activo',
        'es_promocion'                     => 'es promoción',
        'fecha_inicia_promo'               => 'fecha inicia la promoción',
        'fecha_fin_promo'                  => 'fecha finaliza la promoción',
        'id_cargo_sin_promo'               => 'cargo sin promoción',
        'nivel_aplica'                     => 'nivel que aplica',
        'es_cargo'                         => 'es cargo',
        'ciclo_id'                         => 'identificación del ciclo',
        'grado_id'                         => 'identificación del grado',
        'cargo_id'                         => 'identificación del cargo',
        'seccion_id'                       => 'identificación de la sección',
        'limite_estudiantes'               => 'limite de estudiantes',
        'cant_estudiantes'                 => 'cantidad de estudiantes',
        'ciclo'                            => 'ciclo',
        'nombre'                           => 'nombre',
        'pais_id'                          => 'identificación del país',
        'ciclo_grado_id'                   => 'identificación del ciclo grado',
        'curso_id'                         => 'identificación del curso',
        'periodo'                          => 'periódo',
        'falta_id'                         => 'identificación de la falta',
        'archivo'                          => 'archivo',
        'ficha_inscripcion_id'             => 'identificación de la ficha de inscripción',
        'tipo_falta_id'                    => 'identificación del tipo de falta',
        'resolucion'                       => 'resolución',
        'usuario_resolvio'                 => 'usuario resolvió',
        'es_reincidente'                   => 'es reincidente',
        'ciclo_grado_cargo_id'             => 'identificación del ciclo y grado y cargo',
        'estudiante_id'                    => 'identificación del estudiante',
        'es_becado'                        => 'es becado',
        'ficha_inscripcion_id_destino'     => 'identificación de ficha inscripción destino',
        'ficha_inscripcion_id_origen'      => 'identificación de ficha inscripción origen',
        'frase'                            => 'frase',
        'autor'                            => 'autor',
        'nivel'                            => 'nivel',
        'acepta_menores'                   => 'acepta menores',
        'es_semestral'                     => 'es semestral',
        'min_cursos_perder'                => 'minimo de cursos a perder',
        'cantidad_ingreso_notas'           => 'cantidad de notas',
        'departamento_id'                  => 'identificación del departamento',
        'docente_curso_id'                 => 'identificación del docente curso',
        'nota1'                            => 'primera nota',
        'nota2'                            => 'segunda nota',
        'nota3'                            => 'tercera nota',
        'nota4'                            => 'cuarta nota',
        'nota_recuperacion'                => 'nota de recuperación',
        'resultado'                        => 'resultado',
        'resultado_recuperacion'           => 'resultado de recuperación',
        'fecha_nota_recuperacion'          => 'fecha de nota de recuperación',
        'finalizar_ingreso_bimestres'      => 'finalizar ingreso de bimestres',
        'finalizar_ingreso_recuperaciones' => 'finalizar ingreso de recuperaciones',
        'ficha_inscripcion_cargo_id'       => 'identificación de ficha de inscripción cargo',
        'cantidad'                         => 'cantidad',
        'no_recibo'                        => 'número de recibo',
        'vuelto'                           => 'cambio',
        'letra'                            => 'letra',
        'usuario_asignado'                 => 'usuario asignado',
        'codigo_solicitud'                 => 'código de solicitud',
        'tipousuario'                      => 'tipo de usuario',
        'email'                            => 'correo electronico',
        'identificacion'                   => 'identificación',
        'comentario_usuario'               => 'comentario de usuario',
        'comentario_admin'                 => 'comentario del administrador',
        'sancion'                          => 'sanción',
        'parent_id'                        => 'identificación del encargado',
        'parentesco'                       => 'parentesco',
        'es_encargado'                     => 'es encargado',
        'parents'                          => 'padres o encargados',
        'parents.uuid'                     => 'identificador de padres o encargados',
        'parent'                           => 'familiar',
        'student'                          => 'estudiante'
    ],

];
