<?php
if (!(session()->has('usardecimalesenreportes'))) {
    Session::put('usardecimalesenreportes', array('es_decimal' => 0));
    Session::put('encabezadosenreportes', array('ver_encabezado' => 0));
}

if (!(session()->has('imprimirticket'))) {
    Session::put('imprimirticket', array('imprimeticket' => 0));
}


?>

<aside id="side-overlay">
    <!-- Side Overlay Scroll Container -->
    <div id="side-overlay-scroll">
        <!-- Side Header -->
        <div class="side-header side-content">
            <!-- Layout API, functionality initialized in App() -> uiLayoutApi() -->
            <button class="btn btn-default pull-right" type="button" data-toggle="layout" data-action="side_overlay_close">
                <i class="fa fa-times"></i>
            </button>
            <span class="font-w600 push-10-l">{{ Auth::user()->cajero }}</span>
        </div>
        <!-- END Side Header -->

        <!-- Side Content -->
        <div class="side-content remove-padding-t">
            <!-- Block -->
            <div class="block pull-r-l">
                <div class="block-header bg-gray-lighter">
                    <ul class="block-options">
                        <li>
                            <button type="button" data-toggle="block-option" data-action="refresh_toggle" data-action-mode="demo"><i class="si si-refresh"></i></button>
                        </li>
                        <li>
                            <button type="button" data-toggle="block-option" data-action="content_toggle"></button>
                        </li>
                    </ul>
                    <h3 class="block-title">Notificaciones</h3>
                </div>
                @can('content-usuariosregistradores')
                    <div class="block-content">
                        <p class="text-danger"><small>* Sujeto al cambio del día de Euro a Quetzal</small></p>
                    </div>
                @endcan
            </div>
            <!-- END Block -->
            <div class="block pull-r-l">
                            <div class="block-header bg-gray-lighter">
                                <ul class="block-options">
                                    <li>
                                        <button type="button" data-toggle="block-option" data-action="refresh_toggle" data-action-mode="demo"><i class="si si-refresh"></i></button>
                                    </li>
                                    <li>
                                        <button type="button" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
                                    </li>
                                </ul>
                                <h3 class="block-title">Configuraciones</h3>
                            </div>
                            <div class="block-content block-content-full">
                                <!-- Users Navigation -->
                                <div class="list-group">
                                    @can('content-admin')
                                        <a  class="list-group-item" href="javacript:void(0);" data-toggle="modal" data-target="#modal-configuracionsistema">
                                            <i class="si si-settings pull-right"></i>Configuración
                                        </a>
                                    @endcan
                                </div>
                                <!-- END Users Navigation -->
                            </div>
                        </div>
            <!-- Quick Settings -->
            <div class="block pull-r-l">
                <div class="block-header bg-gray-lighter">
                    <ul class="block-options">
                        <li>
                            <button type="button" data-toggle="block-option" data-action="content_toggle"></button>
                        </li>
                    </ul>
                    <h3 class="block-title">Ajustes</h3>
                </div>
                <div class="block-content">
                    @can('content-usuariosregistradores')
                        @if(Session('encabezadosenreportes')['ver_encabezado'] == 1)
                            <div class="row">
                                <div class="col-xs-8">
                                    <div class="font-s13 font-w600">Encabezados en reportes</div>
                                    <div class="font-s13 font-w400 text-muted">Los reportes, tendran encabezado del establecimiento.</div>
                                </div>
                                <div class="col-xs-4 text-right">
                                    <label class="css-input switch switch-sm switch-primary push-10-t">
                                        <input type="checkbox" checked="" class="cambiarestadodelencabezado"><span></span>
                                    </label>
                                </div>
                            </div>
                            @else
                                <div class="row">
                                    <div class="col-xs-8">
                                        <div class="font-s13 font-w600">Encabezados en reportes</div>
                                        <div class="font-s13 font-w400 text-muted">Los reportes no tendrán encabezado del establecimiento.</div>
                                    </div>
                                    <div class="col-xs-4 text-right">
                                        <label class="css-input switch switch-sm switch-primary push-10-t">
                                            <input type="checkbox"  class="cambiarestadodelencabezado"><span></span>
                                        </label>
                                    </div>
                                </div>
                        @endif

                        @if(Session('imprimirticket')['imprimeticket'] == 1)
                            <div class="row">
                                <div class="col-xs-8">
                                    <div class="font-s13 font-w600">Imprimir ticket</div>
                                    <div class="font-s13 font-w400 text-muted">Se emite ticket.</div>
                                </div>
                                <div class="col-xs-4 text-right">
                                    <label class="css-input switch switch-sm switch-primary push-10-t">
                                        <input type="checkbox" checked="" class="cambiarimpresion"><span></span>
                                    </label>
                                </div>
                            </div>
                            @else
                                <div class="row">
                                    <div class="col-xs-8">
                                        <div class="font-s13 font-w600">Imprimir ticket</div>
                                        <div class="font-s13 font-w400 text-muted">No se emite ticket.</div>
                                    </div>
                                    <div class="col-xs-4 text-right">
                                        <label class="css-input switch switch-sm switch-primary push-10-t">
                                            <input type="checkbox"  class="cambiarimpresion"><span></span>
                                        </label>
                                    </div>
                                </div>
                        @endif
                    @endcan
                    @if(Session('usardecimalesenreportes')['es_decimal'] == 1)
                    <div class="row">
                        <div class="col-xs-8">
                            <div class="font-s13 font-w600">Decimales en reporte notas.</div>
                            <div class="font-s13 font-w400 text-muted">Los promedios seran con decimales</div>
                        </div>
                        <div class="col-xs-4 text-right">
                            <label class="css-input switch switch-sm switch-primary push-10-t">
                                <input type="checkbox" checked="" class="botonescambiarsesiondecimales"><span></span>
                            </label>
                        </div>
                    </div>
                    @else
                        <div class="row">
                            <div class="col-xs-8">
                                <div class="font-s13 font-w600">Decimales en reporte notas.</div>
                                <div class="font-s13 font-w400 text-muted">Los promedios seran aproximados</div>
                            </div>
                            <div class="col-xs-4 text-right">
                                <label class="css-input switch switch-sm switch-primary push-10-t">
                                    <input type="checkbox"  class="botonescambiarsesiondecimales"><span></span>
                                </label>
                            </div>
                        </div>
                    @endif
            </div>
        </div>
    </div>
</aside>
