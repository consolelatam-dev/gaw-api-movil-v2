<?php
$dias  = array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
$meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
?>

<div class="content contet-bordered">
 <div class="block">
     <div class="block-content">
        <div class="row">
            <div class="col-sm-12 col-lg-6 col-md-6" >
                <div class="block  block-bordered" >
                    <div class="block-header">
                        <h2 class="block-title text-center">Información Estudiante</h2>
                    </div>
                    <div class="block-content" id="contenido-informacion-alumno">
                        <div class="row">
                            <div class="col-sm-3 col-md-3 col-lg-3">
                                <img class="img-avatar img-avatar96"  src="{{ Auth::user()->path_profile }}">
                            </div>
                            <div class="col-sm-9 col-md-9 col-lg-9">
                                <h5><small>Nombre: </small>&nbsp;{{Auth::user()->nombre_completo}}</h5>
                                <h5><small>Edad: </small>&nbsp;{{Auth::user()->edad}} Años</h5>
                                <h5><small>Encargado: </small>&nbsp;{{ Auth::user()->manager() ? Auth::user()->manager()->nombre_completo : '' }} </h5>
                                <hr>
                                <h5><small>Grado: </small> <span id="informacion-alumno-grado"> </span></h5>
                                <h5><small>Carnet: </small> <span id="informacion-alumno-carnet"> </span></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-6 col-md-6" >
                <div class="block  block-bordered" >
                    <div class="block-header">
                        <h2 class="block-title text-center">Filtro</h2>
                    </div>
                    <div class="block-content" id="contenido-informacion-alumno">
                        <div class="h4 text-success text-center animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"> <?php echo " " . $dias[date('w')] . " " . date('d') . " de " . $meses[date('n') - 1]; ?></span></small></div>
                        <div class="row">
                            <div class="col-xs-6 col-sm-6">
                                <p>Ciclo</p>
                                <div class="form-material form-material-success">
                                    <select id="ciclo_id" class="form-control" style="width:100%;" name="ciclo_id" data-placeholder="Seleccione un ciclo">

                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-6">
                                <p>Fecha</p>
                                 <div class="form-material form-material-success">
                                    <input class="js-datepicker form-control" type="text" id="fecha_dashboard" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" readonly="">
                                </div>
                            </div>
                        </div>
                        <div class="row" id="mis-notas-semestres" hidden>
                            <div class="col-xs-12">
                                <label class="css-input css-radio css-radio-lg css-radio-primary push-10-r">
                                    <input type="radio" name="semestre" value="1" checked=""><span></span> I Semestre
                                </label>
                                <label class="css-input css-radio css-radio-lg css-radio-primary">
                                    <input type="radio" name="semestre" value="2"><span></span> II Semestre
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" id="contenido-asistencias" hidden="">
            <div class="block block-bordered">
              <div class="block-title">
                  <h4 class="text-center">Asistencias</h4>
              </div>
              <div class="block-content">
                <div class="row">
                    <div class="col-sm-6" id="asistencias-asistio">
                        <div class="alert alert-success">
                            <h1>Asistio  <i class="fa fa-check"></i><small><p id="hora-asistio">2017-15-23 8:23 am</p></small> </h1>
                        </div>
                    </div>
                    <div class="col-sm-6" id="asistencias-salio">
                        <div class="alert alert-warning">
                            <h1>Salío  <i class="fa fa-check"></i><small> <p id="hora-salio">2017-15-23 6:23 pm </p> </small> </h1>
                        </div>
                    </div>
                </div>
              </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="block block-bordered">
                    <ul class="nav nav-tabs nav-tabs-alt nav-justified" data-toggle="tabs" id="tab">
                        <li class="active">
                            <a href="#contenido-notas">Notas</a>
                        </li>
                        <li class="">
                            <a href="#contenido-solvencia">Solvencia</a>
                        </li>
                        <li class="">
                            <a href="#contenido-faltas">Faltas</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="contenido-notas">
                            <h3 class="text-center push-10-t push-10" id="mis-notas-titulo">Notas</h3>
                            <div class="alert alert-info mis-notas-aviso" role="status" hidden></div>
                            <div class="alert alert-danger mis-notas-error" role="alert" hidden>
                                <span></span>
                                <button type="button" class="btn btn-sm btn-default">Reintentar</button>
                            </div>
                            <div class="alert alert-warning" id="mis-notas-mensaje" role="status" hidden></div>
                            <div class="table-responsive" id="mis-notas-tabla" hidden>
                                <table class="table table-hover table-bordered">
                                    <thead></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane" id="contenido-solvencia">
                            <h3 class="text-center push-10-t push-10" id="mi-solvencia-titulo">Pagos</h3>
                            <div class="alert alert-info mis-notas-aviso" role="status" hidden></div>
                            <div class="alert alert-danger mis-notas-error" role="alert" hidden>
                                <span></span>
                                <button type="button" class="btn btn-sm btn-default">Reintentar</button>
                            </div>
                            <div class="block-content" id="mi-solvencia" hidden></div>
                        </div>
                        <div class="tab-pane" id="contenido-faltas">
                            <table class="table table-hover table-bordered" id="Table-faltas-alumnos">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="text-center"><h3>Faltas asignadas</h3> </th>
                                    </tr>
                                    <tr>
                                        <th>No.</th>
                                        <th>Descripción</th>
                                        <th>Resolución</th>
                                        <th>usuario registro</th>
                                        <th>usuario resolvió</th>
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
 </div>
</div>

<script type="text/javascript" src="{{asset('app/js/e_learning/errores-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/dashboard/notas-del-alumno.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/dashboard/usuariosestudiantes.js')}}?version={{ config('version.numero') }}"></script>