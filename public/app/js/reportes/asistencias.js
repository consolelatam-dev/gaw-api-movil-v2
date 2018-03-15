$(document).ready(function(){

	TotalRegistrosEnTablaReporte = 0;

	generandoreporteconsulta = false;

    App.initHelpers(['datepicker']);
	$('#reportecobrosfiltropornivel').select2();
	$('.toottip').tooltip();
	
	
	ConsultarCiclosActivos();
	function ConsultarCiclosActivos()
	{
		$('#reportecobrosfiltroporciclo').html("");
		$.getJSON("ws/web/ciclosactivos",function(result){
			if(result.result)
			{
				$(result.records)
				{
					var opt = '<option value="0">Todos</option>';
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

		$('#reportecobrosfiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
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
			var optgrad = '<option value="0">Todos</option>';
			$.each(datos,function(index,valor){
				optgrad += '<option value='+valor.id+'>'+valor.descripciongrado+'</option>';
			});
			$('#reportecobrosfiltroporgrado').html(optgrad);
			$('#reportecobrosfiltroporgrado').select2();
		}
		else
		{
			$('#reportecobrosfiltroporgrado').html('<option value="0">Todos</option>');
			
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
				optficha += '<option value='+valor.id+'>'+valor.nombrecompleto+'</option>';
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
			$('#tabla-reportes-asistencias tbody').html("");
			generandoreporteconsulta = true;
			var botonloading = $("#BotonConsultarReporte").button("loading");
			$('#BotonBorrardatosconsulta').attr("disabled","");
			$('#Botonexportarreporterecibosexcel').attr("disabled","");
			$('#Botonexportarreporterecibospdf').attr("disabled","");
			

				
			$.getJSON("reporte/reporteasistencias",datos,function(result){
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
				$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
				$('#Botonexportarreporterecibospdf').removeAttr("disabled");

				CalcularTotalDeregistrosEnConsulta();
			})
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
		}
		
	}

	function DibujarTablaReporte(inscripciones)
	{
		var trins = "";
		var cont = 0;
		$.each(inscripciones,function(indice,valor){
		   trins += "<tr>";	
				trins += "<td>"+(++cont)+"</td>";
				trins += "<td>"+valor.carnet+"</td>";
				trins += "<td>"+valor.estudiante+"</td>";
				trins += "<td>"+valor.grado+"</td>";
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
				trins += "<td>"+status+"</td>";
				trins += "<td>"+valor.fecha+"</td>";
		   trins += "</tr>";
		})

		$('#tabla-reportes-asistencias tbody').html(trins);
	}

	
	$('#BotonBorrardatosconsulta').on('click',function(){
		BorrarReporte();
	})
	
	function BorrarReporte(){
		$('#fecha_inicio').val("");
		$('#fecha_fin').val("");
		$('#reportecobrosfiltroporciclo').val("0").trigger("change");
		$('#reportecobrosfiltropornivel').val("0").trigger("change");
		$('#reportecobrosfiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
		$('#resportecobrosfiltroporficha').html('<option value="0">Todos</option>').trigger("change");
		$('#reportecobrosfiltroporcajero').val("0").trigger("change");
		$('#tabla-reportes-asistencias tbody').html("");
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
		TotalRegistrosEnTablaReporte = $('#tabla-reportes-asistencias tbody tr').length;
		if(TotalRegistrosEnTablaReporte >= 1){
			$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
			$('#Botonexportarreporterecibospdf').removeAttr("disabled");
		}else{

			$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
			$('#Botonexportarreporterecibospdf').removeAttr("disabled");

			$('#Botonexportarreporterecibosexcel').attr("disabled","");
			$('#Botonexportarreporterecibospdf').attr("disabled","");
		}

		console.log(TotalRegistrosEnTablaReporte);
	}

});