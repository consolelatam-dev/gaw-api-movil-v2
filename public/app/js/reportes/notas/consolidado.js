const PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS = $("#session-data-reportesnotasordenadosporcursos").data("reportesnotasordenadosporcursos");

TotalRegistrosEnTablaReporte = 0;
generandoreporteconsulta = false;

paginatornumeroseleccionado = 1;
App.initHelpers(['datepicker']);
$('#consolidado-reportefiltropornivel').select2();


ConsultarCiclosActivos();
function ConsultarCiclosActivos()
{
	$('#consolidado-reportefiltroporciclo').html("");
	$.getJSON("ws/web/ciclosactivos",function(result){
		if(result.result)
		{
			$(result.records)
			{
				var opt = '<option value="0">Todos</option>';
				$.each(result.records,function(indice,valor){
					opt += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
				});
				$('#consolidado-reportefiltroporciclo').html(opt);
				$('#consolidado-reportefiltroporciclo').select2();
			}
		}
	})
}



$('#consolidado-reportefiltroporciclo, #consolidado-reportefiltropornivel').on('change',ConsultarTodosLosGradosXCicloYNivel);

function ConsultarTodosLosGradosXCicloYNivel()
{

	$('#consolidado-reportefiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
	$('#consolidado-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");


	var idciclo = $('#consolidado-reportefiltroporciclo').val();
	var nivelaplica = $('#consolidado-reportefiltropornivel').val();

	$.getJSON("ws/web/grados-by-ciclo-nivel",
	{ idciclo : idciclo , nivelaplica : nivelaplica},function(result){
		
		if(result.result)
		{
			$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});

			AgregarValoresASelectGrados(result.records);
		}else{
			AgregarValoresASelectGrados(null)
			$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
		}
	})
}

function AgregarValoresASelectGrados(datos)
{
	if(datos != null)
	{
		var optgrad = '<option value="0">Todos</option>';
		$.each(datos,function(index,valor){
			optgrad += '<option value='+valor.id+'>'+valor.name+'</option>';
		});
		$('#consolidado-reportefiltroporgrado').html(optgrad);
		$('#consolidado-reportefiltroporgrado').select2();
	}
	else
	{
		$('#consolidado-reportefiltroporgrado').html('<option value="0">Todos</option>');
		
	}
}

$("#consolidado-reportefiltroporgrado").on("change", function() {
	if(PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS === "TRUE") {
		obtenerCursosAsignadosGrado();
	}
});

function obtenerCursosAsignadosGrado() {
	$("#listado-cursos-asignados-grado").empty();

	const idGrado = $("#consolidado-reportefiltroporgrado").val();
	
	if(idGrado == null || idGrado <= 0) return;

	$.ajax({
		url: `ws/web/cursos-asignados-grado/${idGrado}`,
		type: 'GET',
		success: function(response) {
			if(!response.result) {
				jQuery.notify({
					icon: "fa fa-times",
					message: response.message,
				}, {
					type: "danger",
					z_index: 10000,
					delay: 5000
				});
				return;
			}

			const cursosAsignadosGrado = response.records.asignadosGrado;
			if(cursosAsignadosGrado.length <= 0) {
				const mensajeListadoVacio = '<div class="block-content text-center"><strong>No hay cursos asignados a este grado</strong></div>';
				$("#listado-cursos-asignados-grado").append(mensajeListadoVacio);
				return;
			}

			cursosAsignadosGrado.forEach(cursoAsignadoGrado => {
				const elementoCurso = $("<a></a>", {
					"href": "javascript:void(0);",
					"class": "list-group-item ordenar-curso",
					"data-idcurso": cursoAsignadoGrado.id,
					"data-nombrecurso": cursoAsignadoGrado.nombre,
					"data-estadocurso": cursoAsignadoGrado.estado,
					"data-periodocurso": cursoAsignadoGrado.periodo,
					text: cursoAsignadoGrado.nombre,
				});

				$(elementoCurso).appendTo("#listado-cursos-asignados-grado");
			});
		},
		error: function(error) {
			jQuery.notify({
				icon: "fa fa-times",
				message: "Ha ocurrido un error al obtener los cursos asignados al grado",
			}, {
				type: "danger",
				z_index: 10000,
				delay: 5000,
			});
			return;
		},
	});
}

