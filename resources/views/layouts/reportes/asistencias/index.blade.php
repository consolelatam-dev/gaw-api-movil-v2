<!--<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Asistencias <small>Reportes.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Asistencias</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
-->
<div class="content">
	    <div class="block block-themed" id="ciclos-block">
	        <div class="block-header bg-flat-dark">
	            <ul class="block-options">
	                <li>
	                    <button type="button" onclick="App.blocks('#ciclos-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
	                </li>
	            </ul>
	            <h3 class="block-title text-center">Asistencias</h3>
	        </div>
	        <div class="block-content">
				<a class="block">
			        <div class="block-content">
			    	 	<div class="row">
							<div class="col-sm-8">
								<form id="formulariodatosconsultareportes">
									<div class="block block-bordered" id="Block-filtros-reportes-asistencias">
										<div class="block-header">
											<ul class="block-options">
												<li>
													<label class="css-input css-radio css-radio-success push-10-r">
														<input type="radio" name="tipo_consulta" checked="" value="1"><span></span> Estudiante
													</label>
													<label class="css-input css-radio css-radio-success push-10-r">
														<input type="radio" name="tipo_consulta" value="2"><span></span> Admin
													</label>
												</li>
												<li>
							                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#Block-filtros-reportes-asistencias', 'content_toggle');"><i class="si si-arrow-up"></i></button>
												</li>
						                    </ul>
											<div class="block-title text-center">
												Filtros 
											</div>
											<label><i class="fa fa-warning text-warning"> *Campos obligatorios</i></label>
										</div>
										<div class="block-content">
											<div class="row">
												<div class="col-sm-6" id="filtro-fechas" hidden>
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por Fecha </div>
														</div>
														<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<input class="js-datepicker form-control" type="text" id="fecha_inicio" name="fecha_inicio" data-date-format="dd/mm/yyyy" placeholder="dd/mm/yyyy" readonly="">
																	<label for="fecha_inicio">Fecha inicio *</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<input class="js-datepicker form-control" type="text" id="fecha_fin" name="fecha_fin" data-date-format="dd/mm/yyyy" placeholder="dd/mm/yyyy" readonly="">
																	<label for="fecha_fin">Fecha fin *</label>
																</div>
															</div>
														</div>
														</div>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="block block-bordered">
														<div class="block-header bg-primary">
															<div class="block-title text-center">Por Estado</div>
														</div>
														<div class="block-content">	
															<div class="row">
																<div class="form-group col-sm-12">
																	<div class="form-material form-material-success">
																		<select class="form-control" style="width:100%;" name="estado">
																			<option value="1">Entrada</option>
																			<option value="2">Salida</option>
																			<option value="3">Permisos</option>
																		</select>
																		<label for="grado">Estado *</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-sm-6" id="filtro-ciclo-nivel" hidden>
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por Ciclos y niveles</div>
														</div>
														<div class="block-content">	
															<div class="row">
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select id="reportecobrosfiltroporciclo" class="form-control" style="width:100%;" name="ciclo">
																			
																		</select>
																		<label for="reportecobrosfiltroporciclo">Ciclo *</label>
																	</div>
																</div>
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select id="reportecobrosfiltropornivel" class="form-control" style="width:100%;">
																			<option value="">Seleccione Nivel</option>
																			<option value="1">Pre Primaria</option>
																			<option value="2">Primaria</option>
																			<option value="3">Basico Matutino</option>
																			<option value="4">Basico Vespertino</option>
																			<option value="5">Diversificado Matutino</option>
																			<option value="6">Diversificado Vespertino</option>
																			<option value="7">Basico Normal Fin De Semana</option>
																			<option value="8">Diversificado Normal Fin De Semana</option>
																			<option value="9">Basico Por Madurez Fin De Semana</option>
																			<option value="10">Diversificado Por Madurez Fin De Semana</option>
																		</select>
																		<label for="nivel">Nivel *</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-sm-6" id="filtro-usuarios" hidden>
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Usuarios</div>
														</div>
														<div class="block-content">	
															<div class="row">
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		 <select id="reporteasistenciasfiltrotipousuario" class="form-control" name="tipo_usuario" style="width:100%">
																			<option value="0">Todos</option> 
																			<option value="1">Administrador</option>
																			<option value="2">Secretarias</option>
																			<option value="3">Docentes</option>
																		</select>
																		<label for="fecha_nacimiento">Tipo empleados</label>
																	</div>
																</div>
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select id="reporteasistenciasfiltroporusuarios" class="form-control" style="width:100%;" name="empleado">
																			<option value="0">Todos</option>
																		</select>
																		<label for="nivel">Empleados</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-sm-6" id="filtro-grado" hidden>
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por grados</div>
														</div>
														<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-12">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;" id="reportecobrosfiltroporgrado" name="grado">
																		<option value="">Seleccione grado</option>
																	</select>
																	<label for="grado">Grado *</label>
																</div>
															</div>
														</div>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-sm-6" id="filtro-estudiantes" hidden>
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por Usuarios</div>
														</div>
														<div class="block-content">	
															<div class="row">
																<div class="form-group col-sm-12">
																	<div class="form-material form-material-success">
																		<select class="form-control" style="width:100%;" id="resportecobrosfiltroporficha" name="ficha">
																			<option value="0">Todos</option>
																		</select>
																		<label for="fecha_nacimiento">Estudiante</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<br>
											<br>
											<br>	
										</div>    	 							
									</div>
								</form>	
							</div>
							<div class="col-sm-12 col-lg-4 col-md-6">
								<div class="row">
										<div class="col-sm-12 col-lg-12 col-md-12">
										<div class="block block-bordered" id="Block-acciones-reportes">
											<div class="block block-header">
												<ul class="block-options">
								                    <li>
								                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#Block-acciones-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
								                    </li>
							                    </ul>
												<div class="block-title text-center">
													Acciones
												</div>
											</div>
											<div class="block-content">
													<div class="row">
													<div class="col-md-12 col-lg-12 col-sm-12">
														<div class="form-group">
															<button class="col-md-12 col-lg-12 col-sm-12 btn-primary " style="height:54px; margin-top:-20px; width:100%;" data-loading-text="Consultando reporte.." id="BotonConsultarReporte">
																<i class="pull-right fa fa-search fa-2x text-white"></i>
																<h3>Consultar</h3>
															</button>
														</div>
													</div>
													</div>
													<br>
													<div class="row">
													<div class="col-md-12 col-lg-12 col-sm-12">
														<button class="col-md-12 col-lg-12 col-sm-12 btn-warning" style="height:54px;width:100%;" id="BotonBorrardatosconsulta">
															<i class="pull-right fa fa-eraser fa-2x text-white"></i>
																<h3>Borrar</h3>
														</button>
													</div>
													</div>
													<br>

											</div>
										</div>
									</div>
								</div>
								<div class="row">
										<div class="col-sm-12 col-lg-12 col-md-12">
										<div class="block block-bordered" id="Block-exportacion-reportes">
											<div class="block block-header">
												<ul class="block-options">
								                    <li>
								                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#Block-exportacion-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
								                    </li>
							                    </ul>
												<div class="block-title text-center">
													Exportación
												</div>
											</div>
											<div class="block-content">
													<div class="row">
														<div class="col-md-12 col-lg-12 col-sm-12">
															<div class="form-group">
																<button class="col-md-12 col-lg-12 col-sm-12 btn-primary btn " style="height:54px; margin-top:-20px; width:100%;" id="BotonVistaPreviaReportes">
																	<i class="pull-right fa fa-eye fa-2x text-white"></i>
																	<h3>Mostrar</h3>
																</button>
															</div>
														</div>
													</div>
													<br>
													<br>
													<div class="row">
														<div class="col-md-12 col-lg-12 col-sm-12">
															<div class="form-group">
																<button class="col-md-12 col-lg-12 col-sm-12 btn-success btn " style="height:54px; margin-top:-20px; width:100%;" id="Botonexportarreporterecibosexcel">
																	<i class="pull-right fa fa-file-excel-o fa-2x text-white"></i>
																	<h3>Excel</h3>
																</button>
															</div>
														</div>
													</div>
													<br>
													<div class="row">
														<div class="col-md-12 col-lg-12 col-sm-12">
															<button class="col-md-12 col-lg-12 col-sm-12 btn btn-danger" style="height:54px;width:100%;" id="Botonexportarreporterecibospdf" >
																<i class="pull-right fa fa-file-pdf-o fa-2x text-white"></i>
																	<h3>PDF</h3>
																	
															</button>
														</div>
													</div>
													<br>

											</div>
										</div>
									</div>
								</div>
							</div>
			    	 	</div>
			        </div>
	    		</a>	
	    		<div class="table-responsive" id="seccionVistaPreviaTabla" hidden="">
					<table class="js-table-sections table table-hover" id="tabla-reportes-asistencias">
					</table>
	    		</div>	        	
	        </div>
	    </div>
