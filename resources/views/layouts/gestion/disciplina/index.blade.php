<style type="text/css">
	#AppendImagenes,#DetalleSancionFotos{
            height: 200px;
            overflow-y: scroll;
	}
    .fieldsetparent { 
        border: 3px solid #ccc;
        padding: 10px;
    }

    .fieldsetsdentro{
        border: 1px solid #ccc;
        padding:  5px;
    }

    #sancionesdisponibles{
        height: 255px;
        overflow-y: scroll;
    }
    #sancionesasignadas{
        height: 220px;
        overflow-y: scroll;
    }

    /* En un teléfono, el alumno, la infracción y el botón tienen que entrar a lo ancho */
    @media (max-width: 767px) {
        #content-index table td, #content-index table th {
            padding: 8px 6px;
            overflow-wrap: anywhere;
        }
        #content-index table th { font-size: 11px; overflow-wrap: normal; }
        #content-index table h3 { margin: 0; font-size: 13px; }
        #content-index table h3 .label { display: inline-block; white-space: normal; overflow-wrap: normal; }
    }

</style>
<?php 
    use App\Ciclos;
    use Carbon\Carbon;
    $ciclos = Ciclos::all();
    if(!session()->has('ciclosesiondisciplina'))
    {
        $ciclo = Ciclos::where('ciclo', Carbon::now()->format('Y'))->firstOrFail();
        Session::put('ciclosesiondisciplina', $ciclo);
    }



?>

