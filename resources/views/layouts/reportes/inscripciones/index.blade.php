<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Inscripciones <small>Reportes.</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Inscripciones</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
	    <div class="block block-themed" id="ciclos-block">
	        <div class="block-header bg-flat-dark">
	            <ul class="block-options">
	                <li>
	                    <button type="button" onclick="App.blocks('#ciclos-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
	                </li>
	            </ul>
	            <h3 class="block-title text-center">Inscripciones</h3>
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
							                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#Block-filtros-reportes-asistencias', 'content_toggle');"><i class="si si-arrow-up"></i></button>
							                    </li>
						                    </ul>
											<div class="block-title text-center">
												Filtros
											</div>
										</div>
										<div class="block-content">
											<div class="row">
												<div class="col-sm-6">
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por Fecha</div>
														</div>
														<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-5">
																<div class="form-material form-material-success">
																	<input class="js-datepicker form-control" type="text" id="fecha_inicio" name="fecha_inicio" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" readonly="">
																	<label for="fecha_nacimiento">Fecha inicio</label>
																</div>
															</div>
															<div class="form-group col-sm-5">
																<div class="form-material form-material-success">
																	<input class="js-datepicker form-control" type="text" id="fecha_fin" name="fecha_fin" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" readonly="">
																	<label for="fecha_nacimiento">Fecha fin</label>
																</div>
															</div>
														</div>
														</div>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por Ciclos y niveles</div>
														</div>
														<div class="block-content">	
															<div class="row">
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select id="reporteinscripcionesfiltroporciclo" class="form-control" style="width:100%;" name="ciclo">
																			
																		</select>
																		<label for="fecha_nacimiento">Ciclo</label>
																	</div>
																</div>
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select id="reporteinscripcionesfiltropornivel" class="form-control" style="width:100%;" name="nivel">
																			<option value="0">Todos</option>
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
																			<option value="11">Diversificado Jornada Doble</option>
																			@if ($usaMagisterioBilingue)
																			<option value="12">Magisterio Bilingüe Jornada Doble</option>
																			@endif
																		</select>
																		<label for="nivel">Nivel</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-sm-6">
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por grados</div>
														</div>
														<div class="block-content">	
															<div class="row">
																<div class="form-group col-sm-12">
																	<div class="form-material form-material-success">
																		<select class="form-control" style="width:100%;" id="reporteinscripcionesfiltroporgrado" name="grado">
																			<option value="0">Todos</option>
																		</select>
																		<label for="grado">Grado</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center">Por Usuarios</div>
													</div>
													<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;" id="reporteinscripcionesfiltrosporestudiantes" name="idestudiante">
																		<option value="0">Todos</option>
																	</select>
																	<label for="fecha_nacimiento">Estudiante</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;" id="reporteinscripcionesfiltroporinscribio" name="inscribio">
																		<option value="0">Todos</option>
																	</select>
																	<label for="fecha_nacimiento">Usuario</label>
																</div>
															</div>
														</div>
													</div>
												</div>
												</div>
											</div>
											<div class="row">
												<div class="col-sm-6">
													<div class="block block-bordered">
														<div class="block-header">
															<div class="block-title text-center">Por grados</div>
														</div>
														<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;" id="reporteinscripcionesporestado" name="estado">
																		<option value="0">Todos</option>
																		<option value="1">Activo</option>
																		<option value="2">De baja</option>
																		<option value="3">Expulsado</option>
																	</select>
																	<label for="estado">Estado</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;" id="reporteinscripcioenspores_becado" name="es_becado">
																		<option value="0">No</option>
																		<option value="1">Si</option>
																	</select>
																	<label for="es_becado">Becados</label>
																</div>
															</div>
														</div>
														</div>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="block block-bordered block-themed">
														<div class="block-header bg-primary">
															<div class="block-title text-center">Orden</div>
														</div>
														<div class="block-content">
															<div class="row">
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select class="form-control" style="width:100%;" id="" name="filtroreporte">
																			<option value="1">Estudiante</option>
																			<option value="2">Carnet</option>
																			<option value="3">Fecha inscripción</option>
																			<option value="4">Edad</option>
																		</select>
																		<label for="filtroreporte">Campos Filtro</label>
																	</div>
																</div>
																<div class="form-group col-sm-6">
																	<div class="form-material form-material-success">
																		<select class="form-control" style="width:100%" id="reporteinscripconesfiltroorden" name="ordenfiltro">
																			<option value="1">Ascendente <i class="fa fa-arrow-up"></i></option>
																			<option value="2">Descendente <i class="fa fa-arrow-down"></i></option>
																		</select>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-sm-12">
													<div id="PaginacionEventos"></div>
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
															<button class="col-md-12 col-lg-12 col-sm-12 btn-success btn " style="height:54px; margin-top:-20px; width:100%;" id="Botonexportarreporteinscripcionessexcel">
																<i class="pull-right fa fa-file-excel-o fa-2x text-white"></i>
																<h3>Excel</h3>
															</button>
														</div>
													</div>
													</div>
													<br>
													<div class="row">
													<div class="col-md-12 col-lg-12 col-sm-12">
														<button class="col-md-12 col-lg-12 col-sm-12 btn btn-danger" style="height:54px;width:100%;" id="Botonexportarreporteinscripcionespdf" >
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

				<table class="js-table-sections table table-hover" id="tabla-reportes-inscripciones">
					<thead class="table-bordered">
						<tr class="info">
							<th class="text-center" colspan="10">Reporte de inscripciones</th>
						</tr>
						<tr class="info">
							<th>No.</th>
							<th>Carnet</th>
							<th>Estudiante</th>
							<th>Edad Estudiante</th>
							<th>Encargado</th>
							<th>Grado</th>
							<th>Inscribio</th>
							<th>Es becado</th>
							<th>Estado</th>
						</tr>
					</thead>
					<tbody>
						
					</tbody>
				</table>	        	
	        </div>
	    </div>
</div>

<script type="text/javascript" src="{{asset('app/js/reportes/inscripciones.js')}}"></script>
