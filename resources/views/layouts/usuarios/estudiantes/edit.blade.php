<div class="modal fade" id="modal-edit-estudiante" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar estudiante</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-estudiante" role="form" method="POST" name="form-edit-estudiante" action="{{url('ws/web/editar_usuario')}}"  enctype="multipart/form-data">
                            {{ csrf_field() }}
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <div class="form-material form-material-info">
                                            <input class="form-control" type="text" id="carnet_edit_estudiante" name="carnet" readonly="">
                                            <label for="carnet_edit_estudiante">Carnet</label>
                                        </div>
                                    </div>
                                </div>
                                 <div class="form-group">
                                    <div class="col-xs-12">
                                        <div class="form-material form-material-info">
                                            <select class="form-control"  name="user_id" id="user_id_edit_estudiante" style="width: 100%;" data-placeholder="Seleccione un padre de familia">
                                            </select>
                                            <label for="user_id_edit_estudiante">Encargado del estudiante</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-4">
                                <div class="row">
                                    <div class="col-xs-12">
                                       <img class="img-avatar img-avatar96 center-block"  id="foto-Estudiante">
                                    </div>
                                 </div>
                                 <div class="row">
                                   <div class="col-sm-12">
                                       <br><br>
                                       <input type="file" name="foto" id="subirFotoEstudiante" style="display:none">
                                       <button class="btn btn-info col-xs-12"  id="boton-cambiarFotoEstudiante" type="button">Cambiar foto</button>
                                   </div>
                                 </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material success-material">
                                    <select class="form-control"  name="municipio_id" id="municipio_id_edit_estudiante" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="municipio_id_edit_estudiante">Municipio del estudiante</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6">
                                    <div class="form-material form-material-info">
                                        <input class="form-control" type="text" id="first_name_edit_estudiante" name="first_name" placeholder="Ingrese su nombre completo..">
                                        <label for="first_name_edit_estudiante">Nombres</label>
                                    </div>
                            </div>
                            <div class="col-xs-6">
                                    <div class="form-material form-material-info">
                                        <input class="form-control" type="text" id="last_name_edit_estudiante" name="last_name" placeholder="Ingrese su apellido completo..">
                                        <label for="last_name_edit_estudiante">Apellidos</label>
                                    </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-datepicker form-control" type="text" id="fecha_nacimiento_edit_estudiante" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    <label for="fecha_nacimiento_edit_estudiante">Fecha de nacimiento</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="form-control" type="email" id="email_edit_estudiante" name="email" placeholder="Ingrese el correo electronico...">
                                    <label for="email_edit_estudiante">Email</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input class="js-tags-input form-control" type="text" id="telefonos_edit_estudiante" name="telefonos" >
                                    <label for="telefonos_edit_estudiante">Teléfonos</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" id="direccion_edit_estudiante" name="direccion" rows="3" placeholder="Ingrese la direccion"></textarea>
                                    <label for="direccion_edit_estudiante">Dirección</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-xs-12">Género</label>
                            <div class="col-xs-12">
                                <label class="css-input css-radio css-radio-info push-10-r">
                                    <input type="radio" name="genero" value="0" id="femenino_edit_estudiante"><span></span> Femenino
                                </label>
                                <label class="css-input css-radio css-radio-info">
                                    <input type="radio" name="genero" value="1" id="masculino_edit_estudiante"><span></span> Masculino
                                </label>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="block">
                                <div class="block-header">
                                    <ul class="block-options">
                                        <li>
                                            <button data-action="content_toggle" data-toggle="block-option"  type="button"></button>
                                        </li>
                                    </ul>
                                    <h3 class="block-title">Parientes</h3>
                                </div>
                                <div class="block-content">
                                    <p>Aqui ira el listado de parientes o familiares del estudiante</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar-estudiante" class="btn btn-sm btn-info" type="submit" form="form-edit-estudiante" data-loading-text="Editando estudiante.."><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    App.initHelpers(['tags-inputs']);
    $('.js-masked-phone').mask('99999999');
    $('#user_id_edit_estudiante').select2();

