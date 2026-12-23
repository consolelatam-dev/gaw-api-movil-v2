<div class="modal fade" id="modal-tarea" role="dialog" aria-labelledby="modal-tarea-titulo">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button" aria-label="Cerrar"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center" id="modal-tarea-titulo">Nueva tarea</h3>
                </div>
                <div class="block-content">
                    {{-- Con method="POST" el enrutador (Sammy) lo ignora. Sin él, pondría lo escrito en la dirección de la página --}}
                    <form id="form-tarea" method="POST" novalidate>
                        <div class="alert alert-danger" data-error-general role="alert" hidden></div>
                        <div class="form-group">
                            <label for="tarea-titulo">Título</label>
                            <input id="tarea-titulo" name="titulo" class="form-control" type="text" placeholder="Ingrese el título de la tarea">
                            <div class="help-block" data-error="titulo" style="display: none;"></div>
                        </div>
                        <div class="form-group">
                            <label for="tarea-instrucciones">Descripción (opcional)</label>
                            <textarea id="tarea-instrucciones" name="instrucciones" class="form-control" rows="3" placeholder="Ingrese la descripción de la tarea"></textarea>
                            <div class="help-block" data-error="instrucciones" style="display: none;"></div>
                        </div>
                        <div class="row">
                            <div class="form-group col-xs-7">
                                <label for="tarea-tema">Tema</label>
                                <select id="tarea-tema" name="tema_id" class="form-control"></select>
                                <div class="help-block" data-error="tema_id" style="display: none;"></div>
                            </div>
                            <div class="form-group col-xs-5">
                                <label for="tarea-valor">Valor de la tarea</label>
                                <input id="tarea-valor" name="valor" class="form-control" type="number" min="0.01" step="any">
                                <p class="text-muted push-5-t" data-ayuda="valor" hidden></p>
                                <div class="help-block" data-error="valor" style="display: none;"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-xs-6">
                                <label for="tarea-abre">Fecha de inicio</label>
                                <input id="tarea-abre" name="abre" class="form-control" type="text" autocomplete="off" placeholder="dd/mm/aaaa hh:mm">
                                <div class="help-block" data-error="abre" style="display: none;"></div>
                            </div>
                            <div class="form-group col-xs-6">
                                <label for="tarea-vence">Fecha de finalización</label>
                                <input id="tarea-vence" name="vence" class="form-control" type="text" autocomplete="off" placeholder="dd/mm/aaaa hh:mm">
                                <div class="help-block" data-error="vence" style="display: none;"></div>
                            </div>
                        </div>
                        <div class="checkbox push-15">
                            <label><input type="checkbox" name="acepta_atrasos"> Acepta retrasos</label>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button class="btn btn-sm btn-info" type="submit" form="form-tarea"><i class="fa fa-check"></i> <span>Guardar</span></button>
            </div>
        </div>
    </div>
</div>
