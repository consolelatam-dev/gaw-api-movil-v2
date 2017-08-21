<div class="modal fade" id="modal-cambiar-editar-perfil" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Hola <em> {{Auth::user()->first_name}} {{Auth::user()->first_name}} cambia tu perfil </em> </h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <form id="form-editar-perfil">
                         <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="text"  name="nombreusuario" id="nombreusuario" placeholder="Ingrese su contraseña anterior." value="{{Auth::user()->first_name}}">
                                    <label for="nombreusuario">Nombre</label>
                                </div>
                            </div>
                        </div>
                    </form> 
                </div>                   
                <div class="modal-footer">
                    <button class="btn  btn-default" type="button" data-dismiss="modal">Cancelar</button>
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