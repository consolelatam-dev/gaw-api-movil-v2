<div class="modal fade" id="modal-edit-tipofalta" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar Tipo de falta</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-tipofalta" role="form" method="PUT" action="{{url('crud/tipofalta')}}" name="form-edit-tipofalta">
                        {{ csrf_field() }}
                        <div class="form-group">
							<div class="col-xs-12">
								<div class="form-material form-material-info">
									<textarea class="form-control" placeholder="Ingrese la infracción" name="descripcion" id="descripcion_edit"></textarea>
									<label for="descripcion">Infracción</label>
								</div>
							</div>
                        </div>
                        <div class="form-group">
							<div class="col-xs-12">
								<div class="form-material form-material-info">
									<textarea class="form-control" placeholder="Ingrese la Sanción" name="sancion" id="sancion_edit"> </textarea>
									<label for="sancion">Sanción</label>
								</div>
							</div>
                        </div>
                        <div class="form-group">
							<div class="col-xs-12">
							  <div class="form-material form-material-info">
									<select class="form-control" placeholder="Ingrese el nivel del tipo de faltas" name="nivel" id="nivel_edit">
										<option value="1">Leve</option>
										<option value="2">Medio</option>
										<option value="3">Grave</option>
									</select>
									<label for="nivel">Nivel</label>
							  </div>
							</div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Editando tipo falta..." class="btn btn-sm btn-info" type="submit" form="form-edit-tipofalta" aria-hidden="true"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
		$('#form-edit-tipofalta').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-edit-tipofalta').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').editClass('has-error');
            $(e).closest('.help-block').remove();
        },
        success: function(e) {
            $(e).closest('.form-group').removeClass('has-error');
            $(e).closest('.help-block').remove();
        },
        /*rules: {
            'letra': {
                required: true,
                maxlength : 2,
            },
            
        },
        messages: {
            'letra': {
                required: 'La sección es requerida',
                maxlength :'No puede contener mas de dos caracteres',
            },
            
        }*/
    }); 
</script>
