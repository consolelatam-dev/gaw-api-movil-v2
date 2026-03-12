$(document).ready(function(){
	//alert("FSC");

	ConsultarCiclosActivos();
	function ConsultarCiclosActivos()
	{
		$('#idciclogrado').html("");
		$.getJSON("crud/ciclos",function(result){
			if(result.result)
			{
				$(result.records)
				{
					var opt = '';
					$.each(result.records,function(i,v){
						opt += '<option value='+v.id+'>'+v.ciclo+'</option>';
					});
					$('#idciclogrado').html(opt);
					$('#idciclogrado').trigger('change');
				}
			}
		})
	}

	$('#idciclogrado').on('change', consultarGradosActivosPorCiclo);

	function consultarGradosActivosPorCiclo() {
		$('#idgrado').html('');
		var ciclo = $('#idciclogrado').val();

		$.getJSON('ws/web/consultartodoslosgradosdeunciclo/' + ciclo, function(result) {
			if(result.result) {
				$(result.records)
				{
					var opt = '<option value="0">Todos</option>';
					$.each(result.records, function(i, v) {
						opt += '<option value=' + v.grado_id + '>' + v.gradocompleto + '</option>';
					});
					$('#idgrado').html(opt);
				}
			}
		});
	}

	$('#idgrado').on('change', function(e) {
		$('#tabla-alumnos-solvencia tbody').html("");
		let idgrado = $('#idgrado').val();

		if(idgrado == null || idgrado <= 0) {
			return;
		}

		$.get("ws/web/buscarestudiantessolventes",{
			idciclogrado : $('#idciclogrado').val(),
			nombreestudiante : $('#input-buscar-estudiante').val(),
			messolvencia : $('#messolvencia').val(),
			idgrado: $('#idgrado').val()
		},function(result){
			InnerHtmlEstudiantes(result.records);
		});
	});

	//input-buscar-estudiante
	$('#input-buscar-estudiante').focus();
	$('#form-busqueda-estudiante').on('submit',function(e){
		e.preventDefault();
		$('#tabla-alumnos-solvencia tbody').html("");
		$.get("ws/web/buscarestudiantessolventes",{
			idciclogrado : $('#idciclogrado').val(),
			nombreestudiante : $('#input-buscar-estudiante').val(),
			messolvencia : $('#messolvencia').val()
		},function(result){
			InnerHtmlEstudiantes(result.records);
		});
	})

	var InnerHtmlEstudiantes = function(data){
		console.log(data)
		if(data.length > 0){
			var innerhtml = "";
			var cont = 0;
			$.each(data,function(index,value){
				console.log(value)
				++cont;
				innerhtml +=  '<tr class='+(!value.esta_solvente ? "danger":"")+'>';
                   innerhtml += '<td style="width:5%;">'+cont+'</td>';
                    innerhtml += '<td style="width:10%;">'+value.carnet+'</td>';
                    innerhtml += '<td style="width:20%;">'+value.estudiante.nombre_completo+'</td>';
                    innerhtml += '<td style="width:30%;">'+value.grado.nombre+'</td>';
                    innerhtml += '<td style="width:10%;">';
                        innerhtml += '<span class="label '+ (!value.esta_solvente ? "label-danger" : "label-success")+'">'+(!value.esta_solvente ? "Insolvente" : "Solvente")+'</span>';
                    innerhtml += '</td>';
                    innerhtml += '<td style="width:50%;">';
                        innerhtml += '<div class="btn-group btn-lg">';
                        	innerhtml += '<button class="btn-lg  btn-success btn-imprimir-boletasolvencia" type="button" data-datosalumno=\''+(JSON.stringify(value).replace(/\\'/g,"'"))+'\'><i class="si si-printer"></i></button>';
                        	innerhtml += '<button class="btn-lg  btn-info btn-imprimir-verificarpagos" type="button" data-datosalumno=\''+(JSON.stringify(value).replace(/\\'/g,"'"))+'\'><i class="si si-notebook"></i></button>';
                        innerhtml += '</div>';
                    innerhtml += '</td>';
                innerhtml += '</tr>';
 			})
			$('#tabla-alumnos-solvencia tbody').html(innerhtml);
		}
	}

	$('#filtrosolvencia').on('change', function() {
		var filtro = $(this).val();
		$('#tabla-alumnos-solvencia tbody tr').each(function() {
			var esSolvente = !$(this).hasClass('danger');
			if (filtro === 'todos') {
				$(this).show();
			} else if (filtro === 'solventes') {
				$(this).toggle(esSolvente);
			} else if (filtro === 'insolventes') {
				$(this).toggle(!esSolvente);
			}
		});
	});

	$('#tabla-alumnos-solvencia tbody').on('click','.btn-imprimir-boletasolvencia',function(){
		var datosalumno = $(this).data('datosalumno'); //JSON.parse($(this).data('datosalumno'));
		$("#boleta-solvencia-mes").text(datosalumno.nombre_mes_solvencia);
		$("#boleta-solvencia-nombre").text(datosalumno.estudiante.nombre_completo);
		$("#boleta-solvencia-grado").text(datosalumno.grado.nombresinciclo);
		$("#boleta-solvencia-carnet").text(datosalumno.carnet);
		$('#modal-imprimir-boletasolvencia').modal("show");
	});

	$('#Boton-imprimir-boleta-solvencia').on('click',function(){
		html2canvas($('#contenido-imprimir-boleta-solvencia'), 
	    {
	      onrendered: function(canvas) {
	        var imagen = canvas.toDataURL()
	        var ventana = window.open('','imprimirboletasolvencia');		           	
	       	 var img = ventana.document.createElement("img");
	            img.setAttribute("src",imagen);
	            ventana.document.body.appendChild(img);
	         	
	         	ventana.document.close();
	         	
	         	ventana.focus();
	         	setTimeout(function(){
	         		ventana.window.print();
	         	},300);
	      	}


	    });
	})

	$('#tabla-alumnos-solvencia tbody').on('click','.btn-imprimir-verificarpagos',function(){
		$('#mensualidadespagadasyporpagar').html("");
		var pagos = $(this).data('datosalumno').pagos;
		var inn = "";
		$.each(pagos,function(index,value){
			if(value.estado == 1)
				inn += '<li><i class="fa fa-check"></i>'+value.descripcion+'</li>';
			else
				inn += '<li><i class="fa fa-remove"></i>'+value.descripcion+'</li>';
		});

		$('#mensualidadespagadasyporpagar').html(inn);
		$('#modal-imprimir-mesespendientes').modal("show");
	})
	$('#Boton-imprimir-boleta-mensualidades').on('click',function(){
		html2canvas($('#contenido-imprimir-boleta-mensualidades'), 
	    {
	      onrendered: function(canvas) {
	        var imagen = canvas.toDataURL()
	        var ventana = window.open('','imprimirboletamensualidades');		           	
	       	 var img = ventana.document.createElement("img");
	            img.setAttribute("src",imagen);
	            ventana.document.body.appendChild(img);
	         	
	         	ventana.document.close();
	         	
	         	ventana.focus();
	         	setTimeout(function(){
	         		ventana.window.print();
	         	},300);
	      	}


	    });
	})

	$('#boton-imprimir-solvencia-grado').on('click', function() {
		// 1. validar que la tabla este llena con datos correctos
		let idgrado = $('#idgrado').val();
		if(idgrado <= 0) {
			$.notify({
				icon: "fa fa-times",
				message: "Debe seleccionar un grado válido",
			}, {
				type: "danger",
				z_index: 10000,
				delay: 5000
			});
			return;
		}

		// 2. obtener datos de la tabla de cada uno de los alumnos
		let solvencias = [];
		let filasTablaAlumnosSolvencia = $('#tabla-alumnos-solvencia tbody tr');

		if(filasTablaAlumnosSolvencia == null || filasTablaAlumnosSolvencia.length <= 0) {
			$.notify({
				icon: "fa fa-times",
				message: "No hay registros",
			}, {
				type: "danger",
				z_index: 10000,
				delay: 5000
			});
			return;
		}


		$('#tabla-alumnos-solvencia tbody tr:visible').each(function() {
			let boton = $(this).find('td:last-child .btn-imprimir-boletasolvencia');
			let data = boton.data('datosalumno');

			solvencias.push({
				'nombre_mes_solvencia': data.nombre_mes_solvencia,
				'nombre_estudiante': data.estudiante.nombre_completo,
				'grado': data.grado.nombresinciclo,
				'carnet': data.carnet,
				'esta_solvente': data.esta_solvente
			});
		});

		fetch('reporte/reportepdfsolvenciasestudiantes', {
			method: 'POST',
			body:  new URLSearchParams({
				solvencias: JSON.stringify(solvencias)
			})
		})
		.then(response => {
			if (!response.ok) {
				throw new Error('Error al generar el PDF');
			}
			return response.blob();
		})
		.then(blob => {
			const now = new Date();
			const timestamp = now.getTime(); 

			const url = window.URL.createObjectURL(blob);
			const link = document.createElement('a');
			link.href = url;
			link.download = `solvencias_${timestamp}.pdf`;
			document.body.appendChild(link);
			link.click();
			document.body.removeChild(link);
			window.URL.revokeObjectURL(url);
		})
		.catch(error => {
			console.error('Error:', error);
		});
	});

	//contenido-imprimir-boleta-mensualidades


});
