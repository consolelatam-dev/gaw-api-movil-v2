<style type="text/css">
    #contenido-overflow{
          overflow-y: scroll;
          height: 400px;
    }
    #mensajesolvente{
         /*transform: rotate(-25deg);*/
         vertical-align: middle;
    }
    #area-imprimir-boleta{
        height: 200px;
    }
</style>

<?php
    use App\Ciclos;
    use Carbon\Carbon;

    $ciclos = Ciclos::all();
    if(!session()->has('ciclo'))
    {
        $ciclo = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
        Session::put('ciclo', $ciclo);
    }

    $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");

    $mes = $meses[date('n')-1];
?>



<div class="content bg-gray-lighter hidden-print">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Solvencia</small> <!--<span class="badge badge-success ciclo_seleccionado">{{ session()->get('ciclo')->ciclo }}</span>-->
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Solvencia </li>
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
            <h3 class="block-title">Solvencia <!-- <span class="badge badge-success ciclo_seleccionado">{{ session()->get('ciclo')->ciclo }}</span>--></h3>
        </div>
        <div class="block-content">

            <div class="block block-bordered">
                <div class="block-header">
                <form action="base_forms_elements.html" method="post"  id="form-busqueda-estudiante">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                              <div class="col-md-12">
                               <div class="input-group-lg has-success">
                                    <select class="form-control" name="messolvencia" id="messolvencia" style="width:100%">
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
                        <div class="col-sm-2">
                            <div class="form-group">
                              <div class="col-md-12">
                               <div class="input-group-lg has-success">
                                    <select class="form-control" name="idciclogrado" id="idciclogrado" style="width:100%">
                                    </select>
                                </div>
                               </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                              <div class="col-md-12">
                               <div class="input-group-lg has-success">
                                    <select class="form-control" name="idgrado" id="idgrado">
                                        <option value='0'>Todos</option>
                                    </select>
                                </div>
                               </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                    <div class="input-group input-group-lg has-success">
                                        <select class="form-control" id="filtrosolvencia">
                                            <option value="todos">Todos</option>
                                            <option value="solventes">Solventes</option>
                                            <option value="insolventes">Insolventes</option>
                                        </select>
                                        <span class="input-group-btn">
                                            <button id="boton-imprimir-solvencia-grado" class="btn btn-success" type="button">
                                                <i class="si si-printer"></i>
                                            </button>
                                        </span>
                                    </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                    <div class="input-group input-group-lg has-success">
                                        <input class="form-control" type="text"  placeholder="Buscar estudiante" id="input-buscar-estudiante">
                                        <span class="input-group-btn">
                                            <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                                        </span>
                                    </div>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
                <div class="block-content" id="container">
                        <table class="table table-hover table-borderless">
                            <thead>
                                <tr>
                                    <th style="width:5%;">#</th>
                                    <th style="width:10%;">Carnet</th>
                                    <th style="width:20%;">Nombre</th>
                                    <th style="width:30%;">Grado</th>
                                    <th style="width:10%;">Esta solvente</th>
                                    <th style="width:50%;">Acción</th>
                                </tr>
                            </thead>
                        </table>
                        <div id="contenido-overflow">
                            <table class="table table-hover table-borderless" id="tabla-alumnos-solvencia"  width="100%">
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
            <div class="modal fade" id="modal-imprimir-boletasolvencia" role="dialog" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="block block-themed block-transparent remove-margin-b">
                            <div class="block-header  bg-success">
                                <ul class="block-options">
                                    <li>
                                        <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                                    </li>
                                </ul>
                                <h3 class="block-title text-center">Imprimir Boleta</h3>
                            </div>
                            <div class="block-content block-content-full block-content-narrow">
                              <div id="contenido-imprimir-boleta-solvencia">                          
                                    <div class="block block-bordered">
                                        <div class="block-header">
                                            <i class="fa fa-check fa@2x"></i>
                                            <span id="boleta-solvencia-mes"></span>
                                        </div>
                                        <div class="block-content" >
                                            <div class="row">
                                                <div class="col-sm-12 col-lg-12 col-md-12">
                                                    <h1 class="text-center"> S O L V E N T E</h1><br>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-6 col-lg-6 col-md-6">
                                                    

                                                    <ul class="list-unstyled" style="float:left;">
                                                        <li><p class="h5 font-w400 push-5" id="boleta-solvencia-nombre">César Poac Morales</p></li>
                                                        <li><p class="h5 font-w400 push-5" id="boleta-solvencia-grado"></p></li>
                                                        <li><i class="glyphicon glyphicon-barcode"></i>  <span id="boleta-solvencia-carnet">CC23ff</span></li>
                                                    </ul> 
                                                </div>
                                                <div class="col-sm-6 col-lg-6 col-md-6">
                                                     <ul class="list-unstyled" style="float:right;">
                                                        <li>Generado por <span id="boleta-inscripcion-usuario-nombre" class="text-muted">{{Auth::user()->first_name}}{{Auth::user()->last_name}}</span></li>
                                                        <li><span id="recibo-fecha" class="text-muted"><?php echo Date('Y-m-d H:i:s') ?> </span></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                              </div>                   
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-success" type="button" id="Boton-imprimir-boleta-solvencia">Imprimir</button>
                            </div>
                         </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modal-imprimir-mesespendientes" role="dialog" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="block block-themed block-transparent remove-margin-b">
                            <div class="block-header  bg-info">
                                <ul class="block-options">
                                    <li>
                                        <button data-dismiss="modal" type="button"><i class="si si-close"></i></button>
                                    </li>
                                </ul>
                                <h3 class="block-title text-center">Mensualidades pendientes</h3>
                            </div>
                            <div class="block-content block-content-full block-content-narrow" id="contenido-imprimir-boleta-mensualidades">
                                <div class="block block-bordered">
                                    <div class="block-header">                                
                                        <h3 class="text-center">Mensulidades</h3>
                                    </div>
                                    <div class="block-content" >
                                        <ul class="list-unstyled" id="mensualidadespagadasyporpagar">
                                        </ul>  
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-info" type="button" id="Boton-imprimir-boleta-mensualidades">Imprimir</button>
                            </div>
                         </div>
                    </div>
                </div>
            </div>
            <!--<div class="row">
                <div class="col-lg-12">
                    <form  class="form-horizontal"  id="form-busqueda-estudiante">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="input-group input-group-lg has-success">
                                    <input class="form-control" type="text" id="input-buscar-estudiante"  placeholder="Buscar estudiante">
                                    <span class="input-group-btn">
                                        <button class="btn btn-success" type="submit" ><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <table class="table table-hover table-borderless" id="tabla-alumnos-solvencia"  width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Carnet</th>
                                <th>Nombre</th>
                                <th>Grado</th>
                                <th class="hidden-xs" style="width: 15%;">Esta solvente</th>
                                <th class="text-center" style="width: 100px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                        </tbody>
                    </table>
                </div>
            </div>-->
        </div>    
    </div>  
</div>
<script src="{{ asset('app/js/gestion/solvencia.js') }}"></script>