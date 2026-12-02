<style type="text/css">
    @media print {
        a[href]:after {
          content: none !important;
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
            @if(Session('PARAMETROS')['ENCABEZADO_REPORTES'] === "TRUE")
                <div class="row items-push-2x">
                    <!-- Company Info -->
                    <div class="col-xs-5 col-sm-5 col-lg-5">
                        <strong><p><span data-parametro="ESTABLECIMIENTO">{{ Session::get('PARAMETROS')['ESTABLECIMIENTO']}}</span> <br><span data-parametro="NOMBRE_EMISOR">{{ Session::get('PARAMETROS')['NOMBRE_EMISOR']}}</span> </p></strong>
                        <address>
                            <i class="fa fa-map-marker"></i> <span data-parametro="DIRECCION">{{ Session::get('PARAMETROS')['DIRECCION']}}</span>, <span data-parametro="MUNICIPIO">{{ Session::get('PARAMETROS')['MUNICIPIO']}}</span>, <span data-parametro="DEPARTAMENTO">{{ Session::get('PARAMETROS')['DEPARTAMENTO']}}</span><br><span data-ocultar-si-vacio="NIT_EMISOR">NIT: <span data-parametro="NIT_EMISOR">{{ Session::get('PARAMETROS')['NIT_EMISOR']}}</span><br></span>
                            <i class="si si-link"></i> <a href="http://{{ Session::get('PARAMETROS')['PAGINA']}}" target="_blank" data-parametro="PAGINA" data-parametro-href="http://|PAGINA">{{ Session::get('PARAMETROS')['PAGINA']}}</a> <br>
                            <i class="si si-envelope"></i> <a href="mailto:{{ Session::get('PARAMETROS')['CORREO']}}" data-parametro="CORREO" data-parametro-href="mailto:|CORREO">{{ Session::get('PARAMETROS')['CORREO']}}</a> <br>
                            <i class="si si-call-end"></i> <a href="tel:{{Session::get('PARAMETROS')['TELEFONO']}}" data-parametro="TELEFONO" data-parametro-href="tel:|TELEFONO">{{Session::get('PARAMETROS')['TELEFONO']}}</a>
                        </address>
                    </div>
                    <!-- END Company Info -->
                    <div class="col-xs-3 col-sm-3 col-lg-3">
                        <div class="logo">
                            <img src="{{ Session::get('PARAMETROS')['LOGO']}}" class="col-sm-6 " data-parametro-src="LOGO">
                        </div>
                    </div>
                    <!-- Client Info -->
                    <div class="col-xs-4 col-sm-4 col-lg-4 text-right">
                        <strong><p id="estudiante-nombre"></p></strong>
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
                
                <div class="row" id="fel-certificacion" hidden>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <ul class="list-unstyled" style="float:left;">
                            <li>SERIE: <span id="fel-serie" class="text-muted"></span></li>
                            <li>NÚMERO: <span id="fel-numero" class="text-muted"></span></li>
                            <li>NÚMERO DE AUTORIZACIÓN: <span id="fel-uuid" class="text-muted"></span></li>
                            <li>CERTIFICADOR: <span id="fel-certificador" class="text-muted"></span></li>
                            <li>NIT DEL CERTIFICADOR: <span id="fel-certificador-nit" class="text-muted"></span></li>
                            <li><span id="fel-link" class="text-muted"></span></li>
                        </ul>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <ul class="list-unstyled" style="float:left;">
                            <li>FECHA DE EMISIÓN: <span id="recibo-fecha" class="text-muted"></span></li>
                            <li><span id="usuario-nombre-cajero" class="text-muted"></span></li>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <p style="float:right;"> Firma y Sello</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-lg-12 col-md-12">
                        <hr style="border-top:1px #black solid;">
                        <ul class="list-unstyled" id="list-frases">
                        </ul>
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