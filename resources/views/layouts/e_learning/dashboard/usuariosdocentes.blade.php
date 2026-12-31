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
<div class="content content-bordered" id="maestro-contenedor-pantallas">
    <div class="block">        
        <div class="ocultar-pantalla" id="contenido-maestro-tareas">
            @include('layouts/e_learning/dashboard/tareas_del_docente')
        </div>

        <div class="ocultar-pantalla" id="contenido-maestro-detalle-tarea">
            @include('layouts/e_learning/dashboard/una_tarea_del_docente')
        </div>
    </div>
</div>

@include('layouts/e_learning/dashboard/modal_tema')
@include('layouts/e_learning/dashboard/modal_tarea')
@include('layouts/e_learning/dashboard/modal_asignar_tarea')
<script type="text/javascript" src="{{asset('app/js/e_learning/errores-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/comentarios-de-tarea.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/no-perder-lo-escrito.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/tareas-del-docente.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/tarea-del-docente.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/ventanas-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosdocentes.js')}}?version={{ config('version.numero') }}"></script>
