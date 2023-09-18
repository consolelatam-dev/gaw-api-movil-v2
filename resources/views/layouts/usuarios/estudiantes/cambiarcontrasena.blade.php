<div class="modal fade" id="modal-cambiar-contrasena" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-primary">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Generar Contraseña</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <h1 class="h2 font-w600 push-30-t push-5"> GAW </h1>
                    <p>Ingrese su correo electronico para generar su contraseña.</p>
                    <form class="form-horizontal push-30-t push-50" novalidate="novalidate"
                        id="form-cambiar-contrasena">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary ">
                                    <input class="form-control" type="email" id="email_recuperacion"
                                        name="email_recuperacion" placeholder="Ingrese su correo electronico">
                                    <label for="email_recuperacion">Correo electronico</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" type="submit" id="btn-cambiar-contrasena"><i
                            class="si si-envelope-open pull-right"></i> Generar</button>
                </div>
            </div>
        </div>
    </div>
</div>

