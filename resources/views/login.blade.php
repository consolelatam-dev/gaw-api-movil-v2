<!DOCTYPE html>
<!--[if IE 9]>         <html class="ie9 no-focus"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-focus"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">

        <title>GAW | Gestión Alumnos Web</title>

        <meta name="description" content="GA - Admin Dashboard Gestión Academica">
        <meta name="author" content="gwlb">
        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0">

        <!-- Icons -->
        <!-- The following icons can be replaced with your own, they are used by desktop and mobile browsers -->
        <link rel="shortcut icon" href="{{ asset('assets/img/favicons/favicon.png') }}">

        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-16x16.png') }}" sizes="16x16">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-32x32.png') }}" sizes="32x32">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-96x96.png') }}" sizes="96x96">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-160x160.png') }}" sizes="160x160">
        <link rel="icon" type="image/png" href="{{ asset('assets/img/favicons/favicon-192x192.png') }}" sizes="192x192">

        <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('assets/img/favicons/apple-touch-icon-57x57.png') }}">
        <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/img/favicons/apple-touch-icon-60x60.png') }}">
        <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/img/favicons/apple-touch-icon-72x72.png') }}">
        <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/favicons/apple-touch-icon-76x76.png') }}">
        <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/img/favicons/apple-touch-icon-114x114.png') }}">
        <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/img/favicons/apple-touch-icon-120x120.png') }}">
        <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/img/favicons/apple-touch-icon-144x144.png') }}">
        <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/img/favicons/apple-touch-icon-152x152.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicons/apple-touch-icon-180x180.png') }}">
        <!-- END Icons -->

        <!-- Stylesheets -->
        <!-- Web fonts -->
        <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400italic,600,700%7COpen+Sans:300,400,400italic,600,700">

        <!-- OneUI CSS framework -->
        <link rel="stylesheet" id="css-main" href="{{ asset('assets/css/oneui.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}">

        <!-- You can include a specific file from css/themes/ folder to alter the default color theme of the template. eg: -->
        <!-- <link rel="stylesheet" id="css-theme" href="assets/css/themes/flat.min.css"> -->
        <!-- END Stylesheets -->
    </head>
    <body >
        <div class="content overflow-hidden">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3 col-lg-4 col-lg-offset-4">
                    <!-- Login Block -->
                    <div class="block block-themed animated fadeIn">
                        <div class="block-header bg-primary">
                            <ul class="block-options">
                                <li>
                                    <a  href="javascript:void(0);" data-toggle="modal"  data-target="#modal-solicitar-password" >Solicitar contraseña  <i class="si si-share-alt"></i> </a>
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
                                        <button class="btn btn-block btn-primary" type="submit" data-loading-text="Iniciando sesión ..." id="boton-inciar-sesion"><i class="si si-login pull-right"></i> Iniciar Sesión</button>
                                    </div>
                                </div>
                            </form>
                            <!-- <ul class="list-group list-group-item-info ">
                                <a class="list-group-item"  data-toggle="modal" data-target="#modal-solicitar-cuenta">
                                    ¿Aún no tienes cuenta?. Solicita una a administración
                                </a>
                                <a class="list-group-item" data-toggle="modal" data-target="#modal-transaccion-cuenta">
                                    ¿Ya solicitaste una cuenta?. Mira el estado de tu solicitud
                                </a>
                            </ul> -->
                            <!-- END Login Form -->
                        </div>
                    </div>
                    <!-- END Login Block -->
                </div>
            </div>
        </div>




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
                            <h1 class="h2 font-w600 push-30-t push-5"> GAW  </h1>
                            <p>Ingrese su correo electronico para recuperar su contraseña.</p>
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
                        </div>                   
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                            <button class="btn btn-primary" type="submit" id="btn-solicitar-password"><i class="si si-envelope-open pull-right"></i> Solicitar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-solicitar-cuenta" role="dialog"  data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="block block-themed block-transparent remove-margin-b">
                        <div class="block-header  bg-primary">
                            <ul class="block-options">
                                <li>
                                    <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                                </li>
                            </ul>
                            <h3 class="block-title text-center">Solicitar Cuenta</h3>
                        </div>
                        <div class="block-content block-content-full block-content-narrow">
                            <h1 class="h2 font-w600 push-30-t push-5"> GAW  </h1>
                            <p>Ingrese los datos que se le solicitan.</p>
                            <div class="alert alert-info">
                                <i class="fa fa-info"></i> Trate de ingresar todos los datos que se le solicite, ayudara mucho a validar su cuenta mas rápido. También trate de ingresar un comentario con lo que cree que ayudara para que validen su identidad, podria ser el nombre de un hijo si es encargado, o si es estudiante podría ingresar el grado actual en el que estudía .   
                            </div>
                            <form class="js-validation-solicitar-credencial form-horizontal push-30-t push-50"  id="form-solicitar-cuenta">
                                <div class="form-group">
                                   <div class="col-xs-12">
                                    <label>Seleccione el tipo de solicitud</label><br>
                                    <label class="css-input css-radio css-radio-info push-10-r">
                                        <input type="radio" name="tipousuario" checked="" value="1"><span></span> Estudiante
                                    </label>
                                    <label class="css-input css-radio css-radio-info push-10-r">
                                        <input type="radio" name="tipousuario" value="2"><span></span> Encargado
                                    </label>
                                       
                                   </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <div class="form-material form-material-info">
                                            <input class="form-control" type="text" id="identificacion" name="identificacion" placeholder="Ingrese su identificación ..">
                                            <label for="identificacion">Identificación<small>(Cárne si es estudiante, DPI si es encargado)</small></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <div class="form-material form-material-info">
                                        <input class="form-control" type="text" id="first_name" name="first_name" placeholder="Ingrese su nombre..">
                                        <label for="first_name">Nombres</label>
                                    </div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <div class="form-material form-material-info">
                                        <input class="form-control" type="text" id="last_name" name="last_name" placeholder="Ingrese su apellido...">
                                        <label for="last_name">Apellidos</label>
                                    </div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <div class="form-material form-material-info">
                                        <input class="form-control" type="email" id="email" name="email" placeholder="Ingrese su correo electronico...">
                                        <label for="email">Email  </label>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <div class="form-material form-material-info">
                                        <input class="form-control telefono-masked" type="text" id="telefonos" name="telefonos" placeholder="Ingrese su telefono">
                                        <label for="telefonos">Teléfonos</label>
                                    </div>
                                </div>
                                <div class="form-group col-sm-12">
                                    <div class="form-material form-material-info">
                                        <input class="js-datepicker form-control" type="text" id="fecha_nacimiento" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-YYYY">
                                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <div class="form-material form-material-info">
                                            <textarea class="form-control" id="direccion" name="comentario_usuario" rows="6" placeholder="Ingrese un comentario"></textarea>
                                            <label for="direccion">Comentario</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE') }}"></div>
                                    </div>
                                </div>
                            </form>
                        </div>                   
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                            <button class="btn btn-primary" type="submit" id="btn-solicitar-cuenta"><i class="si si-envelope-open pull-right"></i> Solicitar</button>
                        </div>
                     </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-transaccion-cuenta" role="dialog"  data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="block block-themed block-transparent remove-margin-b">
                        <div class="block-header  bg-primary">
                            <ul class="block-options">
                                <li>
                                    <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                                </li>
                            </ul>
                            <h3 class="block-title text-center">Ver proceso de solicitud</h3>
                        </div>
                        <div class="block-content block-content-full block-content-narrow">
                            <h1 class="h2 font-w600 push-30-t push-5"> GAW  </h1>
                            <p>Ingrese su correo electronico y vea el estado de su solicitud.</p>
                        
                            <form class="js-validation-transaccion-credencial form-horizontal push-30-t push-50"  id="form-transaccion-cuenta">
                                <div class="form-group">
                                    <div class="input-group input-group-lg has-info">
                                        <input class="form-control" type="email"  name="email" placeholder="Ingrese su correo electronico" id="correo-electronico-ver-solicitud">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" data-loading-text="<i class='fa fa-send'></i>" type="button" id="btn-verificar-email"><i class="fa fa-search"></i></button>
                                        </span>
                                    </div>
                                </div>
                            </form>
                            <div class="progress">
                                  <div class="progress-bar progress-bar-info" role="progressbar" 
                                  aria-valuemin="0" aria-valuemax="100" id="progreso-resolucion" hidden="">
                                    50% (<i class="fa fa-eye"></i>)
                                  </div>
                            </div>
                            <div id="contenido-caso1" hidden="">
                                <h1 class="text-info text-center">No se ha tomado su solicitud</h1>
                            </div>
                            <div id="contenido-caso2" hidden="">
                                   <div class="row">
                                       <div class="col-sm-12 col-md-12 col-lg-12">
                                         <blockquote class="text-justify">
                                            <p class="texto-administracion"></p>
                                            <footer>comentario desde administración</footer>
                                          </blockquote>      
                                       </div>
                                   </div>
                                   <div class="row">
                                            <form class="js-validation-solicitar-credencial form-horizontal push-30-t push-50"  id="form-editar-solicitar-cuenta" action="{{url('api/config/editarsolicitud/')}}" method="PUT">
                                                <input type="hidden" name="" id="id_edit">
                                                <div class="form-group">
                                                   <div class="col-xs-12">
                                                    <label>Seleccione el tipo de solicitud</label><br>
                                                    <label class="css-input css-radio css-radio-info push-10-r">
                                                        <input type="radio" name="tipousuario" checked="" value="1" id="check-tipousuario-estudiante"><span></span> Estudiante
                                                    </label>
                                                    <label class="css-input css-radio css-radio-info push-10-r">
                                                        <input type="radio" name="tipousuario" value="2" id="check-tipousuario-encargado"><span></span> Encargado
                                                    </label>
                                                       
                                                   </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-xs-12">
                                                        <div class="form-material form-material-info">
                                                            <input class="form-control" type="text" id="identificacion_edit" name="identificacion" placeholder="Ingrese su identificación .." >
                                                            <label for="identificacion">Identificación<small>(Cárne si es estudiante, DPI si es encargado)</small></label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <div class="form-material form-material-info">
                                                        <input class="form-control" type="text" id="first_name_edit" name="first_name" placeholder="Ingrese su nombre..">
                                                        <label for="first_name">Nombres</label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <div class="form-material form-material-info">
                                                        <input class="form-control" type="text" id="last_name_edit" name="last_name" placeholder="Ingrese su apellido...">
                                                        <label for="last_name">Apellidos</label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <div class="form-material form-material-info">
                                                        <input class="form-control" type="email" id="email_edit" name="email" placeholder="Ingrese su correo electronico...">
                                                        <label for="email">Email  </label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <div class="form-material form-material-info">
                                                        <input class="form-control telefono-masked" type="text" id="telefonos_edit" name="telefonos" placeholder="Ingrese su telefono">
                                                        <label for="telefonos">Teléfonos</label>
                                                    </div>
                                                </div>
                                                <div class="form-group col-sm-12">
                                                    <div class="form-material form-material-info">
                                                        <input class="js-datepicker form-control" type="text" id="fecha_nacimiento_edit" name="fecha_nacimiento" data-date-format="dd-mm-yyyy" placeholder="dd-mm-YYYY">
                                                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-xs-12">
                                                        <div class="form-material form-material-info">
                                                            <textarea class="form-control" id="comentario_usuario_edit" name="comentario_usuario" rows="6" placeholder="Ingrese un comentario"></textarea>
                                                            <label for="direccion">Comentario</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-xs-12">
                                                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE') }}"></div>
                                                    </div>
                                                </div>
                                                <div class="btn-group">
                                                   <button class="btn btn-primary" type="button" id="btn-editar-transaccion-cuenta"><i class="si si-envelope-open pull-right" data-loading-text="<i class='fa fa-send'></i>"></i> Reenviar solicitud</button> 
                                                </div>
                                            </form>       
                                   </div>
                            </div>
                            <div id="contenido-caso3" hidden="">
                                <h1 class="text-info text-center">Se volvió a enviar su solicitud</h1>
                            </div>
                            <div id="contenido-caso4" hidden="">
                                <form class="js-validation-confirmar-solicitar-credencial form-horizontal push-30-t push-50"  id="form-confirmar-solicitar-cuenta" action="{{url('api/config/asignarpasswordausuariosolicitocredencial')}}" method="POST">
                                    <div class="form-group col-md-12">
                                        <div class="form-material form-material-info">
                                            <input class="form-control" type="text" name="codigo_solicitud" id="codigo_solicitud" placeholder="Ingrese su código">
                                            <label for="codigo_solicitud">Código de solicitud (Se envió un código a su correo electronico)</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="form-material form-material-info">
                                            <input class="form-control" type="password" id="password_solictud" name="password" placeholder="Ingrese su contraseña" >
                                            <label for="código">Contraseña</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="form-material form-material-info">
                                            <input class="form-control" type="password" id="password_confirmation_solictud" name="password_confirmation" placeholder="Repita su contraseña">
                                            <label for="código">Ingrese nuevamente su contraseña</label>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                       <button class="btn btn-primary" id="btn-transaccion-cuenta" type="button"><i class="si si-envelope-open pull-right" datda-loading-text="<i class='fa fa-send'></i>"></i>Solicitud de contraseña</button> 
                                    </div>
                                </form>
                            </div>
                            <div id="contenido-caso5" hidden="">
                                <h1 class="text-center text-info">Ya se le asigno un usuario</h1>
                            </div>
                            <div id="contenido-caso6" hidden="">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12">
                                        <h3 class="text-center text-danger">Su solicitud fue anulada</h3>
                                        <blockquote class="text-justify">
                                            <p class="texto-administracion"></p>
                                            <footer>comentario desde administración</footer>
                                          </blockquote> 
                                    </div>
                                </div>
                            </div>
                        </div>    
                     </div>
                </div>
            </div>
        </div>


        <!--
             <div class="progress">
                                  <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="50"
                                  aria-valuemin="0" aria-valuemax="100" style="width:40%">
                                    50% (<i class="fa fa-eye"></i>)
                                  </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group input-group-lg has-info">
                                        <input class="form-control" type="email"  name="email" placeholder="Ingrese su correo electronico">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="submit"><i class="fa fa-search"></i></button>
                                        </span>
                                    </div>
                                </div>

        -->







        <div class="push-10-t text-center">
            <p> Aplicación Web Gestion Academica <br> <span class="js-year-copy"></span> &copy; 1.0</p>
        </div>
        <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.appear.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.countTo.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
        <script src="{{ asset('assets/js/core/js.cookie.min.js') }}"></script>
        <script src="{{ asset('assets/js/app.js') }}"></script>
        <script type="text/javascript" src="https://www.google.com/recaptcha/api.js"></script>

        <!-- Page JS Plugins -->
        <script src="{{ asset('assets/js/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
        
        <script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
        <!-- Page JS Code -->
        <script src="{{ asset('app/js/scriptsglobales.js') }}"></script>
        <script src="{{ asset('app/js/generic.js')}}"></script>
        <script src="{{ asset('app/js/login.js') }}"></script>
        <script type="text/javascript">
            
            $(function(){
                App.initHelpers('notify');
                App.initHelpers(['datepicker']);
            })
        </script>
    </body>

</html>