$("#input-buscar-cursos-asignados-grado").on("keyup", function() {
	const filtro = $(this).val().toUpperCase();
	const cursosAsignadosGrado = $("#listado-cursos-asignados-grado .list-group-item");

	if(cursosAsignadosGrado.length <= 0) return;

	$.each(cursosAsignadosGrado, function() {
		const coincidencia = $(this).data('nombrecurso').toUpperCase().indexOf(filtro);
		if(coincidencia > -1) {
			$(this).show();
		} else {
			$(this).hide();
		}
	});
});

// drag and drop cursos asignados a un grado
dragula([document.getElementById("listado-cursos-asignados-grado")], {
	moves: function(el, container, handle) {
		return handle.classList.contains('ordenar-curso');
	},
});

//Accion botones , consultar, borrar, exportar a excel y pdf

$('#consolidado-BotonConsultarReporte').on('click',function(){
	//var json = {ciclo: $('#consolidado-reportefiltroporciclo').val() , nivel : $('#consolidado-reportefiltropornivel').val(), grado : $('#consolidado-reportefiltroporgrado').val(), notas : $('#consolidado-reportefiltropornota').val() , semestre : $('#consolidado-resportefiltrosemestre').val()}
	ConsultarReportes($('#consolidado-formulariodatosconsultareportes').serialize());
});

