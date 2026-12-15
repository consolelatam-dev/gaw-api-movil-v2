const PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS = $("#session-data-reportesnotasordenadosporcursos").data("reportesnotasordenadosporcursos");

TotalRegistrosEnTablaReporte = 0;
generandoreporteconsulta = false;

paginatornumeroseleccionado = 1;
App.initHelpers(['datepicker']);
$('#notasalumnosbimestres-reportefiltropornivel').select2();


ConsultarCiclosActivosNotas();


function ConsultarCiclosActivosNotas()
{
	$('#notasalumnosbimestres-reportefiltroporciclo').html("");
	$.getJSON("ws/web/ciclosactivos",function(result){
		if(result.result)
		{
			$(result.records)
			{
				var opt = '';
				$.each(result.records,function(indice,valor){
					opt += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
				});
				$('#notasalumnosbimestres-reportefiltroporciclo').html(opt);
				$('#notasalumnosbimestres-reportefiltroporciclo').select2();
				ConsultarTodosLosGradosXCicloYNivel();
			}
		}
	})
}


$('#notasalumnosbimestres-reportefiltroporciclo, #notasalumnosbimestres-reportefiltropornivel').on('change',ConsultarTodosLosGradosXCicloYNivel);

function ConsultarTodosLosGradosXCicloYNivel()
{
	$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");
	
	var idciclo = $('#notasalumnosbimestres-reportefiltroporciclo').val();
	var nivelaplica = $('#notasalumnosbimestres-reportefiltropornivel').val();
	
	$.getJSON("ws/web/grados-by-ciclo-nivel",
	{ idciclo : idciclo , nivelaplica : nivelaplica},function(result){
		
		if(result.result)
		{
			AgregarValoresASelectGrados(result.records);
		}else{
			$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
		}
	})
}

function AgregarValoresASelectGrados(datos)
{
	var optgrad = '<option value="0">Todos</option>';
	$.each(datos,function(index,valor){
		optgrad += '<option value='+valor.id+'>'+valor.name+'</option>';
	});
	$('#notasalumnosbimestres-reportefiltroporgrado').html(optgrad);
	$('#notasalumnosbimestres-reportefiltroporgrado').select2();
	ConsultarTodasLasFichasPorCicloGrado($('#notasalumnosbimestres-reportefiltroporgrado').val());
}

