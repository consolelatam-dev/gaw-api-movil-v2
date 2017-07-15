<style type="text/css">
    #contenido-overflow{
          overflow-y: scroll;
          height: 400px;
    }
</style>

<div class="content bg-gray-lighter hidden-print">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Cobros por sms</small> <span class="badge badge-success ciclo_seleccionado"></span>
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Cobros sms </li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>

<div class="content">
    <div class="block block-themed" id="inscripcion-block">
        <div class="block-header bg-flat-dark hidden-print">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#inscripcion-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Cobros sms  <span class="badge badge-success ciclo_seleccionado">Ciclo por definir</span></h3>
        </div>
        <div class="block-content">
	        <div class="alert alert-info">
	        	<h4><strong>Información:</strong></h4><h5>Costo por sms *Q.0.90 c/u .</h5>
	        </div>
            <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                          <div class="col-md-12">
                           <div class="input-group-lg has-info">
                                <select class="form-control col-lg-12 col-sm-12 col-md-12" name="meslimite" id="meslimite" style="width:100%">
                                    <option>Seleccione un mes</option>
                                    <option value="1">Enero</option>
                                    <option value="2">Febrero</option>
                                    <option value="3">Marzo</option>
                                    <option value="4">Abril</option>
                                    <option value="5">Mayo</option>
                                    <option value="6">Junio</option>
                                    <option value="7">Julio</option>
                                    <option value="8">Agosto</option>
                                    <option value="9">Septiembre</option>
                                    <option value="10">Octubre</option>
                                    <option value="11">Noviembre</option>
                                    <option value="12">Diciembre</option>
                                </select>
                            </div>
                           </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="input-group input-group-lg has-info">
                                    <input class="form-control" type="text" readonly=""  placeholder="Buscar estudiante" id="input-buscar-estudiante">
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="submit" disabled=""><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="row">
                <div class="block-content" id="container">
                        <div class="row">
                            <div class="col-sm-4">
                            
                            </div>
                            <div class="col-sm-4"></div>

                            <div class="col-sm-4">
                                <h3 class="text-right" style="border-bottom: 4px solid black;">Total : <span id="total-monto-dinero-cobrar">Q.0</span> </h3>
                                <button class="btn btn-success  btn-lg col-lg-12" disabled="" data-loading-text="Enviando mensajes ..." id="boton-enviar-mensajes">Enviar <span id="cantidad-mensajes-enviar">0</span> SMS</button>
                            </div>
                        </div>
                        <table class="table table-hover table-borderless">
                            <thead>
                                <tr>
                                    <th style="width:5%;">#</th>
                                    <th style="width:20%;">Estudiante</th>
                                    <th style="width:20%;">Encargado</th>
                                    <th style="width:20%;">Teléfono encargado</th>
                                    <th style="width:10%;">Deuda</th>
                                    <th style="width:10%">
                                        <label class="css-input css-checkbox css-checkbox-info">
                                            <input type="checkbox"  disabled="" value="1" id="checkseleccionartodoslosdeudores"><span></span>
                                        </label>
                                    </th>
                                </tr>
                            </thead>
                        </table>
                        <div id="contenido-overflow">
                            <table class="table table-hover table-borderless" id="tabla-alumnos-cobros-sms"  width="100%">
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-add-edit-phone" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent remove-margin-b">
                <div class="block-header bg-danger">
                    <ul class="block-options">
                        <li>
                            <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                        </li>
                    </ul>
                    <h3 class="block-title text-center">Editar o agregar número de télefono</h3>
                </div>
                <div class="block-content">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-default" type="button" data-dismiss="modal">Cerrar</button>
                <button id="btn-eliminar" class="btn btn-sm btn-danger" type="submit" aria-hidden="true" form="form-add-edit-phone" ><i class="fa fa-check"></i> Eliminar</button>
            </div>
        </div>
    </div>
</div>
@include('layouts.encargados.edit')

<script src="{{ asset('app/js/gestion/cobrosmensajeria.js') }}"></script>