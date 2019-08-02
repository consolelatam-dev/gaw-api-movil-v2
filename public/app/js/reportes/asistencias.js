$(document).ready(function(){
	TotalRegistrosEnTablaReporte = 0;
	generandoreporteconsulta = false;
	var TablaOculta = true;
	var datosReporteConsultado = [];
	App.initHelpers(['datepicker']);
	
	today = new Date().toLocaleDateString();
	$('.js-datepicker').val(today);

	$('#reportecobrosfiltropornivel').select2();
	$('.toottip').tooltip();
	
	$('input[name="tipo_consulta"]').on("change",function() {

		if($(this).val() == 1) {
			BorrarReporte();
			mostrarFiltrosEstudiantes();
		}else {
			BorrarReporte();
			mostrarFiltrosEmpleados();
		}
	})

	mostrarFiltrosEstudiantes();
	function mostrarFiltrosEstudiantes() {
		$('#filtro-fechas').show();
		$('#filtro-ciclo-nivel').show();
		$('#filtro-grado').show();
		$('#filtro-estudiantes').show();
		$('#filtro-usuarios').hide();
	}


	function mostrarFiltrosEmpleados() {
		$('#filtro-usuarios').show();
		$('#filtro-ciclo-nivel').hide();
		$('#filtro-grado').hide();
		$('#filtro-estudiantes').hide();
	}

	$('#reporteasistenciasfiltrotipousuario').on('change',consultarTodosLosEmpleadosXTipo)

	function consultarTodosLosEmpleadosXTipo () {
		$('#reporteasistenciasfiltroporusuarios').html('<option value="0">Todos</option>').trigger("change");
		//$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>').trigger("change");
		var tipousuario = $('#reporteasistenciasfiltrotipousuario').val();
		//var nivelaplica = $('#reportecobrosfiltropornivel').val();

		$.getJSON("ws/web/usuariosporrol/"+tipousuario,function(result){
			if(result.result) {
				$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
				AgregarValoresASelectEmpleados(result.records);
			}else{
				AgregarValoresASelectEmpleados(null);
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			}
		})
	}
	function AgregarValoresASelectEmpleados(datos) {
		if(datos != null){
			var optgrad = '<option value="0">Todos</option>';
			$.each(datos,function(index,valor){
				optgrad += '<option value='+valor.idhash+'>'+valor.nombre_completo+'</option>';
			});
			$('#reporteasistenciasfiltroporusuarios').html(optgrad);
			$('#reporteasistenciasfiltroporusuarios').select2();
		}
		else {
			$('#reporteasistenciasfiltroporusuarios').html('<option value="0">Todos</option>');
			
		}
	}
	ConsultarCiclosActivos();
	function ConsultarCiclosActivos()
	{
		$('#reportecobrosfiltroporciclo').html("");
		$.getJSON("ws/web/ciclosactivos",function(result){
			if(result.result)
			{
				$(result.records)
				{
					//var opt = '<option value="0">Todos</option>';
					var opt = '';// '<option value="'+result.records[0].id+'">'+result.records[0].ciclo+'</option>';
					$.each(result.records,function(indice,valor){
						opt += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
					});
					$('#reportecobrosfiltroporciclo').html(opt);
					$('#reportecobrosfiltroporciclo').select2();
				}
			}
		})
	}

	

	
	$('#reportecobrosfiltroporciclo, #reportecobrosfiltropornivel').on('change',ConsultarTodosLosGradosXCicloYNivel);

	function ConsultarTodosLosGradosXCicloYNivel()
	{

		$('#reportecobrosfiltroporgrado').html('<option value="">Seleccione grado</option>').trigger("change");
		$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>').trigger("change");


		var idciclo = $('#reportecobrosfiltroporciclo').val();
		var nivelaplica = $('#reportecobrosfiltropornivel').val();

		$.getJSON("ws/web/consultartodoslosgradosxcicloynivel",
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
			var optgrad = '<option value="">Seleccione grado</option>';
			$.each(datos,function(index,valor){
				optgrad += '<option value='+valor.id+'>'+valor.descripciongrado+'</option>';
			});
			$('#reportecobrosfiltroporgrado').html(optgrad);
			$('#reportecobrosfiltroporgrado').select2();
		}
		else
		{
			$('#reportecobrosfiltroporgrado').html('<option value="">Seleccione grado</option>');
			
		}
	}

	$('#reportecobrosfiltroporgrado').on('change',function(){
			var id = $(this).val();
			ConsultarTodasLasFichasPorCicloGrado(id);			
	})
	function ConsultarTodasLasFichasPorCicloGrado(id)
	{

		$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>').trigger("change");
		$.getJSON("ws/web/consultartodaslasfichasporciclogrado/"+id,function(result){
			if(result.result)
			{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
				AgregarVAloresASelectFichas(result.records);
			}	
			else{
				$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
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
				optficha += '<option value='+valor.id+'>'+valor.nombre_completo+'</option>';
			});
			$('#resportecobrosfiltroporficha').html(optficha);
			$('#resportecobrosfiltroporficha').select2();
		}
		else
		{
			$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>');
				
		}
	}

	
    $('#formulariodatosconsultareportes').on('change','#fecha_fin, #fecha_inicio',function(){
       
        //ValidarFechasCrearCargo();
    })

    function ValidarFechasCrearCargo()
    {
        var fechainicio = $('#fecha_inicio').val();
        var fechafin = $('#fecha_fin').val();
        
        var f1 = new Date();
        var f2 = new Date();

        var fechainiciocomparar = fechainicio.split("-");
        var fechafincomparar = fechafin.split("-");

        f1.setFullYear(fechainiciocomparar[2],fechainiciocomparar[1]-1,fechainiciocomparar[0]);
        f2.setFullYear(fechafincomparar[2],fechafincomparar[1]-1,fechafincomparar[0]);
        
        if($('#fecha_inicio').val() == "" && $('#fecha_fin').val() != "") 
        {
            $.notify({icon: "fa fa-times" , message: "Por favor seleccione la fecha inicia promocion"},{type: "info", z_index: 10000, delay: 5000});
        }
        else{      
            if($('#fecha_inicio').val() != "" && $('#fecha_fin').val() != "")
            {
                if (!(f2 >= f1))
                {
                    $('#fecha_inicio').val("");
                    $('#fecha_fin').val("");
                    
                     $.notify({icon: "fa fa-times" , message: "Por favor seleccione un intervalo logico"},{type: "danger", z_index: 10000, delay: 5000});
                }
            }
        }
    }





	/*Accion botones , consultar, borrar, exportar a excel y pdf*/

	$('#BotonConsultarReporte').on('click',function(){
		ConsultarReportes($('#formulariodatosconsultareportes').serialize());
	});

	function ConsultarReportes(datos) {

		if(!generandoreporteconsulta) {
			$('#tabla-reportes-asistencias tbody').html("");
			datosReporteConsultado = [];
			generandoreporteconsulta = true;
			var botonloading = $("#BotonConsultarReporte").button("loading");
			$('#BotonBorrardatosconsulta').attr("disabled","");
			$('#Botonexportarreporterecibosexcel').attr("disabled","");
			$('#Botonexportarreporterecibospdf').attr("disabled","");
			$('#BotonVistaPreviaReportes').attr("disabled","");
			

				
			$.getJSON("reporte/reporteasistencias",datos,function(result){
				if(result.result)
				{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
					//DibujarTablaReporte(result.records)
					datosReporteConsultado = result.records;
				}else{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});

					datosReporteConsultado = [];
				}
				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#BotonBorrardatosconsulta').removeAttr("disabled");
				$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
				$('#Botonexportarreporterecibospdf').removeAttr("disabled");
				$('#BotonVistaPreviaReportes').removeAttr("disabled");
				CalcularTotalDeregistrosEnConsulta();
			})
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
		}
		
	}

	$('#BotonVistaPreviaReportes').on('click',function(){
		if(TablaOculta){
			TablaOculta = false;
			var html = '<i class="pull-right fa fa-eye-slash fa-2x text-white"></i><h3>Ocultar</h3>';

			$('#BotonVistaPreviaReportes').html(html);
			DibujarTablaReporte(datosReporteConsultado);
		}else {
			TablaOculta = true;

			var html = '<i class="pull-right fa fa-eye fa-2x text-white"></i><h3>Mostrar</h3>';

			$('#BotonVistaPreviaReportes').html(html);		
			$('#tabla-reportes-asistencias').html("");
			$('#seccionVistaPreviaTabla').show();
		}
	});

	function DibujarTablaReporte(inscripciones){
		var tableR = "";
		var cont = 0;
		switch(parseInt($('input[name="tipo_consulta"]:checked').val())) {
			case 1:
				tableR += '<thead class="table-bordered">';
					tableR += '<tr class="info">';
						tableR += '<th class="text-center" colspan="6">Reporte de asistencias</th>';
					tableR += '</tr>';
					tableR += '<tr class="info">';
						tableR += '<th>No.</th>';
						tableR += '<th>Identificación</th>';
						tableR += '<th>Estudiante</th>';
						tableR += '<th>Grado</th>';
						tableR += '<th>Estado</th>';
						tableR += '<th>Fecha/Hora</th>';
					tableR += '</tr>';
				tableR += "</thead>";
				tableR += "<tbody>";
					$.each(inscripciones,function(indice,valor){
					   tableR += "<tr>";	
							tableR += "<td>"+(++cont)+"</td>";
							tableR += "<td>"+valor.carnet+"</td>";
							tableR += "<td>"+valor.estudiante+"</td>";
							tableR += "<td>"+valor.grado+"</td>";
							var status = '';
							switch(parseInt(valor.estado)){
								case 1:
									status = "<label class='label label-success'>Entrada</label>";
									break;
								case 2:
									status = "<label class='label label-danger'>Salida</label>";
									break;
								case 3:
									status += "<label class='label label-primary'>Permiso</label>";

							}
							tableR += "<td>"+status+"</td>";
							tableR += "<td>"+valor.fecha+"</td>";
					   tableR += "</tr>";
					})
				tableR += "</tbody>";
			break;
			case 2:
				tableR += '<thead class="table-bordered">';
					tableR += '<tr class="info">';
						tableR += '<th class="text-center" colspan="6">Reporte de asistencias</th>';
					tableR += '</tr>';
					tableR += '<tr class="info">';
						tableR += '<th>No.</th>';
						tableR += '<th>Identificación</th>';
						tableR += '<th>Usuario</th>';
						tableR += '<th>Estado</th>';
						tableR += '<th>Fecha/Hora</th>';
					tableR += '</tr>';
				tableR += "</thead>";
				tableR += "<tbody>";
					$.each(inscripciones,function(indice,valor){
					   tableR += "<tr>";	
							tableR += "<td>"+(++cont)+"</td>";
							tableR += "<td>"+valor.carnet+"</td>";
							tableR += "<td>"+valor.usuario+"</td>";
							var status = '';
							switch(parseInt(valor.estado)){
								case 1:
									status = "<label class='label label-success'>Entrada</label>";
									break;
								case 2:
									status = "<label class='label label-danger'>Salida</label>";
									break;
								case 3:
									status += "<label class='label label-primary'>Permiso</label>";

							}
							tableR += "<td>"+status+"</td>";
							tableR += "<td>"+valor.fecha+"</td>";
					   tableR += "</tr>";
					})
				tableR += "</tbody>";
			break;
		}
		$('#tabla-reportes-asistencias').html(tableR);
		$('#seccionVistaPreviaTabla').show();
	}

	
	$('#BotonBorrardatosconsulta').on('click',function(){
		BorrarReporte();
	})
	
	function BorrarReporte(){
		$('#fecha_inicio').val("");
		$('#fecha_fin').val("");
		$('#reportecobrosfiltroporciclo').val("0").trigger("change");
		$('#reportecobrosfiltropornivel').val("0").trigger("change");
		$('#reportecobrosfiltroporgrado').html('<option value="">Seleccion grado</option>').trigger("change");
		$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>').trigger("change");
		$('#reportecobrosfiltroporcajero').val("0").trigger("change");
		$('#reporteasistenciasfiltrotipousuario').val("0").trigger("change");
		$('#reporteasistenciasfiltroporusuarios').html('<option value="0">Todos</option>').trigger("change");
		$('#tabla-reportes-asistencias').html("");
		$('#seccionVistaPreviaTabla').hide();
		datosReporteConsultado = [];
		TablaOculta = true;
		CalcularTotalDeregistrosEnConsulta();
		
	}



	$('#Botonexportarreporterecibosexcel').on('click',function(){
		window.location.href = "reporte/reporteexcelasistencias?"+$('#formulariodatosconsultareportes').serialize();
	})

	$('#Botonexportarreporterecibospdf').on('click',function(e){
		var urlreporte = "reporte/reportepdfasistencias?"+$('#formulariodatosconsultareportes').serialize();
		window.open(urlreporte,'_blank');
	})



	CalcularTotalDeregistrosEnConsulta();
	function CalcularTotalDeregistrosEnConsulta(){
		TotalRegistrosEnTablaReporte = datosReporteConsultado.length;
		if(TotalRegistrosEnTablaReporte >= 1){
			$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
			$('#Botonexportarreporterecibospdf').removeAttr("disabled");
			$('#BotonVistaPreviaReportes').removeAttr("disabled");
		}else{

			$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
			$('#Botonexportarreporterecibospdf').removeAttr("disabled");
			$('#BotonVistaPreviaReportes').removeAttr("disabled");

			$('#Botonexportarreporterecibosexcel').attr("disabled","");
			$('#Botonexportarreporterecibospdf').attr("disabled","");
			$('#BotonVistaPreviaReportes').attr("disabled","");
		}

		console.log(TotalRegistrosEnTablaReporte);
	}

});