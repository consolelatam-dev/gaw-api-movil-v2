

<div class="modal fade" id="modal-edit-frase" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva frase</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-edit-frase" role="form" method="PUT" action="{{url('crud/frases')}}" name="form-edit-frase">
                        {{ csrf_field() }}
                        <div class="form-group">
                         <div class="col-xs-12">
                            <label for="frase">Frase</label>
                            <div class="form-material form-material-info">
                                <textarea class="form-control" name="frase" placeholder="Ingrese la frase "  id="edit_frase"></textarea>
                            </div>
                         </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label for="autor">Autor</label>
                                <div class="form-material form-material-info">
                                    <input type="text" name="autor" class="form-control" placeholder="Ingrese el nombre del autor de la frase" id="edit_autor">
                                </div>
                              
                            </div>
                        </div>
                        
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button id="btn-guardar" class="btn btn-sm btn-info" type="submit" form="form-edit-frase" ><i class="fa fa-check"></i> Editar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
       


        $('#form-edit-frase').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-edit-frase').validate({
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
            'frase': {
                required: true,
            },
            'autor' : {
                required : true,
            }
        },
        messages: {
            'frase': {
                required: 'Por favor ingrese la descripcion.',
                minlength : 'La descripcion debe contener mas de 4 letras.',
                maxlength : 'La descripcion debe contener menos de 100 letras.'
            },
            'autor' : {
                required : 'Por favor ingrese el monto',
                digits : 'El monto debe ser de tipo numerico',
            }
        }
    }); 
</script>

