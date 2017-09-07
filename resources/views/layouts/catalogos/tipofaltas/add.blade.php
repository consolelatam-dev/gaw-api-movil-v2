<div class="modal fade" id="modal-add-tipofalta" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo Tipo de falta</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-tipofalta" role="form" method="POST" action="{{url('crud/tipofalta')}}" name="form-add-tipofalta">
                        {{ csrf_field() }}
                        <div class="form-group">
							<div class="col-xs-12">
								<div class="form-material form-material-success">
									<textarea class="form-control" placeholder="Ingrese la infracción" name="descripcion"></textarea>
									<label for="descripcion">Infracción</label>
								</div>
							</div>
                        </div>
                        <div class="form-group">
							<div class="col-xs-12">
								<div class="form-material form-material-success">
									<textarea class="form-control" placeholder="Ingrese la Sanción" name="sancion"></textarea>
									<label for="sancion">Sanción</label>
								</div>
							</div>
                        </div>
                        <div class="form-group">
							<div class="col-xs-12">
							  <div class="form-material form-material-success">
									<select class="form-control" placeholder="Ingrese el nivel del tipo de faltas" name="nivel">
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
                <button id="btn-guardar" data-loading-text="Guardando tipo falta..." class="btn btn-sm btn-success" type="submit" form="form-add-tipofalta" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
		$('#form-add-tipofalta').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-tipofalta').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            $(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            $(e).closest('.form-group').removeClass('has-error').addClass('has-error');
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
