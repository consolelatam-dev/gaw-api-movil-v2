
<div class="modal fade" id="modal-add-frase" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nueva frase</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-add-frase" role="form" method="POST" action="{{url('crud/frases')}}" name="form-add-frase">
                        {{ csrf_field() }}
                        <div class="form-group">
                         <div class="col-xs-12">
                            <label for="frase">Frase</label>
                            <div class="form-material form-material-success">
                                <textarea class="form-control" name="frase" placeholder="Ingrese la frase " rows="3"></textarea>
                            </div>
                         </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <label for="autor">Autor</label>
                                <div class="form-material form-material-success">
                                    <input type="text" name="autor" class="form-control" placeholder="Ingrese el nombre del autor de la frase">
                                </div>
                              
                            </div>
                        </div>
                        
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button id="btn-guardar" class="btn btn-sm btn-success" type="submit" form="form-add-frase" ><i class="fa fa-check"></i> Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
       


        $('#form-add-frase').on('submit',function(e){
            e.preventDefault();
            $(this).valid();
        });

        $('#form-add-frase').validate({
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
