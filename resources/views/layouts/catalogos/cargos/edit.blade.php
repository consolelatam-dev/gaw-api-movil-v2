<style type="text/css">
    fieldset {
        border: 1px solid #ccc;
        padding: 10px;
    }
</style>

<div class="modal fade" id="modal-edit-cargo" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title">Editar Pago: <small id="descripcion_pago"></small></h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-cargo"
                        name="form-edit-cargo" role="form" method="PUT" action="{{url('crud/cargos')}}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label for="descripcion">Descripcion</label>
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" name="descripcion"
                                        placeholder="Ingrese la descripcion " rows="3" id="descripcion_edit"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label for="monto">Monto</label>
                                <div class="input-group   input-group-lg form-material form-material-info">
                                    <span class="input-group-addon" id="monto">Q.</span>
                                    <input type="text" class="form-control" placeholder="Ingrese el monto"
                                        aria-describedby="monto" name="monto" id="monto_edit">
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-sm-12">
                            <label class="css-input css-checkbox css-checkbox-info">
                                <input type="checkbox" name="aplica_becados" value="1" data-add="aplica_becados"
                                    class="agregarcontenidosdinamicos_edit" id="aplica_becados_edit"><span></span>
                                Aplica para alumnos becados
                            </label>
                        </div>
                        <div id="Contenidodinamicoaplica_becados_edit" class="col-sm-12" hidden>
                            <fieldset>
                                <legend>Monto Becados</legend>
                                <div class="form-group animated fadeInLeft col-sm-12">
                                    <label for="monto_becado">Monto de alumnos becados</label>
                                    <div class="input-group   input-group-lg form-material form-material-info">
                                        <span class="input-group-addon">Q.</span>
                                        <input type="text" class="form-control"
                                            placeholder="Ingrese el monto de los alumnos becados"
                                            aria-describedby="monto_becado" name="monto_becado" required
                                            id="monto_becado_edit">
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="form-group col-sm-12 contenidoocultosinoespromocion">
                            <label class="css-input css-checkbox css-checkbox-info">
                                <input type="checkbox" name="es_promocion" value="1" data-add="es_promocion"
                                    class="agregarcontenidosdinamicos_edit" id="es_promocion_edit"><span></span> El
                                cargo es una promoción
                            </label>
                        </div>
                        <div id="Contenidodinamocoes_promocion_edit" class="col-sm-12 contenidoocultosinoespromocion"
                            hidden>
                            <fieldset>
                                <legend>Promoción</legend>
                                <div class="form-group  col-sm-6">
                                    <div class="input-group   input-group-lg form-material form-material-info">
                                        <label for="fecha_inicia_promo">Fecha inicia promoción</label>
                                        <input class="js-datepicker form-control" type="text"
                                            id="fecha_inicia_promo_edit" name="fecha_inicia_promo"
                                            data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">
                                    </div>
                                </div>
                                <div class="form-group  col-sm-6">
                                    <div class="input-group   input-group-lg form-material form-material-info">
                                        <label for="fecha_fin_promo">Fecha finaliza promoción</label>
                                        <input class="js-datepicker form-control" type="text" id="fecha_fin_promo_edit"
                                            name="fecha_fin_promo" data-date-format="dd-mm-yyyy"
                                            placeholder="dd-mm-yyyy">
                                    </div>
                                </div>
                                <div class="form-group  col-sm-12">
                                    <label for="id_cargo_sin_promo">Pago disponible al finaliza la promoción </label>
                                    <div class="form-material form-material-info">
                                        <select name="id_cargo_sin_promo" id="cargoossinpromo_edit" class="form-control"
                                            style="width:100%;" data-placeholder="Seleccione un cargo sin promoción">
                                        </select>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="form-group col-sm-12 contenidoocultosiespromocion">
                            <label class="css-input css-checkbox css-checkbox-info">
                                <input type="checkbox" name="es_cargo" value="1" data-add="es_cargo"
                                    class="agregarcontenidosdinamicos_edit" data-add id="es_cargo_edit"><span></span> Es
                                un pago del estudiante
                            </label>
                        </div>
                        <div class="form-group col-sm-12 " id="Contenidodinamicoes_cargo_edit" hidden>
                            <div class="row">
                                <div class="col-sm-12">
                                    <fieldset>
                                        <legend>Tipo de pago</legend>
                                        <div class="form-group  col-sm-12">
                                            <label for="tipo_cargo">Tipo de cargo </label>
                                            <div class="form-material form-material-info">
                                                <select name="tipo_cargo" id="tipo_cargo_edit" class="form-control"
                                                    style="width:100%;">
                                                    <option value="0">Otros</option>
                                                    <option value="1">Mensualidad</option>
                                                    <option value="2">Inscripción</option>
                                                </select>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="col-sm-12">
                                    <fieldset>
                                        <legend>Nivel al que aplica el Pago</legend>
                                        <div class="form-group col-sm-12">
                                            <div class="form-material form-material-info">
                                                <label for="nivel">Nivel al que aplica el pago</label>
                                                <select class="form-control" data-placeholder="Seleccione el nivel"
                                                    name="nivel_aplica" id="nivel_aplica_edit" style="width:100%">
                                                    <option>Seleccione nivel</option>
                                                    <option value="1">Pre Primaria</option>
                                                    <option value="2">Primaria</option>
                                                    <option value="3">Basico Matutino</option>
                                                    <option value="4">Basico Vespertino</option>
                                                    <option value="5">Diversificado Matutino</option>
                                                    <option value="6">Diversificado Vespertino</option>
                                                    <option value="7">Basico Normal Fin De Semana</option>
                                                    <option value="8">Diversificado Normal Fin De Semana</option>
                                                    <option value="9">Basico Por Madurez Fin De Semana</option>
                                                    <option value="10">Diversificado Por Madurez Fin De Semana</option>
                                                    <option value="11">Diversificado Jornada Doble</option>
                                                    @if ($usaMagisterioBilingue)
                                                    <option value="12">Magisterio Bilingüe Jornada Doble</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-sm-12 contenidoocultosiespromocion">
                            <div class="form-material info-material ">
                                <select class="form-control" name="mes_pago" id="mes_pago_edit" style="width: 100%;"
                                    data-placeholder="Seleccione un mes" required>
                                </select>
                                <label for="mes_pago_edit">Mes limite del pago</label>
                            </div>
                        </div>


                        <div class="form-group col-sm-12 contenidoocultosiespromocion">
                            <label class="css-input css-checkbox css-checkbox-info">
                                <input type="checkbox" name="aplicar_moratoria" value="1" data-add="aplicar_moratoria"
                                    id="aplicar_moratoria_edit"
                                    class="agregarcontenidosdinamicos_edit"><span></span>Habilitar mora
                            </label>
                        </div>
                        <div class="form-group col-sm-12" id="contenido_dinamico_aplicar_moratoria_edit" hidden>
                            <fieldset>
                                <legend>Aplicar Mora por pago atrasado</legend>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <label for="dia_vencimiento_pago_edit">Día de vencimiento</label>
                                        <div class="form-material form-material-success">
                                            <select class="form-control" name="dia_vencimiento_pago"
                                                id="dia_vencimiento_pago_edit" style="width: 100%;"
                                                data-placeholder="Seleccione un día" required>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <label for="frecuencia_moratoria_edit">Frecuencia de pago</label>
                                        <div class="form-material form-material-success">
                                            <select class="form-control" name="frecuencia_moratoria"
                                                id="frecuencia_moratoria_edit" style="width: 100%;"
                                                data-placeholder="Seleccione una frecuencia de pago" required>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <label for="monto_frecuencia_edit">Monto por frecuencia atrasada</label>
                                        <div class="input-group input-group-lg form-material form-material-success">
                                            <span class="input-group-addon" id="monto_frecuencia">Q.</span>
                                            <input type="text" class="form-control" placeholder="Ingrese el monto"
                                                aria-describedby="monto_frecuencia" name="monto_frecuencia" required id="monto_frecuencia_edit">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-12">
                                <label class="css-input css-checkbox css-checkbox-info">
                                    <input type="checkbox" name="activo" value="1" id="activo_edit"><span></span>
                                    Habilitar pago
                                </label>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal"><i class="fa fa-close"></i>
                    Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando pago..." class="btn btn-sm btn-info" type="submit"
                    form="form-edit-cargo"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('#nivel_aplica_edit').select2();
    $('#tipo_cargo_edit').select2();

    $.getJSON("crud/ciclos",function(result){
        $('#ciclo_aplica_promocion').html("");
        if(result.result)
        {
            var optciclo = '<option></option>';
            result.records.forEach(function(valor){
                 optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
            });
            $('#ciclo_aplica_promocion').html(optciclo);
        }
        },$('#ciclo_aplica_promocion').select2());

        $('#Contenidodinamocoes_promocion_edit').on('change','#fecha_fin_promo_edit, #fecha_inicia_promo_edit',function(){
            ValidarFechas();
        })
    
        function ValidarFechas()
        {
            var fechainicio = $('#fecha_inicia_promo_edit').val();
            var fechafin = $('#fecha_fin_promo_edit').val();
            
            var f1 = new Date();
            var f2 = new Date();

            var fechainiciocomparar = fechainicio.split("-");
            var fechafincomparar = fechafin.split("-");

            f1.setFullYear(fechainiciocomparar[2],fechainiciocomparar[1]-1,fechainiciocomparar[0]);
            f2.setFullYear(fechafincomparar[2],fechafincomparar[1]-1,fechafincomparar[0]);
            
            if($('#fecha_inicia_promo_edit').val() == "" && $('#fecha_fin_promo_edit').val() != "") 
            {
                $.notify({icon: "fa fa-times" , message: "Por favor seleccione la fecha inicia promocion"},{type: "info", z_index: 10000, delay: 5000});
            }
            else{      
                if($('#fecha_inicia_promo_edit').val() != "" && $('#fecha_fin_promo_edit').val() != "")
                {
                    if (!(f2 >= f1))
                    {
                        $('#fecha_inicia_promo_edit').val("");
                        $('#fecha_fin_promo_edit').val("");
                        
                         $.notify({icon: "fa fa-times" , message: "Por favor seleccione un intervalo logico"},{type: "danger", z_index: 10000, delay: 5000});
                    }
                }
            }


        }


       addmes =  function()
       {
            App.initHelpers(['datepicker']);
            

            $('#mes_pago_edit').html("");
            $.each(mensualidades,function(index,value){
                var opt = '<option value='+value.id+'>'+value.mes+'</option>';
                $('#mes_pago_edit').append(opt);
            });
            $('#mes_pago_edit').select2();

            $("#form-edit-cargo #mes_pago_edit").on('change', function(){
                $('#dia_vencimiento_pago_edit').html("");
                let days = everyDayOfMonth( $(this).val() );
                let optDay = '<option value=1>Seleccione el día de vencimiento</option>';
                days.forEach(function(v,i){
                    optDay += '<option value='+v+'>'+v+'</option>';
                });
                $('#dia_vencimiento_pago_edit').append(optDay);
                $('#dia_vencimiento_pago_edit').select2();
            });

            $('#frecuencia_moratoria_edit').html("");
            let optFrecuency = '<option>Seleccione una frecuencia de pago</option>';
            frecuencyLatePayments.forEach(function(v,i){
                optFrecuency += '<option value='+ (i+1) +'>'+v+'</option>';
            });
            $('#frecuencia_moratoria_edit').append(optFrecuency);
            $('#frecuencia_moratoria_edit').select2();


            
            $.get("ws/web/cargosnopromo",function(result){ 
                    $('#cargoossinpromo_edit').html("");

                    var inneroption = '<option value="">Seleccione el cargo..</option>';
                    $.each(result.records,function(index,valor){
                       inneroption += '<option value='+valor.id+'>'+valor.descripcion+' '+ConvertirNiveles(valor.nivel_aplica)+'</option>';
                    });
                    $('#cargoossinpromo_edit').html(inneroption)

                    $('#cargoossinpromo_edit').select2();
            });

       }();


        $(document).on('click','.agregarcontenidosdinamicos_edit',function(){
            if($(this).is(":checked"))
            {
                switch($(this).data("add"))
                { 
                    case  "es_promocion":
                        $('#Contenidodinamocoes_promocion_edit').show();                              
                    break;
                    case  "aplica_becados":
                        $('#Contenidodinamicoaplica_becados_edit').show();

                    break;
                    case "es_cargo" :
                        $('#Contenidodinamicoes_cargo_edit').show();
                    break;
                    case "aplicar_moratoria" : 
                        $('#contenido_dinamico_aplicar_moratoria_edit').show();
                    break;


                }
            }else
            {
                switch($(this).data("add"))
                {
                    case  "es_promocion":
                        $('#Contenidodinamocoes_promocion_edit').hide();
                    break;
                    case  "aplica_becados":
                        $('#Contenidodinamicoaplica_becados_edit').hide();
                    break;
                    case "es_cargo" :
                        $('#Contenidodinamicoes_cargo_edit').hide();
                    break;
                    case "aplicar_moratoria" : 
                        $('#contenido_dinamico_aplicar_moratoria_edit').hide();
                    break;
                }
            }
        });


        $('#form-add-cargo').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-add-cargo').validate({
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
            'descripcion': {
                required: true,
                minlength : 4,
                maxlength : 100
            },
            'monto' : {
                required : true,
                digits : true,
            },
            'aplica_becados' : {
                digits : true,
            },
            'monto_becado' : 
            {   
                digits : true,
            },
            'mes_pago' :
            {
                required : true,
                digits : true,
            },
            'es_mes' : {
                digits : true,
            },
            'es_promocion' :{
                digits : true,
            },
        },
        messages: {
            'descripcion': {
                required: 'Por favor ingrese la descripcion.',
                minlength : 'La descripcion debe contener mas de 4 letras.',
                maxlength : 'La descripcion debe contener menos de 100 letras.'
            },
            'monto' : {
                required : 'Por favor ingrese el monto',
                digits : 'El monto debe ser de tipo numerico',
            },
            'aplica_becados' : {
                digits : 'Aplicar becados debe ser tipo numerico.',
            },
            'monto_becado' : 
            {   
                digits : 'El monto becados debe ser tipo numerico.',
            },
            'mes_pago' :
            {
                digits : 'El mes de pago debe ser tipo numerico.',
            },
            'es_mes' : {
                digits : 'Aceptar si es mensualidad debe ser tipo numerico.',
            },
            'es_promocion' :{
                digits : 'Aceptar si es promoción debe ser tipo numerico.',
            },
        }
    }); 
</script>