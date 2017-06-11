<div class="modal fade" id="modal-cambiar-clave" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Cambiar Clave</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <h1 class="h2 font-w600 push-30-t push-5"> GAW  </h1>
                    <p>Complete los datos para cambiar de clave de caja.</p>
                    <form class="js-validation-clave form-horizontal push-30-t push-50"  method="post" novalidate="novalidate" id="form-cambiar-clave">
                    {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password"  name="clavevieja" id="clavevieja" placeholder="Ingrese su clave anterior.">
                                    <label for="clavevieja">Clave anterior</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                            <div class="form-material form-material-primary">
                                <input class="form-control" type="password"  name="clavenueva" id="clavenueva" placeholder="Ingrese su clave nueva">
                                <label for="clavenueva">Clave nueva</label>
                            </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password"  name="claveconfirm" id="claveconfirm" placeholder="Confirme la Clave nueva">
                                    <label for="claveconfirm">Confirmar clave</label>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- END Reminder Form -->
                </div>                   
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" type="submit" id="btn-cambiar-clave">Cambiar Clave</button>
                </div>
                </div>
        </div>
    </div>
</div>

<script type="text/javascript">

    $("#btn-cambiar-clave").on('click', function( e ){
        $("#form-cambiar-clave").valid();
    });

    jQuery('.js-validation-clave').validate({
        errorClass: 'help-block text-right animated fadeInDown',
        errorElement: 'div',
        errorPlacement: function(error, e) {
            jQuery(e).parents('.form-group .form-material').append(error);
        },
        highlight: function(e) {
            jQuery(e).closest('.form-group').removeClass('has-error').addClass('has-error');
            jQuery(e).closest('.help-block').remove();
        },
        success: function(e) {
            jQuery(e).closest('.form-group').removeClass('has-error');
            jQuery(e).closest('.help-block').remove();
        },
        rules: {
            'clavevieja': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'clavenueva': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'claveconfirm': {
                equalTo: '#clavenueva'
            }
        },
        messages: {
            'clavevieja': {
                required: 'Por favor ingrese su clave',
                minlength: 'Su clave debe tener mas de 6 letras.',
                maxlength: 'Su clave no debe tener mas de 65 letras.'
            },
            'clavenueva': {
                required: 'Por favor ingrese su clave',
                minlength: 'Su clave debe tener mas de 6 letras.',
                maxlength: 'Su clave no debe tener mas de 65 letras.'
            },
            'claveconfirm': {
                minlength: 'Su clave debe tener mas de 6 letras.',
                maxlength: 'Su clave no debe tener mas de 65 letras.',
                equalTo: 'Su clave no coincide.'
            }
        }
    }); 
    
</script>