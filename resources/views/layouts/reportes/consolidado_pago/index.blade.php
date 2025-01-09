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
	<div class="block block-themed" id="block-consolidado">
		<div class="block-header bg-flat-dark">
			<ul class="block-options">
				<li>
					<button type="button" onclick="App.blocks('#block-consolidado', 'fullscreen_toggle');"
						data-toggle="block-option" data-action="fullscreen_toggle"><i
							class="si si-size-fullscreen"></i></button>
				</li>
			</ul>
			<h3 class="block-title text-center">Consolidado de pagos por grado</h3>
		</div>
		<div class="block-content">
			<a class="block">
				<div class="block-content">
					<h2 class="text-center font-w300 push-20">Reporte de pagos por grado</h2>
					<div class="row">
						<div class="col-sm-8">
							<form id="frm-consolidado">
								<div class="block block-bordered" id="block-consolidado-filtro">
									<div class="block-header">
										<ul class="block-options">
											<li>
												<button type="button" data-toggle="block-option"
													data-action="content_toggle"
													onclick="App.blocks('#block-consolidado-filtro', 'content_toggle');"><i
														class="si si-arrow-up"></i></button>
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
														<div class="block-title text-center">Ciclo y nivel</div>
													</div>
													<div class="block-content">
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select id="ciclo" class="form-control"
																		style="width:100%;" name="ciclo">

																	</select>
																	<label for="ciclo">Ciclo</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select id="nivel" class="form-control"
																		style="width:100%;" name="nivel">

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
														<div class="block-title text-center">Grado</div>
													</div>
													<div class="block-content">
														<div class="row">
															<div class="form-group col-sm-12">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;"
																		id="grado" name="grado">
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
														<div class="block-title text-center"> Datos del estudiante</div>
													</div>
													<div class="block-content">
														<div class="form-block">
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="fecha_inscripcion"
																		value="1"><span></span>Fecha de Inscripción
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="nombre" value="1"
																		checked=""><span></span> Nombre
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="fecha_nacimiento"
																		value="1"><span></span> Fecha de Nacimiento
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="edad"
																		value="1"><span></span> Edad
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="sexo"
																		value="1"><span></span> Genero
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="seccion"
																		value="1"><span></span> Sección
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="telefono"
																		value="1"><span></span> Teléfono
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="encargado"
																		value="1"><span></span> Encargado
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="telefono_encargado"
																		value="1"><span></span> Teléfono encargado
																</label>
															</div>
															<div class="form-group">
																<label class="css-input css-checkbox css-checkbox-info">
																	<input type="checkbox" name="direccion"
																		value="1"><span></span> Dirección
																</label>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center"> Pagos asignados </div>
													</div>
													<div class="block-content">
														<div class="form-block" id="pagos-asignados">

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
									<div class="block block-bordered" id="block-acciones">
										<div class="block block-header">
											<ul class="block-options">
												<li>
													<button type="button" data-toggle="block-option"
														data-action="content_toggle"
														onclick="App.blocks('#block-acciones', 'content_toggle');"><i
															class="si si-arrow-up"></i></button>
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
														<button class="col-md-12 col-lg-12 col-sm-12 btn-primary "
															style="height:54px; margin-top:-20px; width:100%;"
															data-loading-text="Consultando reporte.."
															id="btn-consultar">
															<i class="pull-right fa fa-search fa-2x text-white"></i>
															<h3>Consultar</h3>
														</button>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-md-12 col-lg-12 col-sm-12">
													<div class="form-group">
														<button class="col-md-12 col-lg-12 col-sm-12 btn-success btn "
															style="height:54px; margin-top: 20px; margin-bottom: 20px; width:100%;"
															id="btn-export-excel">
															<i
																class="pull-right fa fa-file-excel-o fa-2x text-white"></i>
															<h3>Excel</h3>
														</button>
													</div>
												</div>
											</div>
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