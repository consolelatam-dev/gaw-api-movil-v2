<div class="block-content" id="content-assign-notas-recuperacion" hidden="">
	<div class="row items-push">
		<div class="form-group col-sm-12 col-md-3 col-lg-3">
			<div class="btn-group">
				<button class="btn btn-md btn-info btn-content-grado" type="button"><i class="fa fa-list-ul">
						Grado</i></button>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-6">
			<div class="form-group">
				<div class="form-material success-material">
					<select class="form-control" name="lst-docente-cursos-recuperacion" id="lst-docente-cursos-recuperacion" style="width:100%;">
					</select>
					<label for="lst-docente-cursos-recuperacion">Cambiar curso</label>
				</div>
			</div>
		</div>
		<div class="col-sm-6">
			<small>Catedratico</small>
			<h2 class="block-title" id="teacher-name">José Peréz León</h2>
		</div>
	</div>
	<div class="block block-bordered">
		<div class="block-header">
			<h2 class="block-title text-center">Recuperaciones de <span id="nombre-grado"></span> Curso <span
					id="notas-curso"></span> </h2>
		</div>
		<div class="block-content">
			<div class="alert alert-info">
				<strong><i class="fa fa-info-circle fa-lg"></i></strong> El sistema se basa en información proporcionada
				por administración de acuerdo al minímo de cursos a perder . Puede ver los cursos perdidos por cada
				estudiante dando click en el botón rojo, solo podra visualizar el nombre, si necesita mas información
				sobre los demás cursos puede solicitar información en dirección, administración o secretaría.
				<br><strong>Guardar no cierra:</strong> puede corregir las notas hasta que presione Cerrar.
				<h1 id="cursos-min-perder-grado"></h1><small> cursos tiene permitido perder el estudiante.</small>
			</div>
			<div id="content-tabla-nota-recuperaciones">
				<div class="table-responsive">
					<table class="table table-hover table-bordered" id="table-recuperaciones-alumnos">
						<thead></thead>
						<tbody></tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-show-courses-reproach-student" role="dialog" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="block block-themed block-transparent remove-margin-b">
				<div class="block-header  bg-warning">
					<ul class="block-options">
						<li>
							<button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
						</li>
					</ul>
					<h3 class="block-title text-center">Cursos perdidos del estudiante: <span id="student"></span></h3>
				</div>
				<div class="block-content block-content-full block-content-narrow">
					<table class="table table-striped" id="table-show-courses-reproach-student">
						<thead>
							<tr>
								<th>#</th>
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