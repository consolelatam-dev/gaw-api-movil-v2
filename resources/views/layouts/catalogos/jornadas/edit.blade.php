<div class="modal fade" id="modal-edit-jornada" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar jornada</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-jornada" name="form-edit-jornada" role="form" method="PUT" action="{{url('crud/jornadas')}}">
                        {{ csrf_field() }}
                         <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" id="descripcion_edit" name="descripcion" rows="3" placeholder="Ingrese la descripcion"></textarea>
                                    <label for="descripcion">Descripcion</label>
                                </div>
                            </div>
                        </div> 


                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrrar</button>
                <button id="btn-editar" data-loading-text="Editando jornada..." class="btn btn-sm btn-info" type="submit" aria-hidden="true" form="form-edit-jornada"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    		$('#form-edit-jornada').on('submit',function(e){
                e.preventDefault();
                $(this).valid();
            });

            $('#form-edit-jornada').validate({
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
