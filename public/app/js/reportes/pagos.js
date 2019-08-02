$(document).ready(function(){

	TotalRegistrosEnTablaReporte = 0;

	generandoreporteconsulta = false;

	paginatornumeroseleccionado= 1;
    App.initHelpers(['datepicker']);
	$('#reportecobrosfiltropornivel').select2();
	
	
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

	ConsultarTodosLosCajeros()
	function ConsultarTodosLosCajeros()
	{
		$('#reportecobrosfiltroporcajero').html("");
		$.getJSON("ws/web/consultartodosloscajeros",function(result){
			if(result.result)
			{
				var opt = '<option value="0">Todos</option>';
				$.each(result.records,function(indice,valor){
					opt += '<option value='+valor.id+'>'+valor.nombre_completo+'</option>';
				})

				$('#reportecobrosfiltroporcajero').html(opt);
				$('#reportecobrosfiltroporcajero').select2();
			}
		});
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
			$('#tabla-reportes-recibos tbody').html("");
			generandoreporteconsulta = true;
			var botonloading = $("#BotonConsultarReporte").button("loading");
			$('#BotonBorrardatosconsulta').attr("disabled","");
			$('#Botonexportarreporterecibosexcel').attr("disabled","");
			$('#Botonexportarreporterecibospdf').attr("disabled","");
			

				
			$.getJSON("reporte/reportecobrosdatatable",datos+"&page="+paginatornumeroseleccionado,function(result){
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

	function DibujarTablaReporte(recibos)
	{
		/*$('#PaginacionEventos').html("");
		$('#PaginacionEventos').bootpag({
		total: recibos.last_page,
		page: recibos.current_page,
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
		});	*/

        if(recibos.length>0)
        {
            $.each(recibos, function (index, value) { 
            var innrecibo = '<tbody class="js-table-sections-header">';
                   innrecibo += '<tr class="success filasrecibos" >';
                      innrecibo += '<td class="text-center">';
                         innrecibo +='<i class="fa fa-angle-right"></i>';
                       innrecibo +='</td>';
                       innrecibo += '<td class="font-w600">'+value.norecibo+'</td>';
                       innrecibo += '<td>'+value.estudiante+'</td>';
                       innrecibo += '<td>'+value.grado+'</td>';
					   innrecibo += '<td>'+value.cajero+'</td>';
					   innrecibo += '<td style="color: '+(value.estado == 1 ? "green" : "red")+'">'+(value.estado == 1 ? "Activo" : "Anulado")+'</td>';
                       innrecibo += '<td class="hidden-xs">';
                         innrecibo += '<em class="text-muted">'+value.fecha+'</em>';
                       innrecibo += '</td>';
                   innrecibo += '</tr>';
                  innrecibo +='</tbody>';
                  innrecibo += '<tbody>';
                  innrecibo += '<tr>';
                  	innrecibo += '<th></th>';
                    innrecibo += '<th>#</th>';
                    innrecibo += '<th>Cargo</th>';
                    innrecibo += '<th>Cantidad</th>';
                    innrecibo += '<th>Precio</th>';
                    innrecibo += '<th colspan="2">Subtotal</th>';
                  innrecibo += '</tr>';
                  var contfil = 0;
                  var totalcomra = 0;
                   $.each(value.cargos,function(indice,valor){
                        contfil++;
                        totalcomra += (parseFloat(valor.cantidad) * parseFloat(valor.monto));
                        
                       innrecibo += '<tr>';
                       		innrecibo += '<td></td>';
                            innrecibo += '<td class="text-center">'+contfil+'</td>';
                            innrecibo += '<td class="font-w600 text-success">'+valor.cargo+'</td>';
                            innrecibo += '<td char="font-w600">';
                            innrecibo += '<span class="badge badge-success">'+valor.cantidad+'</span>';
                            innrecibo += '</td>';
                            innrecibo += '<td>Q.'+valor.monto+'</td>';
                            innrecibo += '<td style="color: '+(value.estado == 1 ? "green" : "red")+'">'+(value.estado == 1 ? "Q."+(valor.cantidad * valor.monto) : "-Q."+(valor.cantidad * valor.monto))+'</td>';
                       innrecibo += '</tr>';    
                    });
                  innrecibo += '<tr>';
                    innrecibo += '<td colspan="5"></td>';
                    innrecibo += '<td><h3 style="color: '+(value.estado == 1 ? "green" : "red")+'">'+(value.estado == 1 ? "Q."+totalcomra : "-Q."+totalcomra)+'</h3></td>';
                  innrecibo += '</tr>';
                innrecibo += '</tbody>';
                
                $('#tabla-reportes-recibos').append(innrecibo);
            });
            App.initHelper('table-tools');   
			CalcularTotalDeregistrosEnConsulta();   
        }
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
		$('#tabla-reportes-recibos tbody').html("");
		$('#PaginacionEventos').html("");

		paginatornumeroseleccionado = 1;
	}



	$('#Botonexportarreporterecibosexcel').on('click',function(){
		window.location.href = "reporte/reporteexcelrecibos?"+$('#formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
	})

	$('#Botonexportarreporterecibospdf').on('click',function(e){
		var urlreporte = "reporte/reportepdfrecibos?"+$('#formulariodatosconsultareportes').serialize()+"&page="+paginatornumeroseleccionado;
		window.open(urlreporte,'_blank');
	})



	CalcularTotalDeregistrosEnConsulta();
	function CalcularTotalDeregistrosEnConsulta(){
		TotalRegistrosEnTablaReporte = $('#tabla-reportes-recibos tbody tr.filasrecibos').length;
		if(TotalRegistrosEnTablaReporte >= 1){
			$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
			$('#Botonexportarreporterecibospdf').removeAttr("disabled");
		}else{

			$('#Botonexportarreporterecibosexcel').removeAttr("disabled");
			$('#Botonexportarreporterecibospdf').removeAttr("disabled");

			$('#Botonexportarreporterecibosexcel').attr("disabled","");
			$('#Botonexportarreporterecibospdf').attr("disabled","");
		}

	}

});