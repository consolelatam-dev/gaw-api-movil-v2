<style type="text/css">
    #logo {
  text-align: center;
  margin-bottom: 10px;
}

#logo img {
  width: 120px;
  float:center;
}
#ContenidoTablasDePago{
  font-size: 125%;
}
#Contenido-impresion-boletapago{
    height: 600px;
  font-family: sans-serif;
}
</style>
<div class="block-content" id="content-boletapago" hidden>
    <!--<div class="row items-push hidden-print"> 
	     <div class="form-group col-sm-12 col-md-6 col-lg-2">
	            <button class="btn btn btn-success btn-content-listado" type="button"><i class="fa fa-list-ul"> Listado</i></button>    
	     </div>
    </div>-->

    <div class="content content-boxed">
       <div class="block">
            <div class="block-header">
                <ul class="block-options">
                    <li>
                        <button type="button" id="Boton-terminar-pago"><i class="si si-check"></i>Terminar Pago</button>
                    </li>
                    <li>
                        <button type="button" id="Boton-imprimir-boletapago"><i class="si si-printer"></i> Imprimir Recibo</button>
                    </li>
                </ul>
            </div>
            <div class="block-content block-content-narrow" id="Contenido-impresion-boletapago"  >
                @if(Session('encabezadosenreportes')['ver_encabezado'] == 1)
                  <div class="row">
                      <div class="col-sm-12 col-md-12 col-lg-12">
                          <strong><p>Recibo No. <span id="recibo-numero"></span></p></strong>
                      </div>
                  </div>
                  <div class="row">
                        <div class="col-xs-5 col-sm-5 col-lg-5">
                            <strong><p>{{ Session::get('datosestablecimiento')['establecimiento']}}</p>
                            </strong>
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
                        <div class="col-xs-3 col-sm-3 col-lg-3">
                            <div id="logo">
                                <img src="{{Session::get('datosestablecimiento')['logo']}}">
                              </div>
                        </div>
                        <div class="col-xs-4 col-sm-4  col-lg-4 text-justify">
                            <strong>Estudiante: </strong><span class="push-5" id="estudiante-nombre"></span>
                            <address>
                                <strong>No. Carnet: </strong><span id="estudiante-carnet"></span><br>
                                <strong>Grado: </strong><span  id="estudiante-grado"></span><br>
                                <strong>Telefono: </strong><span id="estudiante-telefono"></span>
                            </address>
                        </div>
                  </div>
                  <div class="row" id="ContenidoTablasDePago">
                      
                  </div>
                  <br>
                  <div style="position:static;">    
                        <div class="row">
                              <div class="col-sm-6 col-md-6 col-lg-6">
                                   <ul class="list-unstyled" style="float:left;">
                                          <li>Atendido por <span id="usuario-nombre-cajero" class="text-muted"></span></li>
                                          <li><span id="recibo-fecha" class="text-muted"></span></li>
                                   </ul>
                              </div>
                              <div class="col-sm-6 col-md-6 col-lg-6">
                                  <p style="float:right;"> Firma y Sello</p>
                              </div>
                        </div>
                  </div>
                @else
                <div>
                  <div class="row">
                      <div class="col-sm-2 col-md-2 col-lg-2">
                          <strong><p>Recibo No. <span id="recibo-numero"></span></p></strong>
                      </div>
                      <div class="col-sm-10 col-md-10 col-lg-10">
                        <strong>Estudiante: </strong><span id="estudiante-nombre"></span>,      
                        <strong>No. Carnet: </strong><span id="estudiante-carnet"></span>,
                        <strong>Grado: </strong><span  id="estudiante-grado"></span>,
                        <strong>Telefono: </strong><span id="estudiante-telefono"></span>
                      </div>
                  </div>
                  <div class="row" id="ContenidoTablasDePago">
                  </div>

                  <div style="position:static; margin-top: 50px" >    
                        <div class="row">
                              <div class="col-sm-6 col-md-6 col-lg-6">
                                   <ul class="list-unstyled" style="float:left;">
                                          <li>Atendido por <span id="usuario-nombre-cajero"></span></li>
                                          <li><span id="recibo-fecha"></span></li>
                                   </ul>
                              </div>
                              <div class="col-sm-6 col-md-6 col-lg-6">
                                  <p style="float:right;"> Firma y Sello</p>
                              </div>
                        </div>
                  </div>
                </div>
                @endif
            </div>      
        </div>
    </div>
</div>