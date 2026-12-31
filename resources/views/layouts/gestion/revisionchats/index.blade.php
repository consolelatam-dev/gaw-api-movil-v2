<link rel="stylesheet" href="{{ asset('assets/css/pantallas-app.css') }}?version={{ config('version.numero') }}">
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Revisión de chats</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Revisión de chats</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed">
        <div class="block-header bg-flat-dark">
            <h3 class="block-title">Revisión de chats</h3>
        </div>
        <div class="block-content">
            @if (!$encendido)
                <div class="alert alert-warning">El colegio no tiene el chat encendido.</div>
            @else
            <div id="revision-lista">
                <div class="alert alert-info">
                    Son conversaciones privadas entre un alumno y su docente. Para leer una hay que escribir el motivo, y queda registrado quién la abrió.
                </div>
                <form id="revision-form-buscar">
                    <div class="form-group">
                        <div class="input-group">
                            <input class="form-control" type="search" id="revision-texto" placeholder="Nombre o carnet del alumno" aria-label="Nombre o carnet del alumno">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="submit"><i class="fa fa-search"></i> Buscar</button>
                            </span>
                        </div>
                    </div>
                </form>
                <div class="app-acciones">
                    <p class="remove-margin-b" id="revision-resumen">Busca a un alumno.</p>
                    <button class="btn btn-sm btn-default hidden" type="button" id="revision-otros"><i class="fa fa-arrow-left"></i> Volver a los alumnos</button>
                </div>
                <div class="table-responsive app-marco">
                    <table class="table table-bordered table-striped table-hover app-tabla" id="revision-tabla">
                        <thead></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div id="revision-chat" class="app-chat hidden">
                <div class="app-chat-cabecera">
                    <button class="btn btn-default" type="button" id="revision-volver"><i class="fa fa-arrow-left"></i> Volver</button>
                    <div class="app-chat-titulo">
                        <h4 class="font-w600" id="revision-chat-titulo"></h4>
                        <div class="text-muted" id="revision-chat-motivo"></div>
                    </div>
                </div>
                <div class="app-chat-lados">
                    <div><small>Alumno</small><strong id="revision-chat-alumno"></strong></div>
                    <div><small>Docente</small><strong id="revision-chat-docente"></strong></div>
                </div>
                <div class="app-chat-caja" id="revision-caja" tabindex="0" role="region" aria-label="Mensajes de la conversación">
                    <div class="app-chat-aviso" id="revision-aviso" role="status"></div>
                    <div class="app-chat-mensajes" id="revision-mensajes"></div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@if ($encendido)
<div class="modal fade" id="revision-modal" tabindex="-1" role="dialog" aria-labelledby="revision-modal-titulo">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="revision-form-motivo">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header bg-success">
                        <ul class="block-options">
                            <li>
                                <button data-dismiss="modal" type="button" aria-label="Cerrar"><i class="si si-close"></i></button>
                            </li>
                        </ul>
                        <h3 class="block-title text-center" id="revision-modal-titulo">Leer esta conversación</h3>
                    </div>
                    <div class="block-content">
                        <p id="revision-modal-cual"></p>
                        <div class="form-group" id="revision-grupo-motivo">
                            <label for="revision-motivo">¿Por qué necesitas leerla?</label>
                            <textarea class="form-control" id="revision-motivo" rows="3" maxlength="{{ $motivoMaximo }}" data-minimo="{{ $motivoMinimo }}" placeholder="Ejemplo: queja de la mamá del alumno"></textarea>
                            <div class="help-block" id="revision-error" role="alert"></div>
                        </div>
                        <p class="text-muted">Se guarda tu nombre, la fecha y este motivo. Los demás administradores lo ven.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>
                    <button class="btn btn-sm btn-success" type="submit" id="revision-abrir" data-loading-text="Abriendo..."><i class="fa fa-check"></i> Abrir</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('app/js/chats/globos-de-chat.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('app/js/gestion/revisionchats.js') }}?version={{ config('version.numero') }}"></script>
@endif
