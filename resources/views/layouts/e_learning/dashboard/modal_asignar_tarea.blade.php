<div class="modal fade" id="modal-asignar-tarea" role="dialog" aria-labelledby="modal-asignar-tarea-titulo">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-info">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button" aria-label="Cerrar"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center" id="modal-asignar-tarea-titulo">Asignar tarea</h3>
                </div>
                <div class="block-content">
                    <div class="alert alert-danger" data-error-general role="alert" hidden></div>
                    <p id="asignar-tarea-aviso" role="status"></p>
                    <div id="asignar-tarea-faltan" hidden>
                        <h4 class="push-10"></h4>
                        <p>
                            <button type="button" class="btn btn-sm btn-success" id="asignar-tarea-a-todos">
                                <i class="fa fa-check"></i> Asignar a todos los que faltan
                            </button>
                        </p>
                        <ul class="list-group"></ul>
                    </div>
                    <div id="asignar-tarea-asignados" hidden>
                        <h4 class="push-10"></h4>
                        <ul class="list-group"></ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
