<div class="modal fade" id="modal-add-profesor" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo profesor</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-profesor" role="form" method="POST" action="{{url('ws/web/registrarusuariosistema')}}" name="form-add-profesor">
                        
                        {{ csrf_field() }}
                        <input type="hidden" name="role" value="3">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <select class="form-control"  name="municipio_id" id="municipio_id" style="width: 100%;" data-placeholder="Seleccione un municipio">   
                                    </select>
                                    <label for="id_user">Municipio del profesor</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="first_name" name="first_name" placeholder="Ingrese el nombre completo..">
                                    <label for="first_name">Nombres</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="last_name" name="last_name" placeholder="Ingrese el apellido completo..">
                                    <label for="last_name">Apellidos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="email" id="email" name="email" placeholder="Ingrese el correo electronico..">
                                    <label for="email">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="password" id="password" name="password" placeholder="Ingrese la contraseña..">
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
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-material form-material-success">
                                    <input class="form-control telefono-masked" type="text" id="telefonos" name="telefonos" placeholder="99999999">
                                    <label for="telefonos">Teléfono</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control cui-masked" type="text" id="cui" name="cui" placeholder="2222123451234">
                                    <label for="cui">CUI</label>
                                </div>
                            </div>
                        </div>
                        {{--  <div class="form-group col-sm-6">
                            <div class="form-material form-material-success">
                                <input class="form-control iggs-masked" type="text" id="no_igss" name="no_igss" placeholder="1234567890123">
                                <label for="no_igss">IGSS</label>
                            </div>
                        </div>  --}}

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="direccion" name="direccion" rows="3" placeholder="Ingrese la direccion completa."></textarea>
                                    <label for="direccion">Dirección</label>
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
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrrar</button>
                <button id="btn-guardar" data-loading-text="Guardando docente..." class="btn btn-sm btn-success" type="submit" form="form-add-profesor" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('.telefono-masked').mask('99999999');
        $('.cui-masked').mask('9999999999999');
        $('.iggs-masked').mask('9999999999999');
	    App.initHelpers(['datepicker']);
        $('#municipio_id').select2();

        datos = function(){
            $.getJSON("crud/municipios",function(result){
                if(result.result)
                {
                    var opt = "<option>Seleccione un municipio</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.descripcion+"</option>";
                        
                    });
                    $('#municipio_id').html(opt);
                }
            });
        }();

		$('#form-add-profesor').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-profesor').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            $(e).closest('.help-block').remove();
        },
        success: function(e) {
            $(e).closest('.form-group').removeClass('has-error');
            $(e).closest('.help-block').remove();
        },
        rules: {
            'municipio_id': {
                required: true
            },
            'first_name': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'last_name': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'email': {
                required: true,
                email: true
            },
            'password': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'password_confirmation': {
                equalTo: '#password',
                required : true,
            },
            'fecha_nacimiento': {
                required: true
            },
            'telefonos': {
                minlength: 8,
                maxlength: 16
            },
            'direccion': {
                minlength: 4,
                maxlength: 75,
                required : false,
            },
            'cui': {
                required: false,
                number: false
            },
            'no_igss': {
                number: false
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
            'first_name': {
                required: 'Por favor ingrese su nombre completo.',
                minlength: 'Su nombre debe tener más de 2 letras.',
                maxlength: 'Su nombre no debe tener mas de 50 letras.'
            },
            'last_name': {
                required: 'Por favor ingrese su apellido completo.',
                minlength: 'Su apellido debe tener más de 2 letras.',
                maxlength: 'Su apellido no debe tener mas de 50 letras.'
            },
            'email': {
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
                equalTo: 'Su password no coincide.',
                required : 'La confirmacion del password es requerido'
            },
            'fecha_nacimiento': {
                required: 'Por favor ingrese su fecha de nacimiento'
            },
            'telefonos': {
                minlength: 'Su teléfono debe tener mas de 8 digitos.',
                maxlength: 'Su teléfono no debe tener mas de 16 digitos.'
            },
            'direccion': {
                minlength: 'Su direccion debe tener mas de 5 letras.',
                maxlength: 'Su direccion no debe tener mas de 75 letras.',
                required : 'Por favor ingrese su dirección',
            },
            'cui': {
                required: 'Por favor ingrese su número de de DPI.',
                number: 'Su DPI debe ser numerico.'
            },
            'no_igss': {
                number: 'Su número de IGSS debe ser numerico.'
            },
            'genero': {
                required: 'Por favor ingrese su genero'
            }
        }
    }); 
 
</script>
