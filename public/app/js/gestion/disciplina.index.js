$(document).ready(function(){
	
    App.initHelpers('magnific-popup');
	$('.js-wizard-simple').bootstrapWizard({
            'tabClass': '',
            'firstSelector': '.wizard-first',
            'previousSelector': '.wizard-prev',
            'nextSelector': '.wizard-next',
            'lastSelector': '.wizard-last',
            'onTabShow': function($tab, $navigation, $index) {
				var $total      = $navigation.find('li').length;
				var $current    = $index + 1;
				var $percent    = ($current/$total) * 100;
	            var $wizard     = $navigation.parents('.block');
	            var $progress   = $wizard.find('.wizard-progress > .progress-bar');
	            var $btnPrev    = $wizard.find('.wizard-prev');
	            var $btnNext    = $wizard.find('.wizard-next');
	            var $btnFinish  = $wizard.find('.wizard-finish');

				if ($progress) {
	                    $progress.css({ width: $percent + '%' });
	            }

				if($current >= $total){
		                    $btnNext.hide();
		                    $btnFinish.show();
				} else {
		                    $btnNext.show();
		                    $btnFinish.hide();
		             
				}
            }
    });
    
	$('[data-toggle="tabs"] a, .js-tabs a').click(function(e){
	    e.preventDefault();

		switch($(this).data('action')){
	    	case 'sancionespendientes':
	    		FaltasPendientes();
				$(this).tab('show');		
	    	break;
	    	case 'sancionesresueltas':
	    		FaltasResueltas();
				$(this).tab('show');
	    	break;
	    	case 'sancionesanuladas':
	    		FaltasAnuladas();
				$(this).tab('show');
	    	break;
	    	case 'sancionesreincidentes':
				$(this).tab('show');
	    	break;
	    }
	});


	$.getJSON("crud/ciclos",function(result){
        $('#id_ciclo').html("");
        if(result.result)
        {
            var optciclo = '<option></option>';
            result.records.forEach(function(valor){
                 optciclo += '<option value='+valor.id+'>'+valor.ciclo+'</option>';
            });
            $('#id_ciclo').html(optciclo);
        }
    },$('#id_ciclo').select2());

    $('#id_ciclo').on('change',function(){
        var id = $(this).val();
        genericAjax("POST", "ws/web/cambiarciclosesiondisciplina/"+id, false, function(result){
            if(result.result)
            {
                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000}); 
                window.location.reload();
            }
            else
            {
                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            }
    	});
    });

	
	listadodesancionesasignadasalafalta = [];
	dandoseguimientoafalta = false;
	

	sesionesActivasDelSistema();
    function sesionesActivasDelSistema(){
        if(sessionStorage.getItem("datosdefaltadarseguimiento")){
            idfaltaactivadarseguimiento = JSON.parse(sessionStorage.getItem("datosdefaltadarseguimiento")).idsancion;
            datosfaltadarseguimiento = JSON.parse(sessionStorage.getItem("datosdefaltadarseguimiento"));
        }else{
            idfaltaactivadarseguimiento = 0;
            datosfaltadarseguimiento = {};
        }
    }
    SesionesActivasContenidos();
    function SesionesActivasContenidos(){
        if (sessionStorage.getItem("contenidoactivodisciplina")){
           $('#content-index,#content-asignarfalta,#content-boletadedisciplina').hide();
           
            var jsonobtenido = JSON.parse(sessionStorage.getItem("contenidoactivodisciplina"));
            var contenido = jsonobtenido.contenido;
            var datos = $.parseJSON(jsonobtenido.datos);

            switch(contenido)
            {
                case '#content-index':
                  FaltasPendientes();
                break;
                case '#content-asignarfalta':
				  AgregarInformacionFalta(datos.datos);
                break;
                case '#content-boletadedisciplina':
               	 AgregarBoletaInfraccion(datos.datos);
                break; 
                default :
            		FaltasPendientes();
            }
        }
        else
        {
            FaltasPendientes();    
        }
    }
    
    function AgregarContenidoASessionStorageDisciplina(contenido,datos)
    {
		
		$('#content-index,#content-asignarfalta,#content-boletadedisciplina').hide();
        sessionStorage.removeItem("contenidoactivodisciplina");
        var jsoncontenido = {
            contenido : contenido,
            datos : datos
        }

        sessionStorage.setItem("contenidoactivodisciplina",JSON.stringify(jsoncontenido));
        $(contenido).show();     
    }
	


	/*nueva falta*/
	    $('#Boton-abrir-modal-crearfaltas').on('click',function(){
	    	$('#ficha_inscripcion_id_crear_falta').html("");
	    	$.get("ws/web/fichasinscripcionesporciclodisciplina",function(result){
	    		if(result.result){
					var opt = "";
						$.each(result.records,function(index,value){
							opt += '<option value='+value.ficha_id+'>'+value.carnet+"  |  "+value.estudiante+'</option>';
						});

					$('#ficha_inscripcion_id_crear_falta').html(opt).select2();
	    		}
	    	});
	    	$("#modal-add-falta").modal("show");
	    })
		totalarchivossubidos = 0;
		$('#subirArchivosDetalles').on('change',function(){
			var archivos = $(this)[0].files;
			if(totalarchivossubidos <2){
				$.each(archivos,function(index,value){
					if(totalarchivossubidos <2 ){
						++totalarchivossubidos;
						var nombrefoto = $(this)[0].name;
						var reader = new FileReader();
			           reader.onload = (function(theFile) {
			               return function(e) {
			               	   var img = e.target.result;
			               		var contenthtml = '<div id="imgfil'+nombrefoto+'">'+
			               				'<div class="col-sm-6 col-md-6 col-lg-6 animated fadeIn">'+
		                                    '<div class="img-container fx-img-rotate-r">'+
		                                        '<img class="img-responsive" src="'+img+'" alt="" >'+
		                                        '<div class="img-options">'+
		                                            '<div class="img-options-content">'+
		                                                '<h3 class="font-w400 text-white push-5">'+nombrefoto+'</h3>'+
		                                                '<h4 class="h6 font-w400 text-white-op push-15"></h4>'+
		                                                '<a class="btn btn-sm btn-default botonverimagen" href="'+img+'">'+
		                                                    '<i class="fa fa-search-plus"></i> Ver'+
		                                                '</a>'+
		                                                '<div class="btn-group btn-group-sm">'+
		                                                    '<a class="btn btn-default botoneleiminar " href="javascript:void(0)" data-id="'+nombrefoto+'"><i class="fa fa-times"></i> Eliminar</a>'+
		                                                '</div>'+
		                                            '</div>'+
		                                        '</div>'+
		                                    '</div>'+
		                                '</div>'+
		                                '</div>';
		                                $('#GaleriaDeFotos').append(contenthtml);
			               };
			           })($(this)[0]);
			 
			           reader.readAsDataURL($(this)[0]);
					}
				});

			}else{
				$.notify({icon: "fa fa-check" , message: "Ya no puede subir mas archivos supero el limite(2) "},{type: "info", z_index: 10000, delay: 5000});
			}

			//$('#subirArchivosDetalles').of('change',function(){});
		});
		$('#GaleriaDeFotos').on('click','.botoneleiminar',function(){
			var id = $(this).data('id');
			
			if(confirm("Esta seguro que desea eliminar la imagen")){
				var img = 'imgfil'+id;
				document.getElementById(img).remove();
			}
		})
		$('#GaleriaDeFotos').on('click','.botonverimagen',function(e){
			e.preventDefault();
			window.open($(this).attr("href"));
		});

	    $('#form-add-falta').on('submit',guardar);
	    function guardar(e)
	    {
	        e.preventDefault();
	        var form = new FormData($(this)[0]);    
	        
	        $.ajax({ 
	            url: $(this).attr("action"),
	            data: form,
	            processData: false,
	            contentType: false,
	            type: $(this).attr("method"),
	            success: function(result){
	                if(result.result){
	                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
	                    $("#modal-add-falta").modal("hide");
	                    $("#form-add-falta")[0].reset();
	                    $("#form-add-falta").validate().resetForm();
	                    $("#form-add-falta").find('div').removeClass('has-error');
	                    $('#sancionespendientes-table').DataTable().ajax.reload();
	                }else{
	                    $.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
	                    
	                }

	            },
	            error: function(err){
	                    console.error(err);
	            },
	            statusCode: {
	                422: function(xhr){
	                    var errors = $.parseJSON(xhr.responseText);
	                    $.each(errors, function(key, value) {
	                        jQuery.notify({icon: "fa fa-times" , title: 'Error ', message: value},{type: "danger", z_index: 10000, delay: 5000});     
	                    });
	                }
	            },
	            complete : function(xhr, status) {
	                console.log(status);
	            }
	        });
	    }
	/*fin nueva falta */
	
	function FaltasPendientes(){
			designtable  = '#sancionespendientes-table';
	        ajax = "paginate/getfaltas?estado=1";
	        ordering = false;
	        columns = [
	            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
	            { data: 'estudiante', name: 'estudiante', class: "font-w600 hidden-xs" },
	            { data: 'registro', name: 'registro', class: "hidden-xs" },
	            { data: 'descripcion', name: 'descripcion', class: "hidden-xs" },
	            { data: 'fechahora', name: 'fechahora', class: "hidden-xs" },
	            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
	        ];
	        $.getScript("assets/js/pages/base_tables_datatables.js",function(){
        		AgregarContenidoASessionStorageDisciplina("#content-index",JSON.stringify({datos: "_"}))
	        });
	}
	/* dar seguimiento falta*/

		$('#boton-regresar-index-faltas').on('click',function(){
			$('#content-asignarfalta').hide();
			idfaltaactivadarseguimiento = '';
			datosfaltadarseguimiento = {}
			sessionStorage.removeItem("datosdefaltadarseguimiento");
			FaltasPendientes();
			
		})

		$('#sancionespendientes-table').on('click','.btn-darseguimieno',function(){
			var idfalta = $(this).data('idregistro');
			showFalta(idfalta);
		})

		$('#tabla-historial-faltas').on('click','.btn-show-falta',function(){
			var idfalta = $(this).data('idregistro');
			showFalta(idfalta);
		})

		function showFalta(idfalta){
			$('#content-index').addClass("fadeOutLeft").hide();
			$('#content-asignarfalta').addClass("fadeInRight").show();
			$.getJSON("crud/faltas/"+idfalta,function(result){
				if(result.result){
					AgregarInformacionFalta(result.records);

					if(sessionStorage.getItem("datosdefaltadarseguimiento")){
                    	sessionStorage.removeItem("datosdefaltadarseguimiento");
                	}
                	sessionStorage.setItem("datosdefaltadarseguimiento", JSON.stringify({idsancion:idfalta,datossancion:result.records}));
                	sesionesActivasDelSistema();
				}
			})
		}

		function AgregarInformacionFalta(datos){
			$('#informacion-alumno-nombres').text("");
			$('#informacion-alumno-direccion').text("");	
			$('#informacion-alumno-telefono').html("");
			$('#informacion-alumno-email').text("");
			$('#informacion-encargado-nombres').text("");
			$('#informacion-encargado-direccion').text("");	
			$('#informacion-encargado-telefono').html("");
			$('#informacion-encargado-email').text("");
			$('#informacion-falta-registro').text("");
			$('#informacion-falta-descripcion').text("");
			$('#DetalleSancionFotos').html("");
			$('#sancionesdisponibles').html("");

			var estudiante = datos.informacionestudiante.estudiante;
			$('#informacion-alumno-nombres').text(estudiante.nombres);
			$('#informacion-alumno-direccion').text(estudiante.direccion);	
			$('#informacion-alumno-telefono').html(showPhones(estudiante.telefonos));
			$('#informacion-alumno-email').text(estudiante.email);

			var encargado = datos.informacionestudiante.encargado;
			$('#informacion-encargado-nombres').text(encargado.nombres);
			$('#informacion-encargado-direccion').text(encargado.direccion);	
			$('#informacion-encargado-telefono').html(showPhones(encargado.telefonos));
			$('#informacion-encargado-email').text(encargado.email);

			var fouls = datos.informacionestudiante.historialfaltas;
                
			if(fouls.length > 0){
				var tr_foul = '';
				$.each(fouls, function(index,value){
					tr_foul += '<tr>';
						tr_foul += '<td style="width: 50%;">' + value.foul + '</td>';
						tr_foul += '<td style="width: 25%;">' + value.resolve + '</td>';
						tr_foul += '<td style="width: 20%;">' + value.status + '</td>';
						tr_foul += '<td style="width: 5%;">' + value.show + '</td>';
					tr_foul += '</tr>';
				});
				$('#tabla-historial-faltas tbody').html(tr_foul);
			} else {
				$('#tabla-historial-faltas tbody').html('<tr><td colspan="5"><h3 class="text-center">No tiene ninguna falta.</td></h3></tr>');
			}

			var informacionfalta = datos.informacionfalta;
			$('#informacion-falta-registro').text(informacionfalta.registro.nombres);
			$('#informacion-falta-descripcion').text(informacionfalta.descripcion);

			if(informacionfalta.detalles.length > 0){
				$.each(informacionfalta.detalles,function(index,value){
				 	var urlimg = 'disciplina/'+value.archivo;
					var contenthtml = '<div class="col-sm-5 col-md-5 col-lg-5 animated fadeIn">'+
		                                   '<a class="img-link img-thumb" href="'+urlimg+'">'+
		                                       '<img class="img-responsive" src="'+urlimg+'" alt="">'+
		                                   '</a>'+
		                               '</div>';


		                 $('#DetalleSancionFotos').append(contenthtml)
				})
			}
			if(datos.tiposanciones.sinasignar.length > 0){
				var lihtml = '';
				$.each(datos.tiposanciones.sinasignar,function(index,value){
					var colorstatus = '';
					switch(value.nivel){
						case 1 :
							colorstatus = "list-group-item-info";
						break;
						case 2 :
							colorstatus = "list-group-item-warning";
						break;						
						case 3:
							colorstatus = "list-group-item-danger";
						break;
					}

					lihtml += '<a class="list-group-item '+colorstatus+' infomracionsancion" href="javascript:void(0);" data-informacion=\''+(JSON.stringify(value).replace(/\\'/g,"'"))+'\' data-busqueda='+value.descripcion+'>'+value.descripcion+'</a>';
				});
				$('#sancionesdisponibles').html(lihtml);
			}
			//reporte 
			//tabla de de infracciones
			//comisión de disciplina 
			//encargado de disciplina

			AgregarContenidoASessionStorageDisciplina("#content-asignarfalta",JSON.stringify({datos: datos}))
		}
		
		$('#sancionesdisponibles').on('click','.infomracionsancion',function(){
			var informacion = $(this).data('informacion');
			$('#header-informacionsancion').removeClass("bg-info").removeClass('bg-warning').removeClass('bg-danger');
			$('.nivelmodalinformacionsancion').html("");
				
			switch(informacion.nivel){
				case 1:
					$('#header-informacionsancion').addClass("bg-info");
					$('.nivelmodalinformacionsancion').html("<span class='label label-info'>Leve</span>");		
				break;
				case 2:
					$('#header-informacionsancion').addClass("bg-warning");
					$('.nivelmodalinformacionsancion').html("<span class='label label-warning'>Medio</span>");
				break;
				case 3:
					$('#header-informacionsancion').addClass("bg-danger");
					$('.nivelmodalinformacionsancion').html("<span class='label label-danger'>Grave</span>");
				break;
			}
			$('.nombresancionmodalinformacionsancion').text(informacion.descripcion);
			$('.sancionmodalinformacion').text(informacion.sancion);

			$('#modal-add-informacionsancion').modal("show");
		});

		dragula([document.querySelector('#sancionesdisponibles'),document.querySelector('#sancionesasignadas')],{ //plugin dragula facilita el uso de drag and droop
	            isContainer: function (el) {
	                return false; 
	            },
	            moves: function (el, source, handle, sibling) {                    
	                return true;
	            },
	            accepts: function (el, target, source, sibling) {
	                return true;
	            },
	            invalid: function (el, handle) {
	                return false;
	            },
	            direction: 'vertical',            
	            copy: false,                      
	            copySortSource: false,            
	            revertOnSpill: false,              
	            removeOnSpill: false,              
	            mirrorContainer: document.body,    
	            ignoreInputTextSelection: true     
	    })
	    .on('drop',function(el,target,source,sibling){
	        var contenido = $(target).data("contenido");
	        var idsancion = $(el).data("informacion");
	        switch(contenido){
	        	case "sancionesdisponibles":
					 var nuevalista = [];
		            nuevalista = listadodesancionesasignadasalafalta.filter(function(valores){
		                return valores.id != idsancion.id;
		            });
		            listadodesancionesasignadasalafalta = nuevalista;    
	        	break;
	        	case "sancionesasignadas" :
	            	listadodesancionesasignadasalafalta.push({id:idsancion.id}); 
	        	break;
	        }
	    });

		$('#boton-resolver-falta').on('click',function(e){
			 var reincidente = ($('#es_reincidente-crear').prop("checked") ? 1 : 0)
			e.preventDefault();
			 genericAjax("POST","ws/web/resolverfalta/"+idfaltaactivadarseguimiento, 
			 {
			 		sanciones: JSON.stringify(listadodesancionesasignadasalafalta) ,
			 		resolucion: $('#resolucion-crear').val(),
			 		es_reincidente :   reincidente,
			 		estado: $('#estado-crear').val()
			 },
			 function(result){
		        if(result.result)
		        {
		            $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		        	ConsultarDatosFichaImprimir(idfaltaactivadarseguimiento);
		        }
		        else
		        {
		            $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
		        }
		    });
		})

	    $('#busquedadesancionesdisponibles').on('keyup',function(){
	        var filter = $(this).val().toUpperCase();
	        $.each($('#sancionesdisponibles  .infomracionsancion'),function(){
	            var coindicencia = $(this).data("busqueda").toUpperCase().indexOf(filter);
	            if(coindicencia > -1){
	                $(this).show();
	            }
	            else{
	                $(this).hide();
	            }
	        });
	    });

	/* fin dar seguimiento a falta*/


	/* boleta de disciplina*/
		$('.boton-regresar-index-faltas').on('click',function(){
			idfaltaactivadarseguimiento = '';
			datosfaltadarseguimiento = {}
			sessionStorage.removeItem("datosdefaltadarseguimiento");
			FaltasPendientes();
			
			window.location.reload();

		})

		$('#sancionesresueltas-table,#sancionesanuladas-table').on('click','.btn-verboleta',function(){
			var idfalta = $(this).data('idregistro');
			ConsultarDatosFichaImprimir(idfalta);
		})

		$('#tabla-historial-faltas').on('click','.btn-show-boleta',function(){
			var idfalta = $(this).data('idregistro');
			ConsultarDatosFichaImprimir(idfalta);
		})

		function ConsultarDatosFichaImprimir(id){
			$.getJSON("crud/faltas/"+id,function(result){
				if(result.result){
			        $.notify({icon: "fa fa-times" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
					AgregarBoletaInfraccion(result.records);
				}else{
			        $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
				}
			})
		}


		function AgregarBoletaInfraccion(datos){
			$('#boleta-disciplina-estudiante-nombre').text("");
			$('#boleta-disciplina-estudiante-direccion').text("");
			$("#boleta-disciplina-estudiante-email").text("");
			$('#boleta-disciplina-estudiante-telefono').html("");

			$('#boleta-disciplina-informacionfalta-descripcion').text("");
			$('#boleta-disciplina-informacionfalta-registro').text("");
			
			$('#boleta-disciplina-informacionfalta-resolucion').text("");	
			$('#boleta-disciplina-informacionfalta-resolvio').text("");
			
			$('#boleta-disciplina-informacionfalta-detalles').html("");
			$('#ListaEstadosYsiesreincidente').html("");
			$('#boleta-disciplina-informacionfalta-sanciones tbody').html("");
			
			var estudiante = datos.informacionestudiante.estudiante;
			
			$('#boleta-disciplina-estudiante-nombre').text(estudiante.nombres);
			$('#boleta-disciplina-estudiante-direccion').text(estudiante.direccion);
			$("#boleta-disciplina-estudiante-email").text(estudiante.email);
			$('#boleta-disciplina-estudiante-telefono').html(showPhones(estudiante.telefonos));

			var informacionfalta = datos.informacionfalta;

			$('#boleta-disciplina-informacionfalta-descripcion').text(informacionfalta.descripcion);
			$('#boleta-disciplina-informacionfalta-registro').text(informacionfalta.registro.nombres);
			$('#boleta-disciplina-informacionfalta-resolucion').text(informacionfalta.resolucion);	
			$('#boleta-disciplina-informacionfalta-resolvio').text(informacionfalta.resolvio.nombres);

			if(datos.informacionfalta.detalles.length > 0){
				var inner = '';
				$.each(datos.informacionfalta.detalles,function(index,value){
					var urlimg = 'disciplina/'+value.archivo;
					inner += '<img src="'+urlimg+'" width="150" height="150">';
				});
				$('#boleta-disciplina-informacionfalta-detalles').html(inner);
			}

			if(datos.tiposanciones.asignadas.length > 0){
				var inner = '';
				var cont = 1;
				$.each(datos.tiposanciones.asignadas,function(index,value){
					var nivel = '';
					switch(value.nivel){
						case 1 :
							nivel = "<label class='label label-info'>Leve</label>";
						break;
						case 2 :
							nivel = "<label class='label label-warning'>Medio</label>";
						break;						
						case 3:
							nivel = "<label class='label label-danger'>Grave</label>";
						break;
					}

					inner += '<tr>';
						inner += '<td>'+(cont++)+'</td>';
						inner += '<td>'+value.descripcion+'</td>';
						inner += '<td>'+value.sancion+'</td>';
						inner += '<td>'+nivel+'</td>';
					inner += '</tr>';
				})
				$('#boleta-disciplina-informacionfalta-sanciones tbody').html(inner);
			}
			
			var listaestadoyreincidente = '';
			if(datos.informacionfalta.es_reincidente == 1){
				listaestadoyreincidente += '<li><i class="fa fa-check"></i> Es reincidente</li>';
			}
			if(datos.informacionfalta.estado == 2){
				listaestadoyreincidente += '<li><i class="fa fa-check"></i>La falta fue resuelta</li>';
			}else if(datos.informacionfalta.estado == 3){
				listaestadoyreincidente += '<li><i class="fa fa-check"></i><del>La falta fue anulada</del></li>'
			}

			$('#ListaEstadosYsiesreincidente').html(listaestadoyreincidente);

			AgregarContenidoASessionStorageDisciplina("#content-boletadedisciplina",JSON.stringify({datos: datos}))
		}


		$('#Boton-imprimir-boletadisciplina').on('click',function(){
		 	html2canvas($('#Contenido-impresion-boletadisciplina'), 
	        {
	          onrendered: function(canvas) {
	            var imagen = canvas.toDataURL()
	            var ventana = window.open('','imprimirinscripcion');		           	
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

	/* fin boleta*/





	function FaltasResueltas(){
		designtable  = '#sancionesresueltas-table';
        ajax = "paginate/getfaltas?estado=2";
	    ordering = false;
        columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'estudiante', name: 'estudiante', class: "font-w600 hidden-xs" },
            { data: 'registro', name: 'registro', class: "hidden-xs" },
            { data: 'descripcion', name: 'descripcion', class: "hidden-xs" },
            { data: 'resolucion', name: 'resolucion' , class : "hidden-xs"},
            { data : 'resolvio' , name : 'resolvio' , class : 'hidden-xs'},
            { data: 'fechahora', name: 'fechahora', class: "hidden-xs" },
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ];
        $.getScript("assets/js/pages/base_tables_datatables.js",function(){});
	}


	function FaltasAnuladas(){
		designtable  = '#sancionesanuladas-table';
        ajax = "paginate/getfaltas?estado=3";
	    ordering = false;
        columns = [
            { data: 'rownum', name: 'rownum', class: "text-center hidden-xs"},
            { data: 'estudiante', name: 'estudiante', class: "font-w600 hidden-xs" },
            { data: 'registro', name: 'registro', class: "hidden-xs" },
            { data: 'descripcion', name: 'descripcion', class: "hidden-xs" },
            { data: 'resolucion', name: 'resolucion' , class : "hidden-xs"},
            { data : 'resolvio' , name : 'resolvio' , class : 'hidden-xs'},
            { data: 'fechahora', name: 'fechahora', class: "hidden-xs" },
            { data: 'action', name: 'action', class: "text-center hidden-xs", orderable: false, searchable: false }
        ];
        $.getScript("assets/js/pages/base_tables_datatables.js",function(){});	
	}


});