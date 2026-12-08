<style type="text/css">
    fieldset {
        border: 1px solid #ccc;
        padding: 10px;
    }
</style>

<div class="modal fade" id="modal-add-cargo" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo pago</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-cargo" role="form"
                        method="POST" action="{{url('crud/cargos')}}" name="form-add-cargo">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label for="descripcion">Descripción</label>
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" name="descripcion"
                                        placeholder="Ingrese la descripcion " rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label for="monto">Monto</label>
                                <div class="input-group   input-group-lg form-material form-material-success">
                                    <span class="input-group-addon" id="monto">Q.</span>
                                    <input type="text" class="form-control" placeholder="Ingrese el monto"
                                        aria-describedby="monto" name="monto">
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-sm-12">
                            <label class="css-input css-checkbox css-checkbox-success">
                                <input type="checkbox" name="aplica_becados" value="1" data-add="aplica_becado"
                                    class="agregarcontenidosdinamicos"><span></span> Aplica para alumnos becados
                            </label>
                        </div>
                        <div id="Contenidodinamicoaplica_becados" class="col-sm-12">

                        </div>
                        <div class="form-group col-sm-12">
                            <label class="css-input css-checkbox css-checkbox-success">
                                <input type="checkbox" name="es_promocion" value="1" data-add="es_promocion"
                                    class="agregarcontenidosdinamicos"><span></span> El pago es una promoción
                            </label>
                        </div>
                        <div id="Contenidodinamocoes_promocion" class="col-sm-12">

                        </div>
                        <div class="form-group col-sm-12" id="contenidocheckboxescargodelestudiante">

                        </div>
                        <div class="form-group col-sm-12 " id="Contenidodinamicoes_cargo"></div>
                        <div class="form-group" id="contenidomesdepago"></div>

                        <div class="form-group col-sm-12" id="chkbox_habilitar_moratoria"></div>
                        <div class="form-group col-sm-12" id="contenido_dinamico_aplicar_moratoria"></div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <label class="css-input css-checkbox css-checkbox-success">
                                    <input type="checkbox" name="activo" value="1" checked=""><span></span> Habilitar
                                    pago
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal"><i
                            class="fa fa-close"></i> Cerrar</button>
                    <button id="btn-guardar" data-loading-text="Guardando pago..."
                        class="btn btn-sm btn-success                                                     "
                        type="submit" form="form-add-cargo"><i class="fa fa-check"></i> Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('#Contenidodinamocoes_promocion').on('change','#fecha_fin_promo, #fecha_inicia_promo',function(){
           
            ValidarFechasCrearCargo();
        });
    
        function ValidarFechasCrearCargo()
        {
            var fechainicio = $('#fecha_inicia_promo').val();
            var fechafin = $('#fecha_fin_promo').val();


            
            var f1 = new Date();
            var f2 = new Date();

            var fechainiciocomparar = fechainicio.split("-");
            var fechafincomparar = fechafin.split("-");

            f1.setFullYear(fechainiciocomparar[2],fechainiciocomparar[1]-1,fechainiciocomparar[0]);
            f2.setFullYear(fechafincomparar[2],fechafincomparar[1]-1,fechafincomparar[0]);
            
            if($('#fecha_inicia_promo').val() == "" && $('#fecha_fin_promo').val() != "") 
            {
                $.notify({icon: "fa fa-times" , message: "Por favor seleccione la fecha inicia promocion"},{type: "info", z_index: 10000, delay: 5000});
            }
            else{      
                if($('#fecha_inicia_promo').val() != "" && $('#fecha_fin_promo').val() != "")
                {
                    if (!(f2 >= f1))
                    {
                        $('#fecha_inicia_promo').val("");
                        $('#fecha_fin_promo').val("");
                        
                         $.notify({icon: "fa fa-times" , message: "Por favor seleccione un intervalo logico"},{type: "danger", z_index: 10000, delay: 5000});
                    }
                }
            }
        }

        ContenidosDinamicosCambioDePromocion();
        function ContenidosDinamicosCambioDePromocion()
        {
            var escargoestudiante = '<label class="css-input css-checkbox css-checkbox-success">'+
                                        '<input type="checkbox" name="es_cargo" value="1" data-add="es_cargo" class="agregarcontenidosdinamicos" data-add><span></span> Es un pago del estudiante'+
                                    '</label>';
            $('#contenidocheckboxescargodelestudiante').html(escargoestudiante);


            var mesdepago = '<div class="col-xs-12">' 
                mesdepago += '<div class="form-material success-material">';
                    mesdepago += '<select class="form-control"  name="mes_pago" id="mes_pago" style="width: 100%;" data-placeholder="Seleccione un mes" required>';
                                mesdepago  += '';
                                mensualidades.forEach(function(valor,indice)
                                {
                                mesdepago += '<option value='+valor.id+'>'+valor.mes+'</option>';
                                });
                    mesdepago += '</select>';
                    mesdepago += '<label for="mes_pago">Mes limite del pago</label>';
                mesdepago+= '</div>';
                    mesdepago +='</div>';
            $('#contenidomesdepago').html(mesdepago);
            $('#mes_pago').select2();

            $("#contenidomesdepago #mes_pago").on('change', function(){
                $('#dia_vencimiento_pago').html("");
                let days = everyDayOfMonth( $(this).val() );
                let optDay = '<option>Seleccione el día de vencimiento</option>';
                days.forEach(function(v,i){
                    optDay += '<option value='+v+'>'+v+'</option>';
                });
                $('#dia_vencimiento_pago').append(optDay);
                $('#dia_vencimiento_pago').select2();
            });

            var chkBoxMoratoria = '<label class="css-input css-checkbox css-checkbox-success">';
                chkBoxMoratoria += '<input type="checkbox" name="aplicar_moratoria" value="1" data-add="aplicar_moratoria" class="agregarcontenidosdinamicos"><span></span>Habilitar mora';
                chkBoxMoratoria += '</label>';
                $('#chkbox_habilitar_moratoria').html(chkBoxMoratoria);

                    
                            
                        
        }



        $(document).on('click','.agregarcontenidosdinamicos',function(){
            if($(this).is(":checked"))
            {
                switch($(this).data("add"))
                { 
                    case  "es_promocion":
                        $('#contenidocheckboxescargodelestudiante').html("");
                        $('#contenidomesdepago').html("");
                        $('#Contenidodinamicoes_cargo').html("");
                        $('#contenido_dinamico_aplicar_moratoria').html("");
                        $('#chkbox_habilitar_moratoria').html("");
                        
                        var  innerHtml = '<fieldset>';
                                innerHtml += '<legend>Promoción</legend>';
                                innerHtml += '<div class="form-group  col-sm-6">'; //animated fadeInLeft
                                    innerHtml += '<div class="input-group   input-group-lg form-material form-material-success">';  
                                        innerHtml += '<label for="fecha_inicia_promo">Fecha inicia promoción</label>';
                                        innerHtml += '<input class="js-datepicker form-control" type="text" id="fecha_inicia_promo" name="fecha_inicia_promo" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">';
                                    innerHtml += '</div>';
                                innerHtml += '</div>';
                                innerHtml += '<div class="form-group  col-sm-6">';
                                  innerHtml += '<div class="input-group   input-group-lg form-material form-material-success">'; 
                                    innerHtml += '<label for="fecha_fin_promo">Fecha finaliza promoción</label>';
                                    innerHtml += '<input class="js-datepicker form-control" type="text" id="fecha_fin_promo" name="fecha_fin_promo" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy">';
                                  innerHtml += '</div>';
                                innerHtml += '</div>';
                                innerHtml += '<div class="form-group  col-sm-12">';
                                    innerHtml += '<label for="tipocargo">Pagos disponibles para promoción </label>';
                                      innerHtml += '<div class="form-material form-material-success">'; 
                                        innerHtml += '<select name="id_cargo_sin_promo[]" id="cargoossinpromo_add" class="form-control" style="width:100%;" multiple="multiple">';
                                        innerHtml += '</select>';
                                      innerHtml += '</div>';
                                innerHtml += '</div>';
                            innerHtml += '</fieldset>';
                        


                        $('#Contenidodinamocoes_promocion').html(innerHtml);
                        App.initHelpers(['datepicker']);

                        $.get("ws/web/cargosnopromo",function(result){ 
                                $('#cargoossinpromo_add').html("");

                                var inneroption = '<option>Seleccione el Pago..</option>';
                                $.each(result.records,function(index,valor){
                                   inneroption += '<option value='+valor.id+'>'+valor.descripcion+' '+ConvertirNiveles(valor.nivel_aplica)+'</option>';
                                });

                                $('#cargoossinpromo_add').html(inneroption)
                                $('#cargoossinpromo_add').select2();
                        });

                    break;
                    case  "aplica_becado":
                        var  innerHtml = '<fieldset>';
                                innerHtml += '<legend>Monto Becados</legend>';
                                innerHtml +=  '<div class="form-group animated fadeInLeft col-sm-12">';
                                      innerHtml +=  '<label for="monto_becado">Monto de alumnos becados</label>';
                                      innerHtml +=  '<div class="input-group   input-group-lg form-material form-material-success">';
                                          innerHtml += '<span class="input-group-addon" id="monto_becado">Q.</span>';
                                          innerHtml += '<input type="text" class="form-control" placeholder="Ingrese el monto de los alumnos becados" aria-describedby="monto_becado" name="monto_becado" required>';                               
                                      innerHtml += '</div>';    
                                innerHtml += '</div>';
                              innerHtml += '</fieldset>';
                        $('#Contenidodinamicoaplica_becados').html(innerHtml);
                    break;
                    case "es_cargo" :
                         var  innerHtml = '<div class="row">';     
                               innerHtml += '<div class="col-sm-12">';
                                  innerHtml += '<fieldset>';
                                        innerHtml += '<legend>Tipo de pago</legend>';
                                        innerHtml += '<div class="form-group  col-sm-12">';
                                            innerHtml += '<label for="tipo_cargo">Tipo de Pago </label>';
                                              innerHtml += '<div class="form-material form-material-success">'; 
                                                innerHtml += '<select name="tipo_cargo" id="tipo_cargo_add" class="form-control" style="width:100%;">';
                                                    innerHtml += '<option value="0">Otros</option>'
                                                    innerHtml += '<option value="1">Mensualidad</option>';
                                                    innerHtml += '<option value="2">Inscripción</option>';
                                                innerHtml += '</select>';
                                              innerHtml += '</div>';
                                        innerHtml += '</div>';
                                    innerHtml += '</fieldset>';
                               innerHtml += '</div>';    
                               innerHtml += '<div class="col-sm-12">';
                                     innerHtml += '<fieldset>';
                                        innerHtml += '<legend>Niveles aplica</legend>';
                                        innerHtml += '<div class="form-group  col-sm-12">';
                                               innerHtml += ' <div class="form-material form-material-success">';
                                                   innerHtml += ' <label for="nivel">Nivel al que aplica el pago</label>';
                                                    innerHtml += '<select class="form-control js-example-basic-multiple js-states" data-placeholder="Seleccione el nivel" name="nivel_aplica[]" id="nivel_aplica_add" style="width:100%"  multiple="multiple">';
                                                        innerHtml += '<option value="1">Pre Primaria</option>';
                                                        innerHtml += '<option value="2">Primaria</option>';
                                                        innerHtml += '<option value="3">Basico Matutino</option>';
                                                        innerHtml += '<option value="4">Basico Vespertino</option>';
                                                        innerHtml += '<option value="5">Diversificado Matutino</option>';
                                                        innerHtml += '<option value="6">Diversificado Vespertino</option>';
                                                        innerHtml += '<option value="7">Basico Normal Fin De Semana </option>';
                                                        innerHtml += '<option value="8">Diversificado Normal Fin De Semana</option>';
                                                       innerHtml += ' <option value="9">Basico Por Madurez Fin De Semana</option>';
                                                       innerHtml += ' <option value="10">Diversificado Por Madurez Fin De Semana</option>';
                                                       innerHtml += ' <option value="11">Diversificado Jornada Doble</option>'; 
                                                       @if ($usaMagisterioBilingue)
                                                       innerHtml += ' <option value="12">Magisterio Bilingüe Jornada Doble</option>';
                                                       @endif
                                                    innerHtml += '</select>';
                                                innerHtml += '</div>';
                                        innerHtml += '</div>';
                                    innerHtml += '</fieldset>';
                               innerHtml += '</div>';
                            innerHtml += '</div>';
                        $('#Contenidodinamicoes_cargo').html(innerHtml);
                        $('#tipo_cargo_add').select2();
                        $('#nivel_aplica_add').select2();
                    break;
                    case  "aplicar_moratoria":
                        var  innerHtml = '<fieldset>';
                                innerHtml += '<legend>Aplicar Mora por pago atrasado</legend>';
                                innerHtml += '<div class="form-group">';
                                    innerHtml += '<div class="col-xs-12">';
                                        innerHtml += '<label for="dia_vencimiento_pago">Día de vencimiento</label>';
                                        innerHtml += '<div class="form-material form-material-success">';
                                            innerHtml += '<select class="form-control"  name="dia_vencimiento_pago" id="dia_vencimiento_pago" style="width: 100%;" data-placeholder="Seleccione un día" required>';
                                                innerHtml  += '<option>Seleccione el día de vencimiento</option>';
                                                let days = everyDayOfMonth($("#mes_pago").val());
                                                days.forEach(function(v,i){
                                                    innerHtml += '<option value='+v+'>'+v+'</option>';
                                                });
                                            innerHtml += '</select>';
                                        innerHtml+= '</div>';
                                    innerHtml+= '</div>';
                                innerHtml+= '</div>';
                                innerHtml += '<div class="form-group">';
                                    innerHtml += '<div class="col-xs-12">';
                                        innerHtml += '<label for="frecuencia_moratoria">Frecuencia de pago</label>';
                                        innerHtml += '<div class="form-material form-material-success">';
                                            innerHtml += '<select class="form-control"  name="frecuencia_moratoria" id="frecuencia_moratoria" style="width: 100%;" data-placeholder="Seleccione una frecuencia de pago" required>';
                                                innerHtml  += '<option>Seleccione una frecuencia de pago</option>';
                                                frecuencyLatePayments.forEach(function(v,i){
                                                        innerHtml += '<option value='+ (i+1) +'>'+v+'</option>';
                                                    });
                                            innerHtml += '</select>';
                                        innerHtml += '</div>';
                                    innerHtml += '</div>';
                                innerHtml += '</div>';
                                innerHtml += '<div class="form-group">';
                                    innerHtml += '<div class="col-xs-12">';
                                        innerHtml += '<label for="monto_frecuencia">Monto por frecuencia atrasada</label>';
                                        innerHtml += '<div class="input-group input-group-lg form-material form-material-success">';
                                            innerHtml += '<span class="input-group-addon" id="monto_frecuencia">Q.</span>';
                                            innerHtml += '<input type="text" class="form-control" placeholder="Ingrese el monto" aria-describedby="monto_frecuencia" name="monto_frecuencia">';
                                        innerHtml += '</div>';
                                    innerHtml += '</div>';
                                innerHtml += '</div>';
                            innerHtml += '</fieldset>';
                            $('#contenido_dinamico_aplicar_moratoria').html(innerHtml);
                            $('#dia_vencimiento_pago').select2();
                            $('#frecuencia_moratoria').select2();
                    break;

                }
            }else
            {
                switch($(this).data("add"))
                {
                    case  "es_promocion":
                        ContenidosDinamicosCambioDePromocion();
                        $('#Contenidodinamocoes_promocion').html("");

                    break;
                    case  "aplica_becado":
                        $('#Contenidodinamicoaplica_becados').html("");
                    break;
                    case "es_cargo" :
                        $('#Contenidodinamicoes_cargo').html("");
                    break;
                    case "aplicar_moratoria" :
                        $('#contenido_dinamico_aplicar_moratoria').html("");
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
            {   required : 'Por favor seleccione el mes de pago.',
                digits : 'El mes de pago debe ser tipo numerico.'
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