$(document).ready(function() {

	paginatornumeroseleccionado = 1;

	tipodeusuariobuscar = '';


    //acciones estudiante...
    uuiEditarEstudiante = '';
    guardandoestudiante = false;
    editandoestudiante = false;

    //acciones padre de familia

    uuiEditarEncargado = '';
    editandoencargado = false;


    //guardando seguimiento

    guardandoseguimiento = false;


    $('[data-toggle="tabs"] a, .js-tabs a').click(function(e){
	    e.preventDefault();
	
		switch($(this).data('action')){
	    	case 'solicitudespendientes':
	    		solicitudesPendientes();
				$(this).tab('show');		
	    	break;
	    	case 'solicitudesreenviadas':
	    		solicitudesReenviadas();
				$(this).tab('show');
	    	break;
	    	case 'solicitudesasignadas':
	    		solicitudesAsignadas();
				$(this).tab('show');
	    	break;
	    }
	});



	sesionesActivasDelSistema();
    function sesionesActivasDelSistema(){
        if(sessionStorage.getItem("datosdefaltadarseguimiento")){
            idseguimientoactivo = JSON.parse(sessionStorage.getItem("datosdefaltadarseguimiento")).idseguimiento;
            datosfaltadarseguimiento = JSON.parse(sessionStorage.getItem("datosdefaltadarseguimiento"));
        }else{
            idseguimientoactivo = 0;
            datosfaltadarseguimiento = {};
        }
    }
    SesionesActivasContenidos();
    function SesionesActivasContenidos(){
        if (sessionStorage.getItem("contenidoactivosolicituescredencial")){
           $('#content-index,#content-asignarusuario').hide();
           
            var jsonobtenido = JSON.parse(sessionStorage.getItem("contenidoactivosolicituescredencial"));
            var contenido = jsonobtenido.contenido;
            var datos = $.parseJSON(jsonobtenido.datos);

            switch(contenido)
            {
                case '#content-index':
                  solicitudesPendientes();
                break;
                case '#content-asignarusuario':
				  //AgregarInformacionFalta(datos.datos);
				  AgregarInformacionSeguimiento(datos.datos);
                break; 
                default :
            		solicitudesPendientes();
            }
        }
        else
        {
            solicitudesPendientes();    
        }
    }
    
    function AgregarContenidoASessionStorageSolicitudCredencial(contenido,datos)
    {
		
		$('#content-index,#content-asignarusuario').hide();
        sessionStorage.removeItem("contenidoactivosolicituescredencial");
        var jsoncontenido = {
            contenido : contenido,
            datos : datos
        }

        sessionStorage.setItem("contenidoactivosolicituescredencial",JSON.stringify(jsoncontenido));
        $(contenido).show();     
    }


    /*Dar seguimeinto a solicitud */

		//solicitudesPendientes();
		function solicitudesPendientes(){
				designtable  = '#solicitudes_credencial-table';
		        ajax = "paginate/getsolicitudescredencial?estado=1";
		        ordering = false;
		        columns = [
		            //{ data: 'rownum', name: 'rownum', class: "text-center"},
		            { data: 'codigo_solicitud', name: 'codigo_solicitud', class: "font-w600"},
		            { data: 'nombre_completo', name: 'nombre_completo', class: "font-w600" },
		            { data: 'tipo_usuario', name: 'tipo_usuario', class: "font-w600" },
		            { data: 'email', name: 'email', class: "font-w600" },
		            { data: 'telefonos', name: 'telefonos', class: "font-w600" },
		            { data: 'identificacion', name: 'identificacion', class: 'font-w600'},
		            { data: 'action', name: 'action', class: "text-center font-w600", orderable: false, searchable: false }
		        ];
		        $.getScript("assets/js/pages/base_tables_datatables.js",function(){
	        		AgregarContenidoASessionStorageSolicitudCredencial("#content-index",JSON.stringify({datos: "_"}))
		        });
		        setTimeout(function(){
		        console.log($('#solicitudes_credencial-table tbody tr').length);
		        $('#cantidad_pendiente').text($('#solicitudes_credencial-table tbody tr').length);
		        },2000)
		}

		function solicitudesReenviadas(){
				designtable  = '#solicitudes-reenviados-table';
		        ajax = "paginate/getsolicitudescredencial?estado=3";
		        ordering = false;
		        columns = [
		            //{ data: 'rownum', name: 'rownum', class: "text-center"},
		            { data: 'codigo_solicitud', name: 'codigo_solicitud', class: "font-w600"},
		            { data: 'nombre_completo', name: 'nombre_completo', class: "font-w600" },
		            { data: 'tipo_usuario', name: 'tipo_usuario', class: "font-w600" },
		            { data: 'email', name: 'email', class: "font-w600" },
		            { data: 'telefonos', name: 'telefonos', class: "font-w600" },
		            { data: 'identificacion', name: 'identificacion', class: 'font-w600'},
		            { data: 'usuarioresolvio', name: 'usuarioresolvio', class: 'font-w600'},
		            { data: 'action', name: 'action', class: "text-center font-w600", orderable: false, searchable: false }
		        ];
		        $.getScript("assets/js/pages/base_tables_datatables.js",function(){
	        		AgregarContenidoASessionStorageSolicitudCredencial("#content-index",JSON.stringify({datos: "_"}))
		        });
		}
		function solicitudesAsignadas(){
				designtable  = '#solicitudes-reenviados-table';
		        ajax = "paginate/getsolicitudescredencial?estado=5";
		        ordering = false;
		        columns = [
		            //{ data: 'rownum', name: 'rownum', class: "text-center"},
		            { data: 'codigo_solicitud', name: 'codigo_solicitud', class: "font-w600"},
		            { data: 'nombre_completo', name: 'nombre_completo', class: "font-w600" },
		            { data: 'tipo_usuario', name: 'tipo_usuario', class: "font-w600" },
		            { data: 'email', name: 'email', class: "font-w600" },
		            { data: 'telefonos', name: 'telefonos', class: "font-w600" },
		            { data: 'identificacion', name: 'identificacion', class: 'font-w600'},
		            { data: 'usuarioresolvio', name: 'usuarioresolvio', class: 'font-w600'},
		            { data: 'usuarioasignado', name: 'usuarioasignado', class: 'font-w600'},
		            { data: 'action', name: 'action', class: "text-center font-w600", orderable: false, searchable: false }
		        ];
		        $.getScript("assets/js/pages/base_tables_datatables.js",function(){
	        		AgregarContenidoASessionStorageSolicitudCredencial("#content-index",JSON.stringify({datos: "_"}))
		        });
		}


		$('.boton-regresar-index-solicitudes').on('click',function(){

			idfaltaactivadarseguimiento = '';
			datosfaltadarseguimiento = {}
			sessionStorage.removeItem("datosdefaltadarseguimiento");
			solicitudesPendientes();

		});

		$('#solicitudes_credencial-table,#solicitudes-reenviados-table').on('click','.btn-dar_seguimiento',function(){
			var idfalta = $(this).data('idregistro');
			$.getJSON("crud/solicitudcredenciales/"+idfalta,function(result){
				if(result.result){
					if(sessionStorage.getItem("datosdefaltadarseguimiento")){
                    	sessionStorage.removeItem("datosdefaltadarseguimiento");
                	}
                	sessionStorage.setItem("datosdefaltadarseguimiento", JSON.stringify({idseguimiento:idfalta,datosseguimiento:result.records}));
                	sesionesActivasDelSistema();
					AgregarInformacionSeguimiento(result.records);
				}
			})
		})

		function AgregarInformacionSeguimiento(datos){
			$('#paginate-usuarios').html("");
			$('#tabla-usuarios-coincidencia tbody').html("");
			$.getJSON('ws/web/buscarcoincidenciasdeusuariosporcredenciales/'+idseguimientoactivo, function(result) {
            	  if(result.result){
            	  		DibujarTablaUsuarios(result.records);
            	  }else{
					$('#paginate-usuarios').html("");
					$('#tabla-usuarios-coincidencia tbody').html("");
            	    $.notify({icon: "fa fa-check" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
            	  }
            });
            var tipousuario = ((datos.tipousuario == 1) ? "Estudiante" : "Encargado");

            tipodeusuariobuscar = datos.tipousuario;
            $('#codigo_solicitud').text(datos.codigo_solicitud);
			$('#tipo_usuario').text(tipousuario);
			$('#nombre').text(datos.first_name+" "+datos.last_name);
			$('#identificacion').text(datos.identificacion);
			$('#email').text(datos.email);
			$('#telefonos').html(showPhones(datos.phones));
			$('#fecha_nacimiento').text(datos.fecha_nacimiento);
			$('#comentario_usuario').text(datos.comentario_usuario);
			$('#comentrio_admin').text(datos.comentario_admin);
			AgregarContenidoASessionStorageSolicitudCredencial("#content-asignarusuario",JSON.stringify({datos: datos}))
		}

		function DibujarTablaUsuarios(datos){
			$('#paginate-usuarios').html("");
			$('#tabla-usuarios-coincidencia tbody').html("");

			$('#paginate-usuarios').bootpag({
				total: datos.last_page,
		        page: datos.current_page,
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
		            buscarUsuarios();
		             //ConsultarHistorialSesiones();
		             //ConsultarReportes($('#notasalumnosbimestres-formulariodatosconsultareportes').serialize());
		             $('#paginate-usuarios').off('page');    
		        }); 
				
				var row = '';
				$.each(datos.data,function(index, el){
					var botonesEditar= '<a class="btn btn-info push-5-r push-10 btn-editar-usuario" title="Editar usuario" data-idregistro='+el.idhash+'><i class="fa fa-pencil"></i></a>';
						botonVerDatos = '<a class="btn btn-warning push-5-r push-10 btn-ver-usuario"  title="Ver información usuario" data-idregistro='+el.idhash+'><i class="fa fa-eye"></i></a>';
						botonAsignarUsuario = '<a class="btn btn-success push-5-r push-10 btn-asignar-solicitud-usuario" title="Asignar a este usuario" data-nombreusuario="'+el.nombre_completo+'"  data-idregistro='+el.idhash+'><i class="fa fa-check"></i></a>';

					row += '<tr>'+
								'<td>'+(++index)+'</td>'+
								'<td>'+(el.nombre_completo)+'</td>'+
								'<td>'+(el.email)+'</td>'+
								'<td>'+(showPhones(el.phones))+'</td>'+
								'<td>'+(el.carnet)+'</td>'+
								'<td>'+botonesEditar+ botonVerDatos + botonAsignarUsuario+'</td>'+
						    '</tr>';
				});
				$('#tabla-usuarios-coincidencia tbody').html(row);
			}



			$('#form-busqueda-estudiante').on('submit',function(e){
				e.preventDefault();
				//confirm("Eesta seguro de asignar a esta solicitud este Usuario , se aconseja llamar o ponerse en contacto con la persona  para evitar robo de identidad");
				buscarUsuarios();
			})

			function buscarUsuarios(){
				$.getJSON("ws/web/buscarestudiantesxfiltrosparasolicitarcredenciales?page="+paginatornumeroseleccionado+"&tipousuario="+tipodeusuariobuscar+"&"+$('#form-busqueda-estudiante').serialize(),function(result){
					if(result.result){
						paginatornumeroseleccionado = 1;
						DibujarTablaUsuarios(result.records);
					}else{
						$('#paginate-usuarios').html("");
						$('#tabla-usuarios-coincidencia tbody').html("");
						$.notify({icon: "fa fa-times" , message : result.message},{type: "danger", z_index: 10000, delay: 5000});	
					}
				});
			}

			$('#tabla-usuarios-coincidencia tbody').on('click','.btn-editar-usuario',function(e){
				if(tipodeusuariobuscar == 1){
					uuiEditarEstudiante =  $(this).data("idregistro");
			        $("#form-edit-estudiante")[0].reset();
			        $("#form-edit-estudiante").validate().resetForm();
			        $("#form-edit-estudiante").find('div').removeClass('has-error');
			        $('#form-edit-estudiante #user_id_edit').val("").trigger("change");
			        
			        genericAjax("GET", "ws/web/student/"+uuiEditarEstudiante, false, function(result){
			        	if(result.result)
			            {
			                jQuery.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
			                $("#modal-edit-estudiante").modal('show');
			                $.each(result.records, function(index, el) {
			                    $("#form-edit-estudiante #"+index+"_edit").val(el);
			                });

			                
			                $('#municipio_id_edit_estudiante').val(result.records.municipio_id).trigger("change");

			                result.records.encargado != null ? $('#form-edit-estudiante #user_id_edit').val(result.records.encargado.id).trigger("change") :$('#form-edit-estudiante #user_id_edit').val("").trigger("change") ;
			                result.records.genero == 1 ? $('#masculino_edit').prop("checked",true) : $('#femenino_edit').prop("checked",true);
			            }
			            else
			            {
			                jQuery.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			            }
			        });
			        e.preventDefault();
				}else{
			        uuiEditarEncargado = $(this).data('idregistro');
			        $("#form-edit-encargado")[0].reset();
			        $("#form-edit-encargado").validate().resetForm();
			        $("#form-edit-encargado").find('div').removeClass('has-error');

			        genericAjax("GET", "crud/users/"+uuiEditarEncargado, false, function(result){
			            if(result.result)
			            {
			                $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
			                $("#modal-edit-encargado").modal('show');
			                $.each(result.records, function(index, el) {
			                    $("#form-edit-encargado #"+index+"_edit").val(el);
			                });
			                

			                $('#municipio_id_edit').val(result.records.municipio_id).trigger("change");
			                if(result.records.genero == 0)
			                    $("#form-edit-encargado #femenino_edit").prop('checked', true);
			                else if(result.records.genero == 1)
			                    $("#form-edit-encargado #masculino_edit").prop('checked', true);
			            }
			            else
			            {
			                $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
			            }
			        });
			        e.preventDefault();
				}
			})

			$('#form-edit-estudiante').on('submit', editarDatosEstudiante);
			function editarDatosEstudiante(e)
			{
				e.preventDefault();
		        if(!editandoestudiante){
		            $('#modal-edit-estudiante #btn-editar').button("loading");
		            editandoestudiante = true;
		            genericAjax($(this).attr("method") ,$(this).attr("action")+"/"+uuiEditarEstudiante,$(this).serialize() ,function(result)
		            {
		                if(result.result)
		                {
		                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		                    $("#modal-edit-estudiante").modal("hide");
		                    //ConsultarDatosEstudiante(idregistroinscripcion);
		                }else{
		                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});   
		                }  

		                $('#modal-edit-estudiante #btn-editar').button("reset");
		                editandoestudiante = false; 
		            });
		        }else{
		            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});   
		        }
			}


			$('#form-edit-encargado').on('submit', editarDatosEncargado);
			function editarDatosEncargado(e){

		        if(!editandoencargado){
		            e.preventDefault();
		            $('#modal-edit-encargado #btn-editar').button("loading");
		            editandoencargado = true;

		            genericAjax($(this).attr("method") , $(this).attr("action")+"/"+uuiEditarEncargado,$(this).serialize() ,function(result)
		            {
		                if(result.result)
		                {
		                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		                    $("#modal-edit-encargado").modal("hide");
		                   // ConsultarDatosEstudiante(idregistroinscripcion);
		                }
		                else
		                {
		                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});
		                }
		                $('#modal-edit-encargado #btn-editar').button("reset");
		                editandoencargado = false;
		            });

		        }else{
		            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});   
		        }
			}


			$('#tabla-usuarios-coincidencia tbody').on('click','.btn-ver-usuario',function(){
				console.log($(this).data('idregistro'))
				$.getJSON("ws/web/consultarinformacionusuariocompleto/"+$(this).data('idregistro'),function(result){
					if(result.result){
						console.log(result);
						$('#informacion-nombre-usuario').text("");
						$('#informacion-edad-usuario').text("");
						$('#informacion-direccion-usuario').text("");
						$('#informacion-email-usuario').text("");
						$('#informacion-telefonos-usuario').html("");

						$('#informacion-nombre-encargado').text("");
						$('#informacion-edad-encargado').text("");
						$('#informacion-direccion-encargado').text("");
						$('#informacion-email-encargado').text("");
						$('#informacion-telefonos-encargado').html("");

						$('#contendio-encargado').hide();
						$('#tabla-hijos-encargado , #tabla-historial-estudiante').hide();
						$('#tabla-hijos-encargado tbody , #tabla-historial-estudiante tbody').html("");



						$('#informacion-nombre-usuario').text(result.records.nombre);
						$('#informacion-edad-usuario').text(result.records.edad);
						$('#informacion-direccion-usuario').text(result.records.direccion);
						$('#informacion-email-usuario').text(result.records.email);
						$('#informacion-telefonos-usuario').html(showPhones(result.records.phones));
						if(!($.isEmptyObject(result.records.encargado))){
							$('#contendio-encargado').show();
							var encargado = result.records.encargado;
							$('#informacion-nombre-encargado').text(encargado.nombre);
							$('#informacion-edad-encargado').text(encargado.edad);
							$('#informacion-direccion-encargado').text(encargado.direccion);
							$('#informacion-email-encargado').text(encargado.email);
							$('#informacion-telefonos-encargado').html(showPhones(encargado.phones));
						}

						if(result.records.fichas.length > 0){
							var contents = "";
							$.each(result.records.fichas,function(index,value){
								contents += "<tr>"+
													"<td>"+(++index)+"</td>"+
													"<td>"+(value.grado)+"</td>"+
											  "</tr>";	
							})
							$("#tabla-historial-estudiante tbody").html(contents);
							$('#tabla-historial-estudiante').show();
						}

						if(result.records.hijos.length > 0){
							var contents = "";
							$.each(result.records.hijos,function(index,value){
								contents += "<tr>"+
												"<td>"+(++index)+"</td>"+
												"<td>"+(value.nombre)+"</td>"+
												"<td>"+(value.edad)+"</td>"+
												"<td>"+(value.email)+"</td>"+
												"<td>"+(showPhones(value.phones))+"</td>"+
										    "</tr>";
							});

							$('#tabla-hijos-encargado tbody').html(contents);
							$('#tabla-hijos-encargado').show();
						}
						$('#modal-ver-informacioncompleta-usuario').modal("show");
					}else{
						console.log(result.message);
					}
				})
			});
			$('#tabla-usuarios-coincidencia tbody').on('click','.btn-asignar-solicitud-usuario',function(){
				$('#idusuarioasignar').val($(this).data('idregistro'));
				var nombreusuario = $(this).data('nombreusuario');
				$('#modal-asignar-usuario-solicitud #nombreusuario').text(nombreusuario);
				$('#modal-asignar-usuario-solicitud').modal("show");
			});


			$('#modal-transaccion-cuenta #form-transaccion-cuenta').on('submit',function(e){
				e.preventDefault();
				console.log("esta pasando")
				//e.preventDefault();
				/*$.getJSON('ws/web/consultarprocesosolicitudxemail', $(this).serialize(), function(result) {
					console.log(result);
				});*/
			})


			$('#form-asignar-usuario-solicitud').on('submit',function(e){
				e.preventDefault();
				if(!guardandoseguimiento){
		            $('#modal-asignar-usuario-solicitud #boton-resolver-solicitud').button("loading");
		            guardandoseguimiento = true;
		            genericAjax($(this).attr("method") ,$(this).attr("action"),$(this).serialize()+"&idsolicitud="+idseguimientoactivo,function(result)
		            {
		                if(result.result)
		                {
		                	solicitudesPendientes();
		                    $.notify({icon: "fa fa-check" , message: result.message},{type: "success", z_index: 10000, delay: 5000});
		                }else{
		                    $.notify({icon: "fa fa-times" , message: result.message},{type: "danger", z_index: 10000, delay: 5000});   
		                }  

		                $('#modal-asignar-usuario-solicitud').modal("hide");
		                $('#modal-asignar-usuario-solicitud #boton-resolver-solicitud').button("reset");
		                guardandoseguimiento = false; 
		            });
		        }else{
		            $.notify({icon: "fa fa-info" , message: "Espere . Hay una petición procesandose."},{type: "info", z_index: 10000, delay: 5000});   
		        }


			})

	/* fin dar seguimiento a solicitud*/

});