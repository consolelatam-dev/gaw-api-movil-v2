<style type="text/css">
    fieldset { 
        border: 1px solid #ccc;
        padding: 10px;
    }

</style>


<div class="modal fade" id="modal-cerrarcajaporusuario" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-success">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Cierre de caja</h3>
                </div>
                <div class="block-content">
                    <div class="alert alert-success">
                        <strong><i class="fa fa-info"></i></strong><p>Se le generara una boleta para impresión de constancia de cierre de caja , si usted desea saber mas a detalle los pagos realizados , realice un reporte de recibos con las fechas que se le proporcionaran en la boleta.</p>
                    </div>  
                    <div id="contenido-ingreso-obseraciones">
                         <form class="js-validation-add form-horizontal push-10-t" id="form-cerrarcajaporusuario" role="form" name="form-cerrarcajaporusuario">
                            {{ csrf_field() }}
                            <div class="form-group">
                                <div class="col-xs-12">
                                    <div class="form-material form-material-success">
                                        <textarea class="form-control " name="observaciones_cerro" placeholder="Ingrese una observacion  para el cierre de caja."></textarea>
                                        <label for="montocerro">Observaciones</label>
                                    </div>
                                </div>
                            </div><div class="form-group">
                            <div class="col-xs-12">
                                <label class="css-input css-checkbox css-checkbox-success">
                                    <input type="checkbox" name="imprimirrecibos" value="1"><span></span> Imprimir Recibos
                                </label>  
                            </div>
                        </div>
                        </form>
                    </div>
                    <div id="contenido-boleta-sesion-caja" hidden="">
                        <div class="row">
                            <div class="col-sm-6">
                                <fieldset >
                                    <legend align="center"><span class="text-muted">Duración </span></legend>
                                    <h5>Abrio : <small id="fechaabrio"></small></h5><br>
                                    <h5>Cerro : <small id="fechacerro"></small></h5><br>
                                    
                                </fieldset>
                            </div>
                            <div class="col-sm-6">
                                <fieldset >
                                    <legend align="center"><span class="text-muted"> Movimientos </span></legend>
                                    <h5>Transacciones: <small id="cantidadtransacciones"></small></h5><br>
                                    <h5>Accesos: <small id="cantidadaccessos"></small></h5><br>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <fieldset >
                                    <legend align="center"><span class="text-muted"></span>Dinero</legend>
                                    <h5>Efectivo Abrio: <small id="efectivoabrio"></small></h5><br>
                                    <h5>Efectivo  Cerro: <small id="efectivocerro"></small></h5><br>
                                    <h5>Diferencia efectivo <small id="diferenciaefectivo"></small> </h5>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <fieldset >
                                    <legend align="center"><span class="text-muted"> Observaciones </span></legend>
                                    <h5>Abrio : <small id="observacionesabrio"></small></h5><br>
                                    <h5>Cerro: <small id="observacionescerro"></small></h5><br>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div id="footer-contenido-cerrarcaja">
                    <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cancelar</button>
                    <button id="btn-cerrarcajadeusuario" class="btn btn-sm btn-success" type="button" form="form-cerrarcajaporusuario"  data-loading-text="Cerrando caja.."  autocomplete="off"><i class="fa fa-check"></i> Cerrar Caja</button>    
                </div>
                <div id="footer-contenido-imprimir-boletacaja" hidden="">
                    <button id="btn-imprimir-boleta" class="btn btn-default"><i class="fa fa-print"></i>Imprimir Boleta</button>
                    <button class="btn btn-default" type="button"  id="btn-salir-boletacaja">Salir</button>
                </div>
            </div>
        </div>
    </div>
</div>