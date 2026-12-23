<div class="block-header bg-flat-dark">
    <h3 class="block-title text-white" id="mi-tarea-titulo">Tarea</h3>
</div>
<div class="block-content">
    <div class="push-15">
        <button type="button" class="btn btn-sm btn-default" id="mi-tarea-volver"><i class="fa fa-arrow-left"></i> Mis tareas</button>
    </div>
    <div class="alert alert-info" id="mi-tarea-aviso" role="status" hidden></div>
    <div class="alert alert-danger" id="mi-tarea-error" role="alert" hidden>
        <span></span>
        <button type="button" class="btn btn-sm btn-default">Reintentar</button>
    </div>
    <div id="mi-tarea-contenido" hidden>
        <div class="row">
            <div class="col-md-7">
                <p><span id="mi-tarea-lugar"></span> <span class="label" id="mi-tarea-estado"></span></p>
                <strong>Descripción</strong>
                <p id="mi-tarea-instrucciones" style="white-space: pre-line; word-wrap: break-word;"></p>
                <div class="row">
                    <div class="col-xs-6 col-sm-4">
                        <strong>Disponible desde</strong>
                        <p id="mi-tarea-abre"></p>
                    </div>
                    <div class="col-xs-6 col-sm-4">
                        <strong>Disponible hasta</strong>
                        <p id="mi-tarea-vence"></p>
                    </div>
                    <div class="col-xs-6 col-sm-4">
                        <strong>Valor</strong>
                        <p id="mi-tarea-valor"></p>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="block block-bordered">
                    <div class="block-header bg-gray-lighter">
                        <h3 class="block-title">Tu entrega</h3>
                    </div>
                    <div class="block-content">
                        <p id="mi-entrega-mensaje"></p>
                        <div id="mi-entrega-hecha" hidden>
                            <p class="h3 push-15" id="mi-entrega-nota"></p>
                            <p><a class="btn btn-info" id="mi-entrega-abrir" target="_blank" rel="noopener" style="max-width: 100%; overflow: hidden; text-overflow: ellipsis;"></a></p>
                        </div>
                        <div class="push-15" id="mi-entrega-elegir" hidden>
                            <p id="mi-entrega-archivo" style="word-wrap: break-word;"></p>
                            <input type="file" id="mi-entrega-input" accept=".jpg,.jpeg,.png,.bmp,.gif,.pdf,.doc,.docx,.xls,.xlsx,.txt" aria-label="Archivo de tu entrega" style="display: none;">
                            <button type="button" class="btn btn-default" id="mi-entrega-buscar"><i class="fa fa-paperclip"></i> <span></span></button>
                            <button type="button" class="btn btn-success" id="mi-entrega-enviar"><i class="fa fa-send"></i> <span></span></button>
                            <div class="text-danger push-5-t" id="mi-entrega-error" role="alert"></div>
                            <p class="text-muted push-10-t" id="mi-entrega-tope"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="mi-tarea-comentarios">
            <h4 class="push-10">Comentarios</h4>
            @include('layouts/e_learning/dashboard/comentarios_de_tarea')
        </div>
    </div>
</div>
