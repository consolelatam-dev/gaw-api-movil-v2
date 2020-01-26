<div class="content bg-gray-lighter">
	<div class="row items-push">
		<div class="col-sm-7">
			<h1 class="page-heading">
				Cobros <small>Reportes.</small>
			</h1>
		</div>
		<div class="col-sm-5 text-right hidden-xs">
			<ol class="breadcrumb push-10-t">
				<li>Cobros</li>
				<li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
			</ol>
		</div>
	</div>
</div>
<div class="content">
	<div class="block block-themed" id="receipt-block">
		<div class="block-header bg-flat-dark">
			<ul class="block-options">
				<li>
					<button type="button" onclick="App.blocks('#receipt-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
				</li>
			</ul>
			<h3 class="block-title text-center">Cobros</h3>
		</div>
		<div class="block-content">
			<a class="block">
				<div class="block-content">
					 <div class="row">
						<div class="col-sm-8">
							<form id="frm-data-report-payments">
								<div class="block block-bordered" id="block-filter-report">
									<div class="block-header">
										<ul class="block-options">
											<li>
												<button type="button" data-toggle="block-option"
													data-action="content_toggle"
													onclick="App.blocks('#block-filter-report', 'content_toggle');"><i
														class="si si-arrow-up"></i></button>
											</li>
										</ul>
										<div class="block-title text-center">
											Filtros
										</div>
										<hr/>
										<div class="row">
											<div class="col-sm-6">
												<label><i class="fa fa-warning text-warning"> *Campos obligatorios</i></label>
											</div>
											<div class="form-group col-sm-6">
												<div class="form-material form-material-success">
													<select class="form-control" style="width:100%" id="receipt-report-order" name="order">
														<option value="ASC">Ascendente <i class="fa fa-arrow-up"></i></option>
														<option value="DESC">Descendente <i class="fa fa-arrow-down"></i></option>
													</select>
													<label for="receipt-report-order">Orden</label>
												</div>
											</div>
										</div>
									</div>
									<div class="block-content">
										<div class="row">
											<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center">Rango de fechas de cobro</div>
													</div>
													<div class="block-content">
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<input class="js-datepicker form-control"
																		type="text" id="receipt-report-start-date"
																		name="start_date"
																		data-date-format="dd-mm-yyyy"
																		placeholder="dd-mm-yyyy" readonly="">
																	<label for="receipt-report-start-date">Fecha inicio *</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<input class="js-datepicker form-control"
																		type="text" id="receipt-report-end-date" name="end_date"
																		data-date-format="dd-mm-yyyy"
																		placeholder="dd-mm-yyyy" readonly="">
																	<label for="receipt-report-end-date">Fecha fin *</label>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center">Ciclo y Nivel</div>
													</div>
													<div class="block-content">
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select id="receipt-report-ciclo"
																		class="form-control" style="width:100%;"
																		name="ciclo" data-placeholder="Seleccione ciclo">
																	</select>
																	<label for="receipt-report-ciclo">Ciclo</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select id="receipt-report-nivel"
																		class="form-control" style="width:100%;" name="nivel" data-placeholder="Seleccione nivel">
																	</select>
																	<label for="receipt-report-nivel">Nivel</label>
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
														<div class="block-title text-center">Grados</div>
													</div>
													<div class="block-content">
														<div class="row">
															<div class="form-group col-sm-12">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;"
																		id="receipt-report-grado" name="grado">
																		<option value="0">TODOS</option>
																	</select>
																	<label for="receipt-report-grado">Grado</label>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<div class="block block-bordered">
													<div class="block-header">
														<div class="block-title text-center">Usuarios</div>
													</div>
													<div class="block-content">
														<div class="row">
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width:100%;"
																		id="receipt-report-student" name="student" data-placeholder="Seleccione estudiante">
																	</select>
																	<label for="receipt-report-student">Estudiante</label>
																</div>
															</div>
															<div class="form-group col-sm-6">
																<div class="form-material form-material-success">
																	<select class="form-control" style="width: 100%;"
																		id="receipt-report-receiver" name="receiver">
																		<option value="0">TODOS</option>
																	</select>
																	<label for="receipt-report-receiver">Cajero</label>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</form>
						</div>
						<div class="col-sm-12 col-lg-4 col-md-6">
							<div class="row">
								<div class="col-sm-12 col-lg-12 col-md-12">
									<div class="block block-bordered" id="block-action-report">
										<div class="block block-header">
											<ul class="block-options">
												<li>
													<button type="button" data-toggle="block-option"
														data-action="content_toggle"
														onclick="App.blocks('#block-action-report', 'content_toggle');"><i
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
															id="btn-search-data">
															<i class="pull-right fa fa-search fa-2x text-white"></i>
															<h3>Consultar</h3>
														</button>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-md-12 col-lg-12 col-sm-12">
													<button class="col-md-12 col-lg-12 col-sm-12 btn-warning"
														style="height:54px;width:100%;" id="btn-clean-filter">
														<i class="pull-right fa fa-eraser fa-2x text-white"></i>
														<h3>Limpiar</h3>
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
									<div class="block block-bordered" id="block-export-report">
										<div class="block block-header">
											<ul class="block-options">
												<li>
													<button type="button" data-toggle="block-option"
														data-action="content_toggle"
														onclick="App.blocks('#block-export-report', 'content_toggle');"><i
															class="si si-arrow-up"></i></button>
												</li>
											</ul>
											<div class="block-title text-center">
												Exportar
											</div>
										</div>
										<div class="block-content">
											<div class="row">
												<div class="col-md-12 col-lg-12 col-sm-12">
													<div class="form-group">
														<button class="col-md-12 col-lg-12 col-sm-12 btn-success btn "
															style="height:54px; margin-top:-20px; width:100%;"
															id="btn-export-report-excel">
															<i
																class="pull-right fa fa-file-excel-o fa-2x text-white"></i>
															<h3>EXCEL</h3>
														</button>
													</div>
												</div>
											</div>
											<br>
											<div class="row">
												<div class="col-md-12 col-lg-12 col-sm-12">
													<button class="col-md-12 col-lg-12 col-sm-12 btn btn-danger"
														style="height:54px;width:100%;"
														id="btn-export-report-pdf">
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

			<table class="js-table-sections table table-hover" id="table-report-receipt">
				<thead class="table-bordered">
					<tr class="info">
						<th class="text-center" colspan="5">Reporte de recibos</th>
					</tr>
					<tr class="info">
						<th></th>
						<th>No</th>
						<th>Estudiante</th>
						<th>Cajero</th>
						<th>Fecha</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript" src="{{asset('app/js/reportes/cobros.js')}}"></script>