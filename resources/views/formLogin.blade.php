<div class="content overflow-hidden">
    <div class="row">
        <div class="col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3 col-lg-4 col-lg-offset-4">
            <!-- Login Block -->
            <div class="block block-themed animated fadeIn">
                <div class="block-header bg-primary">
                    <ul class="block-options">
                        <li>
                            <a data-toggle="modal" data-target="#modal-solicitar-password" href="javascript:void(0);">Solicitar contraseña  <i class="si si-share-alt"></i> </a>
                        </li>
                    </ul>
                    <h3 class="block-title">Login</h3>

                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <!-- Login Title -->
                    <h1 class="h2 font-w600 push-30-t push-5">GA</h1>
                    <p>Bienvenido, por favor ingrese.</p>
                    <!-- END Login Title -->

                    <!-- Login Form -->
                    <!-- jQuery Validation (.js-validation-login class is initialized in js/pages/base_pages_login.js) -->
                    <!-- For more examples you can check out https://github.com/jzaefferer/jquery-validation -->
                    <form class="js-validation-login form-horizontal push-30-t push-50" id="form-login" role="form" method="post">
                    {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="email" id="email" required="" name="email" placeholder="Ingrese su correo electronico.">
                                    <label for="email">Correo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password" id="password" required="" name="password" placeholder="Ingrese su contraseña">
                                    <label for="password">Password</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <button class="btn btn-block btn-primary" id="btn-login"><i class="si si-login pull-right"></i> Iniciar Sesión</button>
                            </div>
                        </div>
                    </form>
                    <!-- END Login Form -->
                </div>
            </div>
            <!-- END Login Block -->
        </div>
    </div>
</div>

<script>
    $("#btn-login").on('click', function(){
        $("#form-login").valid();
    });

    jQuery('.js-validation-login').validate({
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
                        required: true
                    },
                    'password': {
                        required: true
                    }
                },
                messages: {
                    'email': {
                        required: 'Por favor ingrese un correo',
                        email: 'Por favor ingrese un correo valido'
                    },
                    'password': {
                        required: 'Por favor ingrese password'
                    }
                }
            });
</script>
<script src="{{ asset('app/js/login.js') }}"></script>