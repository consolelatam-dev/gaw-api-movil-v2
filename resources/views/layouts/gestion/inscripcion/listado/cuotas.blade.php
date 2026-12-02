<div class="tab-pane active" id="cuotas-por-pagar" >
    <div class="block block-bordered">
        <div class="block-header bg-flat-light">
            <h2 class="block-title text-center text-white">Inscripcion</h2>
        </div>
        <div class="block-content">
            <div class="block">
                <div class="block-header">
                    <ul class="block-options">
                        <li>
                            <button type="button" id="btn-print-list-payment-per-year" title="Imprimir listado de cuotas"><i class="si si-printer"></i> Imprimir</button>
                        </li>
                    </ul>
                </div>
                <div class="block-content block-content-narrow" id="list-payment-per-year">
                    <div class="h1 text-center push-30-t push-30 hidden-print">Cuotas del ciclo {{ session()->get('ciclo')->ciclo }}</div>
                    <hr>
                    <div class="row items-push-2x">
                        <!-- Company Info -->
                        <div class="col-xs-6 col-sm-4 col-lg-3">
                            <p class="h2 font-w400 push-5" data-parametro="ESTABLECIMIENTO">{{ Session::get('PARAMETROS')['ESTABLECIMIENTO']}}</p>
                            <address>
                                <i class="fa fa-map-marker"></i> <span data-parametro="DIRECCION">{{ Session::get('PARAMETROS')['DIRECCION']}}</span><br>
                                <i class="si si-link"></i> <a href="http://{{ Session::get('PARAMETROS')['PAGINA']}}" target="_blank" data-parametro="PAGINA" data-parametro-href="http://|PAGINA">{{ Session::get('PARAMETROS')['PAGINA']}}</a> <br>
                                <i class="si si-envelope"></i> <a href="mailto:{{ Session::get('PARAMETROS')['CORREO']}}" data-parametro="CORREO" data-parametro-href="mailto:|CORREO">{{ Session::get('PARAMETROS')['CORREO']}}</a> <br>
                                <i class="si si-call-end"></i> <a href="tel:{{Session::get('PARAMETROS')['TELEFONO']}}" data-parametro="TELEFONO" data-parametro-href="tel:|TELEFONO">{{Session::get('PARAMETROS')['TELEFONO']}}</a>
                            </address>
                        </div>
                        <!-- END Company Info -->
                        <!-- Client Info -->
                        <div class="col-xs-6 col-sm-4 col-sm-offset-4 col-lg-3 col-lg-offset-6 text-right">
                            <p class="h2 font-w400 push-5" id="boleta-inscripcion-estudiante-nombre"></p>
                            <address>
                                <span id="boleta-inscripcion-estudiante-edad"></span> años.<br>
                                <span id="boleta-inscripcion-estudiante-email"></span><br>
                                <i class="si si-call-end"></i> <span id="boleta-inscripcion-estudiante-telefono"></span>
                            </address>
                        </div>
                        <!-- END Client Info -->
                    </div>
                    <!-- END Invoice Info -->
                    <div class="table-responsive push-50">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="info">
                                    <th colspan="4" class="text-center">
                                        Información del Grado
                                    </th>
                                </tr>
                                <tr class="info">
                                    <th>Nombre</th>
                                    <th>Nivel</th>
                                    <th>Sección</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="boleta-inscripcion-grado-nombre">Primero</td>
                                    <td id="boleta-inscripcion-grado-nivel">Matutina</td>
                                    <td id="boleta-inscripcion-grado-seccion">A</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive push-50">
                        <table class="table table-bordered table-hover" id="tabla-boleta-inscripciones">
                            <thead>
                                <tr class="info">
                                    <th colspan="4" class="text-center">Pagos</th>
                                </tr>
                                <tr class="info">
                                    <th>#</th>
                                    <th class="text-center">Descripcion</th>
                                    <th class="text-center">Monto</th>
                                    <th class="text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <!-- Invoice Box Info -->
                    <div style="position:static;">    
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-lg-6">
                                <ul class="list-unstyled" style="float:left;">
                                    <li>Usuario: <span class="text-muted">{{Auth()->user()->short_name}}</span></li>
                                    <li><span id="recibo-fecha" class="text-muted"><?php echo Date('d-m-Y H:i:s') ?> </span></li>
                                </ul>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6">
                                <p style="float:right;"> Firma y Sello</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Invoice Box Info -->
                </div>
                <!-- Footer -->
                <hr class="hidden-print">
                <p class="text-muted text-center hidden-print"><small>Muchas gracias por formar parte de nosotros. ¡Esperamos trabajar con usted nuevamente!</small></p>
                <!-- END Footer -->
            </div>
        </div>
    </div>
</div>