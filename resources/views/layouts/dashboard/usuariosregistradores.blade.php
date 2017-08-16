<?php

$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");


?>
<!-- Page Header -->
<div class="content bg-image overflow-hidden" style="background-image: url('images/dashboard.jpg');">
    <div class="push-50-t push-15">
        <h1 class="h2 text-white animated zoomIn">Dashboard</h1>
        <h2 class="h5 text-white-op animated zoomIn">Bienvenido Administrador de {{Session::get('datosestablecimiento')['nombre']}} </h2>
    </div>
</div>
<!-- END Page Header -->



<div class="content bg-white border-b">
    <div class="row items-push text-uppercase">
        <div class="col-xs-6 col-sm-3">
            <div class="font-w700 text-gray-darker animated fadeIn">Cobros</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"><?php echo " ".$dias[date('w')]." ".date('d')." de ".$meses[date('n')-1]; ?></span> </small></div>
            <h1 class="text-info" id="cobros">0</h1>
        </div>
        <div class="col-xs-6 col-sm-3">
            <div class="font-w700 text-gray-darker animated fadeIn">Total Cobros</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"> <?php echo " ".$dias[date('w')]." ".date('d')." de ".$meses[date('n')-1]; ?> </span></small></div>
            <h1 class="text-info" id="total_cobros">0</h1>
        </div>
        <div class="col-xs-6 col-sm-3">
            <div class="font-w700 text-gray-darker animated fadeIn">Asistencias</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"> <?php echo " ".$dias[date('w')]." ".date('d')." de ".$meses[date('n')-1]; ?></span> </small></div>
            <h1 class="text-info" id="asistencias">0</h1>
        </div>
        <!-- <div class="col-xs-6 col-sm-2">
            <div class="font-w700 text-gray-darker animated fadeIn">Reportes Disciplina</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i> <?php //echo " ".$dias[date('w')]." ".date('d')." de ".$meses[date('n')-1]; ?></small></div>
            <h1 class="text-info">0</h1>
        </div>
        <div class="col-xs-6 col-sm-2">
            <div class="font-w700 text-gray-darker animated fadeIn">Día</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i> <?php //echo " ".$dias[date('w')]." ".date('d')." de ".$meses[date('n')-1]; ?></small></div>
        </div> -->
        <div class="col-xs-6 col-sm-3">
            <div class="font-w700 text-gray-darker animated fadeIn">Cambiar Fecha</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"> <?php echo " ".$dias[date('w')]." ".date('d')." de ".$meses[date('n')-1]; ?></span></small></div>
            <div class="form-material form-material-success">
                <input class="js-datepicker form-control" type="text" id="fecha_dashboard" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" readonly="">
            </div>
        </div>
    </div>
</div>
<!-- END Stats -->

<!-- Page Content -->
<div class="content">
    <div class="row">
        <div class="col-sm-6 col-lg-4">
            <div class="block">
                <div class="block-header">
                    <h3 class="block-title text-center">Inscripciones</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-user-following fa-5x text-success"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="estudiantes_activos">0</strong> Estudiantes Activos
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-notebook fa-5x text-warning"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="estudiantes_baja">0</strong> Estudiantes de Baja
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-user-unfollow fa-5x text-danger"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="estudiantes_expulsados">0</strong> Estudiantes Expulsados
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
        <div class="col-sm-6 col-lg-4">
            <div class="block">
                <div class="block-header">
                    <h3 class="block-title text-center">Cajeros</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-users fa-5x text-modern"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="cajeros_alta">0</strong> Cajeros
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-users fa-5x text-success"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="cajeros_activos">6</strong> Cajas disponibles
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-hourglass fa-5x text-warning"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="cajeros_hibernando">0</strong> Cajas Hibernando
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                           <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                                <div class="block-content block-content-full border-b">
                                    <i class="si si-user-unfollow fa-5x text-danger"></i>
                                </div>
                                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                                    <strong id="cajeros_baja">0</strong> Cajeros de Baja
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
              <div class="block">
                <div class="block-header">
                    <h3 class="block-title text-center">Graficas</h3>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12 col-md-12">
                          <div class="block block-bordered">
                             <div class="block-header bg-flat">
                                <h3 class="block-title text-center text-white">Cobros Semanales</h3>
                             </div>
                             <div class="block-content">                             
                               <canvas id="graficaventassemana" width="100" height="200"></canvas>
                             </div>
                          </div> 
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-lg-12 col-md-12">
                          <div class="block block-bordered">
                             <div class="block-header bg-flat">
                                <h3 class="block-title text-center text-white">Cobros Mensuales</h3>
                             </div>
                             <div class="block-content">                             
                               <canvas id="graficaventasanuales" width="100" height="200"></canvas>
                             </div>
                          </div> 
                        </div>
                    </div>
                </div>
              </div>
        </div>
    </div>
    
</div>
<!-- END Page Content -->

<!-- Page JS Code -->

<script src="{{ asset('app/js/dashboard/usuariosregistradores.js') }}"></script>
            