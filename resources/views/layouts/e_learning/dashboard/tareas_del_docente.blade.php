<div class="block-header bg-flat-dark">
    <h3 class="block-title text-white" id="tareas-docente-titulo">Tareas por unidad</h3>
</div>
<div class="block-content">
    <div id="tareas-docente-contenido" hidden>
        <div class="row push-15">
            <div class="col-sm-6 col-lg-4">
                <label for="tareas-docente-grado">Grado y sección</label>
                <select id="tareas-docente-grado" class="form-control"></select>
            </div>
            <div class="col-sm-6 col-lg-4">
                <label for="tareas-docente-clase">Curso</label>
                <select id="tareas-docente-clase" class="form-control"></select>
            </div>
            <div class="col-sm-12 col-lg-4 text-right" style="padding-top: 25px;">
                <button id="contenido-maestro-temas-abrir-modal-nuevo-tema" type="button" class="btn btn-default" disabled>
                    <i class="fa fa-plus"></i> Nuevo tema
                </button>
                <button id="contenido-maestro-tareas-abrir-modal-nueva-tarea" type="button" class="btn btn-success" disabled>
                    <i class="fa fa-plus"></i> Nueva tarea
                </button>
            </div>
        </div>
        <ul class="nav nav-tabs push-15" id="tareas-docente-unidades"></ul>
        <div class="table-responsive" id="tareas-docente-tabla" hidden>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Tarea</th>
                        <th>Disponible desde</th>
                        <th>Disponible hasta</th>
                        <th class="text-right">Valor</th>
                        <th class="text-right">Entregadas</th>
                        <th class="text-right">Por calificar</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <div class="alert alert-info" id="tareas-docente-aviso" role="status" hidden></div>
    <div class="alert alert-danger" id="tareas-docente-error" role="alert" hidden>
        <span></span>
        <button type="button" class="btn btn-sm btn-default">Reintentar</button>
    </div>
</div>
