<div class="tab-pane" id="ficha-inscripcion">
    <div class="block block-bordered">
        <div class="block-header bg-flat-light">
            <h2 class="block-title text-center text-white">Ficha de Inscripción</h2>
        </div>
        <div class="block-content">
            <div class="block">
                <div class="block-header">
                    <ul class="block-options">
                        <li>
                            <button type="button" id="btn-download-registration-form-student" title="Descargar ficha usando plantilla oficial">
                                <i class="si si-cloud-download"></i> Descargar
                            </button>
                        </li>
                        <li>
                            <button type="button" id="btn-print-form-register" title="Imprimir ficha del sistema"><i class="si si-printer"></i> Imprimir</button>
                        </li>
                    </ul>
                </div>
                <div class="block-content block-content-narrow" id="registration-form-student">
                    <!-- Invoice Info -->
                    <div class="h1 text-center push-30-t push-30 hidden-print">Ficha de Inscripción</div>
                    <hr>
                    <div class="row items-push-2x">
                        <!-- Logo Info -->
                        <div class="col-xs-12 col-sm-12 col-md-2 col-lg-2">
                            <div style="float: left; margin-top: 20px;">
                                <img src="{{Session::get('PARAMETROS')['LOGO']}}" width="90px" data-parametro-src="LOGO">
                            </div>
                        </div>
                        <!-- END Logo Info -->
                        <!-- Company Info -->
                        <div class="col-xs-12 col-sm-12 col-md-10 col-lg-10">
                            <p class="h2 font-w400 push-5" data-parametro="ESTABLECIMIENTO">{{ Session::get('PARAMETROS')['ESTABLECIMIENTO']}}</p>
                            <address>
                                <i class="fa fa-map-marker"></i> <span data-parametro="DIRECCION">{{ Session::get('PARAMETROS')['DIRECCION']}}</span><br>
                                <i class="si si-link"></i> <a href="http://{{ Session::get('PARAMETROS')['PAGINA']}}" target="_blank" data-parametro="PAGINA" data-parametro-href="http://|PAGINA">{{ Session::get('PARAMETROS')['PAGINA']}}</a> <br>
                                <i class="si si-envelope"></i> <a href="mailto:{{ Session::get('PARAMETROS')['CORREO']}}" data-parametro="CORREO" data-parametro-href="mailto:|CORREO">{{ Session::get('PARAMETROS')['CORREO']}}</a> <br>
                                <i class="si si-call-end"></i> <a href="tel:{{Session::get('PARAMETROS')['TELEFONO']}}" data-parametro="TELEFONO" data-parametro-href="tel:|TELEFONO">{{Session::get('PARAMETROS')['TELEFONO']}}</a>
                            </address>
                        </div>
                        <!-- END Company Info -->
                    </div>
                    <!-- END Invoice Info -->
                    <!-- Table -->
                    <div class="table-responsive push-50">
                        <table class="table table-borderless table-condensed">
                            <thead>
                                <tr class="info">
                                    <th colspan="2" class="text-center">
                                        Información del Estudiante
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Avatar</td>
                                    <td style="width: 75%;" class="text-left">
                                        <div class="col-sm-4 col-md-4 col-lg-4">
                                            <div class="row items-push js-gallery" id="avatar-student">
                                                <div class="col-sm-12 col-md-12 col-lg-12 animated fadeIn">
                                                    <a class="img-link img-thumb" href="" id="ficha-inscripcion-student-avatar-link">
                                                        <img class="img-avatar img-avatar128" id="ficha-inscripcion-student-avatar">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Identificación</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-identification"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Estudiante</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-name"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Dirección</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-address"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Correo electronico</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-email"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Teléfonos</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-phones"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Fecha de Nacimiento</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-born"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Edad</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-age"></span></td>
                                </tr>
                                <tr class="info">
                                    <th colspan="2" class="text-center">
                                        Información de la Inscripción
                                    </th>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Carrera</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-carer"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Grado</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-level"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Sección</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-section"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Jornada</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-working"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">No. Recibo de Inscripción</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-number"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Monto de Inscripción</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-mount"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Monto de Mensualidad</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-ppm"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Fecha de Inscripción</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-created"></span></td>
                                </tr>
                                <tr class="info">
                                    <th colspan="2" class="text-center">
                                        Información de los encargados
                                    </th>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Nombre de la madre</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-mother"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Nombre del padre</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-father"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Nombre del encargado</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-manager"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Dirección del encargado</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-manager-address"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Teléfonos del encargado</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-manager-phones"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Parentesco</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-manager-relationship"></span></td>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Correo del encargado</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-manager-email"></span></td>
                                </tr>
                                <tr class="info">
                                    <th colspan="2" class="text-center">
                                        Información del registro
                                    </th>
                                </tr>
                                <tr>
                                    <td class="text-right" style="width: 25%;">Inscribió</td>
                                    <td style="width: 75%;" class="font-w600 text-left"><span id="ficha-inscripcion-student-employee-register"></span></td>
                                </tr>
                            </tbody>
                        </table>                            
                    </div>
                    <!-- END Table -->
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
                    <!-- Footer -->
                    <hr>
                    <p class="text-muted text-center"><small>Muchas gracias por formar parte de nosotros. ¡Esperamos trabajar con usted nuevamente!</small></p>
                    <!-- END Footer -->
                </div>
              </div>
        </div>
    </div>
</div>