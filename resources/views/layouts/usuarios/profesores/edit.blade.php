<div class="modal fade" id="modal-edit-profesor" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar profesor</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-edit-profesor" role="form" method="PUT" action="{{url('crud/users')}}" name="form-add-profesor">
                        
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="carnet_edit" name="carnet" placeholder="Carnet..">
                                    <label for="carnet_edit">Carnet</label>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="role" value="3">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control"  name="municipio_id" id="municipio_idEditar" style="width: 100%;" data-placeholder="Seleccione un municipio">   
                                    </select>
                                    <label for="id_user">Municipio del profesor</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="first_name_edit" name="first_name" placeholder="Ingrese su nombre completo..">
                                    <label for="first_name">Nombres</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="last_name_edit" name="last_name" placeholder="Ingrese su apellido completo..">
                                    <label for="last_name">Apellidos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="email" id="email_edit" name="email" placeholder="Ingrese el correo electronico..">
                                    <label for="email">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                <div class="form-material form-material-info">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento_edit" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                                </div>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-material form-material-info">
                                    <input class="form-control telefono-masked" type="text" id="telefonos_edit" name="telefonos" placeholder="99999999">
                                    <label for="telefonos">Teléfono</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control cui-masked" type="text" id="cui_edit" name="cui" placeholder="2222123451234">
                                    <label for="cui">CUI</label>
                                </div>
                            </div>
                        </div>
                            {{--  <div class="col-md-6">
                                <div class="form-material form-material-info">
                                    <input class="form-control iggs-masked" type="text" id="no_igss_edit" name="no_igss" placeholder="1234567890123">
                                    <label for="no_igss">IGSS</label>
                                </div>
                            </div>  --}}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" id="direccion_edit" name="direccion" rows="3" placeholder="Ingrese la direccion"></textarea>
                                    <label for="direccion">Dirección</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-xs-12">Género</label>
                            <div class="col-xs-12">
                                <label class="css-input css-radio css-radio-info push-10-r">
                                    <input type="radio" name="genero" value="0" id="Genero_edit_femenino"><span></span> Femenino
                                </label>
                                <label class="css-input css-radio css-radio-info">
                                    <input type="radio" name="genero" value="1" id="Genero_edit_masculino"><span></span> Masculino
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-group col-sm-6">
                                    <label class="css-input css-checkbox css-checkbox-info">
                                        <input type="checkbox" name="disciplina_tempt" value="1"  id="Editar-editar_disciplina_tempt"><span></span> Comision de disciplina
                                    </label>

                                    <label for="direccion">Disciplina</label>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando docente..." class="btn btn-sm btn-info" type="submit" aria-hidden="true" form="form-edit-profesor"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

        $('.telefono-masked').mask('99999999');
        $('.cui-masked').mask('9999999999999');
        $('.iggs-masked').mask('9999999999999');
        App.initHelpers(['datepicker']);
        $('#municipio_idEditar').select2();

        datos = function(){
            $.getJSON("crud/municipios",function(result){
                if(result.result)
                {
                    var opt = "";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.descripcion+"</option>";
                        
                    });
                    $('#municipio_idEditar').html(opt);
                }
            });
        }();

        $('#form-edit-profesor').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-edit-profesor').validate({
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
                required : true,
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

