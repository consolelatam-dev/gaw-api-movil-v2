<div class="content bg-gray-lighter">
	<div class="row items-push">
		<div class="col-sm-7">
			<h1 class="page-heading">
				Consolidado de pagos por grado <small>Reportes.</small>
			</h1>
		</div>
		<div class="col-sm-5 text-right hidden-xs">
			<ol class="breadcrumb push-10-t">
				<li>Consolidado de pagos por grado</li>
				<li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
			</ol>
		</div>
	</div>
</div>
<div class="content">
	<div class="block block-themed" id="consolidado-block">
		<div class="block-header bg-flat-dark">
			<ul class="block-options">
				<li>
					<button type="button" onclick="App.blocks('#consolidado-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
				</li>
			</ul>
			<h3 class="block-title text-center">Consolidado de pagos por grado</h3>
		</div>
		<div class="block-content">
			<a class="block">
				<div class="block-content">
					<h2 class="text-center font-w300 push-20">Reporte Consolidados</h2>
					<div class="row">
						<div class="col-sm-8">
							<form id="consolidado-formulariodatosconsultareportes">
								<div class="block block-bordered" id="consolidado-Block-filtros-reportes">
									<div class="block-header">
										<ul class="block-options">
											<li>
												<button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#consolidado-Block-filtros-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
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
														<div class="block-title text-center">Por Ciclos y niveles</div>
													</div>
													<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select id="consolidado-reportefiltroporciclo" class="form-control" style="width:100%;" name="ciclo">
																		
																	</select>
																	<label for="fecha_nacimiento">Ciclo</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select id="consolidado-reportefiltropornivel" class="form-control" style="width:100%;" name="nivel">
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
																	</select>
																	<label for="nivel">Nivel</label>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center">Por grados</div>
													</div>
													<div class="block-content">	
														<div class="row">
															<div class="form-group col-sm-12">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;" id="consolidado-reportefiltroporgrado" name="grado">
																		<option value="0">Todos</option>
																	</select>
																	<label for="grado">Grado</label>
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
														<div class="block-title text-center">Campos reporte </div>
													</div>
													<div class="block-content">
														<div class="form-inline">
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_fecha_inscripcion" value="1" id="activo_edit"><span></span>Fec. Inscripción
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_nombre" value="1" checked=""><span></span> Nombre
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_fecha_nacimiento" value="1"><span></span> Fec. Nac
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_edad" value="1"><span></span> Edad
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_sexo" value="1" id="activo_edit"><span></span> Sexo
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_seccion" value="1"><span></span> Sec.
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_telefono" value="1"><span></span> Tel.
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_encargado" value="1"><span></span> Encargado
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="check_direccion" value="1"><span></span> Direc.
																</label>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center">Pagos reporte </div>
													</div>
													<div class="block-content">
														<div class="form-inline" id="pagos-reporte">
															
														</div>
													</div>
												</div>
											</div>
										</div>
										<br>	
									</div>    	 							
								</div>
							</form>	
						</div>
						<div class="col-sm-12 col-lg-4 col-md-6">
							<div class="row">
									<div class="col-sm-12 col-lg-12 col-md-12">
									<div class="block block-bordered" id="consolidado-Block-acciones-reportes">
										<div class="block block-header">
											<ul class="block-options">
												<li>
													<button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#consolidado-Block-acciones-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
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
															<button class="col-md-12 col-lg-12 col-sm-12 btn-primary " style="height:54px; margin-top:-20px; width:100%;" data-loading-text="Consultando reporte.." id="consolidado-BotonConsultarReporte">
																<i class="pull-right fa fa-search fa-2x text-white"></i>
																<h3>Consultar</h3>
															</button>
														</div>
													</div>
												</div>
												<br>
												<div class="row">
													<div class="col-md-12 col-lg-12 col-sm-12">
														<button class="col-md-12 col-lg-12 col-sm-12 btn-warning" style="height:54px;width:100%;" id="consolidado-BotonBorrardatosconsulta">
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
									<div class="block block-bordered" id="consolidado-Block-exportacion-reportes">
										<div class="block block-header">
											<ul class="block-options">
												<li>
													<button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#consolidado-Block-exportacion-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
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
															<button class="col-md-12 col-lg-12 col-sm-12 btn-success btn " style="height:54px; margin-top:-20px; width:100%;" id="consolidado-Botonexportarreporteexcel">
																<i class="pull-right fa fa-file-excel-o fa-2x text-white"></i>
																<h3>Excel</h3>
															</button>
														</div>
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
		</div>
	</div>
</div>
<script type="text/javascript" src="{{asset('app/js/reportes/pagos/consolidado_pagos.js')}}"></script>
	      