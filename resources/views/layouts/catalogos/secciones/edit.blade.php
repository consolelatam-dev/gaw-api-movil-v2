<div class="modal fade" id="modal-edit-seccion" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar seccion</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-seccion" name="form-edit-seccion" role="form" method="PUT" action="{{url('crud/secciones')}}">
                         {{ csrf_field() }}
                        <div class="form-group">
                          <div class="col-xs-12">
                            <div class="form-material form-material-info">
                                <input type="text" class="form-control" name="letra" placeholder="Ingrese la sección" id="letra_edit">                                    
                                <label for="letra">Sección</label>
                            </div>
                          </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando seccion..." class="btn btn-sm btn-info" type="submit" form="form-edit-seccion"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	   $('#form-edit-seccion').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});
        $('#form-edit-seccion').validate({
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
