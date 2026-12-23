<div class="block-header bg-flat-dark">
    <h3 class="block-title text-white" id="mis-tareas-titulo">Mis tareas</h3>
</div>
<div class="block-content">
    <div id="mis-tareas-contenido" hidden>
        <ul class="nav nav-tabs push-15" role="tablist">
            <li role="presentation" class="active">
                <a href="#mis-tareas-lista" aria-controls="mis-tareas-lista" role="tab" data-toggle="tab">Tareas</a>
            </li>
            <li role="presentation">
                <a href="#mis-tareas-temas" aria-controls="mis-tareas-temas" role="tab" data-toggle="tab">Temas</a>
            </li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="mis-tareas-lista">
                <div class="row push-15">
                    <div class="col-sm-6">
                        <label for="mis-tareas-curso">Curso</label>
                        <select id="mis-tareas-curso" class="form-control"></select>
                    </div>
                    <div class="col-sm-4">
                        <label for="mis-tareas-estado">Estado</label>
                        <select id="mis-tareas-estado" class="form-control"></select>
                    </div>
                </div>
                <div class="alert alert-info" id="mis-tareas-vacia" role="status" hidden></div>
                <div class="table-responsive" id="mis-tareas-tabla">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Tarea</th>
                                <th>Curso</th>
                                <th>Unidad</th>
                                <th>Disponible hasta</th>
                                <th>Estado</th>
                                <th class="text-right">Calificación</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane" id="mis-tareas-temas">
                <div class="row push-15">
                    <div class="col-sm-6">
                        <label for="mis-temas-curso">Curso</label>
                        <select id="mis-temas-curso" class="form-control"></select>
                    </div>
                </div>
                <ul class="nav nav-tabs push-15" id="mis-temas-unidades"></ul>
                <div class="alert alert-info" id="mis-temas-aviso" role="status" hidden></div>
                <div class="alert alert-danger" id="mis-temas-error" role="alert" hidden>
                    <span></span>
                    <button type="button" class="btn btn-sm btn-default">Reintentar</button>
                </div>
                <ul class="list-group" id="mis-temas-lista"></ul>
            </div>
        </div>
    </div>
    <div class="alert alert-info" id="mis-tareas-aviso" role="status" hidden></div>
    <div class="alert alert-danger" id="mis-tareas-error" role="alert" hidden>
        <span></span>
        <button type="button" class="btn btn-sm btn-default">Reintentar</button>
    </div>
</div>