<div class="content bg-gray-lighter hidden-print">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">
                Gestión <small>Disciplina</small> 
            </h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Disciplina</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content">
    <div class="block block-themed" id="disciplina-block">
        <div class="block-header bg-flat-dark ">
            <ul class="block-options">
                <li>
                    <button type="button" onclick="App.blocks('#disciplina-block', 'fullscreen_toggle');" data-toggle="block-option" data-action="fullscreen_toggle"><i class="si si-size-fullscreen"></i></button>
                </li>
            </ul>
            <h3 class="block-title">Disciplina <span class="badge badge-success ciclo_seleccionado">{{ session()->get('ciclosesiondisciplina')->ciclo }}</span> </h3>
        </div>
        <div class="block-content" id="content-index" hidden="">
            <div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                    <button class="btn btn-md btn-success" type="button"  id="Boton-abrir-modal-crearfaltas"><i class="fa fa-plus"> Crear faltas</i></button>
                  </div>
                </div>
                <div class="form-group col-sm-12 col-md-6 col-lg-6">
                    <div class="form-material success-material">
                        <select class="form-control"  name="id_ciclo" id="id_ciclo" style="width: 100%;" data-placeholder="Seleccione un ciclo">   
                        </select>
                    </div>
                </div>
            </div>
            <ul class="nav nav-tabs nav-tabs-alt nav-justified" data-toggle="tabs" id="tab">
	            <li class="active">
	            	<a href="#sancionespendientes" data-action="sancionespendientes">Pendientes</a>
	            </li>
	            <li class="">
	            	<a href="#sancionesresueltas" data-action="sancionesresueltas">Resueltos</a>
	            </li>
                <li class="">
                    <a href="#sancionesanuladas" data-action="sancionesanuladas">Anuladas</a>
                </li>
        	</ul>
	        <div class=" tab-content">
	            <div class="tab-pane active" id="sancionespendientes" >
					<table class="table table-bordered table-striped display responsive table-hover" width="100%" id="sancionespendientes-table">
		                <thead>
		                    <tr>
		                        <th class="text-center hidden-xs">#</th>
		                        <th>Estudiante</th>
		                        <th class="hidden-xs">Usuario creo la falta</th>
		                        <th>Infracción</th>
		                        <th class="hidden-xs">Fecha</th>
		                        <th class="text-center">Acciones</th>
		                    </tr>
		                </thead>
		            </table>
	            </div>
	            <div class="tab-pane" id="sancionesresueltas"> 
	            	<table class="table table-bordered table-striped display responsive table-hover" width="100%" id="sancionesresueltas-table">
                        <thead>
                            <tr>
                                <th class="text-center hidden-xs">#</th>
                                <th>Estudiante</th>
                                <th class="hidden-xs">Usuario creo la falta</th>
                                <th>Infracción</th>
                                <th class="hidden-xs">Resolución</th>
                                <th class="hidden-xs">Usuario Resolvio</th>
                                <th class="hidden-xs">Fecha</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                    </table>
	            </div>
	            <div class="tab-pane" id="sancionesanuladas">
	            	<table class="table table-bordered table-striped display responsive table-hover" width="100%" id="sancionesanuladas-table">
                        <thead>
                            <tr>
                                <th class="text-center hidden-xs">#</th>
                                <th>Estudiante</th>
                                <th class="hidden-xs">Usuario creo la falta</th>
                                <th>Infracción</th>
                                <th class="hidden-xs">Resolución</th>
                                <th class="hidden-xs">Usuario Resolvio</th>
                                <th class="hidden-xs">Fecha</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                    </table>
	            </div>
	        </div>
        </div>
        <div class="block-content" id="content-asignarfalta" hidden="">
            <div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                    <button class="btn btn-md btn-info boton-regresar-index-faltas" type="button"><i class="fa fa-list-ul"> Faltas</i></button>
                  </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-sm-12 col-lg-6 col-md-6" >
                        <div class="block  block-bordered" >
                            <div class="block-header">
                                <h2 class="block-title text-center">Información personal estudiante</h2>
                            </div>
                            <div class="block-content" id="contenido-infomracion-alumno">
                                <div class="row">
                                  <div class="col-sm-6 col-lg-6 col-md-6">
                                    <p class="h4 font-w400 push-5"><span id="informacion-alumno-nombres">Rafael Landivar</span> </p>
                                    <address>
                                        <i class="fa fa-map-marker"></i><span id="informacion-alumno-direccion">>Avenida las flores</span><br>
                                        <i class="si si-call-end"></i><span id="informacion-alumno-telefono">54848424</span><br>
                                        <i class="si si-envelope"></i><span id="informacion-alumno-email">rafael@gmail.com</span><br>
                                    </address>
                                  </div>
                                  <div class="col-sm-6 col-lg-6 col-md-6" align="right">
                                    <p class="h4 font-w400 push-5"><span id="informacion-encargado-nombres">Florinda magledy</span></p>
                                    <address>
                                        <i class="fa fa-map-marker"></i><span id="informacion-encargado-direccion">Avenida las flores</span><br>
                                        <i class="si si-call-end"></i><span id="informacion-encargado-telefono">44548481</span><br>
                                        <i class="si si-envelope"></i><span id="informacion-encargado-email">florinda magledyl@gmail.com</span><br>
                                    </address>
                                  </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-6 col-md-6" >
                        <div class="block  block-bordered" >
                            <div class="block-header">
                                <h2 class="block-title text-center">Historial faltas del estudiante<label class="label label-success">{{ session()->get('ciclosesiondisciplina')->ciclo }}</label></h2>
                            </div>
                            <div class="block-content">

                                    <div class="panel panel-info">
                                        <div class="panel-heading">
                                            <h4 class="panel-title text-center">
                                                <a data-toggle="collapse" href="#panel-historialinscripciones">Faltas</a>
                                            </h4>
                                        </div>
                                        <div id="panel-historialinscripciones" class="panel-collapse collapse in">
                                            <table id="tabla-historial-faltas" class="table">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 50%;">Infracción</th>
                                                        <th style="width: 25%;">Resolución</th>
                                                        <th style="width: 20%;">Estado</th>
                                                        <th style="width: 5%;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-lg-12 col-md-12" >
                    <div class="block  block-bordered" >
                        <div class="block-header">
                            <h2 class="block-title text-center">Información Falta</h2>
                        </div>
                        <div class="block-content">
                          <div class="row">
                            <div class="col-sm-12 col-lg-6  col-md-6">
                                <fieldset>
                                    <legend class="text-center">Docente</legend>
                                    <p class="h4 font-w400 push-5"><i class="fa fa-user"></i><span id="informacion-falta-registro"> Monica Rodriguez</span></p><br>
                                </fieldset>
                                <fieldset>
                                    <legend class="text-center">Falta</legend>
                                    <p class="h4 font-w400 push-5" id="informacion-falta-descripcion">LLegar tomado a la clase , hacer relajos con sus compañeros, y un monton de cosas mas .</p>
                                </fieldset>
                                
                            </div>
                            <div class="col-sm-12 col-lg-6 col-md-6">
                                <fieldset>
                                    <legend class="text-center">Detalles</legend>
                                    <div class="row items-push js-gallery" id="DetalleSancionFotos">
                                         
                                    </div>
                                </fieldset>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-lg-12 col-md-12" >
                    <div class="block  block-bordered" >
                        <div class="block-header">
                            <h2 class="block-title text-center">Resolver falta</h2>
                        </div>
                        <div class="block-content">
                          <div class="js-wizard-simple block">
                                <!-- Step Tabs -->
                                <ul class="nav nav-tabs nav-justified">
                                    <li class="active">
                                        <a href="#pasounoseleccionartipodefalta" data-toggle="tab">Elija las faltas</a>
                                    </li>
                                    <li>
                                        <a href="#pasodosseleccionardetalles" data-toggle="tab">Especifique la resolución</a>
                                    </li>
                                </ul>
                                <form class="form-horizontal" id="form-resolver-falta" method="POST">
                                   
                                    <div class="block-content block-content-mini block-content-full border-b">
                                        <div class="wizard-progress progress progress-mini remove-margin-b">
                                            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 0"></div>
                                        </div>
                                    </div>
                                    <div class="block-content tab-content">
                                        <div class="tab-pane fade fade-up in push-30-t push-50 active" id="pasounoseleccionartipodefalta">
                                                <div class="row">
                                                    <div class="col-sm-12 col-md-6 col-lg-6 col-xs-6">
                                                        <div class="block block-bordered block-themed">
                                                            <div class="block-header bg-flat-light">
                                                                <h2 class="block-title text-center">Sanciones  displonibles</h2>
                                                            </div>
                                                            <div class="block-content">
                                                                <input type="text" class="form-control" placeholder="Busque una falta" id="busquedadesancionesdisponibles"><br>
                                                                <ul class="list-group" id="sancionesdisponibles" data-contenido="sancionesdisponibles">
                                                                    
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 col-md-6 col-lg-6 col-xs-6">
                                                        <div class="block block-bordered block-themed">
                                                            <div class="block-header bg-flat-light">
                                                                <h2 class="block-title text-center administrar-nombregrado">Sanciones asignadas</h2>
                                                            </div>
                                                            <div class="block-content">
                                                                 <input type="text" name="" class="form-control" placeholder="Busque una falta" id="busquedadesancionesasignadas"><br>
                                                                <ul class="list-group" id="sancionesasignadas" data-contenido="sancionesasignadas">
                                                                    
                                                                </ul>
                                                                <div id="contenidobotonparaasignarcursosalgrado" hidden="">
                                                                    <center><button class="btn btn-success" id="boton-guardarcursosdelgrado">Guardar<i class="fa fa-send"></i></button></center>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="tab-pane fade fade-up push-30-t push-50" id="pasodosseleccionardetalles">
                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-2">
                                                  <div class="form-material form-material-success">
                                                    <label for="resolucion">Resolución</label>
                                                    <textarea class="form-control" id="resolucion-crear" name="resolucion"  placeholder="Ingrese la resolución"></textarea>
                                                  </div>
                                                </div>                                                
                                            </div>
                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-2">
                                                        <label class="css-input css-checkbox css-checkbox-success">
                                                            <input type="checkbox" name="es_reincidente" id="es_reincidente-crear" value="1"><span></span> Es reincidente
                                                        </label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-2">
                                                  <div class="form-material form-material-success"> 
                                                    <label for="">Estado</label>
                                                    <select class="form-control" name="estado" id="estado-crear">
                                                        <option value="2">Resuelto</option>
                                                        <option value="3">Anulado</option>
                                                    </select>
                                                 </div>
                                                </div>                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="block-content block-content-mini block-content-full border-t">
                                        <div class="row">
                                            <div class="col-xs-6">
                                                <button class="wizard-prev btn btn-default" type="button"><i class="fa fa-arrow-left"></i> Anterior</button>
                                            </div>
                                            <div class="col-xs-6 text-right">
                                                <button class="wizard-next btn btn-default" type="button">Siguiente <i class="fa fa-arrow-right"></i></button>
                                                <button class="wizard-finish btn btn-success" type="button" id="boton-resolver-falta"><i class="fa fa-check"></i> Resolver falta</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END Steps Navigation -->
                                </form>
                                <!-- END Form -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="block-content" id="content-boletadedisciplina" hidden="">
            <div class="row items-push">
                <div class="form-group col-sm-12 col-md-3 col-lg-3">
                  <div class="btn-group"> 
                    <button class="btn btn-md btn-info boton-regresar-index-faltas" type="button"><i class="fa fa-list-ul"> Faltas</i></button>
                  </div>
                </div>
            </div>
            <div class="content content-boxed">
               <div class="block">
                    <div class="block-header">
                        <ul class="block-options">
                            <li>
                                <button type="button" id="Boton-imprimir-boletadisciplina"><i class="si si-printer"></i> Imprimir boleta</button>
                            </li>
                        </ul>
                        <hr>
                    </div>
                    <div class="block-content block-content-narrow" id="Contenido-impresion-boletadisciplina">
                        <div class="h1 text-center push-30-t push-30">Boleta de disciplina</div>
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
                                    <i class="si si-call-end"></i><a href="{{Session::get('datosestablecimiento')['telefono']}}">{{Session::get('datosestablecimiento')['telefono']}}</a>
                                </address>
                            </div>

                            <div class="col-xs-6 col-sm-4 col-sm-offset-4 col-lg-3 col-lg-offset-5 text-right">
                                <p class="h4 font-w400 push-5" id="boleta-disciplina-estudiante-nombre"></p>
                                <address>
                                    <i class="fa fa-map-marker"></i>
                                    <span id="boleta-disciplina-estudiante-direccion"></span>
                                    <br>
                                    <i class="si si-envelope"></i>
                                    <span id="boleta-disciplina-estudiante-email"></span><br>
                                    <i class="si si-call-end"></i>
                                    <span id="boleta-disciplina-estudiante-telefono"></span>
                                </address>
                            </div>
                        </div>
                        <div class="row">
                              <fieldset class="fieldsetparent">
                                  <legend class="text-center"><h3 class="font-w400 push-5">Reporte</h3></legend>
                                  <div class="row">
                                        <div class="col-sm-12 col-lg-6 col-md-6">
                                             <fieldset>
                                                <legend class="text-center">Descripción</legend>
                                                <blockquote class="blockquote">
                                                      <p class="text-justify"><small id="boleta-disciplina-informacionfalta-descripcion"></small></p>
                                                      <footer class="blockquote-footer">Reporto <cite title="Source Title" id="boleta-disciplina-informacionfalta-registro"></cite></footer>
                                                </blockquote>
                                             </fieldset>
                                             <fieldset>
                                                <legend class="text-center">Resolución</legend>
                                                <blockquote class="blockquote">
                                                      <p class="text-justify"><small id="boleta-disciplina-informacionfalta-resolucion"></small></p>
                                                      <footer class="blockquote-footer">comisión de disciplina <cite title="Source Title" id="boleta-disciplina-informacionfalta-resolvio"></cite></footer>
                                                </blockquote>
                                             </fieldset>
                                        </div>
                                        <div class="col-sm-12 col-lg-6 col-md-6">
                                            <fieldset>
                                                <legend class="text-center">Detalles</legend>
                                                <div id="boleta-disciplina-informacionfalta-detalles">
                                                </div>
                                            </fieldset>
                                        </div>
                                  </div>
                                  <div class="row">
                                    <div class="col-sm-12 col-md-12 col-lg-12">
                                        <ul class="list-unstyled" id="ListaEstadosYsiesreincidente"></ul>
                                    </div>
                                  </div>
                                  <div class="row">
                                        <table class="table" id="boleta-disciplina-informacionfalta-sanciones">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Infracción</th>
                                                    <th>Sanción</th>
                                                    <th>Nivel</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                  </div>
                              </fieldset>
                        </div>
                        <div class="row">
                            <br><br>
                            <div class="col-sm-12 col-lg-12 col-md-12">
                                <p class="h4 font-w400 push-5">Firmas : </p>
                            </div>
                        </div>      
                    </div>
            </div>
        </div>
    </div>  
</div>
@include('layouts.gestion.disciplina.addfalta')
@include('layouts.gestion.disciplina.informacionsancion')
<script src="{{ asset('app/js/gestion/crear-falta.js') }}"></script>
<script src="{{ asset('app/js/gestion/disciplina.index.js') }}"></script>