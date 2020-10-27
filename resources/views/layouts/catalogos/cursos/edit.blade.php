<div class="modal fade" id="modal-edit-curso" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar curso</h3>
                </div>
                <div class="block-content">
                   <form class="js-validation-add form-horizontal push-10-t" id="form-edit-curso" role="form" method="PUT" action="{{url('crud/cursos')}}" name="form-add-curso">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input type="text" class="form-control" name="nombre" placeholder="Ingrese el nombre del curso" id="nombre_edit">
                                    <label for="nombre">Nombre del curso</label>
                                </div>
                            </div>
                        </div>
                       <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="descripcion_edit" name="descripcion" rows="3" placeholder="Ingrese la descripcion"></textarea>
                                    <label for="descripcion">Descripcion del curso</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label class="css-input css-checkbox css-checkbox-success">
                                        <input type="checkbox" name="afecta_promedio" value="1" id="afecta_promedioEditar" checked="" ><span></span>Suma al promedio
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label class="css-input css-checkbox css-checkbox-success">
                                        <input type="checkbox" name="activo" value="1" id="activoEditar" checked=""><span></span>Desea activar el curso
                                </label>
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-editar" data-loading-text="Editando curso..." class="btn btn-sm btn-info" type="submit" aria-hidden="true" form="form-edit-curso"><i class="fa fa-check"></i> Actualizar</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#form-edit-curso').on('submit',function(e){
			e.preventDefault();
			$(this).valid();
		});

    	$('#form-edit-curso').validate({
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
