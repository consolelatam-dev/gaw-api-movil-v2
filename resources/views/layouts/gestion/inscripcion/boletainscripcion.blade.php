
<div class="block-content" id="content-boletainscripcion" hidden>
    <div class="row items-push hidden-print"> 
	     <div class="form-group col-sm-12 col-md-6 col-lg-2">
	            <button class="btn btn btn-success btn-content-listado" type="button"><i class="fa fa-list-ul"> Listado</i></button>    
	     </div>
    </div>

    <div class="row items-push">
        <div class="block">
            <div class="block-header">
                <ul class="block-options">
                    <li>
                        <button type="button" id="boton-imprimir-boleta-inscripcion-primera"><i class="si si-printer"></i> Imprimir Boleta</button>
                    </li>
                </ul>
            </div>
            <div class="block-content block-content-narrow" id="contenido-imprimir-boleta-inscripcion-primera">
             
                <div class="h1 text-center push-30-t push-30 ">Inscripcion del ciclo escolar {{ session()->get('ciclo')->ciclo }}</div>
                <div class="row items-push-2x">
                    <div class="col-xs-6 col-sm-4 col-lg-4">
                       <p class="h4 font-w400 push-5">{{ Session::get('datosestablecimiento')['establecimiento']}}</p>
                        <address>
                            <i class="fa fa-map-marker"></i>
                            {{ Session::get('datosestablecimiento')['direccion']}}
                            <br>
                            <i class="si si-link"></i>
                            {{ Session::get('datosestablecimiento')['pagina']}}<br>
                            <i class="si si-envelope"></i>
                            {{ Session::get('datosestablecimiento')['correo']}}<br>
                            <i class="si si-call-end"></i>{{Session::get('datosestablecimiento')['telefono']}}
                        </address>
                   </div>
                   <div class="col-xs-6 col-sm-4 col-sm-offset-4 col-lg-3 col-lg-offset-5 text-right">
                       <p class="h4 font-w400 push-5" id="boleta-inscripcion-estudiante-primera-nombre"></p>
                       <br>
                       <span id="boleta-inscripcion-estudiante-primera-edad"></span> años. <i class="fa fa-child"></i>
                        <address>
                            <span id="boleta-inscripcion-estudiante-primera-direccion"></span> <i class="fa fa-map-marker"></i>
                            <br>
                            <span id="boleta-inscripcion-estudiante-primera-email"></span> <i class="si si-envelope"></i><br>
                            <span id="boleta-inscripcion-estudiante-primera-telefonos"></span> <i class="si si-call-end"></i>
                        </address>
                   </div>
                </div>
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
                                <th>Sección</th>
                                <th>Nivel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td id="boleta-inscripcion-grado-nombre">Primero</td>
                                <td id="boleta-inscripcion-grado-seccion">A</td>
                                <td id="boleta-inscripcion-grado-nivel">Matutina</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive push-50">
                    <table class="table table-bordered table-hover" id="tabla-boleta-inscripciones">
                        <thead>
                            <tr class="info">
                                <th colspan="3" class="text-center">Pagos</th>
                            </tr>
                            <tr class="info">
                                <th>#</th>
                                <th>Descripcion</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                  <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                             <ul class="list-unstyled" style="float:left;">
                                    <li>Atendido por <span id="boleta-inscripcion-usuario-primera-nombre" class="text-muted"></span></li>
                                    <li><span id="recibo-fecha" class="text-muted"><?php echo Date('Y-m-d H:i:s') ?> </span></li>
                             </ul>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <p style="float:right;""> Firma y Sello</p>
                        </div>
                  </div>
            </div>
        </div>
	</div>
</div>