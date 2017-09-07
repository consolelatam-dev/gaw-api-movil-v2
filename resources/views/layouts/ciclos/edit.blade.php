<div class="modal fade" id="modal-edit-ciclo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title">Editar ciclo</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-edit-ciclo" role="form" method="PUT" action="{{url('crud/ciclos')}}" name="form-edit-ciclo">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">                                    
                                    <input type="text" class="form-control" name="ciclo" id="ciclo_edit" placeholder="Ingrese el ciclo">
                                    <label for="ciclo">Ciclo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label class="css-input css-checkbox css-checkbox-info">
                                    <input type="checkbox" name="activo" value="1" id="activo_edit"><span></span> Activar ciclo
                                </label>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando ciclo..." class="btn btn-sm btn-info" type="submit" aria-hidden="true" form="form-edit-ciclo"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
        $('#form-edit-ciclo').on('submit',function(e){
            $(this).valid();
        });
        
        $('#form-edit-ciclo').validate
        ({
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
                'ciclo': {
                    required: true,
                    maxlength : 4,
                    digits : true,
                    range : [2000,2050]
                },
                
            },
            messages: {
                'ciclo': {
                    required: 'Por favor ingrese el ciclo.',
                    maxlength :'Un ciclo no puede tener mas de 4 letras.',
                    digits : 'El ciclo debe ser numerico.',
                    range : 'Solo es permitido del 2000 al 2050 .'
                
                },
                
            }
        }); 
</script>
