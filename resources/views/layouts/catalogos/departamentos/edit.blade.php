<div class="modal fade" id="modal-edit-departamento" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar departamento</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-edit form-horizontal push-10-t" id="form-edit-departamento" name="form-edit-departamento" role="form" method="PUT" action="{{url('crud/departamentos')}}">
                         {{ csrf_field() }}
                        <div class="form-group">
                          <div class="col-xs-12">
                            <div class="form-material form-material-info">
                                <input type="text" class="form-control" name="nombre" placeholder="Ingrese la departamento" id="nombre_edit">                                    
                                <label for="nombre">Departamento</label>
                            </div>
                          </div>
                        </div>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando departamento..." class="btn btn-sm btn-info" type="submit" form="form-edit-departamento"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
       $('#form-edit-departamento').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });
        $('#form-edit-departamento').validate({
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
                'nombre': {
                    required: true,
                    maxlength : 150,
                minlength : 2,
                },
                
            },
            messages: {
                'nombre': {
                    required: 'El departamento es requerido',
                    maxlength :'No puede contener mas de 150 Letras',
                    minlength : 'No puede contener menos de 2 Letras'
                },
                
            }
        }); 
</script>
