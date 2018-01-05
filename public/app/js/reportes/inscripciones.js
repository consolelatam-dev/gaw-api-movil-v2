$(document).ready(function(){

	TotalRegistrosEnTablaReporte = 0;

	generandoreporteconsulta = false;

	paginatornumeroseleccionado= 1;
    App.initHelpers(['datepicker']);
	$('#reporteinscripcionesfiltropornivel').select2();
	
	
	ConsultarCiclosActivos();
	function ConsultarCiclosActivos()
	{
		$('#reporteinscripcionesfiltroporciclo').html("");
		$.getJSON("ws/web/ciclosactivos",function(result){
			if(result.result)
			{
				$(result.records)
				{
					var opt = '<option value="0">Todos</option>';
					$.each(result.records,function(indice,valor){
						opt += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
					});
					$('#reporteinscripcionesfiltroporciclo').html(opt);
					$('#reporteinscripcionesfiltroporciclo').select2();
				}
			}
		})
	}


	ConsultarUsuariosQueInscribieron();
	function ConsultarUsuariosQueInscribieron(){
		$.getJSON("ws/web/consultarusuariosqueinscribieron",function(result){
			if(result.result){
				var opt = '<option value="0">Todos</option>';
				$.each(result.records,function(index,valor){
					opt += '<option value='+valor.id+'>'+valor.nombre+'</option>';
				});
				$('#reporteinscripcionesfiltroporinscribio').html(opt).select2();
			}else{
				console.log(result.message);
			}
		})
	}

	ConsultarAlumnosQueTienenFicha();
	function ConsultarAlumnosQueTienenFicha(){
		$('#reporteinscripcionesfiltrosporestudiantes').html("");
		$.getJSON("ws/web/consultarestudiantesquetienenfichas",function(result){
			if(result.result){
				var opt = '<option value="0">Todos</option>';
				$.each(result.records,function(index,valor){
					opt += '<option value='+valor.id+'>'+valor.nombres+'</option>';
				});
				$('#reporteinscripcionesfiltrosporestudiantes').html(opt).select2();
			}
			else
			{
				console.log(result.message);
			}
		});
	}	

	
	$('#reporteinscripcionesfiltroporciclo, #reporteinscripcionesfiltropornivel').on('change',ConsultarTodosLosGradosXCicloYNivel);

	function ConsultarTodosLosGradosXCicloYNivel()
	{

		$('#reporteinscripcionesfiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
		$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>').trigger("change");


		var idciclo = $('#reporteinscripcionesfiltroporciclo').val();
		var nivelaplica = $('#reporteinscripcionesfiltropornivel').val();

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
			var optgrad = '<option value="0">Todos</option>';
			$.each(datos,function(index,valor){
				optgrad += '<option value='+valor.id+'>'+valor.descripciongrado+'</option>';
			});
			$('#reporteinscripcionesfiltroporgrado').html(optgrad);
			$('#reporteinscripcionesfiltroporgrado').select2();
		}
		else
		{
			$('#reporteinscripcionesfiltroporgrado').html('<option value="0">Todos</option>');
			
		}
	}

	/*$('#reporteinscripcionesfiltroporgrado').on('change',function(){
			var id = $(this).val();
			ConsultarTodasLasFichasPorCicloGrado(id);			
	})*/
	/*function ConsultarTodasLasFichasPorCicloGrado(id)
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
				optficha += '<option value='+valor.id+'>'+valor.nombrecompleto+'</option>';
			});
			$('#resportecobrosfiltroporficha').html(optficha);
			$('#resportecobrosfiltroporficha').select2();
		}
		else
		{
			$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>');
				
		}
	}*/

	
    $('#formulariodatosconsultareportes').on('change','#fecha_fin, #fecha_inicio',function(){
       
        ValidarFechasCrearCargo();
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

	function ConsultarReportes(datos)
	{


		if(!generandoreporteconsulta)
		{
			$('#tabla-reportes-inscripciones tbody').html("");
			generandoreporteconsulta = true;
			var botonloading = $("#BotonConsultarReporte").button("loading");
			$('#BotonBorrardatosconsulta').attr("disabled","");
			$('#Botonexportarreporteinscripcionessexcel').attr("disabled","");
			$('#Botonexportarreporteinscripcionespdf').attr("disabled","");
			

				
			$.getJSON("reporte/reporteinscripciones",datos+"&page="+paginatornumeroseleccionado,function(result){
				if(result.result)
				{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
					DibujarTablaReporte(result.records)
				}else{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
				}
				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#BotonBorrardatosconsulta').removeAttr("disabled");
				$('#Botonexportarreporteinscripcionessexcel').removeAttr("disabled");
				$('#Botonexportarreporteinscripcionespdf').removeAttr("disabled");

				CalcularTotalDeregistrosEnConsulta();
			})
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
		}
		
	}

	function DibujarTablaReporte(inscripciones)
	{
		$('#PaginacionEventos').html("");
		$('#PaginacionEventos').bootpag({
		total: inscripciones.last_page,
		page: inscripciones.current_page,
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
			 ConsultarReportes($('#formulariodatosconsultareportes').serialize());
			 $('#PaginacionEventos').off('page');	 
		});	

		var trins = "";
		var cont = 0;
		$.each(inscripciones.data,function(indice,valor){
		   trins += "<tr>";	
				trins += "<td>"+(++cont)+"</td>";
				trins += "<td>"+valor.carnet+"</td>";
				trins += "<td>"+valor.estudiante+"</td>";
				trins += "<td>"+valor.edad_estudiante+"</td>";
				trins += "<td>"+valor.encargado+"</td>";
				trins += "<td>"+valor.grado+"</td>";
				trins += "<td>"+valor.inscribio+"</td>";
				trins += "<td>"+(valor.esbecado == 0 ? "No" : "Si")+"</td>";
				var status = "";
				switch(valor.estado){
					case  1:
						status = "<span class='label label-success'>Activo</span>";
						break;
					case 2:
						status = "<span class='label label-warning'>De baja</span>";
						break;
					case 3:
						status = "<span class='label label-danger'>Expulsado</span>";
						break;
				}
				trins += "<td>"+status+"</td>";
		   trins += "</tr>";
		})

		$('#tabla-reportes-inscripciones tbody').html(trins);
	}

	
	$('#BotonBorrardatosconsulta').on('click',function(){
		BorrarReporte();
	})
	
	function BorrarReporte(){
		$('#fecha_inicio').val("");
		$('#fecha_fin').val("");
		$('#reporteinscripcionesfiltroporciclo').val("0").trigger("change");
		$('#reporteinscripcionesfiltropornivel').val("0").trigger("change");
		$('#reporteinscripcionesfiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
		$('#reporteinscripcionesfiltrosporestudiantes').val("0").trigger("change");
		$('#reporteinscripcionesfiltroporinscribio').val("0").trigger("change");
		$('#tabla-reportes-inscripciones tbody').html("");
		$('#PaginacionEventos').html("");

		paginatornumeroseleccionado = 1;
		CalcularTotalDeregistrosEnConsulta();
	}



	$('#Botonexportarreporteinscripcionessexcel').on('click',function(){
		window.location.href = "reporte/reporteexcelinscripciones?"+$('#formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
	})

	$('#Botonexportarreporteinscripcionespdf').on('click',function(e){
		var urlreporte = "reporte/reportepdfinscripciones?"+$('#formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
		window.open(urlreporte,'_blank');
	})



	CalcularTotalDeregistrosEnConsulta();
	function CalcularTotalDeregistrosEnConsulta(){
		TotalRegistrosEnTablaReporte = $('#tabla-reportes-inscripciones tbody tr').length;
		if(TotalRegistrosEnTablaReporte >= 1){
			$('#Botonexportarreporteinscripcionessexcel').removeAttr("disabled");
			$('#Botonexportarreporteinscripcionespdf').removeAttr("disabled");
		}else{

			$('#Botonexportarreporteinscripcionessexcel').removeAttr("disabled");
			$('#Botonexportarreporteinscripcionespdf').removeAttr("disabled");

			$('#Botonexportarreporteinscripcionessexcel').attr("disabled","");
			$('#Botonexportarreporteinscripcionespdf').attr("disabled","");
		}

	}

});