<link rel="stylesheet" href="{{ asset('assets/css/pantallas-app.css') }}?version={{ config('version.numero') }}">
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Cobranza</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Cobranza</li>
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
            @if(config('movil.avisos_de_pago'))
            <div class="alert alert-warning hidden" id="avisos-detenido" role="alert">
                <strong>Los avisos no están saliendo.</strong> <span id="avisos-ultima-corrida"></span>
                Los que pidas quedan en espera y, si pasan 24 horas, ya no salen. Avisa al encargado del sistema.
            </div>
            @endif
            <div class="row">
                <div class="col-sm-2">
                    <div class="form-group">
                        <select class="form-control" id="avisos-ciclo" aria-label="Ciclo">
                            @foreach ($ciclos as $ciclo)
                            <option value="{{ $ciclo }}"@if ($ciclo === $cicloActual) selected @endif>{{ $ciclo }}</option>
                            @endforeach
                            <option value="todos">Todos los ciclos</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <input class="form-control" type="search" id="avisos-texto" placeholder="Buscar encargado o alumno" aria-label="Buscar encargado o alumno">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <select class="form-control" id="avisos-llega" aria-label="Si recibe avisos en la app">
                            <option value="">Con y sin avisos en la app</option>
                            <option value="si">Reciben avisos en la app</option>
                            <option value="no">No reciben: hay que llamar</option>
                        </select>
                    </div>
                </div>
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
            </div>
            <div class="app-cifras hidden" id="avisos-cifras">
                <div><strong id="avisos-total"></strong><span id="avisos-total-texto"></span></div>
                <div><strong id="avisos-encargados"></strong><span>Encargados que deben</span></div>
                <div><strong id="avisos-reciben"></strong><span>Reciben avisos en la app</span></div>
            </div>
            <p id="avisos-resumen">Cargando...</p>
            @if(config('movil.avisos_de_pago'))
            <div class="app-acciones">
                <label class="css-input css-checkbox css-checkbox-success">
                    <input type="checkbox" id="avisos-todos" disabled><span></span>
                    <span id="avisos-todos-texto"></span>
                </label>
                <button class="btn btn-success" type="button" id="avisos-boton" disabled>
                    <i class="fa fa-bell"></i> Avisar a <span id="avisos-marcados">0</span>
                </button>
            </div>
            @endif
            <div class="table-responsive app-marco">
                <table class="table table-bordered table-striped table-hover app-tabla" id="avisos-tabla">
                    <thead>
                        <tr>
                            @if(config('movil.avisos_de_pago'))
                            <th>Avisar</th>
                            @endif
                            <th>Encargado</th>
                            <th>Alumnos que deben</th>
                            <th class="text-right">Total vencido</th>
                            <th>Contacto</th>
                            <th>Último aviso</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="app-paginas hidden" id="avisos-paginas"></div>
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
<script src="{{ asset('app/js/gestion/paginador.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('app/js/gestion/avisospago.js') }}?version={{ config('version.numero') }}"></script>
