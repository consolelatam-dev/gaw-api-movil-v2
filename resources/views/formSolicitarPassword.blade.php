<div class="modal fade" id="modal-solicitar-password" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Solicitar Contraseña</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <!-- Reminder Title -->
                    <h1 class="h2 font-w600 push-30-t push-5"> GAW  </h1>
                    <p>Ingrese su correo electronico para recuperar su contraseña.</p>
                    <!-- END Reminder Title -->

                    <!-- Reminder Form -->
                    <!-- jQuery Validation (.js-validation-reminder class is initialized in js/pages/base_pages_reminder.js) -->
                    <!-- For more examples you can check out https://github.com/jzaefferer/jquery-validation -->
                    <form class="js-validation-solicitar form-horizontal push-30-t push-50"  novalidate="novalidate" id="form-solicitar-password">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary ">
                                    <input class="form-control" type="email" id="email" name="email" placeholder="Ingrese su correo electronico">
                                    <label for="email">Correo electronico</label>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- END Reminder Form -->
                </div>                   
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" id="btn-solicitar-password"><i class="si si-envelope-open pull-right"></i> Solicitar</button>
                </div>
             </div>
    </div>
</div>

<script>
    $("#btn-solicitar-password").on('click', function(){
        $("#form-solicitar-password").valid();
    });

    jQuery('.js-validation-solicitar').validate({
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
            'email': {
                required: true,
                email: true
            }
        },
        messages: {
            'email': {
                required: 'El correo es obligatorio',
                email: 'Por favor ingrese un correo valido.'
            }
        }
    }); 
</script>