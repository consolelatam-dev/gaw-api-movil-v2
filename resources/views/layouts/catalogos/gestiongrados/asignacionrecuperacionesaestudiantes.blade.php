 <div class="block-content" id="content-asignacionrecuperacionesaestudiantes" hidden="">
    		<div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                      <button class="btn btn-md btn-info" type="button" id="boton-regresargradosdelciclo"><i class="fa fa-list-ul"> Grados</i></button>
                  </div>
                </div>
            </div>
    		<div class="block block-bordered">
				<div class="block-header">
					<h2 class="block-title text-center">Recuperaciones del grado <span id="recuperaciones-nombreciclogrado"></span> Curso <span id="recuperaciones-nombredocentecurso"></span> </h2>
				</div>
				<div class="block-content">
					<!--<div class="row">
						<div class="col-sm-offset-10">
							<div class="btn-group">
								<button class="btn btn-success" id="boton-formatoexcelrecuperaciones">
									<i class="fa fa-file-excel-o fa-2x"></i>
								</button>
							</div>
						</div>
					</div>-->
					<div id="Contenido-recuperaciones-nota">
							<table class="table table-hover table-bordered" id="Table-recuperaciones-alumnos">
								<thead>
									<tr>
										<th colspan="5">
											<div class="remove-margin-t has-feedback remove-margin-b">
												<input class="form-control" type="text" id="buscarestudiante" name="buscarestudiante" placeholder="Buscar estudiante..">
											</div>
										</th>
									</tr>
									<tr>
										<th>No.</th>
										<th>Estudiante</th>
										<th>Asignar recuperación</th>
										<th>Ver cursos perdidos</th>
										<th>Finalizar recuperación</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
					</div>
				</div>
			</div>
    </div>