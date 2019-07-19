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

    'accepted'             => 'The :attribute must be accepted.',
    'active_url'           => 'The :attribute is not a valid URL.',
    'after'                => 'The :attribute must be a date after :date.',
    'alpha'                => 'The :attribute may only contain letters.',
    'alpha_dash'           => 'The :attribute may only contain letters, numbers, and dashes.',
    'alpha_num'            => 'The :attribute may only contain letters and numbers.',
    'array'                => 'The :attribute must be an array.',
    'before'               => 'The :attribute must be a date before :date.',
    'between'              => [
        'numeric' => 'The :attribute must be between :min and :max.',
        'file'    => 'The :attribute must be between :min and :max kilobytes.',
        'string'  => 'The :attribute must be between :min and :max characters.',
        'array'   => 'The :attribute must have between :min and :max items.',
    ],
    'boolean'              => 'The :attribute field must be true or false.',
    'confirmed'            => 'The :attribute confirmation does not match.',
    'date'                 => 'The :attribute is not a valid date.',
    'date_format'          => 'The :attribute does not match the format :format.',
    'different'            => 'The :attribute and :other must be different.',
    'digits'               => 'The :attribute must be :digits digits.',
    'digits_between'       => 'The :attribute must be between :min and :max digits.',
    'dimensions'           => 'The :attribute has invalid image dimensions.',
    'distinct'             => 'The :attribute field has a duplicate value.',
    'email'                => 'The :attribute must be a valid email address.',
    'exists'               => 'The selected :attribute is invalid.',
    'file'                 => 'The :attribute must be a file.',
    'filled'               => 'The :attribute field is required.',
    'image'                => 'The :attribute must be an image.',
    'in'                   => 'The selected :attribute is invalid.',
    'in_array'             => 'The :attribute field does not exist in :other.',
    'integer'              => 'The :attribute must be an integer.',
    'ip'                   => 'The :attribute must be a valid IP address.',
    'json'                 => 'The :attribute must be a valid JSON string.',
    'max'                  => [
        'numeric' => 'The :attribute may not be greater than :max.',
        'file'    => 'The :attribute may not be greater than :max kilobytes.',
        'string'  => 'The :attribute may not be greater than :max characters.',
        'array'   => 'The :attribute may not have more than :max items.',
    ],
    'mimes'                => 'The :attribute must be a file of type: :values.',
    'mimetypes'            => 'The :attribute must be a file of type: :values.',
    'min'                  => [
        'numeric' => 'The :attribute must be at least :min.',
        'file'    => 'The :attribute must be at least :min kilobytes.',
        'string'  => 'The :attribute must be at least :min characters.',
        'array'   => 'The :attribute must have at least :min items.',
    ],
    'not_in'               => 'The selected :attribute is invalid.',
    'numeric'              => 'The :attribute must be a number.',
    'present'              => 'The :attribute field must be present.',
    'regex'                => 'The :attribute format is invalid.',
    'required'             => 'The :attribute field is required.',
    'required_if'          => 'The :attribute field is required when :other is :value.',
    'required_unless'      => 'The :attribute field is required unless :other is in :values.',
    'required_with'        => 'The :attribute field is required when :values is present.',
    'required_with_all'    => 'The :attribute field is required when :values is present.',
    'required_without'     => 'The :attribute field is required when :values is not present.',
    'required_without_all' => 'The :attribute field is required when none of :values are present.',
    'same'                 => 'The :attribute and :other must match.',
    'size'                 => [
        'numeric' => 'The :attribute must be :size.',
        'file'    => 'The :attribute must be :size kilobytes.',
        'string'  => 'The :attribute must be :size characters.',
        'array'   => 'The :attribute must contain :size items.',
    ],
    'string'               => 'The :attribute must be a string.',
    'timezone'             => 'The :attribute must be a valid zone.',
    'unique'               => 'The :attribute has already been taken.',
    'uploaded'             => 'The :attribute failed to upload.',
    'url'                  => 'The :attribute format is invalid.',
    "alpha_spaces"         => "The :attribute may only contain letters and spaces.",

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
