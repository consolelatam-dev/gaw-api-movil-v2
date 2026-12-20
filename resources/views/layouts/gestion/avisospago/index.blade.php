<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Avisos de pago</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Avisos de pago</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="avisos-pago-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" id="avisos-actualizar" title="Actualizar" aria-label="Actualizar la lista"><i class="si si-refresh"></i></button>
                </li>
                <li>
                    <button type="button" onclick="App.blocks('#avisos-pago-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Encargados con pagos vencidos</h3>
        </div>
        <div class="block-content">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <select class="form-control" id="avisos-cobros" aria-label="Cantidad de cobros vencidos">
                            <option value="1-">Cualquier cantidad de cobros</option>
                            <option value="1-1">1 cobro vencido</option>
                            <option value="2-3">2 o 3 cobros vencidos</option>
                            <option value="4-">4 cobros vencidos o más</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <input class="form-control" type="search" id="avisos-texto" placeholder="Buscar encargado o alumno" aria-label="Buscar encargado o alumno">
                    </div>
                </div>
                <div class="col-sm-4">
                    <label class="css-input css-checkbox css-checkbox-success">
                        <input type="checkbox" id="avisos-anteriores"><span></span>
                        Incluir a quienes solo deben de años anteriores
                    </label>
                </div>
                @if(config('movil.avisos_de_pago'))
                <div class="col-sm-2">
                    <button class="btn btn-success btn-block push-10" type="button" id="avisos-boton" disabled>
                        <i class="fa fa-bell"></i> Avisar a <span id="avisos-marcados">0</span>
                    </button>
                </div>
                @endif
            </div>
            <p id="avisos-resumen">Cargando...</p>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="avisos-tabla">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="avisos-todos" aria-label="Marcar a todos los que se les puede avisar" disabled></th>
                            <th>Encargado</th>
                            <th>Alumnos que deben</th>
                            <th class="text-right">Total vencido</th>
                            <th>¿Le llega?</th>
                            <th>Último aviso</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="avisos-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center" id="avisos-modal-titulo"></h3>
                </div>
                <div class="block-content">
                    <p>En su teléfono verán:</p>
                    <div class="well">Tienes un pago pendiente. Toca para ver el detalle</div>
                    <p>No dice el nombre del alumno ni cuánto debe. Después no se les puede volver a avisar en 7 días.</p>
                    <p>Los avisos salen de 7:00 a 19:00. Si lo pides más tarde, salen a la mañana siguiente.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-sm btn-success" type="button" id="avisos-confirmar" data-loading-text="Guardando..."><i class="fa fa-check"></i> Avisar</button>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('app/js/gestion/avisospago.js') }}?version={{ config('version.numero') }}"></script>
