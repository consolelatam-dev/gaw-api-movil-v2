<style type="text/css">
	.imprimir-boleta-nota{
		position: relative;
        width: 40cm;  
        height: 29.7cm; 
        margin: 0 auto; 
        color: #001028;
        background: #FFFFFF; 
        font-family: Arial, sans-serif; 
        font-size: 12px; 
        font-family: Arial;
	}

	 .imprimir-boleta-nota .header {
        padding: 10px 0;
        margin-bottom: 30px;
     }
     .imprimir-boleta-nota .footer {
          color: #5D6975;
          width: 80%;
          height: 130px;
          position: absolute;
          bottom: 0;
          padding: 10px 0;
      }

	 .imprimir-boleta-nota .logo{
	      float:  right;
	      text-align: right;
	      margin-bottom: 10px;
	  }
	  .imprimir-boleta-nota .logo img {
	      width: 90px;
	  }
	  .imprimir-boleta-nota .tablenota{
	    border-collapse: collapse;
	    border-spacing: 0;
	  }
	  .imprimir-boleta-nota .tablenota td{
	    border: black 1px solid;
	  }      

	  .imprimir-boleta-nota .tablenota th{
	    border: black 1px solid;
	  }      
	  .imprimir-boleta-nota .tablahead td{
	    padding: 5px;   
	  }
	  .imprimir-boleta-nota .tablahead th{
	    padding: 5px;   
	  }
	  .imprimir-boleta-nota .colorprimario{
	    background: #46c37b;
	  }
	  .imprimir-boleta-nota .colorsecundario{
	    background: #f3b760;
	  }
	  .imprimir-boleta-nota section{
	    display: block;
	    padding: 30px; 
	  }

</style>


