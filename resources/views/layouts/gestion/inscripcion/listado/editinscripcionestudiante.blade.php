<div class="modal fade" id="modal-edit-inscripcion-estudiante" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="block block-themed block-transparent remove-margin-b">
				<div class="block-header bg-info">
					<ul class="block-options">
						<li>
							<button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
						</li>
					</ul>
					<h3 class="block-title text-center">Editar alumno inscrito</h3>
				</div>
				<div class="block-content">
					<form class="form-horizontal push-10-t" id="form-edit-inscripcion-estudiante" role="form" method="POST" action="{{url('ws/web/editarinscripcion')}}" name="form-edit-inscripcion-estudiante">
						{{ csrf_field() }}
						<input type="hidden" name="ficha_estudiante">
						<div class="form-group">
							<div class="col-xs-12">
								<h4><strong>Edad estudiante: </strong><span id="editar_inscripcion_edad_estudiante"></span></h4>
							</div>
						</div>
						<div class="form-group">
							<div class="col-xs-12">
								<div class="form-material success-material">
									<select class="form-control"  name="ciclo_grado_id" id="editar_inscripcion_ciclo_grado_id" style="width: 100%;" data-placeholder="Seleccione un grado">   
									</select>
									<label for="ciclo_grado_id">Grados..</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="col-xs-12">
								<div class="form-material success-material">
									<select class="form-control"  name="estado" id="editar_inscripcion_estado" style="width: 100%;" data-placeholder="Seleccione un municipio">   
										<option value="1">Activo</option>
										<option value="2">De baja</option>
										<option value="3">Expulsado</option>
									</select>
									<label for="editar_inscripcion_estado">Estado</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="col-xs-12">
								<label class="css-input css-checkbox css-checkbox-info css-checkbox-lg">
									<input type="checkbox" value="1" id="editar_es_becado" name="es_becado"><span></span> Es becado
								</label>
							</div>
						</div>
						<div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="observaciones-edicion-ficha" name="observaciones_edicion_ficha" rows="3" placeholder="Observaciones..."></textarea>
                                    <label for="observaciones-edicion-ficha">Observaciones</label>
                                </div>
                            </div>
                        </div>
					</form>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
				<button id="btn-editar" class="btn btn-sm btn-info" type="submit" aria-hidden="true" form="form-edit-inscripcion-estudiante"><i class="fa fa-check"></i> Actualizar</button>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
		$(function(){
			$.getJSON("ws/web/grados",function(result){
				$('#editar_inscripcion_ciclo_grado_id').html("");
				if(result.result)
				{
					var optciclo = '<option></option>';
					result.records.forEach(function(valor){
						 var grado = valor.grado;
						 var seccion = valor.seccion;
						 optciclo += '<option value='+valor.id+'>'+grado.nombre + " "+seccion.letra+" "+grado.descripcion_nivel+'</option>';
					});
					$('#editar_inscripcion_ciclo_grado_id').html(optciclo);
				}
			},$('#editar_inscripcion_ciclo_grado_id').select2());
			$('#editar_inscripcion_estado').select2();

		}());    
</script>
