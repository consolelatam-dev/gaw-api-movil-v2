$(document).ready(function(){
	//alert("FSC");

	ConsultarCiclosActivos();
	function ConsultarCiclosActivos()
	{
		$('#idciclogrado').html("");
		$.getJSON("crud/ciclos",function(result){
			if(result.result)
			{
				$(result.records)
				{
					var opt = '';
					$.each(result.records,function(i,v){
						opt += '<option value='+v.id+'>'+v.ciclo+'</option>';
					});
					$('#idciclogrado').html(opt);
				}
			}
		})
	}

	//input-buscar-estudiante
	$('#input-buscar-estudiante').focus();
	$('#form-busqueda-estudiante').on('submit',function(e){
		e.preventDefault();
		$('#tabla-alumnos-solvencia tbody').html("");
		$.get("ws/web/buscarestudiantessolventes",{
			idciclogrado : $('#idciclogrado').val(),
			nombreestudiante : $('#input-buscar-estudiante').val(),
			messolvencia : $('#messolvencia').val()
		},function(result){
			InnerHtmlEstudiantes(result.records);
		});
	})

	var InnerHtmlEstudiantes = function(data){
		console.log(data)
		if(data.length > 0){
			var innerhtml = "";
			var cont = 0;
			$.each(data,function(index,value){
				console.log(value)
				++cont;
				innerhtml +=  '<tr class='+(!value.esta_solvente ? "danger":"")+'>';
                   innerhtml += '<td style="width:5%;">'+cont+'</td>';
                    innerhtml += '<td style="width:10%;">'+value.carnet+'</td>';
                    innerhtml += '<td style="width:20%;">'+value.estudiante.nombre_completo+'</td>';
                    innerhtml += '<td style="width:30%;">'+value.grado.nombre+'</td>';
                    innerhtml += '<td style="width:10%;">';
                        innerhtml += '<span class="label '+ (!value.esta_solvente ? "label-danger" : "label-success")+'">'+(!value.esta_solvente ? "Insolvente" : "Solvente")+'</span>';
                    innerhtml += '</td>';
                    innerhtml += '<td style="width:50%;">';
                        innerhtml += '<div class="btn-group btn-lg">';
                        	innerhtml += '<button class="btn-lg  btn-success btn-imprimir-boletasolvencia" type="button" data-datosalumno=\''+(JSON.stringify(value).replace(/\\'/g,"'"))+'\'><i class="si si-printer"></i></button>';
                        	innerhtml += '<button class="btn-lg  btn-info btn-imprimir-verificarpagos" type="button" data-datosalumno=\''+(JSON.stringify(value).replace(/\\'/g,"'"))+'\'><i class="si si-notebook"></i></button>';
                        innerhtml += '</div>';
                    innerhtml += '</td>';
                innerhtml += '</tr>';
 			})
			$('#tabla-alumnos-solvencia tbody').html(innerhtml);
		}
	}

	$('#tabla-alumnos-solvencia tbody').on('click','.btn-imprimir-boletasolvencia',function(){
		var datosalumno = $(this).data('datosalumno') //JSON.parse($(this).data('datosalumno'));
		$("#boleta-solvencia-nombre").text(datosalumno.estudiante.nombre_completo);
		$("#boleta-solvencia-carnet").text(datosalumno.carnet);
		$('#modal-imprimir-boletasolvencia').modal("show");
	});

	$('#Boton-imprimir-boleta-solvencia').on('click',function(){
		html2canvas($('#contenido-imprimir-boleta-solvencia'), 
	    {
	      onrendered: function(canvas) {
	        var imagen = canvas.toDataURL()
	        var ventana = window.open('','imprimirboletasolvencia');		           	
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

	$('#tabla-alumnos-solvencia tbody').on('click','.btn-imprimir-verificarpagos',function(){
		$('#mensualidadespagadasyporpagar').html("");
		var pagos = $(this).data('datosalumno').pagos;
		var inn = "";
		$.each(pagos,function(index,value){
			if(value.estado == 1)
				inn += '<li><i class="fa fa-check"></i>'+value.descripcion+'</li>';
			else
				inn += '<li><i class="fa fa-remove"></i>'+value.descripcion+'</li>';
		});

		$('#mensualidadespagadasyporpagar').html(inn);
		$('#modal-imprimir-mesespendientes').modal("show");
	})
	$('#Boton-imprimir-boleta-mensualidades').on('click',function(){
		html2canvas($('#contenido-imprimir-boleta-mensualidades'), 
	    {
	      onrendered: function(canvas) {
	        var imagen = canvas.toDataURL()
	        var ventana = window.open('','imprimirboletamensualidades');		           	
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

	//contenido-imprimir-boleta-mensualidades


});
