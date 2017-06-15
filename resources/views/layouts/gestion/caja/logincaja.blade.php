<div class="content content-narrow">
    <div class="row">
        <div class="col-lg-3"></div>
        <div class="col-lg-6">
            <!-- Material Lock -->
            <div class="block block-themed">
                <div class="block-header bg-success">
                   <ul class="block-options">
                        <li>
                            <a data-toggle="modal" data-target="#modal-recuperar-cuenta" href="javascript:void(0);">Olvide mi clave </a>
                        </li>
                    </ul>

                    <h3 class="block-title">Credenciales Cajero</h3>
                </div>
                <div class="block-content">
                    <div class="text-center push-10-t push-30">
                        <img class="img-avatar img-avatar96" src="assets/img/avatars/avatar10.jpg" alt="">
                    </div>
                    <form class="form-horizontal push-10 js-validation-login-caja" id="form-login-caja"  method="POST">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="codigo" name="codigo" placeholder="Codigo cajero.">
                                    <label for="codigo">Codigo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="password" id="clave" name="clave" placeholder="Clave cajero..">
                                    <label for="clave">Clave</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <input class="form-control" type="text" id="efectivo_abrio" name="efectivo_abrio" placeholder="Efectivo..">
                                    <label for="efectivo_abrio">Efectivo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control" id="observaciones_abrio" name="observaciones_abrio" rows="3"></textarea>
                                    <label for="observaciones_abrio">Observaciones</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <button class="btn btn-sm btn-success" type="button" id="btn-login-caja" data-loading-text="Abriendo caja espere..."><i class="fa fa-unlock push-5-r"></i> Acceder</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- END Material Lock -->
        </div>
        <div class="col-lg-3"></div>
    </div>
</div>

<div class="modal fade" id="modal-alerta-geolocalizacion" role="dialog" data-backdrop="static" data-keyboard="false" >
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <h3 class="block-title text-center">INFORMACIÓN</h3>
                </div>
                <div class="block-content">
                    <h3 class="text-center">Tu navegador no soporta geolocalización. Por favor actuliza tu navegador o cambialo por uno compatible.</h3>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">

    $("#btn-login-caja").on('click', function( e ){
        $("#form-login-caja").valid();
    });

    jQuery('.js-validation-login-caja').validate({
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
            'codigo': {
                required: true,
                minlength: 6,
                maxlength: 6
            },
            'clave': {
                required: true,
                minlength: 6,
                maxlength: 64
            },
            'efectivo_abrio': {
                number: true
            },
            'observaciones_abrio': {
                minlength: 2,
                maxlength: 250
            }
        },
        messages: {
            'codigo': {
                required: 'El codigo es obligatorio.',
                minlength: 'El codigo debe tener como minimo 6 caracteres.',
                maxlength: 'El codigo debe tener como maximo 6 caracteres.'
            },
            'clave': {
                required: 'La clave es obligatoria.',
                minlength: 'La clave debe tener como minimo 6 caracteres.',
                maxlength: 'La clave debe tener como maximo 64 caracteres.'
            },
            'efectivo_abrio': {
                number: 'La cantidad debe ser numerica'
            },
            'observaciones_abrio': {
                minlength: 'La observaciones deben tener como minimo 2 caracteres.',
                maxlength: 'La observaciones deben como maximo 250 caracteres.'
            }
        }
    }); 
    
</script>