function obtenerCursosAsignadosGrado(id) {
	if(id == null || id <= 0) return;
	$("#tabnotas-listado-cursos-asignados-grado").empty();

	$.ajax({
		url: `ws/web/cursos-asignados-grado/${id}`,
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
				$("#tabnotas-listado-cursos-asignados-grado").append(mensajeListadoVacio);
				return;
			}

			cursosAsignadosGrado.forEach(cursoAsignadoGrado => {
				const elementoCurso = $("<a></a>", {
					"href": "javascript:void(0);",
					"class": "list-group-item tabnotas-ordenar-curso",
					"data-idcurso": cursoAsignadoGrado.id,
					"data-nombrecurso": cursoAsignadoGrado.nombre,
					"data-estadocurso": cursoAsignadoGrado.estado,
					"data-periodocurso": cursoAsignadoGrado.periodo,
					text: cursoAsignadoGrado.nombre,
				});

				$(elementoCurso).appendTo("#tabnotas-listado-cursos-asignados-grado");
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

$("#tabnotas-input-buscar-cursos-asignados-grado").on("keyup", function() {
	const filtro = $(this).val().toUpperCase();
	const cursosAsignadosGrado = $("#tabnotas-listado-cursos-asignados-grado .list-group-item");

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
dragula([document.getElementById("tabnotas-listado-cursos-asignados-grado")], {
	moves: function(el, container, handle) {
		return handle.classList.contains('tabnotas-ordenar-curso');
	},
});

$('#notasalumnosbimestres-reportefiltroporgrado').on('change',function(){
	var id = $(this).val();
	if(PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS === "TRUE") {
		obtenerCursosAsignadosGrado(id);
	}
	ConsultarTodasLasFichasPorCicloGrado(id);
});

function ConsultarTodasLasFichasPorCicloGrado(id)
{

	$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");
	$.getJSON("ws/web/students-ciclo-grado/"+id,function(result){
		if(result.result)
		{
			AgregarVAloresASelectFichas(result.records);
		}	
		else{
			AgregarVAloresASelectFichas(null);
		}	
	});
}

function AgregarVAloresASelectFichas(datos)
{
	if(datos != null)
	{
		var optficha = '<option value="0">Todos</option>';
		$.each(datos,function(index,valor){
			optficha += '<option value='+valor.id+'>'+valor.name+'</option>';
		});
		$('#notasalumnosbimestres-resportefiltroporficha').html(optficha);
		$('#notasalumnosbimestres-resportefiltroporficha').select2();
	}
	else
	{
		$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>');
			
	}
}





//Accion botones , consultar, borrar, exportar a excel y pdf

$('#notasalumnosbimestres-BotonConsultarReporte').on('click',function(){
	ConsultarReportes($('#notasalumnosbimestres-formulariodatosconsultareportes').serialize());
});

function consultarReportesConOrdenamientoPorCursos(datos) {
	const parametros = {};
	const paresLlaveValor = datos.split("&");
	paresLlaveValor.forEach(parLlaveValor => {
		let parLlaveValorPartes = parLlaveValor.split("=");
		parametros[parLlaveValorPartes[0]] = parLlaveValorPartes[1];
	});

	if(parametros.ciclo == null || parametros.ciclo == undefined || parametros.ciclo == "" || parametros.ciclo == "0") {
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

	if(parametros.nivel == null || parametros.nivel == undefined || parametros.nivel == "" || parametros.nivel == "0") {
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

	if(parametros.grado == null || parametros.grado == undefined || parametros.grado == "" || parametros.grado == "0") {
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

	const cursosOrdenados = [];
	$.each($("#tabnotas-listado-cursos-asignados-grado .list-group-item"), function() {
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

	parametros["cursosOrdenados"] = cursosOrdenados;

	if(!generandoreporteconsulta) {
		$('#notasalumnosbimestres-tabla-reportes tbody').html("");
		generandoreporteconsulta = true;
		var botonloading = $("#notasalumnosbimestres-BotonConsultarReporte").button("loading");
		$('#notasalumnosbimestres-BotonBorrardatosconsulta').attr("disabled","");
		$('#notasalumnosbimestres-Botonexportarreporteexcel').attr("disabled","");
		$('#notasalumnosbimestres-Botonexportarreportepdf').attr("disabled","");

		const payload = {
			"parametros": JSON.stringify(parametros),
		};

		$.ajax({
			url: "reporte/reportenotasalumnosxbimestresweb",
			type: "POST",
			data: payload,
			success: function(response) {
				generandoreporteconsulta = false;
				botonloading.button("reset");

				if(!response.result) {
					$.notify({
						icon: "fa fa-times",
						message: response.message,
					}, {
						type: "danger",
						z_index: 10000,
						delay: 5000,
					});

					$('#notasalumnosbimestres-BotonBorrardatosconsulta').removeAttr("disabled");
					$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
					$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");
					return;
				}

				$.notify({
					icon: "fa fa-times",
					message: response.message,
				}, {
					type: "success",
					z_index: 10000,
					delay: 5000,
				});

				DibujarTablaReporte(response.records);
				$('#notasalumnosbimestres-BotonBorrardatosconsulta').removeAttr("disabled");
				$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
				$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");
			},
			error: function(error) {
				generandoreporteconsulta = false;
				botonloading.button("reset");
				$.notify({
					icon: "fa fa-times",
					message: "Ha ocurrido un error al obtener los datos del reporte",
				}, {
					type: "danger",
					z_index: 10000,
					delay: 5000,
				});

				$('#notasalumnosbimestres-BotonBorrardatosconsulta').removeAttr("disabled");
				$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
				$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");
			},
		});
	} else {
		$.notify({
			icon: "fa fa-times",
			message : "Informacion : Aun se esta procesando el reporte..",
		}, {
			type: "info",
			z_index: 10000,
			delay: 5000,
		});   
	}
}

function consultarReportesSinOrdenamientoPorCursos(datos) {
	console.log(datos);
	if(!generandoreporteconsulta)
	{
		$('#notasalumnosbimestres-tabla-reportes tbody').html("");
		generandoreporteconsulta = true;
		var botonloading = $("#notasalumnosbimestres-BotonConsultarReporte").button("loading");
		$('#notasalumnosbimestres-BotonBorrardatosconsulta').attr("disabled","");
		$('#notasalumnosbimestres-Botonexportarreporteexcel').attr("disabled","");
		$('#notasalumnosbimestres-Botonexportarreportepdf').attr("disabled","");
		

			
		$.getJSON("reporte/reportenotasalumnosxbimestres",datos+"&page="+paginatornumeroseleccionado,function(result){
			if(result.result)
			{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
				DibujarTablaReporte(result.records)
			}else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		}).fail(avisarErrorDeReporte).always(function(){
			generandoreporteconsulta = false;
			botonloading.button("reset");
			$('#notasalumnosbimestres-BotonBorrardatosconsulta').removeAttr("disabled");
			$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
			$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");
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
	$('#PaginacionEventos').html("");
	$('#PaginacionEventos').bootpag({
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
		 ConsultarReportes($('#notasalumnosbimestres-formulariodatosconsultareportes').serialize());
		 $('#PaginacionEventos').off('page');	 
	});				
	/*  esto dibuja el html con las boletas en la parte de abajo, en estas boletas aun no tienen el logo :(*/		    
		var innerNota = "";
		var es_decimal = parseInt(notascursogrado.redondear_notas);
	
			$.each(notascursogrado.data,function(indest,valest){
				
				var gradonoessemestral = (valest.grado.gradoes_semestral != 1 && valest.grado.gradonivel != 9 && valest.grado.gradonivel != 10);
				var cantidadingresonotas = (valest.grado.cantidad_ingreso_notas);
				var promediocuadrodehonor = 0;
				
				var tieneEspeciales = (valest.notas_especiales && valest.notas_especiales.length > 0);
				innerNota += '<div class="block-content block-content-narrow imprimir-boleta-nota" style="'+(tieneEspeciales ? 'height: auto;' : '')+'">'
					innerNota +='<div class="header">';
						innerNota +='<div class="logo">';
						innerNota +='<img src="">';
						innerNota +='</div>';
						innerNota +='<h1 class="text-center" style="font-family: serif;"></h1>';
					innerNota +='</div>';
					innerNota +='<div class="main">';
						innerNota +='<h2 class="text-center">Boleta de calificaciones</h2>';
						if(valest.grado.es_semestral){
							innerNota +='<h2 class="text-center">Semestre '+ valest.grado.semestre +'</h2>';
						}
						innerNota +='<section>';
						innerNota +='<div>';
							innerNota +='<table class="tablahead tablenota" width="100%">';
							innerNota +='<tr>';
								innerNota +='<td class="colorprimario">Estudiante</td>';
								innerNota +='<td width="100%;" id="estudiante-boleta-nota-nombre">'+valest.nombre+'</td>';
							innerNota +='</tr>';
							innerNota +='</table>';
						innerNota +='</div>';
						innerNota +='</section>';
						innerNota +='<section>';
							innerNota +='<div  style="float:left;">';
								innerNota +='<table  class="tablenota">';
								innerNota +='<thead>';
									innerNota +='<tr>';
									innerNota +='<td class="colorprimario" style="padding: 10px;" width="200px" >Grado</td>';
									innerNota +='</tr>';
								innerNota +='</thead>';
								innerNota +='<tbody>';
									innerNota +='<tr>';
									innerNota +='<td style="padding:10px;" id="estudiante-boleta-nota-grado">'+valest.grado.nombre+'</td>';
									innerNota +='</tr>';
								innerNota +='</tbody>';
								innerNota +='</table>';
							innerNota +='</div>';
						innerNota +='</section>';
						innerNota +='<div style=" clear: left;"></div>';
							innerNota +='<section>';
								innerNota +='<div class="estudiante-boleta-nota-tabla">';
										innerNota += '<table width="100%;" class="tablahead tablenota">';
											innerNota += '<thead>';
											innerNota += '<tr>';
												innerNota += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">No.</th>';
												innerNota += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Curso</th>';
												innerNota += '<th colspan='+(cantidadingresonotas)+' style="vertical-align: middle; text-align: center;" class="colorsecundario">Bimestres</th>';
												innerNota += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Promedio</th>';
												innerNota += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Recuperación</th>';
											innerNota += '</tr>';
											innerNota += '<tr>';
												if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
													innerNota += '<th style="text-align: center;" class="colorsecundario">I</th>';
												}
												if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
													innerNota += '<th style="text-align: center;" class="colorsecundario">II</th>';
												}
												if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
													innerNota += '<th style="text-align: center;" class="colorsecundario">III</th>';
												}
												if(cantidadingresonotas == 4){
													innerNota += '<th style="text-align: center;" class="colorsecundario">IV</th>';
												}
											innerNota += '</tr>';
											innerNota += '</thead>';
											innerNota += '<tbody>';
												var cont = 0;
												
												var cantidadcursos = (valest.notas).length; 
												var sumatorianota1 = 0;
												var sumatorianota2 = 0;
												var sumatorianota3 = 0;
												var sumatorianota4 = 0;

												$.each(valest.notas,function(index,value){
													var nota1 = (es_decimal == 1 ? parseFloat(value.nota1.toFixed(2)) : parseInt(value.nota1.toFixed()));
													var nota2 = (es_decimal == 1 ? parseFloat(value.nota2.toFixed(2)) : parseInt(value.nota2.toFixed()));
													var nota3 = (es_decimal == 1 ? parseFloat(value.nota3.toFixed(2)) : parseInt(value.nota3.toFixed()));
													var nota4 = (es_decimal == 1 ? parseFloat(value.nota4.toFixed(2)) : parseInt(value.nota4.toFixed()));
												
													switch (cantidadingresonotas) {
														case 1:
														  var promedio = (nota1)/1;
														break;
														case 2:
														  var promedio = (nota1 + nota2) /2;
														break;
														case 3:
														  var promedio = (nota1 + nota2 + nota3) /3;
														break;
														case 4:
														  var promedio = (nota1 + nota2 + nota3 + nota4)/4;
														break;
													  }
													if(es_decimal == 0){
														promedio = parseInt(promedio.toFixed());
													}else{
														promedio = parseFloat(promedio.toFixed(2));
													}

													sumatorianota1 +=nota1;
													sumatorianota2 +=nota2;
													sumatorianota3 +=nota3;
													sumatorianota4 +=nota4;


												innerNota += '<tr>';
													innerNota += '<td>'+(++cont)+'</td>';
													innerNota += '<td>'+value.curso+'</td>';
													if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
														innerNota += '<td style="color :'+(nota1 < 60 ? "#d26a5c" : "#46c37b")+'">'+nota1+'</td>';
													}
													if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4)
													{
														innerNota += '<td style="color :'+(nota2 < 60 ? "#d26a5c" : "#46c37b")+'">'+nota2+'</td>';
													}
													if(cantidadingresonotas == 3 || cantidadingresonotas == 4)
													{
														innerNota += '<td style="color :'+(nota3 < 60 ? "#d26a5c" : "#46c37b")+'">'+nota3+'</td> ';
													}
													if(cantidadingresonotas == 4){
														innerNota += '<td style="color :'+(nota4 < 60 ? "#d26a5c" : "#46c37b")+'">'+nota4+'</td>';
													}
													innerNota += '<td style="color :'+(promedio < 60 ? "#d26a5c" : "#46c37b")+'">'+promedio+'</td>';
													innerNota += '<td style="color :'+(value.recuperacion < 60 ? "#d26a5c" : "#46c37b")+'">'+value.recuperacion+'</td>';
												innerNota += '</tr>';
												})
												var prom1 = cantidadcursos > 0 ? (es_decimal == 1 ?  parseFloat((sumatorianota1/cantidadcursos).toFixed(2)) : parseInt((sumatorianota1/cantidadcursos).toFixed())) : 0;
												var prom2 = cantidadcursos > 0 ? (es_decimal == 1 ? parseFloat((sumatorianota2/cantidadcursos).toFixed(2)) : parseInt((sumatorianota2/cantidadcursos).toFixed())) : 0;
												var prom3 = cantidadcursos > 0 ? (es_decimal == 1 ?  parseFloat((sumatorianota3/cantidadcursos).toFixed(2)) : parseInt((sumatorianota3/cantidadcursos).toFixed())) : 0;
												var prom4 = cantidadcursos > 0 ? (es_decimal == 1 ?  parseFloat((sumatorianota4/cantidadcursos).toFixed(2)) : parseInt((sumatorianota4/cantidadcursos).toFixed())) : 0;

												if(cantidadingresonotas > 3){
													promediocuadrodehonor = (prom1+prom2+prom3)/3;
												}else{
													promediocuadrodehonor = (prom1+prom2)/2;
												}



												if(es_decimal == 0){
													promediocuadrodehonor = parseInt(promediocuadrodehonor.toFixed()); 
												}else{
													promediocuadrodehonor = parseFloat(promediocuadrodehonor.toFixed(2));
												}

												innerNota += '<tr>';
													innerNota += '<td colspan="2" style="text-align:center;">Promedio</td>';
													if(cantidadingresonotas == 1 || cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
														innerNota += '<td style="color :'+(prom1 < 60 ? "#d26a5c" : "#46c37b")+'">'+prom1+'</td>';
													}
													if(cantidadingresonotas == 2 || cantidadingresonotas == 3 || cantidadingresonotas == 4){
														innerNota += '<td style="color :'+(prom2 < 60 ? "#d26a5c" : "#46c37b")+'">'+prom2+'</td>';
													}
													if(cantidadingresonotas == 3 || cantidadingresonotas == 4){
														innerNota += '<td style="color :'+(prom3 < 60 ? "#d26a5c" : "#46c37b")+'">'+prom3+'</td>';
													}
													if(cantidadingresonotas == 4){
														innerNota += '<td style="color :'+(prom4 < 60 ? "#d26a5c" : "#46c37b")+'">'+prom4+'</td>';
													}
													innerNota += '<td></td>';
													innerNota += '<td></td>';
												innerNota += '</tr>';

											innerNota += '</tbody>';
										innerNota += '</table>';
								innerNota +='</div>';

							if(tieneEspeciales){
								innerNota +='<div class="estudiante-boleta-nota-tabla" style="margin-top: 15px;">';
								innerNota += '<table width="100%;" class="tablahead tablenota">';
								innerNota += '<thead>';
								innerNota += '<tr>';
								innerNota += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">No.</th>';
								innerNota += '<th rowspan="2" style="vertical-align: middle; text-align: center;" class="colorprimario">Curso</th>';
								innerNota += '<th colspan="4" style="vertical-align: middle; text-align: center;" class="colorsecundario">Fases</th>';
								innerNota += '</tr>';
								innerNota += '<tr>';
								innerNota += '<th style="text-align: center;" class="colorsecundario">I</th>';
								innerNota += '<th style="text-align: center;" class="colorsecundario">II</th>';
								innerNota += '<th style="text-align: center;" class="colorsecundario">III</th>';
								innerNota += '<th style="text-align: center;" class="colorsecundario">IV</th>';
								innerNota += '</tr>';
								innerNota += '</thead>';
								innerNota += '<tbody>';
								$.each(valest.notas_especiales, function(idx, noteEsp){
									var ne1 = (es_decimal == 1 ? parseFloat(noteEsp.nota1.toFixed(2)) : parseInt(noteEsp.nota1.toFixed()));
									var ne2 = (es_decimal == 1 ? parseFloat(noteEsp.nota2.toFixed(2)) : parseInt(noteEsp.nota2.toFixed()));
									var ne3 = (es_decimal == 1 ? parseFloat(noteEsp.nota3.toFixed(2)) : parseInt(noteEsp.nota3.toFixed()));
									var ne4 = (es_decimal == 1 ? parseFloat(noteEsp.nota4.toFixed(2)) : parseInt(noteEsp.nota4.toFixed()));
									innerNota += '<tr>';
									innerNota += '<td>'+(idx+1)+'</td>';
									innerNota += '<td>'+noteEsp.curso+'</td>';
									innerNota += '<td style="color:'+(ne1 < 60 ? "#d26a5c" : "#46c37b")+'">'+ne1+'</td>';
									innerNota += '<td style="color:'+(ne2 < 60 ? "#d26a5c" : "#46c37b")+'">'+ne2+'</td>';
									innerNota += '<td style="color:'+(ne3 < 60 ? "#d26a5c" : "#46c37b")+'">'+ne3+'</td>';
									innerNota += '<td style="color:'+(ne4 < 60 ? "#d26a5c" : "#46c37b")+'">'+ne4+'</td>';
									innerNota += '</tr>';
								});
								innerNota += '</tbody>';
								innerNota += '</table>';
								innerNota +='</div>';
							}

							if(tieneEspeciales){
								innerNota +='<div style="color: #5D6975; margin-top: 50px; overflow: hidden;">';
									innerNota +='<div style="float: left;">Promedio considerado: '+promediocuadrodehonor+'</div>';
									innerNota +='<div style="float: right; margin-top: 30px;">Firma y sello</div>';
								innerNota +='</div>';
							}

							innerNota +='</section>';
						innerNota +='</div>';
					if(!tieneEspeciales){
						innerNota +='<div class="footer">';
							innerNota +='<div style="width:6cm;text-align: center;">Promedio considerado: <span id="contenido-promediocuadrodehonor">'+promediocuadrodehonor+'</span></div><br>';
							innerNota +='<section>';
								innerNota +='<div style="float:right;">';
								innerNota +='<p>Firma y sello</p>';
								innerNota +='</div>';
								innerNota +='<div style=" clear: right;"></div>';
							innerNota +='</section>';
						innerNota +='</div>';
					}
					innerNota += '</div>';
			});
	
		$('#notasalumnosbimestres-tabla-reportes').html(innerNota);
	/* fin */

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

$('#notasalumnosbimestres-BotonBorrardatosconsulta').on('click',function(){
	BorrarReporte();
})

function BorrarReporte(){
	ConsultarCiclosActivosNotas();
	$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");
	$('#notasalumnosbimestres-resportefiltrosemestre').val("1").trigger('change');
	$('#notasalumnosbimestres-tabla-reportes').html("");
	$('#PaginacionEventos').html("");
	paginatornumeroseleccionado = 1;
}



$('#notasalumnosbimestres-Botonexportarreporteexcel').on('click',function(){
	window.location.href = "reporte/reporteexcelnotasalumnosbimestresnotas?"+$('#notasalumnosbimestres-formulariodatosconsultareportes').serialize();
})

function exportarReportePorPDFConOrdenamientoPorCursos() {
	const datosFormulario = $('#notasalumnosbimestres-formulariodatosconsultareportes').serialize();
	const queryParams = `${datosFormulario}&page=${paginatornumeroseleccionado}`;
	const paresLlaveValor = queryParams.split("&");
	const cursosOrdenados = [];

	$.each($("#tabnotas-listado-cursos-asignados-grado .list-group-item"), function() {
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
		"cursosOrdenados": cursosOrdenados,
	};

	paresLlaveValor.forEach(parLlaveValor => {
		let parLLaveValorPartes = parLlaveValor.split("=");
		propiedades[parLLaveValorPartes[0]] = parLLaveValorPartes[1];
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
	const urlPDF = `reporte/reportepdfnotasalumnosxbimestresweb?parametros=${parametros}`;
	window.open(urlPDF, '_blank');
}

function exportarReportePDFSinOrdenamientoPorCursos() {
	var urlpdf = "reporte/reportepdfnotasalumnosxbimestres?"+$('#notasalumnosbimestres-formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
	window.open(urlpdf,'_blank');
}

$('#notasalumnosbimestres-Botonexportarreportepdf').on('click', function(e) {
	if(PARAMETRO_REPORTES_NOTAS_ORDENADOS_POR_CURSOS === "TRUE") {
		exportarReportePorPDFConOrdenamientoPorCursos();
	} else {
		exportarReportePDFSinOrdenamientoPorCursos();
	}
})


//CalcularTotalDeregistrosEnConsulta();
/*function CalcularTotalDeregistrosEnConsulta(){
	TotalRegistrosEnTablaReporte = $('#notasalumnosbimestres-tabla-reportes tbody tr.filas').length;
	if(TotalRegistrosEnTablaReporte >= 1){
		$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
		$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");
	}else{

		$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
		$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");

		$('#notasalumnosbimestres-Botonexportarreporteexcel').attr("disabled","");
		$('#notasalumnosbimestres-Botonexportarreportepdf').attr("disabled","");
	}

}*/
