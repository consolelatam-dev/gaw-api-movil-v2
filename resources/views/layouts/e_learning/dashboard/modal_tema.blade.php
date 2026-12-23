<div class="modal fade" id="modal-tema" role="dialog" aria-labelledby="modal-tema-titulo">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button" aria-label="Cerrar"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center" id="modal-tema-titulo">Nuevo tema</h3>
                </div>
                <div class="block-content">
                    {{-- Con method="POST" el enrutador (Sammy) lo ignora. Sin él, pondría lo escrito en la dirección de la página --}}
                    <form id="form-tema" method="POST" novalidate>
                        <div class="alert alert-danger" data-error-general role="alert" hidden></div>
                        <div class="form-group">
                            <label for="tema-titulo">Título</label>
                            <input id="tema-titulo" name="titulo" class="form-control" type="text" placeholder="Ingrese el título del tema">
                            <div class="help-block" data-error="titulo" style="display: none;"></div>
                        </div>
                        <div class="form-group">
                            <label for="tema-descripcion">Descripción (opcional)</label>
                            <textarea id="tema-descripcion" name="descripcion" class="form-control" rows="3" placeholder="Ingrese la descripción del tema"></textarea>
                            <div class="help-block" data-error="descripcion" style="display: none;"></div>
                        </div>
                        <div class="form-group">
                            <label for="tema-puntos">Créditos</label>
                            <input id="tema-puntos" name="puntos" class="form-control" type="number" min="1" step="1">
                            <div class="help-block" data-error="puntos" style="display: none;"></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button class="btn btn-sm btn-info" type="submit" form="form-tema"><i class="fa fa-check"></i> <span>Guardar</span></button>
            </div>
        </div>
    </div>
</div>
