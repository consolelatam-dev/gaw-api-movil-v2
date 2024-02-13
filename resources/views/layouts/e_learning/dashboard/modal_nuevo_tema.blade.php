<div class="modal fade" id="modal-nuevo-tema" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Nuevo Tema</h3>
                </div>
                <div class="block-content">
                    <form class="js-validation-add form-horizontal push-10-t" id="form-nuevo-tema" role="form" method="POST" name="form-nuevo-tema">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input type="text" class="form-control" name="title" placeholder="Ingrese el título del tema">
                                    <label for="title">Titulo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <textarea class="form-control" name="description" placeholder="Ingrese la descripción del tema"></textarea>
                                    <label for="description">Descripción</label>
                                </div> 
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <div class="form-material form-material-info">
                                    <input type="number" class="form-control" name="credits" placeholder="Créditos del tema">
                                    <label for="credits">Créditos</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-guardar-nuevo-tema" data-loading-text="Guardando tema..." class="btn btn-sm btn-info" type="submit" form="form-nuevo-tema" aria-hidden="true"><i class="fa fa-check"></i> Guardar</button>
            </div>
        </div>
    </div>
</div>
