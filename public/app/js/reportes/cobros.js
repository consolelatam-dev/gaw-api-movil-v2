$(document).ready(function(){
	
	App.initHelpers(['datepicker']);
	
	$('.js-datepicker').val(dateTodayFormatDmYGuion);
	
	
	ciclosActivos();
	cajeros()
	gradosByCicloAndNivel();
	showBtnExport(0);

	var inProcess = false;

	function ciclosActivos()
	{
		$('#receipt-report-ciclo').html("");
		$.getJSON("ws/web/ciclosactivos",function(result){
			if(result.result)
			{
				$(result.records)
				{
					var opt = '<option value="0">TODOS</option>';
					$.each(result.records,function(indice,valor){
						opt += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
					});
					$('#receipt-report-ciclo').html(opt);
					$('#receipt-report-ciclo').select2();
				}
			}
		})
	}

	$('#receipt-report-nivel').html("");
	let optLevel = '<option value="0">TODOS</option>';
	gradeLevels.forEach(function(v,i){
		optLevel += '<option value='+ (i+1) +'>'+v+'</option>';
	});
	$('#receipt-report-nivel').append(optLevel);
	$('#receipt-report-nivel').select2();

	
	function cajeros()
	{
		$('#receipt-report-receiver').html("");
		$.getJSON("ws/web/cajeros",function(result){
			if(result.result)
			{
				var opt = '<option value="0">TODOS</option>';
				$.each(result.records,function(indice,valor){
					opt += '<option value='+valor.id+'>'+valor.name+'</option>';
				})

				$('#receipt-report-receiver').html(opt);
				$('#receipt-report-receiver').select2();
			}
		});
	}


	
	$('#receipt-report-ciclo, #receipt-report-nivel').on('change', gradosByCicloAndNivel);

	function gradosByCicloAndNivel()
	{
		$('#receipt-report-grado').html('<option value="0">TODOS</option>').trigger("change");
		$('#receipt-report-student').html('<option value="0">TODOS</option>').trigger("change");
		
		let ciclo = $('#receipt-report-ciclo').val();
		let level = $('#receipt-report-nivel').val();

		$.getJSON("ws/web/grados-by-ciclo-nivel",
		{idciclo: ciclo, nivelaplica: level}, function(result){
			if(result.result)
			{
				var optGrado = '<option value="0">TODOS</option>';
				$.each(result.records, function(index,valor){
					optGrado += '<option value='+valor.id+'>'+valor.name+'</option>';
				});
				$('#receipt-report-grado').html(optGrado);
				$('#receipt-report-grado').select2();
			}else{
				$('#receipt-report-grado').html('<option value="0">TODOS</option>').select2();
			}
		})
	}
	

	$('#receipt-report-grado').on('change',function(){
			studentsByCicloGrado($(this).val());			
	})
	function studentsByCicloGrado(id)
	{
		$('#receipt-report-student').html('<option value="0">TODOS</option>').trigger("change");
		$.getJSON("ws/web/students-ciclo-grado/"+id, function(result){
			if(result.result)
			{
				var optStudents = '<option value="0">TODOS</option>';
				$.each(result.records, function(index,valor){
					optStudents += '<option value='+valor.id+'>'+valor.name+'</option>';
				});
				$('#receipt-report-student').html(optStudents);
				$('#receipt-report-student').select2();
			}	
			else{
				$('#receipt-report-student').html('<option value="0">TODOS</option>').select2();
			}	
		});
	}
	
    $('#frm-data-report-payments').on('change','#receipt-report-start-date, #receipt-report-end-date',function(){
        validateRangeDate();
    })

    function validateRangeDate()
    {
        var fechainicio = $('#receipt-report-start-date').val();
        var fechafin = $('#receipt-report-end-date').val();
        
        var f1 = new Date();
        var f2 = new Date();

        var fechainiciocomparar = fechainicio.split("-");
        var fechafincomparar = fechafin.split("-");

        f1.setFullYear(fechainiciocomparar[2],fechainiciocomparar[1]-1,fechainiciocomparar[0]);
		f2.setFullYear(fechafincomparar[2],fechafincomparar[1]-1,fechafincomparar[0]);
		if($('#receipt-report-start-date').val() != "" && $('#receipt-report-end-date').val() != "")
		{
			if (!(f2 >= f1))
			{
				$('#receipt-report-start-date').val("");
				$('#receipt-report-end-date').val("");
				
				$.notify({icon: "fa fa-times" , message: "Por favor seleccione un intervalo logico"},{type: "danger", z_index: 10000, delay: 5000});
			}
		}
    }





	/*Accion botones , consultar, borrar, exportar a excel y pdf*/

	$('#btn-search-data').on('click',function(){
		searchDataReport($('#frm-data-report-payments').serialize());
	});

	function searchDataReport(filter)
	{
		if(!inProcess)
		{
			$('#table-report-receipt tbody').html("");
			inProcess = true;
			var btnLoading = $("#btn-search-data").button("loading");
			disableBtn();
			
			$.getJSON("reporte/cobros-report",filter, function(result){
				if(result.result)
				{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
					fillTableReport(result.records)
					showBtnExport(result.records.count_receipt);
				}else{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
				}
			}).fail(avisarErrorDeReporte).always(function(){
				inProcess = false;
				btnLoading.button("reset");
				enableBtn();
			});
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion: procesando reporte.."},{type: "info", z_index: 10000, delay: 5000});   
		}
		
	}

	function fillTableReport(records)
	{
        if(records.receipts.length>0)
        {
            $.each(records.receipts, function (index, receipt) { 
            var innrecibo = '<tbody class="js-table-sections-header">';
				   innrecibo += '<tr '+(receipt.estado ? 'class="success row-receipt"' : 'class="danger row-receipt"')+'>';
                      innrecibo += '<td class="text-center">';
                         innrecibo +='<i class="fa fa-angle-right"></i>';
                       innrecibo +='</td>';
                       innrecibo += '<td class="font-w600">'+receipt.recibo+'</td>';
                       innrecibo += '<td>'+receipt.estudiante+'</td>';
					   innrecibo += '<td>'+receipt.cajero+'</td>';
                       innrecibo += '<td class="hidden-xs">';
                         innrecibo += '<em class="text-muted">'+receipt.fecha+'</em>';
                       innrecibo += '</td>';
                   innrecibo += '</tr>';
                  innrecibo +='</tbody>';
                  innrecibo += '<tbody>';
                  innrecibo += '<tr>';
                    innrecibo += '<th>Cargo</th>';
                    innrecibo += '<th>Cantidad</th>';
					innrecibo += '<th>Precio</th>';
					innrecibo += '<th>Mora</th>';
                    innrecibo += '<th>Subtotal</th>';
                  innrecibo += '</tr>';
                   $.each(receipt.cargos,function(indice,detail){
                       innrecibo += '<tr>';
                            innrecibo += '<td class="font-w600 text-success">'+detail.cargo+'</td>';
                            innrecibo += '<td char="font-w600">';
                            innrecibo += '<span class="badge badge-success">'+detail.cantidad+'</span>';
                            innrecibo += '</td>';
							innrecibo += '<td>'+detail.monto+'</td>';
							innrecibo += '<td>';
								if(detail.mora_aplicada){
									innrecibo += detail.monto_mora;
								}
							innrecibo += '</td>';
                            innrecibo += '<td style="width:20%; color: '+(receipt.estado == 1 ? "green" : "red")+'">'+(detail.subtotal)+'</td>';
                       innrecibo += '</tr>';    
                    });
                  innrecibo += '<tr>';
                    innrecibo += '<td colspan="4"></td>';
                    innrecibo += '<td><h3 style="color: '+(receipt.estado == 1 ? "green" : "red")+'">'+(receipt.total)+'</h3></td>';
                  innrecibo += '</tr>';
                innrecibo += '</tbody>';
                
                $('#table-report-receipt').append(innrecibo);
            });
            App.initHelper('table-tools');   
        }
	}

	
	$('#btn-clean-filter').on('click',function(){
		cleanFilters();
	})
	
	function cleanFilters(){
		$('.js-datepicker').val(dateTodayFormatDmYGuion);
		$('#receipt-report-ciclo').val("0").trigger("change");
		$('#receipt-report-nivel').val("0").trigger("change");
		$('#receipt-report-grado').html('<option value="0">TODOS</option>').trigger("change");
		$('#receipt-report-student').html('<option value="0">TODOS</option>').trigger("change");
		$('#receipt-report-receiver').val("0").trigger("change");
		$('#table-report-receipt tbody').html("");
	}

	function disableBtn(){
		$('#btn-clean-filter').attr("disabled","");
		$('#btn-export-report-excel').attr("disabled","");
		$('#btn-export-report-pdf').attr("disabled","");
	}

	function enableBtn(){
		$('#btn-clean-filter').removeAttr("disabled");
		$('#btn-export-report-excel').removeAttr("disabled");
		$('#btn-export-report-pdf').removeAttr("disabled");
	}



	$('#btn-export-report-excel').on('click',function(){
		window.location.href = "reporte/cobros-export-excel?"+$('#frm-data-report-payments').serialize();
	})

	$('#btn-export-report-pdf').on('click',function(e){
		var urlreporte = "reporte/cobros-export-pdf?"+$('#frm-data-report-payments').serialize();
		window.open(urlreporte,'_blank');
	})
	
	function showBtnExport(receipts){
		if(receipts > 0){
			$('#btn-export-report-excel').removeAttr("disabled");
			$('#btn-export-report-pdf').removeAttr("disabled");
		}else{

			$('#btn-export-report-excel').removeAttr("disabled");
			$('#btn-export-report-pdf').removeAttr("disabled");

			$('#btn-export-report-excel').attr("disabled","");
			$('#btn-export-report-pdf').attr("disabled","");
		}
	}

});