<?php

$dias  = array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado");
$meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");

?>

<div class="content bg-image overflow-hidden" style="background-image: url('images/dashboard.jpg');">
    <div class="push-50-t push-15">
        <h1 class="h2 text-white animated zoomIn">Dashboard</h1>
        <h2 class="h5 text-white-op animated zoomIn">Bienvenido Docente {{Auth::user()->first_name}} {{ Auth::user()->last_name}} </h2>
    </div>
</div>
<div class="content bg-white border-b">
    <div class="row items-push text-uppercase">
        <div class="col-xs-6 col-sm-4">
            <div class="font-w700 text-gray-darker animated fadeIn">Notas</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"><?php echo " " . $dias[date('w')] . " " . date('d') . " de " . $meses[date('n') - 1]; ?></span></small></div>
            <h1 class="text-info" id="cobros">0</h1>
        </div>
        <div class="col-xs-6 col-sm-4">
            <div class="font-w700 text-gray-darker animated fadeIn">Inasistencias</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"><?php echo " " . $dias[date('w')] . " " . date('d') . " de " . $meses[date('n') - 1]; ?> </span></small></div>
            <h1 class="text-info" id="cobros">0</h1>
        </div>
        <div class="col-xs-6 col-sm-4">
            <div class="font-w700 text-gray-darker animated fadeIn">Cambiar Fecha</div>
            <div class="text-muted animated fadeIn"><small><i class="si si-calendar"></i><span class="fecha-consulta-reporte"> <?php echo " " . $dias[date('w')] . " " . date('d') . " de " . $meses[date('n') - 1]; ?></span></small></div>
            <div class="form-material form-material-success">
                <input class="js-datepicker form-control" type="text" id="fecha_dashboard" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" readonly="">
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="row">
        <div class="alert alert-danger">
            <h4 class="text-center">Ahora puedes dar nota de recuperación a los estudiantes que reprobaron un curso. Dirigete a grados y verifica la lista de cursos que tienes asignado.</h4>
        </div>
    </div>
    <div class="row">


        <div class="col-sm-6 col-lg-4 block block-link-hover2 text-center block-bordered" style="border : 2px dashed #46C37B;">

            <blockquote class="text-success">
            <h3 class="text-justify" id="frase-texto">
                La docencia es la única profesión que crea a todas las otras profesiones.
            </h3>

            </blockquote>
            <footer>
                <em id="frase-autor">Autor desconocido</em>
            </footer>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="si si-grid fa-5x text-success"></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="grados_asignados">0</strong> Grados
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="fa fa-book fa-5x text-info"></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="cursos_asignados">0</strong> Cursos
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="fa fa-users fa-5x text-warning"></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="estudiantes_asignados">0</strong> Estudiantes
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="fa fa-clipboard fa-5x "></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="faltas_creadas">0</strong> Faltas
                </div>
            </a>
        </div>
    </div>

</div>

<script type="text/javascript" src="{{asset('app/js/dashboard/usuariosdocentescursos.js')}}"></script>