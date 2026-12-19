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
            <div class="block block-bordered">
                <div class="block-header">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group input-group-lg has-success">
                                <select class="form-control" id="acceso-ciclo" aria-label="Ciclo">
                                    @foreach ($ciclos as $ciclo)
                                        <option value="{{ $ciclo->id }}" @if ($ciclo->ciclo == date('Y')) selected @endif>{{ $ciclo->ciclo }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group input-group-lg has-success">
                                <select class="form-control" id="acceso-seccion" aria-label="Sección"></select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <button class="btn btn-lg btn-success btn-block push-10" type="button" id="acceso-boton-hoja" data-configurado="{{ $faltaCodigoDelColegio ? 0 : 1 }}" disabled>
                                <i class="si si-printer"></i> Generar hoja
                            </button>
                        </div>
                        <div class="col-sm-3">
                            <form id="acceso-form-buscar">
                                <div class="input-group input-group-lg has-success">
                                    <input class="form-control" type="text" id="acceso-texto" placeholder="Buscar persona" aria-label="Nombre o carnet">
                                    <span class="input-group-btn">
                                        <button class="btn btn-success" type="submit" aria-label="Buscar"><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="block-content">
                    <p id="acceso-resumen">Elige una sección o busca a una persona.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="acceso-tabla">
                            <thead></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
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
<script src="{{ asset('app/js/gestion/accesoapp.js') }}?version={{ config('version.numero') }}"></script>
