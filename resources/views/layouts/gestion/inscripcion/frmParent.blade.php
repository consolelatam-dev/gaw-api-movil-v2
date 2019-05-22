<div class="block-content" id="container-add-parent" hidden="">
    <div class="row">
        <form class="js-validation-add form-horizontal push-10-t" id="form-add-parent" role="form" name="form-add-parent">
            <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material success-material">
                            <select class="form-control"  name="municipio_id" id="municipio-id-add-parent" style="width: 100%;" data-placeholder="Seleccione un municipio">
                            </select>
                            <label for="municipio-id-add-parent">Municipio del encargado</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material form-material-success">
                        <input class="form-control" type="text" id="first-name-add-parent" name="first_name" placeholder="Ingrese el nombre del encargado..">
                        <label for="first-name-add-parent">Nombres</label>
                    </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                    <div class="form-material form-material-success">
                        <input class="form-control" type="text" id="last-name-add-parent" name="last_name" placeholder="Ingrese el apellido de encargado..">
                        <label for="last-name-add-parent">Apellidos</label>
                    </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material form-material-success">
                            <input class="js-datepicker form-control" type="text" id="fecha-nacimiento-add-parent" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" value="01-01-1960" placeholder="dd-mm-yyyy">
                            <label for="fecha-nacimiento-add-parent">Fecha de nacimiento</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material form-material-success">
                            <input class="form-control" type="email" id="email-add-parent" name="email" placeholder="Ingrese el correo electronico...">
                            <label for="email-add-parent">Email</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6">
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material form-material-success">
                            <input class="js-tags-input form-control" type="text" id="telefonos-add-parent" name="telefonos">
                            <label for="telefonos-add-parent">Teléfonos (Presione Enter)</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material form-material-success">
                            <input class="form-control cui-masked" type="text" id="cui-add-parent" name="cui" placeholder="2222123451234" value="1111222223333">
                            <label for="cui-add-parent">CUI</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <div class="form-material form-material-success">
                            <textarea class="form-control" id="direccion-add-parent" name="direccion" rows="3" placeholder="Ingrese la direccion del encargado"></textarea>
                            <label for="direccion-add-parent">Dirección</label>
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
            </div>
        </form>
    </div>
    <div class="row">
        <div class="form-group">
            <div class="col-md-9 col-md-offset-5">
                <button class="btn btn-sm btn-default" type="button" id="btn-close-frm-parent"><i class="fa fa-close"></i>Cancelar</button>
                <button id="btn-save-data-parent" class="btn btn-sm btn-success" type="button" aria-hidden="true" data-loading-text="Guardando encargado.."><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $('.cui-masked').mask('9999999999999');
    App.initHelpers(['datepicker','tags-inputs']);
    $('#municipio-id-add-parent').select2();

    datos = function(){
        $.getJSON("crud/municipios",function(result){
            if(result.result)
            {
                var opt = "<option>Seleccione municipio</option>";
                $.each(result.records,function(index,value){
                    opt += "<option value="+value.id+">"+value.descripcion+"</option>";

                });
                $('#municipio-id-add-parent').html(opt);
            }
            else{
                $('#municipio-id-add-parent').html("No hay municipios");
            }
        });
    }();


    $("#btn-save-data-parent").on('click', function(e){
        $("#form-add-parent").valid();
    });

    $('#form-add-parent').validate({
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
            'municipio-id-add-parent': {
                required: false,
                digits : true
            },
            'first-name-add-parent': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'last-name-add-parent': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'fecha-nacimiento-add-parent': {
                required: true
            },
            'direccion-add-parent': {
                minlength: 4,
                maxlength: 75,
                required : false,
            }
        },
        messages: {
            'municipio-id-add-parent': {
                required: 'El municipio es obligatorio.',
                digits : 'El municipio es numerico , por favor seleccione uno'
            },
            'first-name-add-parent': {
                required: 'Por favor ingrese su nombre completo.',
                minlength: 'Su nombre debe tener más de 2 letras.',
                maxlength: 'Su nombre no debe tener mas de 50 letras.'
            },
            'last-name-add-parent': {
                required: 'Por favor ingrese su apellido completo.',
                minlength: 'Su apellido debe tener más de 2 letras.',
                maxlength: 'Su apellido no debe tener mas de 50 letras.'
                },
                'email': {
                    required  : 'Por favor ingrese un correo electronico.',
                    email: 'Por favor ingrese un correo valido.'
                },
            'fecha-nacimiento-add-parent': {
                required: 'Por favor ingrese su fecha de nacimiento'
            },
            'direccion-add-parent': {
                minlength: 'Su direccion debe tener mas de 5 letras.',
                maxlength: 'Su direccion no debe tener mas de 75 letras.'
            }
        }
    });
</script>