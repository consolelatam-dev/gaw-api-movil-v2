<style type="text/css">
    @media print {
        a[href]:after {
          {{--  content: none !important;  --}}
          display: none;
          visibility: hidden;
        }
      }
</style>
<div class="content content-boxed" id="content-boletapago" hidden>
    <div class="block">
        <div class="block-header">
            <ul class="block-options">
                <li>
                    <!-- Print Page functionality is initialized in App() -> uiHelperPrint() -->
                    <button type="button" onclick="App.initHelper('print-page');"><i class="si si-printer"></i> Imprimir</button>
                </li>
                <li>
                    <button type="button" data-toggle="block-option" data-action="refresh_toggle" id="Boton-terminar-pago" data-action-mode="demo"><i class="si si-refresh"></i> Continuar</button>
                </li>
            </ul>
            <h3 class="block-title" id="recibo-numero">#INV0625</h3>
        </div>
        <div class="block-content block-content-narrow">
            <!-- Invoice Info -->
            <div class="h1 text-center push-30-t push-30 hidden-print">RECIBO</div>
            <hr class="hidden-print">
            @if(Session('encabezadosenreportes')['ver_encabezado'] == 1)
                <div class="row items-push-2x">
                    <!-- Company Info -->
                    <div class="col-xs-6 col-sm-4 col-lg-3">
                        <p class="h2 font-w400 push-5">{{ Session::get('datosestablecimiento')['establecimiento']}}</p>
                        <address>
                            <i class="fa fa-map-marker"></i> {{ Session::get('datosestablecimiento')['direccion']}}<br>
                            <i class="si si-link"></i> <a href="http://{{ Session::get('datosestablecimiento')['pagina']}}" target="_blank">{{ Session::get('datosestablecimiento')['pagina']}}</a> <br>
                            <i class="si si-envelope"></i> <a href="mailto:{{ Session::get('datosestablecimiento')['correo']}}">{{ Session::get('datosestablecimiento')['correo']}}</a> <br>
                            <i class="si si-call-end"></i> <a href="tel:{{Session::get('datosestablecimiento')['telefono']}}">{{Session::get('datosestablecimiento')['telefono']}}</a>
                        </address>
                    </div>
                    <!-- END Company Info -->
                    <!-- Client Info -->
                    <div class="col-xs-6 col-sm-4 col-sm-offset-4 col-lg-3 col-lg-offset-6 text-right">
                        <p class="h2 font-w400 push-5" id="estudiante-nombre"></p>
                        <address>
                            <span id="estudiante-carnet"></span><br>
                            <span  id="estudiante-grado"></span><br>
                            <i class="si si-call-end"></i> <span id="estudiante-telefono"></span>
                        </address>
                    </div>
                    <!-- END Client Info -->
                </div>
                <!-- END Invoice Info -->
            @else
                <!-- Client Info -->
                <div class="row">
                    <div class="col-sm-12 col-xs-6 col-md-6">
                        <strong>Estudiante: </strong><span id="estudiante-nombre"></span>
                    </div>
                    <div class="col-sm-12 col-xs-6 col-md-6">
                        <strong>Carnet: </strong><span id="estudiante-carnet"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-xs-6 col-md-6">
                        <strong>Grado: </strong><span  id="estudiante-grado"></span>
                    </div>
                    <div class="col-sm-12 col-xs-6 col-md-6">
                        <strong>Telefonos: </strong><span id="estudiante-telefono"></span>
                    </div>
                </div>
                <!-- END Client Info -->
                <br>
            @endif

            <!-- Table -->
            <div class="table-responsive push-50" id="ContenidoTablasDePago">
                    
            </div>
            <!-- END Table -->
            <!-- Invoice Box Info -->
            <div style="position:static;">    
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <ul class="list-unstyled" style="float:left;">
                            <li>Usuario: <span id="usuario-nombre-cajero" class="text-muted"></span></li>
                            <li><span id="recibo-fecha" class="text-muted"></span></li>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <p style="float:right;"> Firma y Sello</p>
                    </div>
                </div>
            </div>
            <!-- End Invoice Box Info -->
            <!-- Footer -->
            <hr class="hidden-print">
            <p class="text-muted text-center hidden-print"><small>Muchas gracias por formar parte de nosotros. ¡Esperamos trabajar con usted nuevamente!</small></p>
            <!-- END Footer -->
        </div>      
    </div>
</div>