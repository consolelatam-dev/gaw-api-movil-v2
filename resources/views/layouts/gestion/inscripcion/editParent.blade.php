<div class="modal fade" id="modal-edit-parent"  role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar Encargado</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-parent" name="form-edit-parent" role="form" method="PUT" action="{{url('crud/users/')}}">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control"  name="municipio_id" id="municipio_id-edit-parent" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="municipio_id-edit-parent">Municipio del encargado</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="first_name-edit-parent" name="first_name" placeholder="Ingrese su nombre completo..">
                                    <label for="first_name-edit-parent">Nombres</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="last_name-edit-parent" name="last_name" placeholder="Ingrese su apellido completo..">
                                    <label for="last_name-edit-parent">Apellidos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento-edit-parent" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento-edit-parent">Fecha de nacimiento</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="email" id="email-edit-parent" name="email" placeholder="Ingrese el correo electronico...">
                                    <label for="email-edit-parent">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-tags-input form-control" type="text" id="telefonos-edit-parent" name="telefonos">
                                    <label for="telefonos-edit-parent">Teléfonos (Presione Enter)</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control cui-masked" type="text" id="cui-edit-parent" name="cui" placeholder="2222123451234">
                                    <label for="cui-edit-parent">CUI</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                    <div class="form-material form-material-info">
                                        <textarea class="form-control" id="direccion-edit-parent" name="direccion" rows="3" placeholder="Ingrese la direccion"></textarea>
                                        <label for="direccion-edit-parent">Dirección</label>
                                    </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-xs-12">Género</label>
                            <div class="col-xs-12">
                                <label class="css-input css-radio css-radio-info push-10-r">
                                    <input type="radio" name="genero" value="0" checked="" id="femenino-edit-parent"><span></span> Femenino
                                </label>
                                <label class="css-input css-radio css-radio-info">
                                    <input type="radio" name="genero" value="1" id="masculino-edit-parent"><span></span> Masculino
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-edit-parent" class="btn btn-sm btn-info" type="submit"  form="form-edit-parent" data-loading-text="Editando encargado.."><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('.cui-masked').mask('9999999999999');
        App.initHelpers(['datepicker','tags-inputs']);
        $('#municipio_id-edit-parent').select2();

        datos = function(){
            $.getJSON("crud/municipios",function(result){
                if(result.result)
                {
                    var opt = "<option>Seleccione municipio</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.descripcion+"</option>";

                    });
                    $('#municipio_id-edit-parent').html(opt);
                }
            });
        }();

        $('#form-edit-parent').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-edit-parent').validate({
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
                'municipio_id-edit-parent': {
                    required: false
                },
                'first_name-edit-parent': {
                    required: true,
                    minlength: 2,
                    maxlength: 50
                },
                'last_name-edit-parent': {
                    required: true,
                    minlength: 2,
                    maxlength: 50
                },
                'email-edit-parent': {
                    required: true,
                    email: true
                },
                'fecha_nacimiento-edit-parent': {
                    required: true
                },
                'cui-edit-parent': {
                    required: true
                },
                'direccion-edit-parent': {
                    minlength: 4,
                    maxlength: 75,
                    required : false,
                },
               'genero': {
                    required: true,
                    range: [0,1]
                }
            },
            messages: {
                'municipio_id-edit-parent': {
                    required: 'El municipio es obligatorio.'
                },
                'first_name-edit-parent': {
                    required: 'Por favor ingrese su nombre completo.',
                    minlength: 'Su nombre debe tener más de 2 letras.',
                    maxlength: 'Su nombre no debe tener mas de 50 letras.'
                },
                'last_name-edit-parent': {
                    required: 'Por favor ingrese su apellido completo.',
                    minlength: 'Su apellido debe tener más de 2 letras.',
                    maxlength: 'Su apellido no debe tener mas de 50 letras.'
                },
                'email-edit-parent': {
                    email: 'Por favor ingrese un correo valido.'
                },
                'fecha_nacimiento-edit-parent': {
                    required: 'Por favor ingrese su fecha de nacimiento'
                },
                'cui-edit-parent': {
                    required: 'Por favor ingrese su codigo unico de identificación (CUI).'
                },
                'direccion-edit-parent': {
                    required : 'La direccion es requerida',
                    minlength: 'Su direccion debe tener mas de 5 letras.',
                    maxlength: 'Su direccion no debe tener mas de 75 letras.'
                },
                'genero': {
                    required: 'Por favor ingrese su genero'
                }
            }
        });
</script>
