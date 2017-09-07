<div class="modal fade" id="modal-add-jornada" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva jornada</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-jornada" role="form" method="POST" action="{{url('crud/jornadas')}}" name="form-add-jornada">
                        {{ csrf_field() }}
                       <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Ingrese la descripcion"></textarea>
                                    <label for="descripcion">Descripcion</label>
                                </div>
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Guardando jornada..." class="btn btn-sm btn-success" type="submit" form="form-add-jornada"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
		$('#form-add-jornada').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-jornada').validate({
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
        rules: {
            'descripcion': {
                required: true,
                minlength : 2,
                maxlength : 50,
            },
            
        },
        messages: {
            'descripcion': {
                required: ' Por favor ingrese la dirección.',
                minlength : 'La direccion debe contener mas de 2 letras.',
                maxlength : 'La direccion debe contener menos de 50 letras.'
            },
            
        }
    }); 
</script>