$('#subirFotoEstudiante').on('change',function(e){
    var imagen = e.target.files[0];

    if(imagen.type.match("image.*")){
        var reader = new FileReader();
        reader.onload = (function(file){
            return function(e){
                $('#foto-Estudiante').attr({"src":e.target.result ,"title" : file.name});
            }
        })(imagen);

        reader.readAsDataURL(imagen);
    }else{
        $.notify({icon: "fa fa-times" , message: "Solamente se aceptan imagenes."},{type: "info", z_index: 10000, delay: 5000});
    }
})


$('#boton-cambiarFotoEstudiante').on('click',function(){
    $('#subirFotoEstudiante').click();
})

    $.getJSON("crud/municipios",function(result){
        if(result.result)
        {
            var opt = "<option>Seleccione municipio</option>";
            $.each(result.records,function(index,value){
                opt += "<option value="+value.id+">"+value.descripcion+"</option>";

            });
            $('#municipio_id_edit_estudiante').html(opt).select2();
        }
        else{
            $('#municipio_id_edit_estudiante').html("No hay municipios");
        }
    });



    PadresDeFamilia();
    function PadresDeFamilia()
    {
        $.getJSON("ws/web/usuariosporrol/"+6,function(result){
                if(result.result)
                {
                    var opt  =  "<option value='addpadre' >Agregar Un Padre</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.first_name + "  " +value.last_name+"</option>";

                    });
                    $('#user_id_edit_estudiante').html(opt);
                }
            })
    }

    $(document).on('change','#user_id_edit_estudiante',function(){
        if($(this).val() === "addpadre")
        {
            $('#modal-add-encargado').modal("show");
            $('#modal-add-encargado').addClass("animated fadeInRight");
        }
    });

    $('#form-add-encargado').on('submit',guardar);
    function guardar(e)
    {
        e.preventDefault();
        genericAjax($(this).attr("method"), $(this).attr("action"), $(this).serialize(), function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-add-encargado").modal("hide");
                $("#form-add-encargado")[0].reset();
                $("#form-add-encargado").validate().resetForm();
                $("#form-add-encargado").find('div').removeClass('has-error');
                PadresDeFamilia();
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
    }


    $("#form-edit-estudiante").on('submit', function( e ){
        $(this).valid();
    });

    $('#form-edit-estudiante').validate({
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
            'user_id_edit_estudiante': {
                required: true,
            },
            'first_name_edit_estudiante': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'last_name_edit_estudiante': {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            'fecha_nacimiento_edit_estudiante': {
                required: true
            },
            'telefonos_edit_estudiante': {
                minlength: 8,
                maxlength: 16
            },
            'direccion_edit_estudiante': {
                minlength: 4,
                maxlength: 75
            },
            'genero': {
                required: true,
                range: [0,1]
            }
        },
        messages: {
            'user_id_edit_estudiante': {
                required: 'Por favor seleccione un encargado .',
            },
            'first_name_edit_estudiante': {
                required: 'Por favor ingrese un nombre.',
                minlength: 'El nombre debe de tener un minimo  de 2 letras.',
                maxlength: 'El nombre debe de tener un maximo de 50 letras.'
            },
            'last_name_edit_estudiante': {
                required: 'Por favor ingrese el apellido.',
                minlength: 'El apellido debe de tener un minimo de 2 letras',
                maxlength: 'El nombre debe de tener un maximo de 50 letras.'
            },
            'fecha_nacimiento_edit_estudiante': {
                required: 'Por favor ingrese la fecha de nacimiento',
            },
            'telefonos': {
                minlength: 'El telefono debe de tener un minimo de 8 digitos.',
                maxlength: 'El telefono debe de tener un maximo de 16 digitos.'
            },
            'direccion': {
                minlength: 'La direccion debe de tener un minimo de 4 letras.',
                maxlength: 'La direccion debe de tener un maximo de 75 letras.'
            },
            'genero': {
                required: 'Por favor seleccione el genero.',
                range: 'Los valores del genero deben de ser de 0 y 1'
            }
        }
    });
</script>
