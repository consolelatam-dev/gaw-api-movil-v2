$(document).ready(function(){
	var enviodemensajesenproceso = false;
	uuidEditar = '';

	$('#meslimite').on('change',function(){
		var meslimite = $(this).val();
		consultarestudiantesquedeben(meslimite);
	})

	var consultarestudiantesquedeben = function(meslimite){
		$('#tabla-alumnos-cobros-sms tbody').html("");
		VerificarSiExistenRegistrosEnTabla();
		$.getJSON('message/consultaralumnosinsolventespormes', {meslimite: meslimite}, function(result) {
			if(result.result){

				$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
				DibujarTablaEstudiantesConDeuda(result.records);

			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		});
	}

	var DibujarTablaEstudiantesConDeuda = function(datos){
		var innertr = "";
		var cont = 0;
		$.each(datos,function(index,value){
			cont++;
			innertr += '<tr data-idficha='+value.ficha_id+' class="filasestudiantes" data-busquedaxnombre="'+value.estudiante+'">';
				innertr += '<td style="width:5%;">'+cont+'</td>';
				innertr += '<td style="width:20%;">'+value.estudiante+'</td>';
				innertr += '<td style="width:20%;">'+value.encargado+'</td>';
				innertr += '<td style="width:20%;" class="text-center">'+value.telefono_encargado+'</td>';
				innertr += '<td style="width:20%;" class="text-center"><strong>Q.'+parseInt(value.total_deuda)+'</strong></td>';
				innertr += '<td style="width:10%">'+value.checkbox_seleccionar+'</td>';
			innertr += '</tr>';
		});
		$('#tabla-alumnos-cobros-sms tbody').html(innertr);
		VerificarSiExistenRegistrosEnTabla();
	}


	 $('#tabla-alumnos-cobros-sms tbody').on('click','.botoncambiarnumerotelefono',function(){
	 	uuidEditar = $(this).val();
        $("#form-edit-encargado")[0].reset();
        $("#form-edit-encargado").validate().resetForm();
        $("#form-edit-encargado").find('div').removeClass('has-error');
        genericAjax("GET", "ws/web/parent/"+uuidEditar, false, function(result){
            if (result.result) {
                $.notify({
                    icon: "fa fa-check",
                    message: result.message
                }, {
                    type: "success",
                    z_index: 10000,
                    delay: 5000
                });
                $("#modal-edit-encargado").modal('show');
                $.each(result.records, function(index, el) {
                    $("#form-edit-encargado #" + index + "_edit").val(el);
                });
                $("#telefonos_edit").importTags(result.records.telefonos);
                $('#municipio_id_edit').val(result.records.municipio_id).trigger("change");
                if (result.records.genero == 0) $("#form-edit-encargado #femenino_edit").prop('checked', true);
                else if (result.records.genero == 1) $("#form-edit-encargado #masculino_edit").prop('checked', true);
                
                var students = result.records.students;
                
                if(students.length > 0){
                    var tr_student = '';
                    $.each(students, function(index,value){
                        tr_student += '<tr>';
                            tr_student += '<td style="width: 75%;">' + value.student.nombre_completo  + '</td>';
                            tr_student += '<td style="width: 25%;">' +  showPhones(value.student.phones) + '</td>';
                        tr_student += '</tr>';
                    });
                    $('#table-students-parent-on-modal tbody').html(tr_student);
                } else {
                    $('#table-students-parent-on-modal tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna estudiante asociado.</td></h3></tr>');
                }
            } else {
                $.notify({
                    icon: "fa fa-times",
                    message: result.message
                }, {
                    type: "danger",
                    z_index: 10000,
                    delay: 5000
                });
            }
        });
	 });


	$('#form-edit-encargado').on('submit', editar);
	function editar(e)
	{
		e.preventDefault();

		genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuidEditar,$(this).serialize() ,function(result)
		{
            if(result.result)
            {
    		    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
                $("#modal-edit-encargado").modal("hide");
               
                //$('#encargados-table').DataTable().ajax.reload();	
                consultarestudiantesquedeben($('#meslimite').val());
		    }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
        });
	}

	

	$('#tabla-alumnos-cobros-sms tbody').on('change','.agregarcontenidosdinamicos',function(){
		if($(this).is(":checked")){
			$(this).prop("checked",true);
			CalcularEfectivoCobrar($(this),"+");
		}else{
			$(this).prop("checked",false);
			CalcularEfectivoCobrar($(this),"-");
		}
	});
	

	$('#checkseleccionartodoslosdeudores').on('change',function(){
		$('#total-monto-dinero-cobrar').text("Q.0");
		$('#cantidad-mensajes-enviar').text("0")
		$('#tabla-alumnos-cobros-sms .agregarcontenidosdinamicos').each(function() {
			$(this).prop("checked",false);
		});
		if($(this).is(":checked")){
			DejarTodosLosCheckEnActivo();
		}else{	
			QuitarTolosLosCheckActivos();
		}
	})

	var DejarTodosLosCheckEnActivo = function(){
		$('#tabla-alumnos-cobros-sms .agregarcontenidosdinamicos').each(function() {
			$(this).prop("checked",true);
			CalcularEfectivoCobrar($(this),"+");
		});
	}
	var QuitarTolosLosCheckActivos = function(){
		$('#tabla-alumnos-cobros-sms .agregarcontenidosdinamicos').each(function() {
			$(this).prop("checked",false);

			CalcularEfectivoCobrar($(this),"-");		
		});
	}


	var CalcularEfectivoCobrar = function(check,signo){
		SumarORestarMensajes(signo)
		var totaldeudapadre = parseFloat(check.data("deuda"));
		var totalacumulado = parseFloat($('#total-monto-dinero-cobrar').text().replace("Q.",""));
		var total = (signo == "+" ? totalacumulado+totaldeudapadre : (totalacumulado > 0 ? totalacumulado-totaldeudapadre  : 0));
		$('#total-monto-dinero-cobrar').text("");
		$('#total-monto-dinero-cobrar').text("Q."+total);
	}

	var VerificarSiExistenRegistrosEnTabla = function(){
		var cant = $('#tabla-alumnos-cobros-sms tbody tr').length;

		if(cant > 0){
			$('#input-buscar-estudiante').removeAttr('readonly');
			$('#total-monto-dinero-cobrar').text("Q.0");
			$('#checkseleccionartodoslosdeudores').attr("disabled",false);
			$('#checkseleccionartodoslosdeudores').prop("checked",false);
			$('#tabla-alumnos-cobros-sms .agregarcontenidosdinamicos').attr("disabled",false);
			$('#cantidad-mensajes-enviar').text("0");
			$('#boton-enviar-mensajes').attr("disabled",true);
		}		
	}


	 $('#input-buscar-estudiante').on('keyup',function(){
        var filter = $(this).val().toUpperCase();
        $.each($('#tabla-alumnos-cobros-sms .filasestudiantes'),function(){
            var coindicencia = $(this).data("busquedaxnombre").toUpperCase().indexOf(filter);
            if(coindicencia > -1){
                $(this).show();
            }
            else{
                $(this).hide();
            }
        });
    });

	 function SumarORestarMensajes(signo){
	 	var cantidadactual = parseInt($('#cantidad-mensajes-enviar').text());
		(signo == "+" ? cantidadactual++ : (cantidadactual > 0 ? cantidadactual--  : 0));
		(cantidadactual > 0 ? $('#cantidad-mensajes-enviar').parent().removeAttr('disabled') : $('#cantidad-mensajes-enviar').parent().attr('disabled',true));
		$('#cantidad-mensajes-enviar').text(cantidadactual)
	 }


	 $('#boton-enviar-mensajes').on('click',function(){
		 	var arreglo_mensajes_enviar = [];
		 	$('.agregarcontenidosdinamicos').each(function(){
		 		var telefono = $(this).data('idencargado');
		 		var deuda = $(this).data('deuda');
		 		if($(this).is(":checked")){
		 			arreglo_mensajes_enviar.push({"ididencargado" : telefono, "deuda" : deuda});
		 		}	
	 		});
	 		if(arreglo_mensajes_enviar.length > 0){
	 			EnviarMensajesSms(arreglo_mensajes_enviar);
	 		}else{
	 			$.notify({icon: "fa fa-times" , message: "Información: Seleccione algún registro."},{type: "info", z_index: 10000, delay: 5000});		
	 		}
	 });

	 var EnviarMensajesSms = function(datos){
	 	if(!enviodemensajesenproceso){
	 		$('#boton-enviar-mensajes').button("loading");
	 		enviodemensajesenproceso = true;
		 	$.post("message/enviarsmscobranzaencargados",{destinatarios: JSON.stringify(datos)} ,function(result){
		 		if(result.result){
					consultarestudiantesquedeben($('#meslimite').val());
					console.log(result.records);
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		 		}else{

					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
		 		}

		 		$('#boton-enviar-mensajes').button("reset");
		 		enviodemensajesenproceso = false;
		 	})
	 	}else{
			$.notify({icon: "fa fa-times" , message: "Información:Se esta procesando el envio de sms, por favor espere"},{type: "info", z_index: 10000, delay: 5000});
	 	}
	 }

});