<a class="block">
    <div class="block-content">
	 	<div class="row">
			<div class="col-sm-8">
				<form id="notasalumnosbimestres-formulariodatosconsultareportes">
					<div class="block block-bordered" id="notasalumnosbimestres-Block-filtros-reportes">
						<div id="session-data-reportesnotasordenadosporcursos"
							data-reportesnotasordenadosporcursos="{{ session('PARAMETROS')['REPORTES_NOTAS_ORDENADOS_POR_CURSOS'] }}"
							style="display: none;">
						</div>
						<div class="block-header">
							<ul class="block-options">
			                    <li>
			                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#notasalumnosbimestres-Block-filtros-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
			                    </li>
		                    </ul>
							<div class="block-title text-center">
								Filtros
							</div>
							@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
								<div class="block-content">
									<i class="fa fa-warning text-danger"></i> 
									<strong>Campos marcados con asterisco son obligatorios <span class="text-danger">*</span></strong>
								</div>
							@endif
						</div>
						<div class="block-content">
							<div class="row">
								<div class="col-sm-6">
									<div class="block block-bordered">
										<div class="block-header">
											<div class="block-title text-center">Ciclo y Nivel</div>
										</div>
										<div class="block-content">	
											<div class="row">
												<div class="form-group col-sm-6">
													<div class="form-material form-material-success">
														<select id="notasalumnosbimestres-reportefiltroporciclo" class="form-control" style="width:100%;" name="ciclo">
														</select>
														<label for="notasalumnosbimestres-reportefiltroporciclo">Ciclo
															@if(Session("PARAMETROS")["REPORTES_NOTAS_ORDENADOS_POR_CURSOS"] === "TRUE")
																<span class="text-danger">*</span>
															@endif
														</label>
													</div>
												</div>
												<div class="form-group col-sm-6">
													<div class="form-material form-material-success">
														<select id="notasalumnosbimestres-reportefiltropornivel" class="form-control" style="width:100%;" name="nivel">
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
														<label for="notasalumnosbimestres-reportefiltropornivel">Nivel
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
											<div class="block-title text-center">Grado</div>
										</div>
										<div class="block-content">	
										<div class="row">
											<div class="form-group col-sm-12">
												<div class="form-material form-material-success">
													<select class="form-control" style="width:100%;" id="notasalumnosbimestres-reportefiltroporgrado" name="grado">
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
											<div class="block-title text-center">Por Usuarios</div>
										</div>
										<div class="block-content">	
											<div class="row">
												<div class="form-group col-sm-12">
													<div class="form-material form-material-success">
														<select class="form-control" style="width:100%;" id="notasalumnosbimestres-resportefiltroporficha" name="ficha">
															<option value="0">Todos</option>
														</select>
														<label for="fecha_nacimiento">Estudiante</label>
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
														<select class="form-control" style="width:100%;" id="notasalumnosbimestres-resportefiltrosemestre" name="semestre">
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
												<input type="text" class="form-control mb-20" placeholder="Busque un curso" id="tabnotas-input-buscar-cursos-asignados-grado">
												<ul class="list-group" id="tabnotas-listado-cursos-asignados-grado"></ul>
											</div>
										</div>
									</div>
								</div>
							@endif
							<div class="row">
								<div id="PaginacionEventos"></div>
							</div>
						</div>    	 							
					</div>
				</form>	
			</div>
			<div class="col-sm-12 col-lg-4 col-md-6">
				<div class="row">
						<div class="col-sm-12 col-lg-12 col-md-12">
						<div class="block block-bordered" id="notasalumnosbimestres-Block-acciones-reportes">
							<div class="block block-header">
								<ul class="block-options">
				                    <li>
				                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#notasalumnosbimestres-Block-acciones-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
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
												<button class="col-md-12 col-lg-12 col-sm-12 btn-primary " style="height:54px; margin-top:-20px; width:100%;" data-loading-text="Consultando reporte.." id="notasalumnosbimestres-BotonConsultarReporte">
													<i class="pull-right fa fa-search fa-2x text-white"></i>
													<h3>Consultar</h3>
												</button>
											</div>
										</div>
									</div>
									<br>
									<div class="row">
										<div class="col-md-12 col-lg-12 col-sm-12">
											<button class="col-md-12 col-lg-12 col-sm-12 btn-warning" style="height:54px;width:100%;" id="notasalumnosbimestres-BotonBorrardatosconsulta">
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
						<div class="block block-bordered" id="notasalumnosbimestres-Block-exportacion-reportes">
							<div class="block block-header">
								<ul class="block-options">
				                    <li>
				                        <button type="button" data-toggle="block-option" data-action="content_toggle" onclick="App.blocks('#notasalumnosbimestres-Block-exportacion-reportes', 'content_toggle');"><i class="si si-arrow-up"></i></button>
				                    </li>
			                    </ul>
								<div class="block-title text-center">
									Exportación
								</div>
							</div>
							<div class="block-content">
									<!--<div class="row">
										<div class="col-md-12 col-lg-12 col-sm-12">
											<div class="form-group">
												<button class="col-md-12 col-lg-12 col-sm-12 btn-success btn " style="height:54px; margin-top:-20px; width:100%;" id="notasalumnosbimestres-Botonexportarreporteexcel">
													<i class="pull-right fa fa-file-excel-o fa-2x text-white"></i>
													<h3>Excel</h3>
												</button>
											</div>
										</div>
									</div>-->
									<div class="row">
										<div class="col-md-12 col-lg-12 col-sm-12">
											<button class="col-md-12 col-lg-12 col-sm-12 btn btn-danger" style="height:54px;width:100%;" id="notasalumnosbimestres-Botonexportarreportepdf" >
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
<div id="notasalumnosbimestres-tabla-reportes">
</div>

<!--<table class="js-table-sections table table-hover" id="notasalumnosbimestres-tabla-reportes">
	<thead class="table-bordered">
		<tr class="info">
			<th class="text-center columnagradostablareportes" colspan="6">Notas Estudiante</th>
		</tr>
		<tr class="info">
			<th></th>
			<th>Carnet</th>
			<th class="columnagradostablareportes">Estudiante</th>
			<th colspan="3">Grado</th>
		</tr>
	</thead>
</table>-->

