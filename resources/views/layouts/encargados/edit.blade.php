<div class="modal fade" id="modal-edit-encargado"  role="dialog" aria-hidden="true">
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
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-encargado" name="form-edit-encargado" role="form" method="PUT" action="{{url('crud/users')}}">
                        {{ csrf_field() }}

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <select class="form-control"  name="municipio_id" id="municipio_id_edit" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="municipio_id_edit">Municipio del encargado</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="first_name_edit" name="first_name" placeholder="Ingrese su nombre completo..">
                                    <label for="first_name_edit">Nombres</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="text" id="last_name_edit" name="last_name" placeholder="Ingrese su apellido completo..">
                                    <label for="last_name_edit">Apellidos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento_edit" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento_edit">Fecha de nacimiento</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="email" id="email_edit" name="email" placeholder="Ingrese el correo electronico...">
                                    <label for="email_edit">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-tags-input form-control" type="text" id="telefonos_edit" name="telefonos">
                                    <label for="telefonos_edit">Teléfonos (Presione Enter)</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control cui-masked" type="text" id="cui_edit" name="cui" placeholder="2222123451234">
                                    <label for="cui_edit">CUI</label>
                                </div>
                            </div>
                        </div>
                        {{--  <div class="form-group col-md-6">
                            <div class="form-material form-material-info">
                                <input class="form-control iggs-masked" type="text" id="no_igss_edit" name="no_igss" placeholder="1234567890123">
                                <label for="no_igss_edit">IGSS</label>
                            </div>
                        </div>  --}}
                        <div class="form-group">
                            <div class="col-xs-12">
                                    <div class="form-material form-material-info">
                                        <textarea class="form-control" id="direccion_edit" name="direccion" rows="3" placeholder="Ingrese la direccion"></textarea>
                                        <label for="direccion_edit">Dirección</label>
                                    </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-xs-12">Género</label>
                            <div class="col-xs-12">
                                <label class="css-input css-radio css-radio-info push-10-r">
                                    <input type="radio" name="genero" value="0" checked="" id="femenino_edit"><span></span> Femenino
                                </label>
                                <label class="css-input css-radio css-radio-info">
                                    <input type="radio" name="genero" value="1" id="masculino_edit"><span></span> Masculino
                                </label>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <div class="form-group">
                        <label class="col-xs-12">Estudiantes</label>
                            <div class="col-xs-12">
                                <table class="table table-hover" id="table-students-parent-on-modal">
                                    <thead>
                                        <tr>
                                            <th style="width: 75%;">Estudiante</th>
                                            <th style="width: 25%;">Teléfonos</th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar-encargado" class="btn btn-sm btn-info" type="submit"  form="form-edit-encargado" data-loading-text="Editando encargado.."><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">

        $('.telefono-masked').mask('99999999');
        $('.cui-masked').mask('9999999999999');
        $('.iggs-masked').mask('9999999999999');
        App.initHelpers(['datepicker','tags-inputs']);
        $('#municipio_id_edit').select2();

        datos = function(){
            $.getJSON("crud/municipios",function(result){
                if(result.result)
                {
                    var opt = "<option>Seleccione municipio</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.descripcion+"</option>";

                    });
                    $('#municipio_id_edit').html(opt);
                }
            });
        }();

        $('#form-edit-encargado').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-edit-encargado').validate({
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
                'municipio_id_edit': {
                    required: false
                },
                'first_name_edit': {
                    required: true,
                    minlength: 2,
                    maxlength: 50
                },
                'last_name_edit': {
                    required: true,
                    minlength: 2,
                    maxlength: 50
                },
                'email_edit': {
                    required: true,
                    email: true
                },
                'fecha_nacimiento_edit': {
                    required: true
                },
                'cui_edit': {
                    required: true
                },
                'direccion_edit': {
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
                'municipio_id_edit': {
                    required: 'El municipio es obligatorio.'
                },
                'first_name_edit': {
                    required: 'Por favor ingrese su nombre completo.',
                    minlength: 'Su nombre debe tener más de 2 letras.',
                    maxlength: 'Su nombre no debe tener mas de 50 letras.'
                },
                'last_name_edit': {
                    required: 'Por favor ingrese su apellido completo.',
                    minlength: 'Su apellido debe tener más de 2 letras.',
                    maxlength: 'Su apellido no debe tener mas de 50 letras.'
                },
                'email_edit': {
                    email: 'Por favor ingrese un correo valido.'
                },
                'fecha_nacimiento_edit': {
                    required: 'Por favor ingrese su fecha de nacimiento'
                },
                'cui_edit': {
                    required: 'Por favor ingrese su codigo unico de identificación (CUI).'
                },
                'direccion_edit': {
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
