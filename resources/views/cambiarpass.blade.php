<div class="modal fade" id="modal-cambiar-password" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Cambiar contraseña</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <h1 class="h2 font-w600 push-30-t push-5"></h1>
                    <p>Complete los datos para cambiar de contraseña.</p>
                    <form class="js-validation-reminder form-horizontal push-30-t push-50"  method="post" novalidate="novalidate" id="form-cambiar-password">
                    {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password"  name="passwordviejo" id="passwordviejo" placeholder="Ingrese su contraseña anterior.">
                                    <label for="passwordviejo">Contraseña anterior</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                            <div class="form-material form-material-primary">
                                <input class="form-control" type="password"  name="passwordnuevo" id="passwordnuevo" placeholder="Ingrese su contraseña nueva">
                                <label for="passwordnuevo">Contraseña nueva</label>
                            </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password"  name="passwordconfirm" id="passwordconfirm" placeholder="Confirme la contraseña nueva">
                                    <label for="passwordconfirm">Confirmar contraseña</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>                   
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" type="submit" id="btn-cambiar-password">Cambiar contraseña</button>
                </div>
                </div>
        </div>
    </div>
</div>

<script type="text/javascript">

    $("#btn-cambiar-password").on('click', function( e ){
        $("#form-cambiar-password").valid();
    });

    jQuery('.js-validation-reminder').validate({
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
            'passwordviejo': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'passwordnuevo': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'passwordconfirm': {
                equalTo: '#passwordnuevo'
            },
        },
        messages: {
            'passwordviejo': {
                required: 'Por favor ingrese su password',
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.'
            },
            'passwordnuevo': {
                required: 'Por favor ingrese su password',
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.'
            },
            'passwordconfirm': {
                minlength: 'Su password debe tener mas de 6 letras.',
                maxlength: 'Su password no debe tener mas de 65 letras.',
                equalTo: 'Su password no coincide.'
            }
        }
    }); 
    
</script>