<div class="modal fade" id="modal-add-tema" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo Tema</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-tema" role="form" method="POST" action="{{url('crud/unidad')}}" name="form-add-tema">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input type="text" class="form-control" name="titulo" placeholder="Ingrese el título del tema">
                                    <label for="nombre">Titulo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" name="descripcion" placeholder="Ingrese la descripción del tema. "></textarea>
                                    <label for="descripcion">Descripción</label>
                                </div> 
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input type="number" class="form-control" name="" placeholder="Puntuación del tema">
                                    <label for="puntuacion">Puntuación</label>
                                </div>
                            </div>
                        </div>
                       <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input type="number" name="" placeholder="Ponderación de la unidad" class="form-control">
                                    <label for="descripcion">Ponderación</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label class="css-input css-checkbox css-checkbox-success">
                                        <input type="checkbox" name="activo" value="1" checked=""><span></span>Activar Tema
                                </label>
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar" data-loading-text="Guardando curso..." class="btn btn-sm btn-success" type="submit" form="form-add-tema" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#form-add-tema').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-add-tema').validate({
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
            'nombre' : {
                required : true,
                minlength : 4,
                maxlength : 100
            },
            'descripcion': {
                minlength : 4,
                maxlength : 250,
            },

            
        },
        messages: {
            'nombre' : {
                required : 'Por favor ingrese el nombre.',
                minlength : 'El nombre debe contener mas de 4 letras.',
                maxlength : 'El nombre debe contener menos de 100 letras.',
            },
            'descripcion': {
                minlength : 'La descripcion debe contener mas de 4 letras.',
                maxlength : 'La descripcion debe contener menos de 250 letras.'
            },
            
        }
    }); 
    
});
</script>
