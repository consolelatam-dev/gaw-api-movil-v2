	TotalRegistrosEnTablaReporte = 0;
	generandoreporteconsulta = false;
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
					var opt = '<option value="0">Todos</option>';
					$.each(result.records,function(indice,valor){
						opt += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
					});
					$('#notasalumnosbimestres-reportefiltroporciclo').html(opt);
					$('#notasalumnosbimestres-reportefiltroporciclo').select2();
				}
			}
		})
	}


	
	$('#notasalumnosbimestres-reportefiltroporciclo, #notasalumnosbimestres-reportefiltropornivel').on('change',ConsultarTodosLosGradosXCicloYNivel);

	function ConsultarTodosLosGradosXCicloYNivel()
	{

		$('#notasalumnosbimestres-reportefiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
		$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");


		var idciclo = $('#notasalumnosbimestres-reportefiltroporciclo').val();
		var nivelaplica = $('#notasalumnosbimestres-reportefiltropornivel').val();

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
			$('#notasalumnosbimestres-reportefiltroporgrado').html(optgrad);
			$('#notasalumnosbimestres-reportefiltroporgrado').select2();
		}
		else
		{
			$('#notasalumnosbimestres-reportefiltroporgrado').html('<option value="0">Todos</option>');
			
		}
	}


	$('#notasalumnosbimestres-reportefiltroporgrado').on('change',function(){
			var id = $(this).val();
			ConsultarTodasLasFichasPorCicloGrado(id);			
	})
	function ConsultarTodasLasFichasPorCicloGrado(id)
	{

		$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");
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

	function ConsultarReportes(datos)
	{

		if(!generandoreporteconsulta)
		{
			$('#notasalumnosbimestres-tabla-reportes tbody').html("");
			generandoreporteconsulta = true;
			var botonloading = $("#notasalumnosbimestres-BotonConsultarReporte").button("loading");
			$('#notasalumnosbimestres-BotonBorrardatosconsulta').attr("disabled","");
			$('#notasalumnosbimestres-Botonexportarreporteexcel').attr("disabled","");
			$('#notasalumnosbimestres-Botonexportarreportepdf').attr("disabled","");
			

				
			$.getJSON("reporte/reportenotasalumnosxbimestres",datos,function(result){
				if(result.result)
				{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
					DibujarTablaReporte(result.records)
				}else{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
				}
				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#notasalumnosbimestres-BotonBorrardatosconsulta').removeAttr("disabled");
				$('#notasalumnosbimestres-Botonexportarreporteexcel').removeAttr("disabled");
				$('#notasalumnosbimestres-Botonexportarreportepdf').removeAttr("disabled");

				CalcularTotalDeregistrosEnConsulta();
			})
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
		}
		
	}

	function DibujarTablaReporte(notascursogrado)
	{

        if(notascursogrado.length>0)
        {
            $.each(notascursogrado,function (index, value) { 
            	$.each(value.estudiantes,function(indest,valest){
					
	            var innrecibo = '<tbody class="js-table-sections-header">';
	                   innrecibo += '<tr class="success filas" >';
	                      innrecibo += '<th class="text-center">';
	                         innrecibo +='<i class="fa fa-angle-right"></i>';
	                       innrecibo +='</th>';
	                       innrecibo += '<th>'+valest.carnet+'</th>';
	                       innrecibo += '<th>'+valest.nombre+'</th>';
	                       innrecibo += '<th colspan="3">'+value.nombre+'</th>';
	                   innrecibo += '</tr>';
	                  innrecibo +='</tbody>';
	                  innrecibo += '<tbody>';
	                  innrecibo += '<tr class="celdasnotas">';
	                  		innrecibo += '<td rowspan="2" style="vertical-align:middle;width:20px;"><h5>Curso</h5></td>';
	                  		if(value.es_semestral != 1 && (value.nivel != 9 && value.nivel != 10)){
	                  			innrecibo += '<td colspan="4" class="text-center"><h5>Notas</h5></td>';
	                  		}else{
	                  			innrecibo += '<td colspan="2" class="text-center"><h5>Notas</h5></td>';
	                  		}
	                  		innrecibo += '<td rowspan="2" style="vertical-align:middle; width:20px;" class="center"><h5>Promedio</h5></td>';
	                  innrecibo += '</tr>';
	                  innrecibo += '<tr class="celdasnotas">';
	                  		innrecibo += '<td><h5>Nota1</h5></td>';
	                  		innrecibo += '<td><h5>Nota2</h5></td>';
	                  		if(value.es_semestral != 1 && (value.nivel != 9 && value.nivel != 10)){
		                  		innrecibo += '<td><h5>Nota3</h5></td>';
		                  		innrecibo += '<td><h5>Nota4</h5></td>';
	                  		}
	                  innrecibo += '</tr>';
	                   $.each(valest.notas,function(indicen,nota){
	                   		var promedio = 0;
	                   		innrecibo += '<tr class="celdasnotas">';
	                   		innrecibo += '<td>'+nota.curso+'</td>';
	                  		innrecibo += '<td style="color:'+(nota.nota1 < 60 ? "#d26a5c" : "#46c37b")+'"><h5>'+nota.nota1+'</h5></td>';
	                  		innrecibo += '<td style="color:'+(nota.nota2 < 60 ? "#d26a5c" : "#46c37b")+'"><h5>'+nota.nota2+'</h5></td>';
	                  		if(value.es_semestral != 1 && (value.nivel != 9 && value.nivel != 10)){
		                  		innrecibo += '<td style="color:'+(nota.nota3 < 60 ? "#d26a5c" : "#46c37b")+'"><h5>'+nota.nota3+'</h5></td>';
		                  		innrecibo += '<td style="color:'+(nota.nota4 < 60 ? "#d26a5c" : "#46c37b")+'"><h5>'+nota.nota4+'</h5></td>';
	                   		}
	                   		if(value.es_semestral != 1 && (value.nivel != 9 && value.nivel != 10)){
								promedio = (nota.nota1+nota.nota2+nota.nota3+nota.nota4)/4; 
	                   		}else{
	                   			promedio = (nota.nota1+nota.nota2)/2;
	                   		}
	                   		innrecibo += '<td style="color:'+(promedio < 60 ? "#d26a5c" : "#46c37b")+'">'+promedio+'</td>';
	                   		innrecibo += '</tr>';
	                   })

	            	innrecibo += '</tbody>';
            		$('#notasalumnosbimestres-tabla-reportes').append(innrecibo);
            	})     
	           });
            App.initHelper('table-tools');   
			CalcularTotalDeregistrosEnConsulta();   
        }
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
		$('#notasalumnosbimestres-fecha_inicio').val("");
		$('#notasalumnosbimestres-fecha_fin').val("");
		$('#notasalumnosbimestres-reportefiltroporciclo').val("0").trigger("change");
		$('#notasalumnosbimestres-reportefiltropornivel').val("0").trigger("change");
		$('#notasalumnosbimestres-reportefiltroporgrado').html('<option value="0">Todos</option>').trigger("change");
		$('#notasalumnosbimestres-resportefiltroporficha').html('<option value="0">Todos</option>').trigger("change");
		$('#notasalumnosbimestres-reportefiltroporcajero').val("0").trigger("change");
		$('#notasalumnosbimestres-tabla-reportes tbody').html("");
	}



	$('#notasalumnosbimestres-Botonexportarreporteexcel').on('click',function(){
		window.location.href = "reporte/reporteexcelnotasalumnosbimestresnotas?"+$('#notasalumnosbimestres-formulariodatosconsultareportes').serialize();
	})

	$('#notasalumnosbimestres-Botonexportarreportepdf').on('click',function(e){
		var urlpdf = "reporte/reportepdfnotasalumnosxbimestres?"+$('#notasalumnosbimestres-formulariodatosconsultareportes').serialize();
		window.open(urlpdf,'_blank');
	})


	CalcularTotalDeregistrosEnConsulta();
	function CalcularTotalDeregistrosEnConsulta(){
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

	}



	
