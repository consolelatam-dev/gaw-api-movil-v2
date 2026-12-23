<div class="content bg-image overflow-hidden" style="background-image: url('images/dashboard.jpg');">
    <div class="push-50-t push-15">
        <h1 class="h2 text-white animated zoomIn">Dashboard</h1>
        <h2 class="h5 text-white-op animated zoomIn">Bienvenido Docente {{Auth::user()->first_name}} {{ Auth::user()->last_name}} </h2>
    </div>
</div>
<div class="content">
    <div class="alert alert-danger" id="inicio-docente-error" role="alert" hidden>
        <span></span>
        <button type="button" class="btn btn-sm btn-default">Reintentar</button>
    </div>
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
                    <strong id="grados_asignados"></strong> Grados
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="fa fa-book fa-5x text-info"></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="cursos_asignados"></strong> Cursos
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="fa fa-users fa-5x text-warning"></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="estudiantes_asignados"></strong> Estudiantes
                </div>
            </a>
        </div>
        <div class="col-sm-12 col-md-4  col-lg-2">
            <a class="block block-link-hover2 text-center block-bordered" href="javascript:void(0)">
                <div class="block-content block-content-full border-b">
                    <i class="fa fa-clipboard fa-5x "></i>
                </div>
                <div class="block-content block-content-full block-content-mini bg-gray-lighter">
                    <strong id="faltas_creadas"></strong> Faltas
                </div>
            </a>
        </div>
    </div>

</div>

<script type="text/javascript" src="{{asset('app/js/e_learning/errores-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/dashboard/usuariosdocentescursos.js')}}?version={{ config('version.numero') }}"></script>
