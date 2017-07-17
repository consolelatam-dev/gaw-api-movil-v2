$(document).ready(function(){
	$('#consolidado-reportefiltropornivel').select2();
	
	TotalRegistrosEnTablaReporte = 0;
	generandoreporteconsulta = false;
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


	//CalcularTotalDeregistrosEnConsulta();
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


	$('#consolidado-BotonConsultarReporte').on('click',function(){
		var json = {ciclo: $('#consolidado-reportefiltroporciclo').val() , nivel : $('#consolidado-reportefiltropornivel').val(), grado : $('#consolidado-reportefiltroporgrado').val(), notas : $('#consolidado-reportefiltropornota').val()}
		ConsultarReportes(json);
	});

	function ConsultarReportes(datos)
	{

		if(!generandoreporteconsulta)
		{
			//$('#consolidado-tabla-reportes tbody').html("");
			generandoreporteconsulta = true;
			var botonloading = $("#consolidado-BotonConsultarReporte").button("loading");
			//$('#consolidado-BotonBorrardatosconsulta').attr("disabled","");
			//$('#consolidado-Botonexportarreporteexcel').attr("disabled","");
			//$('#consolidado-Botonexportarreportepdf').attr("disabled","");
			$.getJSON('graficas/graficacuadrodehonor', datos,function(result) {
				if(result.result){
					$.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});		
					DibujarGrafica(result.records);
				}else{
					$.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
				}

				generandoreporteconsulta = false;
				botonloading.button("reset");
				$('#consolidado-BotonBorrardatosconsulta').removeAttr("disabled");
				//$('#consolidado-Botonexportarreporteexcel').removeAttr("disabled");
				//$('#consolidado-Botonexportarreportepdf').removeAttr("disabled");

				//CalcularTotalDeregistrosEnConsulta();
			});
		}
		else{
			 $.notify({icon: "fa fa-times" , message : "Informacion : Aun se esta procesando el reporte.."},{type: "info", z_index: 10000, delay: 5000});   
		}
		
	}


	function DibujarGrafica(datos){
				var nodes = [];
				var edges = [];



				$.each(datos,function(index,value){
					var cont=0;
					nodes.push({id:value.id,label:value.nombre,shapes:'box',color : "#7BE141" });
					$.each(value.alumnos,function(indice,valor){
						cont++;
						if(indice == 0){

						nodes.push({id:valor.id,label:cont+") "+valor.promedio+" "+valor.nombre, color :'yellow' });
						}else{

						nodes.push({id:valor.id,label:cont+") "+valor.promedio+" "+valor.nombre, });
						}
						edges.push({from:value.id, to:valor.id});
					})
				})
				var nodes_dt = new vis.DataSet(nodes);
				var edges_dt = new vis.DataSet(edges);

			    var container = document.getElementById('grafica-cuadro-de-honor');
			    var data = {
			        nodes: nodes_dt,
			        edges: edges_dt
			    };
			    var options = {
			    	physics:{
			           stabilization: true,
			           //enabled : false,
			           // solver : "repulsion"
			       },
			       layout : {
			       	randomSeed : 2
			       }
			    };

			    var network = new vis.Network(container, data, options);
			    network.on( 'click', function(properties) {
				    console.log(properties)
				    //var ids = properties.nodes;
				});
	}

	$('#graficacuadrodehonor-imprimir-grafica').on('click',function(){
		html2canvas($('#grafica-cuadro-de-honor'), 
        {
          onrendered: function(canvas) {
            var imagen = canvas.toDataURL()
            var ventana = window.open('','imprimir grafica ');		           	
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


	/*var grados = [{
		nombre : "Primero Basico",
		alumnos :[{
			nombre:"andres"
		},{
			nombre :"Julio"
		},{
			nombre : "Alexander"
		}]
	},{
		nombre:"Bachiller en computación",
		alumnos : [{
			nombre : "Santiago"
		},{
			nombre : "Alejandro" 
		}]
	}]*/
	
	/*$.getJSON('graficas/graficacuadrodehonor', {ciclo: '3eg1285g8476'},function(result) {
			if(result.result){
				var nodes = [];
				var edges = [];
				$.each(result.records,function(index,value){
					nod++;
					nodes.push({id:value.id,label:value.nombre,shapes:'box',color : "#7BE141"});
					$.each(value.alumnos,function(indice,valor){
						nodes.push({id:valor.id,label:valor.nombre});
						edges.push({from:value.id, to:valor.id});
					})
				})

			    var container = document.getElementById('grafica-cuadro-de-honor');
			    var data = {
			        nodes: nodes,
			        edges: edges
			    };
			    var options = {
			    	physics:{
			           stabilization: true,
			       },
			       layout : {
			       	randomSeed : 2
			       }
			    };

			    var network = new vis.Network(container, data, options);

			}else{

			}
	});*/

});