</div>

<script type="text/javascript" src="{{asset('app/js/reportes/asistencias.js')}}"></script>

<script type="text/javascript">
	$('.telefono-masked').mask('99999999');
	$('.cui-masked').mask('9999999999999');
	$('.iggs-masked').mask('9999999999999');
	App.initHelpers(['datepicker']);
	$('#municipio_id').select2();

	datos = function(){
		$.getJSON("crud/municipios",function(result){
			if(result.result)
			{
				var opt = "<option>Seleccione un municipio</option>";
				$.each(result.records,function(index,value){
					opt += "<option value="+value.id+">"+value.descripcion+"</option>";
					
				});
				$('#municipio_id').html(opt);
			}
		});
	}();

	$('#form-add-profesor').on('submit',function(e){
		e.preventDefault();
		$(this).valid();
	});

	$('#form-add-profesor').validate({
	errorClass: 'help-block text-right animated fadeInDown',
	errorElement: 'div',
	errorPlacement: function(error, e) {
		$(e).parents('.form-group .form-material').append(error);
	},
	highlight: function(e) {
		$(e).closest('.form-group').removeClass('has-error').addClass('has-error');
		$(e).closest('.help-block').remove();
	},
	success: function(e) {
		$(e).closest('.form-group').removeClass('has-error');
		$(e).closest('.help-block').remove();
	},
	rules: {
		'municipio_id': {
			required: true
		},
		'first_name': {
			required: true,
			minlength: 2,
			maxlength: 50
		},
		'last_name': {
			required: true,
			minlength: 2,
			maxlength: 50
		},
		'email': {
			required: true,
			email: true
		},
		'password': {
			required: true,
			minlength: 6,
			maxlength: 64
		},
		'password_confirmation': {
			equalTo: '#password',
			required : true,
		},
		'fecha_nacimiento': {
			required: true
		},
		'telefonos': {
			minlength: 8,
			maxlength: 16
		},
		'direccion': {
			minlength: 4,
			maxlength: 75,
			required : false,
		},
		'cui': {
			required: false,
			number: false
		},
		'no_igss': {
			number: false
		},
		'genero': {
			required: true,
			range: [0,1]
		}
	},
	messages: {
		'municipio_id': {
			required: 'El municipio es obligatorio.'
		},
		'first_name': {
			required: 'Por favor ingrese su nombre completo.',
			minlength: 'Su nombre debe tener más de 2 letras.',
			maxlength: 'Su nombre no debe tener mas de 50 letras.'
		},
		'last_name': {
			required: 'Por favor ingrese su apellido completo.',
			minlength: 'Su apellido debe tener más de 2 letras.',
			maxlength: 'Su apellido no debe tener mas de 50 letras.'
		},
		'email': {
			required: 'El correo es obligatorio',
			email: 'Por favor ingrese un correo valido.'
		},
		'password': {
			required: 'Por favor ingrese su password',
			minlength: 'Su password debe tener mas de 6 letras.',
			maxlength: 'Su password no debe tener mas de 65 letras.'
		},
		'password_confirmation': {
			minlength: 'Su password debe tener mas de 6 letras.',
			maxlength: 'Su password no debe tener mas de 65 letras.',
			equalTo: 'Su password no coincide.',
			required : 'La confirmacion del password es requerido'
		},
		'fecha_nacimiento': {
			required: 'Por favor ingrese su fecha de nacimiento'
		},
		'telefonos': {
			minlength: 'Su teléfono debe tener mas de 8 digitos.',
			maxlength: 'Su teléfono no debe tener mas de 16 digitos.'
		},
		'direccion': {
			minlength: 'Su direccion debe tener mas de 5 letras.',
			maxlength: 'Su direccion no debe tener mas de 75 letras.',
			required : 'Por favor ingrese su dirección',
		},
		'cui': {
			required: 'Por favor ingrese su número de de DPI.',
			number: 'Su DPI debe ser numerico.'
		},
		'no_igss': {
			number: 'Su número de IGSS debe ser numerico.'
		},
		'genero': {
			required: 'Por favor ingrese su genero'
		}
	}
}); 

</script>