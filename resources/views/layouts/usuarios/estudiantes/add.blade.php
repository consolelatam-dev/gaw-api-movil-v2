<div class="modal fade" id="modal-add-estudiante" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo estudiante</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-estudiante" role="form" method="POST" action="{{url('ws/web/registrarestudiante')}}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material success-material">
                                    <select class="form-control"  name="municipio_id" id="municipio_id_add_estudiante" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="id_user">Municipio</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="first_name_estudiante" name="first_name" placeholder="Ingrese el nombre del estudiante..">
                                    <label for="first_name_estudiante">Nombres</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="last_name_estudiante" name="last_name" placeholder="Ingrese el apellido del estudiante..">
                                    <label for="last_name_estudiante">Apellidos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento_estudiante" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento_estudiante">Fecha de nacimiento</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="email" id="email-estudiante" name="email" placeholder="Ingrese el correo electronico...">
                                    <label for="email-estudiante">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="js-tags-input form-control" type="text" id="telefonos_estudiante" name="telefonos">
                                    <label for="telefonos_estudiante">Teléfonos (Presione Enter)</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="direccion-estudiante" name="direccion" rows="3" placeholder="Ingrese la direccion del estudiante"></textarea>
                                    <label for="direccion-estudiante">Dirección</label>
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
                <button id="btn-guardar-estudiante" class="btn btn-sm btn-success" type="submit" form="form-add-estudiante" data-loading-text="Guardando Estudiante.."><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

$(function(){
    App.initHelpers(['datepicker','tags-inputs']);
    guardandoestudiante = false;
    $('.js-masked-phone').mask('99999999');


    $.getJSON("crud/municipios",function(result){
        if(result.result)
        {
            var opt = "<option>Seleccione municipio</option>";
            $.each(result.records,function(index,value){
                opt += "<option value="+value.id+">"+value.descripcion+"</option>";

            });
            $('#municipio_id_add_estudiante').html(opt).select2();
        }
        else{
            $('#municipio_id_add_estudiante').html("No hay municipios");
        }
    });


    $("#form-add-estudiante").on('submit', function( e ){
        $(this).valid();
    });

    $('#form-add-estudiante').validate({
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
            'first_name_estudiante': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'last_name_estudiante': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'fecha_nacimiento_estudiante': {
                required: true
            },
            'direccion-estudiante': {
                minlength: 4,
                maxlength: 75
            },
            'genero': {
                required: true,
                range: [0,1]
            }
        },
        messages: {
            'first_name_estudiante': {
                required: 'Por favor ingrese un nombre.',
                minlength: 'El nombre debe de tener un minimo  de 2 letras.',
                maxlength: 'El nombre debe de tener un maximo de 50 letras.'
            },
            'last_name_estudiante': {
                required: 'Por favor ingrese el apellido.',
                minlength: 'El apellido debe de tener un minimo de 2 letras',
                maxlength: 'El nombre debe de tener un maximo de 50 letras.'
            },
            'fecha_nacimiento_estudiante': {
                required: 'Por favor ingrese la fecha de nacimiento',
            },
            'direccion-estudiante': {
                minlength: 'La direccion debe de tener un minimo de 4 letras.',
                maxlength: 'La direccion debe de tener un maximo de 75 letras.'
            },
            'genero': {
                required: 'Por favor seleccione el genero.',
                range: 'Los valores del genero deben de ser de 0 y 1'
            }
        }
    });



    });

</script>
