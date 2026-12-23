<!DOCTYPE html>
<html class="no-focus" lang="es">
<head>
    <meta charset="utf-8">
    <title>GAW | Elegir contraseña</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('assets/img/favicons/favicon.png') }}">
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/css/oneui.css') }}">
</head>
<body>
    <div class="content overflow-hidden">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3 col-lg-4 col-lg-offset-4">
                <div class="block block-themed">
                    <div class="block-header bg-primary">
                        <h3 class="block-title">Elige tu contraseña</h3>
                    </div>
                    <div class="block-content block-content-full block-content-narrow">
                        <div id="enlace-no-sirve" class="push-30-t push-30" @if ($sirve ?? false) style="display:none" @endif>
                            <p>Este enlace ya no sirve: venció, ya se usó o pediste otro después.</p>
                            <a class="btn btn-primary" href="{{ url('/?recuperar=1') }}">Pedir otro enlace</a>
                        </div>

                        <div id="clave-cambiada" class="push-30-t push-30" style="display:none">
                            <p>Listo. Entra con tu contraseña nueva.</p>
                            <a class="btn btn-primary" href="{{ url('/') }}">Entrar</a>
                        </div>

                        @if ($sirve ?? false)
                        <form id="form-clave" class="form-horizontal push-30-t push-30" method="post">
                            <div class="form-group">
                                <div class="col-xs-12">
                                    <label for="password">Contraseña nueva</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="password" name="password"
                                            autocomplete="new-password" aria-describedby="clave-ayuda clave-error" autofocus>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" id="btn-ver-clave">Ver</button>
                                        </span>
                                    </div>
                                    <div id="clave-ayuda" class="help-block">De 8 a 64 caracteres.</div>
                                    <div id="clave-error" class="text-danger" role="alert"></div>
                                </div>
                            </div>
                            <button class="btn btn-primary" type="submit" id="btn-guardar-clave"
                                data-loading-text="Guardando ...">Guardar contraseña</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('app/js/clave.js') }}?version={{ config('version.numero') }}"></script>
</body>
</html>
