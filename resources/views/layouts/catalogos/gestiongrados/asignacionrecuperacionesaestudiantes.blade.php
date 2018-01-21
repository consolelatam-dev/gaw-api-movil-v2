 <div class="block-content" id="content-asignacionrecuperacionesaestudiantes" hidden="">
    		<div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                      <button class="btn btn-md btn-info boton-regresargradosdelciclo" type="button"><i class="fa fa-list-ul"> Grados</i></button>
                  </div>
                </div>
            </div>
    		<div class="block block-bordered">
				<div class="block-header">
					<h2 class="block-title text-center">Recuperaciones del grado <span id="recuperaciones-nombreciclogrado"></span> Curso <span id="recuperaciones-nombredocentecurso"></span> </h2>
				</div>
				<div class="block-content">
					<!--<div class="alert alert-info">
						<strong><i class="fa fa-info"></i> Información:</strong> El sistema se basa en información proporcionada en dirección para decidir que alumno perdio el grado , con un minímo  de cursos a perder . Puede ver los cursos perdidos dando click en el botón rojo, solo podra visualizar el nombre , mas no el promedio , si necesita mas información sobre los demás cursos puede solicitarlo en Dirección , integrantes de administración o secretaría.
					</div>-->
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
						<div class="table-responsive">	
							<table class="table table-hover table-bordered" id="Table-recuperaciones-alumnos">
								<thead>
									<tr>
										<th colspan="5">
											<div class="remove-margin-t has-feedback remove-margin-b">
												<input class="form-control" type="text" id="buscarestudianteentabla" name="buscarestudiante" placeholder="Buscar estudiante..">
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
    </div>

    <div class="modal fade" id="modal-ver-cursos-perdidos" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header  bg-danger" id="modal-ver-cursos-perdidos-cabecera">
                        <ul class="block-options">
                            <li>
                                <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                            </li>
                        </ul>
                        <h3 class="block-title text-center">Cursos perdidos del estudiante </h3>
                    </div>
                    <div class="block-content block-content-full block-content-narrow">
                        <table class="table table-striped" id="Tabla-ver-cursos-perdidos">
                        	<thead>
                        		<tr>
                        			<th>No.</th>
                        			<th>Curso</th>
                        		</tr>
                        	</thead>
                        	<tbody>
                        	</tbody>
                        </table>
                    </div>                   
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    </div>
                 </div>
            </div>
        </div>
    </div>