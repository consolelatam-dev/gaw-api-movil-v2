<div class="modal fade" id="modal-cerrarcajaengeneral" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header  bg-success" id="modal-cerrarcajaengeneral-caja-cabecera">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Cerrar caja en general</h3>
                </div>
                <div class="block-content block-content-full block-content-narrow">
                    <form  class="form-horizontal" id="form-cerrarcajaengeneral" name="form-cerrarcajaengeneral" role="form">
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-success">
                                   <textarea name="observaciones_cerro" id="observaciones_cerro_cierreporsesion"  class="form-control" placeholder="Ingrese las observaciones del cierre de caja"></textarea>
                                    <label for="observaciones_cerro">Observaciones cierre de caja</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>                   
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    <button class="btn btn-success" type="button" id="Boton-cerrarcajaengeneral" data-loading-text="Cerrando cajas.."  form="form-cerrarcajaengeneral">Cerrar Caja</button>
                </div>
             </div>
        </div>
    </div>
</div>