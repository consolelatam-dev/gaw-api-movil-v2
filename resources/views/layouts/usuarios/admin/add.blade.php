<div class="modal fade" id="modal-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo administrador</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add" role="form" method="POST">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material success-material">
                                    <select class="form-control"  name="municipio_id" id="municipio_id_add_administrador" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="id_user">Municipio del administrador</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="first_name-admin" name="first_name" placeholder="Ingrese el nombre completo..">
                                    <label for="first_name-admin">Nombres</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="last_name-admin" name="last_name" placeholder="Ingrese el apellido completo..">
                                    <label for="last_name-admin">Apellidos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="email" id="email-admin" name="email" placeholder="Ingrese el correo electronico.">
                                    <label for="email-admin">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="password" id="password" name="password" placeholder="Ingrese la contraseña.">
                                    <label for="password">Password</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" placeholder="..por seguridad confirme su contraseña!">
                                    <label for="password_confirmation">Confirmar Password</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento-admin" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento-admin">Fecha de nacimiento</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <input class="js-masked-phone form-control" type="text" id="telefonos-admin" name="telefonos" placeholder="99999999">
                                    <label for="telefonos-admin">Teléfono</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="cui-admin" name="cui" placeholder="2222123451234">
                                    <label for="cui-admin">CUI</label>
                                </div>
                            </div>
                        </div>
                        {{--  <div class="form-group col-md-6">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="no_igss-admin" name="no_igss" placeholder="1234567890123">
                                    <label for="no_igss-admin">IGSS</label>
                                </div>
                        </div>  --}}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="direccion-admin" name="direccion" rows="3" placeholder="Ingrese la direccion completa.."></textarea>
                                    <label for="direccion-admin">Dirección</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-xs-12">Género</label>
                            <div class="col-xs-12">
                                <label class="css-input css-radio css-radio-success push-10-r">
                                    <input type="radio" name="genero" value="0" checked=""><span></span> Femenino
                                </label>
                                <label class="css-input css-radio css-radio-success">
                                    <input type="radio" name="genero" value="1"><span></span> Masculino
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" class="btn btn-sm btn-success" data-loading-text="Guardando administrador .." type="button" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    jQuery('.js-masked-phone').mask('99999999');
    App.initHelpers(['datepicker']);

    $.getJSON("crud/municipios",function(result){
        if(result.result)
        {
            var opt = "<option>Seleccione municipio</option>";
            $.each(result.records,function(index,value){
                opt += "<option value="+value.id+">"+value.descripcion+"</option>";

            });
            $('#municipio_id_add_administrador').html(opt).select2();
        }
        else{
            $('#municipio_id_add_administrador').html("No hay municipios");
        }
    });


    $("#btn-guardar").on('click', function( e ){
        $("#form-add").valid();
    });

    jQuery('.js-validation-add').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            jQuery(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            jQuery(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            jQuery(e).closest('.help-block').remove();
        },
        success: function(e) {
            jQuery(e).closest('.form-group').removeClass('has-error');
            jQuery(e).closest('.help-block').remove();
        },
        rules: {
            'municipio_id': {
                required: true
            },
            'first_name-admin': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'last_name-admin': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'email-admin': {
                required: true,
                email: true
            },
            'password': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'password_confirmation': {
                equalTo: '#password'
            },
            'fecha_nacimiento-admin': {
                required: true
            },
            'telefonos-admin': {
                minlength: 8,
                maxlength: 16
            },
            'direccion-admin': {
                minlength: 4,
                maxlength: 75
            },
            'genero': {
                required: true,
                range: [0,1]
            }
        },
        messages: {
            'municipio_id': {
                required: 'El municipio es obligatorio.'
            },
            'first_name-admin': {
                required: 'Por favor ingrese su nombre completo.',
                minlength: 'Su nombre debe tener más de 2 letras.',
                maxlength: 'Su nombre no debe tener mas de 50 letras.'
            },
            'last_name-admin': {
                required: 'Por favor ingrese su apellido completo.',
                minlength: 'Su apellido debe tener más de 2 letras.',
                maxlength: 'Su apellido no debe tener mas de 50 letras.'
            },
            'email-admin': {
                required: 'El correo es obligatorio',
                email: 'Por favor ingrese un correo valido.'
            },
            'password': {
                required: 'Por favor ingrese su password',
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.'
            },
            'password_confirmation': {
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.',
                equalTo: 'Su password no coincide.'
            },
            'fecha_nacimiento-admin': {
                required: 'Por favor ingrese su fecha de nacimiento'
            },
            'telefonos-admin': {
                minlength: 'Su teléfono debe tener mas de 8 digitos.',
                maxlength: 'Su teléfono no debe tener mas de 16 digitos.'
            },
            'direccion-admin': {
                minlength: 'Su direccion debe tener mas de 5 letras.',
                maxlength: 'Su direccion no debe tener mas de 75 letras.'
            },
            'genero': {
                required: 'Por favor ingrese su genero'
            }
        }
    });

</script>
