<style type="text/css">
        fieldset { 
        border: 1px solid #ccc;
        padding: 10px;
    }
    #map {
    width: 200px;
    height: 300px;
  }

</style>
    <div class="modal fade" id="modal-verinformacionsesioncaja" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="block block-themed block-transparent remove-margin-b">
                    <div class="block-header  bg-primary">
                        <ul class="block-options">
                            <li>
                                <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                            </li>
                        </ul>
                        <h5 class="block-title text-center">Información Caja</h5>
                    </div>
                    <div class="modal-body">
                        <!--<div id="map"></div>-->
                        <div class="block-content block-content-full block-content-narrow">
                            <div class="row">
                                <div class="col-sm-8 col-xs-8 col-lg-8">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <fieldset >
                                                <legend align="center"><span class="text-muted">Duración </span></legend>
                                                <h5>Abrio : <small id="fechaabrio"> 7/8/206</small></h5><br>
                                                <h5>Cerro : <small id="fechacerro"> 7/8/206</small></h5><br>
                                                
                                            </fieldset>
                                        </div>
                                        <div class="col-sm-6">
                                            <fieldset >
                                                <legend align="center"><span class="text-muted"> Movimientos </span></legend>
                                                <h5>Transacciones: <small id="cantidadtransacciones"> 6</small></h5><br>
                                                <h5>Accesos: <small id="cantidadaccessos">14</small></h5><br>
                                            </fieldset>
                                        </div>
                                    </div>
                                     <div class="row">
                                        <div class="col-sm-12">
                                            <fieldset >
                                                <legend align="center"><span class="text-muted"> Dinero </span></legend>
                                                <h5>Efectivo Abrio: <small id="efectivoabrio"> 0</small></h5><br>
                                                <h5>Efectivo  Cerro: <small id="efectivocerro">8,000</small></h5><br>
                                                <h5>Diferencia efectivo <small id="diferenciaefectivo">15.000</small> </h5>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <fieldset >
                                                <legend align="center"><span class="text-muted"> Observaciones </span></legend>
                                                <h5>Abrio : <small id="observacionesabrio"> Nada que hay muchas obsrvaciones</small></h5><br>
                                                <h5>Cerro: <small id="observacionescerro">simon al admin le valio 20</small></h5><br>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <br>
                                        <div class="col-sm-12">
                                            <h1 id="estadosesion"><label class="label label-success">Cierre</label></h1>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-xs-4 col-lg-4">
                                    <div class="row">
                                       <div class="col-sm-12"> 
                                            <fieldset >
                                                <legend align="center"><span class="text-muted"> Accesos </span></legend>
                                                <h5>IP Abrio: <small id="ipabrio"> 192.168.1.12</small></h5><br>
                                                <h5>IP cerro: <small id="ipcerro">163.32.4.5</small></h5><br>
                                                <h4 class="text-center">Geoposición caja</h4>
                                                <div id="map" >
                                                    
                                                </div>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="row">
                                <div class="col-sm-4">
                                    <fieldset >
                                        <legend align="center"><span class="text-muted">Duración </span></legend>
                                        <h5>Fecha abrio : <small id="fechaabrio"> 7/8/206</small></h5><br>
                                        <h5>Fecha Cerro : <small id="fechacerro"> 7/8/206</small></h5><br>
                                        
                                    </fieldset>
                                </div>
                                <div class="col-sm-4">
                                    <fieldset >
                                        <legend align="center"><span class="text-muted"> Movimientos </span></legend>
                                        <h5>Cantidad Transacciones: <small id="cantidadtransacciones"> 6</small></h5><br>
                                        <h5>Cantidad Accesos: <small id="cantidadaccessos">14</small></h5><br>
                                    </fieldset>
                                </div>

                                <div class="col-sm-4">
                                    <fieldset >
                                        <legend align="center"><span class="text-muted"> Accesos </span></legend>
                                        <h5>IP Abrio: <small id="ipabrio"> 192.168.1.12</small></h5><br>
                                        <h5>IP cerro: <small id="ipcerro">163.32.4.5</small></h5><br>
                                        <div id="mapaubicaciones" >
                                            
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <fieldset >
                                        <legend align="center"><span class="text-muted"> Dinero </span></legend>
                                        <h5>Efectivo Abrio: <small id="efectivoabrio"> 0</small></h5><br>
                                        <h5>Efectivo  Cerro: <small id="efectivocerro">8,000</small></h5><br>
                                        <h5>Diferencia efectivo <small id="diferenciaefectivo">15.000</small> </h5>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <fieldset >
                                        <legend align="center"><span class="text-muted"> Observaciones </span></legend>
                                        <h5>Abrio : <small id="observacionesabrio"> Nada que hay muchas obsrvaciones</small></h5><br>
                                        <h5>Cerro: <small id="observacionescerro">simon al admin le valio 20</small></h5><br>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row">
                                <br>
                                <div class="col-sm-12">
                                    <h1 id="estadosesion"><label class="label label-success">Cierre</label></h1>
                                </div>
                            </div>-->
                        </div>
                    </div>
                    <!---->                   
                    <div class="modal-footer">
                    </div>
                 </div>
            </div>
        </div>
    </div>
