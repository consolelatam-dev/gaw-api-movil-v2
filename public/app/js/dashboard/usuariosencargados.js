$(document).ready(function(){
	var dias = new Array ("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
    var meses = new Array ("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	
    idEstudiante = '';

    App.initHelpers(['datepicker']);
	$('[data-toggle="tabs"] a, .js-tabs a').click(function(e){
        e.preventDefault();
        $(this).tab('show');
    });
    $.getJSON("crud/ciclos",function(result){
        $('#ciclo_id').html("");
        if(result.result)
        {
            var optciclo = '<option value="0">Seleccione un ciclo</option>';
            result.records.forEach(function(valor){
                 optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
            });
            $('#ciclo_id').html(optciclo);
        }
    },$('#ciclo_id').select2());


    $('.lista-hijos').on('click',function(){
        idEstudiante = $(this).data("iduser");
        $('.lista-hijos').css({"border-left" : ""});
        $(this).css({
            "border-left" : "2px  solid green"
        });
        dashboard();
    })
    $("#fecha_dashboard").on('change', function( e ){
        e.preventDefault();
        var new_date = new Date();
        var fechaformat = $(this).val().split("-");
        new_date.setFullYear(fechaformat[2],fechaformat[1]-1,fechaformat[0]);
        var fecha = " "+dias[new_date.getDay()] +" "+new_date.getDate() +" de "+meses[new_date.getMonth()];
        $('.fecha-consulta-reporte').text(fecha);
        
        dashboard();
    });

    $('#ciclo_id').on('change' ,function(){
        dashboard();
    })

    $('input[name="semestre"]').on('change',function(){
       dashboard();
    })

    function dashboard()
    {
        var ciclo = $('#ciclo_id').val();
        var semestre = $('input[name="semestre"]:checked').val();
        var fecha = $("#fecha_dashboard").val();
        if(idEstudiante == ''){
            $.notify({icon: "fa fa-times" , message: "Seleccione un estudiante"},{type: "info", z_index: 10000, delay: 5000});
        }else{
        genericAjax("GET", "ws/web/dashboard", {ciclo: ciclo , semestre : semestre , fecha: fecha , idestudiante  : idEstudiante}, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $('#informacion-alumno-grado').html("");
                $('#informacion-alumno-carnet').html("");
                $('#contenido-asistencias').hide();
                $('#asistencias-asistio').hide();
                $('#asistencias-salio').hide();
                $('#hora-asistio').text("");
                $('#hora-salio').text("");
                //$('#contenido-notas').html("");
                //$('#contenido-solvencia').html("");
                //$('#contenido-faltas').html("");
                $('#mensualidadespagadasyporpagar').html("");
                $('#Table-notas-alumnos thead , #Table-notas-alumnos tbody').html("");
                $('#Table-faltas-alumnos tbody').html("");

                $('#informacion-alumno-grado').html("<small>Grado :</small>"+result.records.grado);
                $('#informacion-alumno-carnet').html("<small>Carnet :</small>"+result.records.carnet);

                if(result.records.asistencias.length > 0){
                    $.each(result.records.asistencias,function(index,value){
                        switch(value.estado){
                            case 1:
                                $('#hora-asistio').text(value.fechahora);
                                $('#asistencias-asistio').show();
                            break;
                            case 2:
                                $('#hora-salio').text(value.fechahora);
                                $('#asistenicas-salio').show();
                            break;
                        }
                    })
                    $('#contenido-asistencias').show();
                }
                if(result.records.notas.length >0){
                    AgregarInformacionnotasestudiante(result.records);

                }else{

                }

                if(result.records.cargos.length > 0){
                    agregarInformacionSolvenciasPago(result.records);
                }else{

                }

                if(result.records.faltas.length > 0){
                    agregarInformacionFaltas(result.records);
                }else{

                }
            }
            else
            {
                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });

        }
    }



    function AgregarInformacionnotasestudiante(datos){
            var printtable = '';
            var printhead = '';
            var cantidadnullnota1 = 0;
            var cantidadnullnota2 = 0;
            var cantidadnullnota3 = 0;
            var cantidadnullnota4 = 0;
            var cantidadnofinalizadonotas = 0;
            var  nivelgrado = datos.grado_nivel;
            var cantidadingresonotas = parseInt(datos.cantidad_ingreso_notas);
            var es_decimal = JSON.parse(localStorage.getItem("usardecimalesenreportes")).es_decimal;

             printhead +='<tr>';
                printhead += '<th class="text-center">No.</th>';
                 printhead +='<th class="text-center">Curso</th>';
                if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    printhead +='<th class="text-center">Nota 1</th>';
                }
                if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    printhead +='<th class="text-center">Nota 2</th>';
                }
                if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
                    printhead +='<th class="text-center">Nota 3</th>';
                }
                if(cantidadingresonotas == 4){
                     printhead +='<th class="text-center">Nota 4</th>';
                }

                printhead +='<th class="text-center">Promedio</th>';
             printhead +='</tr>';
             var cont = 0;
            $.each(datos.notas, function (indexInArray, val) { 
                var nota1 = es_decimal == 1 ? val.nota1 : parseInt(val.nota1.toFixed());
                var nota2 = es_decimal == 1 ? val.nota2 : parseInt(val.nota2.toFixed());
                var nota3 = es_decimal == 1 ? val.nota3 : parseInt(val.nota3.toFixed());
                var nota4 = es_decimal == 1 ? val.nota4 : parseInt(val.nota4.toFixed());
                printtable += '<tr>';
                    printtable += '<td>'+(++cont)+'</td>';
                    printtable += '<td>'+val.curso+'</td>';
                    if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                        printtable += '<td>'; 
                                printtable += '<div class="">';
                                        printtable += '<h3 style="color : '+(nota1 < 60 ? "#d26a5c" : "#34a263")+'">'+nota1+'</h3>';
                                printtable += '</div>';
                        printtable += '</td>';
                    }
                    if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
                        printtable += '<td>'; 
                                printtable += '<div class="">';
                                        printtable += '<h3 style="color : '+(nota2 < 60 ? "#d26a5c" : "#34a263")+'">'+nota2+'</h3>';
                                printtable += '</div>';
                        printtable += '</td>';
                    }
                    if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
                        printtable += '<td>'; 
                            printtable += '<div class="">';
                                    printtable += '<h3 style="color : '+(nota3 < 60 ? "#d26a5c" : "#34a263")+'">'+nota3+'</h3>';
                            printtable += '</div>';
                        printtable += '</td>';
                    }
                    if(cantidadingresonotas == 4){
                        printtable += '<td>'; 
                            printtable += '<div class="">';
                                    printtable += '<h3 style="color : '+(nota4 < 60 ? "#d26a5c" : "#34a263")+'">'+nota4+'</h3>';
                            printtable += '</div>';
                        printtable += '</td>';
                    }
                    var promedionotas = 0;
                    switch(cantidadingresonotas){
                        case 1:
                             promedionotas = parseFloat((nota1)/1);
                            if(val.nota1 === null)
                                cantidadnullnota1++;
                        break;
                        case 2:
                             promedionotas = parseFloat((nota1+nota2)/2);
                            if(val.nota1 === null)
                                cantidadnullnota1++;
                            if(val.nota2 === null)
                                cantidadnullnota2++;
                        break;
                        case 3:
                             promedionotas = parseFloat((nota1+nota2+nota3)/3);
                                if(val.nota1 === null)
                                cantidadnullnota1++;
                                if(val.nota2 === null)
                                cantidadnullnota2++;
                                if(val.nota3 === null)
                                cantidadnullnota3++;
                        break;
                        case 4:
                             promedionotas = parseFloat((nota1+nota2+nota3+nota4)/4);
                                if(val.nota1 === null)
                                cantidadnullnota1++;
                                if(val.nota2 === null)
                                cantidadnullnota2++;
                                if(val.nota3 === null)
                                cantidadnullnota3++;
                                 if(val.nota4 === null)
                                cantidadnullnota4++;                      
                        break;
                    }
                    if(es_decimal == 0){
                        promedionotas = parseInt(promedionotas.toFixed());
                    }
                                    
                    printtable += '<td style="color:'+((promedionotas < 60) ? "#d26a5c":"#5cb85c")+'"><h3>'+promedionotas+'</h3></td>';
                printtable += '</tr>';
            });
            $('#Table-notas-alumnos thead').html(printhead);
            $('#Table-notas-alumnos tbody').html(printtable);
    }

    function agregarInformacionSolvenciasPago(datos){
        var inn = "";
        $.each(datos.cargos,function(index,value){
            if(value.estado == 1)
                inn += '<li><span class="text-success"><i class="fa fa-check"></i></span>'+value.descripcion+'</li>';
            else
                inn += '<li ><span class="text-danger"><i class="fa fa-remove"></i></span>'+value.descripcion+'</li>';
        });

        $('#mensualidadespagadasyporpagar').html(inn);
    }

    function agregarInformacionFaltas(datos){
        var faltas = '';
        var cont = 0;
        $.each(datos.faltas,function(index,value){
          faltas += '<tr>';
            faltas += '<td>'+(++cont)+'</td>';
            faltas += '<td>'+(value.descripcion)+'</td>';
            faltas += '<td>'+(value.resolucion)+'</td>';
            faltas += '<td>'+(value.registro)+'</td>';
            faltas += '<td>'+(value.resolvio)+'</td>';
          faltas += '</tr>';

        });
        $('#Table-faltas-alumnos tbody').html(faltas);
    }






});