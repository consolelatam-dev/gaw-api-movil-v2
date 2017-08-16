<div class="content">
    <div class="block block-themed" id="ciclos-block">
        <div class="block-header bg-flat-dark">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#ciclos-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title text-center">Caja</h3>
        </div>
        <div class="block-content">
                <div class="row">
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="block block-bordered" href="javascript:void(0);">
                            <div class="block-header">
                                <h2 class="block-title text-center">Información del usuario</h2>
                            </div>
                            <div class="block-content" id="contenido-infomracion-alumno">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12">
                                        <h4 id="informacion-alumno-nombrecompleto" class="text-center"></h4><br>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12">
                                      <center> 
                                        <img class="img-avatar img-avatar96"  id="informacion-alumno-foto" >
                                      </center>
                                    </div>
                                    <br>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-6 col-md-6">
                      <div class="block block-bordered">
                                <ul class="nav nav-tabs  nav-tabs-alt" data-toggle="tabs" id="tab">
                                    <li class="active">
                                    <a href="#btabs-static-home">Información Sesión</a>
                                    </li>
                                    <li class="">
                                        <a href="#btabs-static-profile">Configuración</a>
                                    </li>
                                </ul>
                                <div class="block-content tab-content">
                                    <div class="tab-pane active" id="btabs-static-home">
                                        <ul>
                                            <li>
                                                <h4 class="font-w300 push-10 lead">Total de accesos :<small id="informacion-sesion-totalaccessos"> 4</small></h4>
                                            </li>
                                            <li>
                                                <h4 class="font-w300 push-10 lead">Fecha/hora inicio de sesión : <small><time id="informacion-sesion-fechahorainiciosesion">8:45</time></small></h4>
                                            </li>
                                            <li>
                                                <h4 class="font-w300 push-10 lead">Número de transacciones : <small id="informacion-sesion-numerotransaccioens"> 8 </small></h4>
                                            </li>
                                            <li>
                                                 <h4 class="font-w300 push-10 lead">Efectivo total sesión : <small><label class="label label-info" id="informacion-sesion-efectivosesion"> Q . 8000</label></small></h4>
                                            </li>
                                        </ul>          
                                    </div>
                                    <div class="tab-pane" id="btabs-static-profile">
                                            <div class="row">
                                            @if(session()->get('cajero')->caja->sesion->estado == 2)
                                              <div class="col-sm-12"> 
                                                <label for="changestatus" class="h4 font-w300 ">Estado de la sesión  </label>
                                                <label class="css-input switch switch-success">
                                                        <input type="checkbox" checked="" id="hibernar"><span></span>
                                                </label>    
                                              </div>
                                              @endif
                                            </div>
                                            <div class="row">
                                                <br>
                                               <div class="col-xs-12">
                                                    <a href="javascript:void(0);" class="btn btn-info" data-toggle="modal" data-target="#modal-cambiar-clave">Cambiar clave de caja</a>
                                               </div>  
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <br>
                                                 <div class="col-sm-12">    
                                                    <button class="btn btn-success col-sm-12 col-lg-12 col-sm-12" id="boton-abrirmodalcerrarcaja"><i class="fa fa-send"></i>Cerrar Caja</button>
                                                 </div>  
                                            </div>
                                             
                                    </div>
                                </div>
                      </div>
                    </div>

                </div>
                <table class="js-table-sections table" id="tabla-recibos-usuario-sesion">
                        <thead>
                            <tr>
                                <th colspan="4" class="text-center">HISTORIAL DE PAGOS  CON LA CAJA ACTIVA </th>
                            </tr>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th colspan="2">numero de compra</th>
                                <th>Estudiante</th>
                                <th class="hidden-xs" style="width: 15%;">Fecha</th>
                            </tr>
                        </thead>
                </table>
        </div>
    </div>
</div>
@include('layouts.gestion.caja.cambiarclave')
@include('layouts.gestion.caja.cierrecaja')
<script type="text/javascript" src="{{asset('app/js/gestion/cajas.js')}}"></script>