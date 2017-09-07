<div class="modal fade" id="modal-add-ciclo" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo ciclo</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-ciclo" role="form" method="POST" action="{{url('ws/web/asignacionmasiva')}}" name="form-add-ciclo">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">                                    
                                    <input type="text" class="form-control" name="ciclo" id="Ciclo_create" placeholder="Ingrese el ciclo">
                                    <label for="ciclo">Ciclo</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar"  data-loading-text="Guardando ciclo..." class="btn btn-sm btn-success" type="submit" form="form-add-ciclo" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
		$('#form-add-ciclo').on('submit',function(e){
			$(this).valid();
		});

    	$('#form-add-ciclo').validate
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
