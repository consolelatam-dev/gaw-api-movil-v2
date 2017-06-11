<div class="modal fade" id="modal-cerrarcajaporusuario" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Cierre de caja</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-cerrarcajaporusuario" role="form"name="form-cerrarcajaporusuario">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                    <textarea class="form-control " name="observaciones_cerro" placeholder="Ingrese una observacion  para el cierre de caja."></textarea>
                                    <label for="montocerro">Observaciones</label>
                                </div>
                            </div>
                        </div>
                        
                        
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>
                <button id="btn-cerrarcajadeusuario" class="btn btn-sm btn-success" type="button" form="form-cerrarcajaporusuario"  data-loading-text="Cerrando caja.."  autocomplete="off"><i class="fa fa-check"></i> Cerrar Caja</button>
            </div>
        </div>
    </div>
</div>