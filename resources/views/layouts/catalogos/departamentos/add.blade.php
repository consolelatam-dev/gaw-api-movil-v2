<div class="modal fade" id="modal-add-departamento" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva Departamento</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-departamento" role="form" method="POST" action="{{url('crud/departamentos')}}" name="form-add-departamento">
                        {{ csrf_field() }}
                        <input type="hidden" name="pais_id" value="1">
                        <div class="form-group">
                          <div class="col-xs-12">
                            <div class="form-material form-material-success">
                                <input type="text" class="form-control" name="nombre" placeholder="Ingrese la departamento">                                    
                                <label for="nombre">Departamento</label>
                            </div>
                          </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Guardando departamento..." class="btn btn-sm btn-success" type="submit" form="form-add-departamento" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('#form-add-departamento').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-add-departamento').validate({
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
                required: 'El nombre del departamento es obligatorio.',
                maxlength :'No puede contener mas de 150 letras',
                minlength : 'El nombre del departamento debe tener mas de 2 letras.'
            },
            
        }
    }); 
</script>