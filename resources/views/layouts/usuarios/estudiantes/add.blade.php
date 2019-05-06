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
                                <div class="form-material form-material-success">
                                    <select class="form-control"  name="user_id" id="SelectPadreFamilia" style="width: 100%;" data-placeholder="Seleccione un encargado">
                                    </select>
                                    <label for="user_id">Encargado del estudiante (Buscar por CUI)</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material success-material">
                                    <select class="form-control"  name="municipio_id" id="municipio_id_add_estudiante" style="width: 100%;" data-placeholder="Seleccione un municipio">
                                    </select>
                                    <label for="id_user">Municipio del estudiante</label>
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
    App.initHelpers(['tags-inputs']);
    guardandoestudiante = false;
    $('.js-masked-phone').mask('99999999');
    $('#SelectPadreFamilia').select2();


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

    PadresDeFamilia();
    function PadresDeFamilia()
    {
        $.getJSON("ws/web/usuariosporrol/"+6,function(result){
                if(result.result)
                {
                    var opt = "<option>Seleccione encargado</option>";
                    opt   +=  "<option value='addpadre' >Agregar encargado</option>";
                    $.each(result.records,function(index,value){
                        opt += "<option value="+value.id+">"+value.cui+" "+value.first_name + "  " +value.last_name+"</option>";

                    });
                    $('#SelectPadreFamilia').html(opt).select2();
                }
            })
    }

    $(document).on('change','#SelectPadreFamilia',function(){
        if($(this).val() === "addpadre")
        {
            $('#modal-add-encargado').modal("show");
            $('#modal-add-encargado').addClass("animated fadeInRight");
        }
    });

    /* $('#form-add-encargado').on('submit',guardar);
    function guardar(e)
    {
        if(!guardandoestudiante){
             $('#modal-add-encargado #btn-guardar').button("loading");
            guardandoestudiante = true;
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

                 $('#modal-add-encargado #btn-guardar').button("reset");
                guardandoestudiante = false;
            });
        }else{
            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "success", z_index: 10000, delay: 5000});
        }
    } */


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
            'user_id': {
                required: true,
            },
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
            'user_id': {
                required: 'Por favor seleccione un encargado .',
            },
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
