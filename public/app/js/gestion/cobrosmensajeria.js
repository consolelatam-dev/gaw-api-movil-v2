$(document).ready(function(){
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
			innertr += '<tr data-idficha='+value.ficha_id+' class="filasestudiantes" data-busquedaxnombre='+value.estudiante+'>';
				innertr += '<td style="width:5%;">'+cont+'</td>';
				innertr += '<td style="width:20%;">'+value.estudiante+'</td>';
				innertr += '<td style="width:20%;">'+value.encargado+'</td>';
				innertr += '<td style="width:20%;">'+value.telefono_encargado+'</td>';
				innertr += '<td style="width:20%;" class="text-center"><strong>Q.'+parseInt(value.total_deuda)+'</strong></td>';
				innertr += '<td style="width:10%">';
					if(!(isNaN(value.telefono_encargado))){
	                 	innertr += '<label class="css-input css-checkbox css-checkbox-info">';
		                   innertr  += '<input type="checkbox"  disabled="" data-deuda="'+value.total_deuda+'" class="agregarcontenidosdinamicos" id="idficha'+value.ficha_id+'"><span></span>';
						innertr += '  </label>';
					}
				innertr += '</td>';
			innertr += '</tr>';
		});
		$('#tabla-alumnos-cobros-sms tbody').html(innertr);
		VerificarSiExistenRegistrosEnTabla();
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
        $.each($('#tabla-alumnos-cobros-sms  .filasestudiantes'),function(){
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
		 		var telefono = $(this).data('telefono');
		 		var deuda = $(this).data('deuda');
		 		if($(this).is(":checked")){
		 			arreglo_mensajes_enviar.push({"telefono" : telefono, "deuda" : deuda});
		 		}	
	 		});

	 		console.log(arreglo_mensajes_enviar);
	 });
});