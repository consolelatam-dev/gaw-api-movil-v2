<div class="modal fade" id="modal-add-encargado" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo encargado</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-encargado" role="form" method="POST" action="{{url('ws/web/registroencargado')}}" name="form-add-encargado">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material success-material">
                                    <select class="form-control"  name="municipio_id" id="municipio_id" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="id_user">Municipio del encargado</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                          <div class="col-xs-12">
                             <div class="form-material form-material-success">
                                <input class="form-control" type="text" id="first_name" name="first_name" placeholder="Ingrese el nombre del encargado..">
                                <label for="first_name">Nombres</label>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-xs-12">
                            <div class="form-material form-material-success">
                                <input class="form-control" type="text" id="last_name" name="last_name" placeholder="Ingrese el apellido de encargado..">
                                <label for="last_name">Apellidos</label>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" value="01-01-1960" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="email" id="email" name="email" placeholder="Ingrese el correo electronico...">
                                    <label for="email">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="js-tags-input form-control" type="text" id="telefonos" name="telefonos">
                                    <label for="telefonos">Teléfonos (Presione Enter)</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control cui-masked" type="text" id="cui" name="cui" placeholder="2222123451234" value="1111222223333">
                                    <label for="cui">CUI</label>
                                </div>
                            </div>
                        </div>
                        {{--  <div class="form-group col-md-6">
                            <div class="form-material form-material-success">
                                <input class="form-control iggs-masked" type="text" id="no_igss" name="no_igss" placeholder="1234567890123">
                                <label for="no_igss">IGSS</label>
                            </div>
                        </div>  --}}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="direccion" name="direccion" rows="3" placeholder="Ingrese la direccion del encargado"></textarea>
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
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar-encargado" class="btn btn-sm btn-success" type="submit" form="form-add-encargado" aria-hidden="true" data-loading-text="Guardando encargado.."><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('.telefono-masked').mask('99999999');
        $('.cui-masked').mask('9999999999999');
        $('.iggs-masked').mask('9999999999999');
        App.initHelpers(['datepicker','tags-inputs']);
        $('#municipio_id').select2();

        datos = function(){
            $.getJSON("crud/municipios",function(result){
                if(result.result)
                {
                    var opt = "<option>Seleccione municipio</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.descripcion+"</option>";

                    });
                    $('#municipio_id').html(opt);
                }
                else{
                    $('#municipio_id').html("No hay municipios");
                }
            });
        }();


        $('#form-add-encargado').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-add-encargado').validate({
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
                    required: false,
                    digits : true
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
                'direccion': {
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
                'municipio_id': {
                    required: 'El municipio es obligatorio.',
                    digits : 'El municipio es numerico , por favor seleccione uno'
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
                        required  : 'Por favor ingrese un correo electronico.',
                        email: 'Por favor ingrese un correo valido.'
                    },
                'fecha_nacimiento': {
                    required: 'Por favor ingrese su fecha de nacimiento'
                },
                'direccion': {
                    minlength: 'Su direccion debe tener mas de 5 letras.',
                    maxlength: 'Su direccion no debe tener mas de 75 letras.'
                },
                'genero': {
                    required: 'Por favor ingrese su genero'
                }
            }
        });
</script>
