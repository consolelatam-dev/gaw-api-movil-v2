<link rel="stylesheet" href="{{ asset('assets/css/pantallas-app.css') }}?version={{ config('version.numero') }}">
<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Acceso a la app</small>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Acceso a la app</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="acceso-app-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#acceso-app-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Acceso a la app</h3>
        </div>
        <div class="block-content">
            @if ($faltaCodigoDelColegio)
                <div class="alert alert-warning">
                    Falta configurar el código del colegio. Mientras tanto no se pueden generar códigos: avisa a soporte.
                </div>
            @endif
            @if (!$ciclos)
                <div class="alert alert-warning">
                    Falta crear el ciclo {{ $cicloActual }} y sus secciones. Mientras tanto solo puedes generar códigos por persona.
                </div>
            @endif
            <div class="row">
                <div class="col-sm-8">
                    <h4 class="font-w600 push-10">Hoja para una sección{{ count($ciclos) === 1 ? ' de ' . $ciclos[0]->ciclo : '' }}</h4>
                    <div class="row">
                        <div class="col-sm-3{{ count($ciclos) < 2 ? ' hidden' : '' }}" id="acceso-elegir-ciclo">
                            <div class="form-group">
                                <select class="form-control" id="acceso-ciclo" aria-label="Ciclo">
                                    @foreach ($ciclos as $ciclo)
                                        <option value="{{ $ciclo->id }}">{{ $ciclo->ciclo }}{{ $ciclo->ciclo == $cicloActual ? ' (actual)' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="{{ count($ciclos) < 2 ? 'col-sm-8' : 'col-sm-5' }}">
                            <div class="form-group">
                                <select class="form-control" id="acceso-seccion" aria-label="Sección"></select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <button class="btn btn-success btn-block" type="button" id="acceso-boton-hoja" data-configurado="{{ $faltaCodigoDelColegio ? 0 : 1 }}" disabled>
                                    <i class="si si-printer"></i> Generar hoja
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <h4 class="font-w600 push-10">Código para una persona</h4>
                    <form id="acceso-form-buscar">
                        <div class="form-group">
                            <div class="input-group">
                                <input class="form-control" type="search" id="acceso-texto" placeholder="Nombre o carnet" aria-label="Nombre o carnet">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="submit"><i class="fa fa-search"></i> Buscar</button>
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="app-cifras hidden" id="acceso-cifras">
                <div><strong id="acceso-sin-codigo"></strong><span>Sin código</span></div>
                <div><strong id="acceso-vigentes"></strong><span>Con código vigente</span></div>
                <div><strong id="acceso-activas"></strong><span>Con cuenta activa</span></div>
            </div>
            <p id="acceso-resumen">Elige una sección o busca a una persona.</p>
            <div class="table-responsive app-marco">
                <table class="table table-bordered table-striped table-hover app-tabla" id="acceso-tabla">
                    <thead></thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="app-paginas hidden" id="acceso-paginas"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="acceso-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center" id="acceso-modal-titulo"></h3>
                </div>
                <div class="block-content">
                    <ul id="acceso-modal-detalle"></ul>
                    <div class="form-group" id="acceso-modal-vigentes">
                        <label class="css-input css-checkbox css-checkbox-success">
                            <input type="checkbox" id="acceso-cambiar-vigentes"><span></span>
                            Cambiar también los códigos vigentes. Los papeles ya entregados dejan de servir.
                        </label>
                    </div>
                    <div class="alert alert-info">Imprime o guarda la hoja al recibirla: los códigos no se pueden volver a ver.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-sm btn-success" type="button" id="acceso-confirmar" data-loading-text="Generando..."><i class="fa fa-check"></i> Generar</button>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('app/js/gestion/paginador.js') }}?version={{ config('version.numero') }}"></script>
<script src="{{ asset('app/js/gestion/accesoapp.js') }}?version={{ config('version.numero') }}"></script>