function consultarReportesConOrdenamientoPorCursos(datos) {
	const datosPartes = datos.split("&");
	const cicloPartes = datosPartes[0].split("=");
	const nivelPartes = datosPartes[1].split("=");
	const gradoPartes = datosPartes[2].split("=");

	if(cicloPartes == null || cicloPartes == undefined || cicloPartes[1] == null || cicloPartes[1] == "" || cicloPartes[1] == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un ciclo para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(nivelPartes == null || nivelPartes == undefined || nivelPartes[1] == null || nivelPartes[1] == "" || nivelPartes[1] == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un nivel para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(gradoPartes == null || gradoPartes == undefined || gradoPartes[1] == null || gradoPartes[1] == "" || gradoPartes[1] == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un grado para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(!generandoreporteconsulta) {
		const cursosOrdenados = [];
		$.each($("#listado-cursos-asignados-grado .list-group-item"), function() {
			cursosOrdenados.push({
				"id": $(this).data('idcurso'),
				"nombre": $(this).data('nombrecurso'),
				"estado": $(this).data('estadocurso'),
				"periodo": $(this).data('periodocurso'),
			});
		});

		if(cursosOrdenados.length <= 0 || cursosOrdenados === null) {
			$.notify({
				icon: "fa fa-times",
				message: "No hay cursos asignados a este grado",
			}, {
				type: "danger",
				z_index: 10000,
				delay: 5000
			});
			return;
		}

		$('#consolidado-tabla-reportes tbody').html("");
		generandoreporteconsulta = true;
		var botonloading = $("#consolidado-BotonConsultarReporte").button("loading");
		$('#consolidado-BotonBorrardatosconsulta').attr("disabled","");
		$('#consolidado-Botonexportarreporteexcel').attr("disabled","");
		$('#consolidado-Botonexportarreportepdf').attr("disabled","");

		const propiedades = {
			"notas": [],
			"cursosOrdenados": cursosOrdenados,
		};
		const queryParams = `${datos}&page=${paginatornumeroseleccionado}`;
		const paresLlaveValor = queryParams.split("&");

		paresLlaveValor.forEach(parLlaveValor => {
			let parLLaveValorPartes = parLlaveValor.split("=");
			if(parLLaveValorPartes[0].includes('notas')) {
				propiedades["notas"].push(parLLaveValorPartes[1]);
			} else {
				propiedades[parLLaveValorPartes[0]] = parLLaveValorPartes[1];
			}
		});

		const payload = {
			"parametros": JSON.stringify(propiedades),
		}

		$.ajax({
			url: "reporte/reporteconsolidadonotasweb",
			type: "POST",
			data: payload,
			success: function(response) {
				if(!response.result) {
					generandoreporteconsulta = false;
					botonloading.button("reset");
					$.notify({
						icon: "fa fa-times",
						message: response.message,
					}, {
						type: "danger",
						z_index: 10000,
						delay: 5000
					});
					return;
				}

				const dataResponse = response.records.data[0];
				if(dataResponse.nombre == null || dataResponse.nombre == "" || dataResponse.cursos.length <= 0 || dataResponse.cursos == null || dataResponse.estudiantes.length <= 0 || dataResponse.estudiantes == null) {
					generandoreporteconsulta = false;
					botonloading.button("reset");
					$('#consolidado-BotonBorrardatosconsulta').removeAttr("disabled");
					$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
					$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");

					$.notify({
						icon: "fa fa-times",
						message: "No existen registros",
					}, {
						type: "danger",
						z_index: 10000,
						delay: 5000
					});
					return;
				}


				$.notify({icon: "fa fa-times" , message: response.message},{type: "success", z_index: 10000, delay: 5000});		
				DibujarTablaReporte(response.records);

				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#consolidado-BotonBorrardatosconsulta').removeAttr("disabled");
				$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
				$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");
				CalcularTotalDeregistrosEnConsulta();
			},
			error: function(error) {
				$.notify({
					icon: "fa fa-times",
					message: "Ha ocurrido un error al obtener los datos del consolidado",
				}, {
					type: "danger",
					z_index: 10000,
					delay: 5000
				});

				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#consolidado-BotonBorrardatosconsulta').removeAttr("disabled");
				$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
				$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");
				CalcularTotalDeregistrosEnConsulta();
			},
		});
	} else{
		$.notify({
			icon: "fa fa-times",
			message: "Informacion : Aun se esta procesando el reporte..",
		}, {
			type: "info",
			z_index: 10000,
			delay: 5000,
		});   
	}
}

function consultarReportesSinOrdenamientoPorCursos(datos) {
	if(!generandoreporteconsulta)
	{
		$('#consolidado-tabla-reportes tbody').html("");
		generandoreporteconsulta = true;
		var botonloading = $("#consolidado-BotonConsultarReporte").button("loading");
		$('#consolidado-BotonBorrardatosconsulta').attr("disabled","");
		$('#consolidado-Botonexportarreporteexcel').attr("disabled","");
		$('#consolidado-Botonexportarreportepdf').attr("disabled","");
		

			
		$.getJSON("reporte/reporteconsolidadonotas",datos+"&page="+paginatornumeroseleccionado,function(result){
			if(result.result)
			{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
				DibujarTablaReporte(result.records)
			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
			CalcularTotalDeregistrosEnConsulta();
		}).fail(avisarErrorDeReporte).always(function(){
			generandoreporteconsulta = false;
			botonloading.button("reset");
			$('#consolidado-BotonBorrardatosconsulta').removeAttr("disabled");
			$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
			$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");
		});
	}
	else{
		 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
	}
}

function ConsultarReportes(datos)
{
	if(PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS === "TRUE") {
		consultarReportesConOrdenamientoPorCursos(datos);
	} else {
		consultarReportesSinOrdenamientoPorCursos(datos);
	}
}

function DibujarTablaReporte(notascursogrado)
{
	$('#PaginacionConsolidados').html("");
		$('#PaginacionConsolidados').bootpag({
			total: notascursogrado.last_page,
			page: notascursogrado.current_page,
			maxVisible: 10,
			leaps: true,
			firstLastUse: true,
			first: '←',
			last: '→',
			wrapClass: 'pagination',
			activeClass: 'active',
			disabledClass: 'disabled',
			nextClass: 'next',
			prevClass: 'prev',
			lastClass: 'last',
			firstClass: 'first'
		}).on('page', function(event, num){
			 paginatornumeroseleccionado = num;
			 ConsultarReportes($('#consolidado-formulariodatosconsultareportes').serialize());
			 $('#PaginacionConsolidados').off('page');	 
		});	

		var celdaalta = verificarGradoConMasCursos(notascursogrado.data)+2;
		

		$('.columnagradostablareportes').attr("colspan",celdaalta);
		$.each(notascursogrado.data,function (index, value) { 
			var innrecibo = '<tbody class="js-table-sections-header">';
			   innrecibo += '<tr class="success filas" >';
				  innrecibo += '<th class="text-center">';
					 innrecibo +='<i class="fa fa-angle-right"></i>';
				   innrecibo +='</th>';
				   innrecibo += '<th colspan='+(value.cursos.length+1)+'>'+value.nombre+'</th>';
			   innrecibo += '</tr>';
			  innrecibo +='</tbody>';
			  innrecibo += '<tbody>';
			  innrecibo += '<tr>';
				innrecibo += '<th rowspan="2" style="vertical-align: middle;">Estudiante</th>';
				innrecibo += '<th colspan='+value.cursos.length+' class="text-center">Cursos</th>';
			  innrecibo +=  '</tr>';
			  innrecibo += '<tr>';
				  $.each(value.cursos,function(indicec,valorc){
					innrecibo += '<th style="transform: rotate(0deg);"><p>'+valorc.curso+'</p></th>';
				  });
			  innrecibo += '</tr>';
			   $.each(value.estudiantes,function(indicee,estudiante){
					   innrecibo += '<tr>';
						   innrecibo += '<td>'+estudiante.nombre+'</td>';
						   $.each(estudiante.notas,function(indicen, nota){
							innrecibo += '<td style="color: '+((FormatearValoresnull(nota.nota) < 60) ? "#d26a5c" : "#46c37b")+'">'+FormatearValoresnull(nota.nota)+'</td>';
						   });
					   innrecibo += '</tr>';
			   })

			innrecibo += '</tbody>';
			
			$('#consolidado-tabla-reportes').append(innrecibo);
		});
		App.initHelper('table-tools');   
		CalcularTotalDeregistrosEnConsulta();  
}


function verificarGradoConMasCursos(grados){
	var cantidadalta = 0;
	$.each(grados,function(i,grad){
			if(grad.cursos.length > cantidadalta)
				cantidadalta = grad.cursos.length;
	})
	return cantidadalta;
}

function FormatearValoresnull(valornull)
{
	if(valornull === null || valornull === "null")
		return 0;
	else
		return parseInt(valornull);
}

$('#consolidado-BotonBorrardatosconsulta').on('click',function(){
	BorrarReporte();
})

function BorrarReporte(){
	$('#consolidado-fecha_inicio').val("");
	$('#consolidado-fecha_fin').val("");
	$('#consolidado-reportefiltroporciclo').val("0").trigger("change");
	$('#consolidado-reportefiltropornivel').val("0").trigger("change");
	$('#consolidado-reportefiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
	$('#consolidado-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");
	$('#consolidado-reportefiltroporcajero').val("0").trigger("change");
	$('#consolidado-tabla-reportes tbody').html("");
	$('#consolidado-resportefiltrosemestre').val("1").trigger('change');
	$('#PaginacionConsolidados').html("");
	paginatornumeroseleccionado = 1;
}

function exportarReportePorExcelConOrdenamientoPorCursos() {
	const datosFormulario = $('#consolidado-formulariodatosconsultareportes').serialize();
	const queryParams = `${datosFormulario}&page=${paginatornumeroseleccionado}`;
	const paresLlaveValor = queryParams.split("&");
	const cursosOrdenados = [];
	$.each($("#listado-cursos-asignados-grado .list-group-item"), function() {
		cursosOrdenados.push({
			"id": $(this).data('idcurso'),
			"nombre": $(this).data('nombrecurso'),
			"estado": $(this).data('estadocurso'),
			"periodo": $(this).data('periodocurso'),
		});
	});

	if(cursosOrdenados.length <= 0 || cursosOrdenados === null) {
		$.notify({
			icon: "fa fa-times",
			message: "No hay cursos asignados a este grado",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	const propiedades = {
		"notas": [],
		"cursosOrdenados": cursosOrdenados,
	};

	paresLlaveValor.forEach(parLlaveValor => {
		let parLLaveValorPartes = parLlaveValor.split("=");
		if(parLLaveValorPartes[0].includes('notas')) {
			propiedades["notas"].push(parLLaveValorPartes[1]);
		} else {
			propiedades[parLLaveValorPartes[0]] = parLLaveValorPartes[1];
		}
	});

	if(propiedades.ciclo == null || propiedades.ciclo == undefined || propiedades.ciclo == "" || propiedades.ciclo == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un ciclo para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(propiedades.nivel == null || propiedades.nivel == undefined || propiedades.nivel == "" || propiedades.nivel == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un nivel para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(propiedades.grado == null || propiedades.grado == undefined || propiedades.grado == "" || propiedades.grado == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un grado para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	const parametros = JSON.stringify(propiedades);
	window.location.href = `reporte/reporteexcelconsolidadonotasweb?parametros=${parametros}`;
}

function exportarReportePorExcelSinOrdenamientoPorCursos() {
	var json = {ciclo: $('#consolidado-reportefiltroporciclo').val() , nivel : $('#consolidado-reportefiltropornivel').val(), grado : $('#consolidado-reportefiltroporgrado').val(), notas : $('#consolidado-reportefiltropornota').val()}
	window.location.href = "reporte/reporteexcelconsolidadonotas?"+$('#consolidado-formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
}

$('#consolidado-Botonexportarreporteexcel').on('click', function() {
	if(PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS === "TRUE") {
		exportarReportePorExcelConOrdenamientoPorCursos();
	} else {
		exportarReportePorExcelSinOrdenamientoPorCursos();
	}
});

function exportarReportePorPDFConOrdenamientoPorCursos() {
	const datosFormulario = $('#consolidado-formulariodatosconsultareportes').serialize();
	const queryParams = `${datosFormulario}&page=${paginatornumeroseleccionado}`;
	const paresLlaveValor = queryParams.split("&");
	const cursosOrdenados = [];
	$.each($("#listado-cursos-asignados-grado .list-group-item"), function() {
		cursosOrdenados.push({
			"id": $(this).data('idcurso'),
			"nombre": $(this).data('nombrecurso'),
			"estado": $(this).data('estadocurso'),
			"periodo": $(this).data('periodocurso'),
		});
	});

	if(cursosOrdenados.length <= 0 || cursosOrdenados === null) {
		$.notify({
			icon: "fa fa-times",
			message: "No hay cursos asignados a este grado",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	const propiedades = {
		"notas": [],
		"cursosOrdenados": cursosOrdenados,
	};

	paresLlaveValor.forEach(parLlaveValor => {
		let parLLaveValorPartes = parLlaveValor.split("=");
		if(parLLaveValorPartes[0].includes('notas')) {
			propiedades["notas"].push(parLLaveValorPartes[1]);
		} else {
			propiedades[parLLaveValorPartes[0]] = parLLaveValorPartes[1];
		}
	});

	if(propiedades.ciclo == null || propiedades.ciclo == undefined || propiedades.ciclo == "" || propiedades.ciclo == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un ciclo para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(propiedades.nivel == null || propiedades.nivel == undefined || propiedades.nivel == "" || propiedades.nivel == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un nivel para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	if(propiedades.grado == null || propiedades.grado == undefined || propiedades.grado == "" || propiedades.grado == "0") {
		$.notify({
			icon: "fa fa-times",
			message: "Debe seleccionar un grado para continuar",
		}, {
			type: "danger",
			z_index: 10000,
			delay: 5000
		});
		return;
	}

	const parametros = JSON.stringify(propiedades);
	const urlPDF = `reporte/reportepdfconsolidadosweb?parametros=${parametros}`;
	window.open(urlPDF, '_blank');
}

function exportarReportePDFSinOrdenamientoPorCursos() {
	var json = {ciclo: $('#consolidado-reportefiltroporciclo').val() , nivel : $('#consolidado-reportefiltropornivel').val(), grado : $('#consolidado-reportefiltroporgrado').val(), notas : $('#consolidado-reportefiltropornota').val()}
	var urlpdf = "reporte/reportepdfconsolidados?"+$('#consolidado-formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
	window.open(urlpdf,'_blank');
}

$('#consolidado-Botonexportarreportepdf').on('click', function(e) {
	if(PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS === "TRUE") {
		exportarReportePorPDFConOrdenamientoPorCursos();
	} else {
		exportarReportePDFSinOrdenamientoPorCursos();
	}
});



CalcularTotalDeregistrosEnConsulta();
function CalcularTotalDeregistrosEnConsulta(){
	TotalRegistrosEnTablaReporte = $('#consolidado-tabla-reportes tbody tr.filas').length;
	if(TotalRegistrosEnTablaReporte >= 1){
		$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
		$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");
	}else{

		$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
		$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");

		$('#consolidado-Botonexportarreporteexcel').attr("disabled","");
		$('#consolidado-Botonexportarreportepdf').attr("disabled","");
	}

}
