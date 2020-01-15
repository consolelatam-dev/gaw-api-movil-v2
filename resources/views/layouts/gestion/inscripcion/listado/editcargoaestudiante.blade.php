<div class="modal fade" id="modal-edit-cargos-estudiante" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="block block-themed block-transparent remove-margin-b">
				<div class="block-header bg-primary">
					<ul class="block-options">
						<li>
							<button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
						</li>
					</ul>
					<h3 class="block-title text-center">Editar cargos de <span id="nombre-cargos-estudiante-edit"></span></h3>
				</div>
				<div class="block-content">
					<!--<button class="btn btn-success"><i class="fa fa-plus"></i></button>-->
					<form class="form-horizontal push-10-t" id="form-edit-cargos-estudiante" role="form" method="PUT" action="{{url('')}}" name="form-edit-cargos-estudiante">
						{{ csrf_field() }}
						 <table class="table table-condensed" id="table-cargos-estudiante-edit">
						 	<thead>
							 	<tr>
							 		<td>#</td>
							 		<td>Cargo</td>
							 		<td>Monto</td>
									<td>Mora</td> 
									<td>Estado</td>
							 		<td>Acciones</td>
							 	</tr>
							</thead> 
							<tbody>
							</tbody>
						</table>
					</form>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
				
			</div>
		</div>
	</div>
</div>