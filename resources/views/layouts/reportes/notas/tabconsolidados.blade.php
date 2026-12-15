<a class="block">
    <div class="block-content">
	 	<div class="row">
			<div class="col-sm-8">
				<form id="consolidado-formulariodatosconsultareportes">
					<div class="block block-bordered" id="consolidado-Block-filtros-reportes">
						<div id="session-data-reportesnotasordenadosporcursos"
							data-reportesnotasordenadosporcursos="{{ session('PARAMETROS')['REPORTES_NOTAS_ORDENADOS_POR_CURSOS'] }}"
							data-decimalesreportenotas="{{ session('PARAMETROS')['DECIMALES_REPORTE_NOTAS'] }}"
							style="display: none;">
						</div>
						<div class="block-header">
							<ul class="block-options">
			                    <li>
			                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#consolidado-Block-filtros-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
			                    </li>
		                    </ul>
							<div class="block-title text-center">
								Filtros
							</div>
							@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
								<div class="block-content">
									<i class="fa fa-warning text-danger"></i> 
									<strong>
										Campos marcados con asterisco son obligatorios <span class="text-danger">*</span>
									</strong>
								</div>
							@endif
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
														<label for="fecha_nacimiento">Ciclo
															@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
																<span class="text-danger">*</span>
															@endif
														</label>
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
															<option value="11">Diversificado Jornada Doble</option>
															@if ($usaMagisterioBilingue)
															<option value="12">Magisterio Bilingüe Jornada Doble</option>
															@endif
														</select>
														<label for="nivel">Nivel
															@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
																<span class="text-danger">*</span>
															@endif
														</label>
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
													<label for="grado">Grado
														@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
															<span class="text-danger">*</span>
														@endif
													</label>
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
											<div class="block-title text-center">Por Notas</div>
										</div>
										<div class="block-content">	
											<div class="row">
												<div class="form-group col-sm-12">
													<div class="form-material form-material-success">
														<select id="consolidado-reportefiltropornota" class="form-control" style="width:100%;" name="notas[]" multiple="">
															<option value="nota1" selected="">Nota 1</option>
															<option value="nota2">Nota 2</option>
															<option value="nota3">Nota 3</option>
															<option value="nota4">Nota 4</option>
														</select>
														<label for="notas">Notas</label>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="block block-bordered">
										<div class="block-header">
											<div class="block-title text-center">Semestre <small>(valido para grados por madurez)</small></div>
										</div>
										<div class="block-content">	
											<div class="row">
												<div class="form-group col-sm-12">
													<div class="form-material form-material-success">
														<select class="form-control" style="width:100%;" id="consolidado-resportefiltrosemestre" name="semestre">
															<option value="1">Primer Semestre</option>
															<option value="2">Segundo Semestre</option>
														</select>
														<label for="fecha_nacimiento">Estudiante</label>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>	
							</div>
							@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
								<div class="row">
									<div class="col-xs-12">
										<div class="block block-bordered block-themed">
											<div class="block-header bg-flat-dark">
												<h2 class="block-title text-center">Cursos asignados al grado</h2>
											</div>
											<div class="block-content">
												<p>
													<small style="font-weight: bold;">Selecciona y arrastra los cursos para ordenarlos segun tu preferencia. El orden en el que se visualizan los cursos en este apartado determinara el orden en el que se muestren en los reportes</small>
												</p>
												<input type="text" class="form-control mb-20" placeholder="Busque un curso" id="input-buscar-cursos-asignados-grado">
												<ul class="list-group" id="listado-cursos-asignados-grado"></ul>
											</div>
										</div>
									</div>
								</div>
							@endif
							<div class="row">
								<div id="PaginacionConsolidados"></div>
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
									<div class="row">
										<div class="col-md-12 col-lg-12 col-sm-12">
											<button class="col-md-12 col-lg-12 col-sm-12 btn btn-danger" style="height:54px;width:100%;" id="consolidado-Botonexportarreportepdf" >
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

<table class="js-table-sections table table-hover" id="consolidado-tabla-reportes">
	<thead class="table-bordered">
		<tr class="info">
			<th class="text-center columnagradostablareportes">Docificación de cursos</th>
		</tr>
		<tr class="info">
			<th></th>
			<th class="columnagradostablareportes">Grado</th>
		</tr>
	</thead>
</table>	      