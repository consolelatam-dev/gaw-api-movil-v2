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
			$('#consolidado-reportefiltroporgrado').html(optgrad);
			$('#consolidado-reportefiltroporgrado').select2();
		}
		else
		{
			$('#consolidado-reportefiltroporgrado').html('<option value="0">Todos</option>');
			
		}
	}

	$('#consolidado-reportefiltroporgrado').on('change',function(){
		$('#pagos-reporte').html("");
		$.getJSON("ws/web/consultarcargosxgrado/"+$(this).val(),function(result){
			if(result.result){
				$.each(result.records,function(index,value){
					var content = '<div class="form-group">'+
	                                '<label class="css-input css-checkbox css-checkbox-success">'+
	                                 '<input type="checkbox" name="cargo[]" value='+value.id+' checked=""><span></span>'+value.descripcion+
	                                '</label>'+
						           '</div>';

					$('#pagos-reporte').append(content);
				});
			}
		})
	});





	//Accion botones , consultar, borrar, exportar a excel y pdf

	$('#consolidado-BotonConsultarReporte').on('click',function(){
		//var json = {ciclo: $('#consolidado-reportefiltroporciclo').val() , nivel : $('#consolidado-reportefiltropornivel').val(), grado : $('#consolidado-reportefiltroporgrado').val(), notas : $('#consolidado-reportefiltropornota').val() , semestre : $('#consolidado-resportefiltrosemestre').val()}
		ConsultarReportes($('#consolidado-formulariodatosconsultareportes').serialize());
	});

	function ConsultarReportes(datos)
	{

		if(!generandoreporteconsulta)
		{
			$('#consolidado-tabla-reportes tbody').html("");
			generandoreporteconsulta = true;
			var botonloading = $("#consolidado-BotonConsultarReporte").button("loading");
			$('#consolidado-BotonBorrardatosconsulta').attr("disabled","");
			$('#consolidado-Botonexportarreporteexcel').attr("disabled","");
			$('#consolidado-Botonexportarreportepdf').attr("disabled","");
			

				
			$.getJSON("reporte/reporteconsolidadocargos",datos,function(result){
				if(result.result)
				{
					console.log(result.records);
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
					//DibujarTablaReporte(result.records)
				}else{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
				}
				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#consolidado-BotonBorrardatosconsulta').removeAttr("disabled");
				$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
				//CalcularTotalDeregistrosEnConsulta();
			})
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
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



	$('#consolidado-Botonexportarreporteexcel').on('click',function(){
		window.location.href = "reporte/reporteexcelconsolidadocargos?"+$('#consolidado-formulariodatosconsultareportes').serialize();
	})

	$('#consolidado-Botonexportarreportepdf').on('click',function(e){
		var json = {ciclo: $('#consolidado-reportefiltroporciclo').val() , nivel : $('#consolidado-reportefiltropornivel').val(), grado : $('#consolidado-reportefiltroporgrado').val(), notas : $('#consolidado-reportefiltropornota').val()}
		var urlpdf = "reporte/reportepdfconsolidados?"+$('#consolidado-formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
		window.open(urlpdf,'_blank');
	})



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



	
