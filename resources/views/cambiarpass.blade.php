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
                    <form class="form-horizontal push-30-t push-50" method="POST" novalidate="novalidate" id="form-cambiar-password">
                    {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password" name="clave_actual" id="passwordviejo" autocomplete="current-password" placeholder="Ingrese su contraseña anterior.">
                                    <label for="passwordviejo">Contraseña anterior</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                            <div class="form-material form-material-primary">
                                <input class="form-control" type="password" name="clave_nueva" id="passwordnuevo" autocomplete="new-password" placeholder="De 8 a 64 caracteres">
                                <label for="passwordnuevo">Contraseña nueva</label>
                            </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-primary">
                                    <input class="form-control" type="password" name="clave_repetida" id="passwordconfirm" autocomplete="new-password" placeholder="Confirme la contraseña nueva">
                                    <label for="passwordconfirm">Confirmar contraseña</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>                   
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" type="submit" form="form-cambiar-password" id="btn-cambiar-password" data-loading-text="Guardando...">Cambiar contraseña</button>
                </div>
                </div>
        </div>
    </div>
</div>
