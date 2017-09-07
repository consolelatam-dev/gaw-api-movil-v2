<div class="modal fade" id="modal-add-seccion" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva sección</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-seccion" role="form" method="POST" action="{{url('crud/secciones')}}" name="form-add-seccion">
                        {{ csrf_field() }}
                        <input type="hidden" name="role" value="2">
                        <div class="form-group">
                          <div class="col-xs-12">
                            <div class="form-material form-material-success">
                                <input type="text" class="form-control" name="letra" placeholder="Ingrese la sección">                                    
                                <label for="letra">Sección</label>
                            </div>
                          </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Guardando seccion..." class="btn btn-sm btn-success" type="submit" form="form-add-seccion" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
		$('#form-add-seccion').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-seccion').validate({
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
            
        }
    }); 
</script>
