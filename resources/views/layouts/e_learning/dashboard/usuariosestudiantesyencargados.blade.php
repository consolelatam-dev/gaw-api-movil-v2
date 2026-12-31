<div class="content bg-gray-lighter">
    <div class="row items-push">
        <div class="col-sm-7">
            <h1 class="page-heading">Gestión <small>Tareas</small></h1>
        </div>
        <div class="col-sm-5 text-right hidden-xs">
            <ol class="breadcrumb push-10-t">
                <li>Tareas</li>
                <li><a class="link-effect" href="#/dashboard">Dashboard</a></li>
            </ol>
        </div>
    </div>
</div>
<div class="content content-bordered" id="estudiante-contenedor-pantallas">
    <div class="block">
        <div class="ocultar-pantalla" id="contenido-estudiante-tareas">
            @include('layouts/e_learning/dashboard/tareas_del_alumno')
        </div>

        <div class="ocultar-pantalla" id="contenido-estudiante-una-tarea">
            @include('layouts/e_learning/dashboard/una_tarea_del_alumno')
        </div>
    </div>
</div>

<script type="text/javascript" src="{{asset('app/js/e_learning/errores-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/comentarios-de-tarea.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/no-perder-lo-escrito.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/tareas-del-alumno.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/tarea-del-alumno.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosestudiantesyencargados.js')}}?version={{ config('version.numero') }}"></script>