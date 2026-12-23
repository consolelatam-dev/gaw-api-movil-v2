<div class="block-header bg-flat-dark">
    <h3 class="block-title text-white" id="una-tarea-titulo">Tarea</h3>
</div>
<div class="block-content">
    <div class="push-15">
        <button type="button" class="btn btn-sm btn-default" id="una-tarea-volver"><i class="fa fa-arrow-left"></i> Tareas de la unidad</button>
        <span id="una-tarea-acciones" hidden>
            <button type="button" class="btn btn-sm btn-info" id="contenido-maestro-detalle-tarea-editar-tarea"><i class="fa fa-pencil"></i> Editar tarea</button>
            <button type="button" class="btn btn-sm btn-default" id="contenido-maestro-detalle-tarea-asignar-tarea"><i class="fa fa-user-plus"></i> Asignar tarea</button>
        </span>
    </div>
    <div class="alert alert-info" id="una-tarea-aviso" role="status" hidden></div>
    <div class="alert alert-danger" id="una-tarea-error" role="alert" hidden>
        <span></span>
        <button type="button" class="btn btn-sm btn-default">Reintentar</button>
    </div>
    <div id="una-tarea-contenido" hidden>
        <div class="row">
            <div class="col-md-6">
                <strong>Descripción</strong>
                <p id="una-tarea-instrucciones" style="white-space: pre-line; word-wrap: break-word;"></p>
            </div>
            <div class="col-xs-6 col-md-3">
                <strong>Disponible</strong>
                <p id="una-tarea-fechas" style="white-space: pre-line;"></p>
            </div>
            <div class="col-xs-6 col-md-3">
                <strong>Valor</strong>
                <p id="una-tarea-valor"></p>
            </div>
        </div>
        <ul class="nav nav-tabs push-15" role="tablist">
            <li role="presentation" class="active">
                <a href="#una-tarea-entregas" aria-controls="una-tarea-entregas" role="tab" data-toggle="tab">Entregas <span class="label label-warning" id="una-tarea-por-calificar"></span></a>
            </li>
            <li role="presentation">
                <a href="#una-tarea-comentarios" aria-controls="una-tarea-comentarios" role="tab" data-toggle="tab">Comentarios</a>
            </li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="una-tarea-entregas">
                <div class="alert alert-info" id="una-tarea-sin-alumnos" hidden>Ningún alumno tiene esta tarea. Usa "Asignar tarea".</div>
                <div class="table-responsive" id="una-tarea-tabla">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Entregado</th>
                                <th>Archivo</th>
                                <th>Estado</th>
                                <th style="min-width: 230px;">Calificación</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane" id="una-tarea-comentarios">
                <div class="alert alert-info" id="una-tarea-comentarios-aviso" role="status" hidden></div>
                <div class="alert alert-danger" id="una-tarea-comentarios-error" role="alert" hidden>
                    <span></span>
                    <button type="button" class="btn btn-sm btn-default">Reintentar</button>
                </div>
                <div class="push-15" id="una-tarea-comentarios-anteriores" hidden>
                    <button type="button" class="btn btn-sm btn-default">Ver comentarios anteriores</button>
                </div>
                <ul class="list-group push-15" id="una-tarea-comentarios-lista"></ul>
                <div class="push-20" id="una-tarea-comentario-nuevo">
                    <div class="input-group">
                        <input type="text" class="form-control" id="una-tarea-comentario" maxlength="255" placeholder="Comentario" aria-label="Comentario" autocomplete="off">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-info" id="una-tarea-comentario-enviar">Enviar</button>
                        </span>
                    </div>
                    <div class="text-danger push-5-t" role="alert"></div>
                </div>
            </div>
        </div>
    </div>
</div>
