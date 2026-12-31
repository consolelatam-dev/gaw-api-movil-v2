@unless (config('movil.chat'))
<button type="button" class="btn-contactos" id="contenido-maestro-boton-contactos">
    <span class="glyphicon glyphicon-comment"></span>
</button>
@endunless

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

@unless (config('movil.chat'))
<!-- Contactos -->
<div class="ocultar-pantalla" id="contenido-maestro-vista-contactos">
    <div class="content">
        <div class="row">
            <div class="col-xs-4">
                <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
            </div>
        </div>
    </div>
    <div class="content bg-gray-lighter">
        <div class="row">
            <div class="col-xs-12">
                <h1 class="page-heading text-center">Contactos</h1>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-bordered block-themed">
            <div class="block-header bg-flat-dark">
                <h2 class="block-title text-center">Listado de contactos</h2>
            </div>
            <div class="block-content">
                <input type="text" class="form-control" placeholder="Busque un contacto" id="buscar-contacto">
                <br>
                <ul class="list-group" id="maestro-listado-contactos"></ul>
            </div>
        </div>
    </div>
</div>

<!-- Chat Personal -->
<div class="ocultar-pantalla" id="contenido-maestro-vista-chat-personal">
    <div class="content">
        <div class="row">
            <div class="col-xs-4">
                <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-bordered block-themed">
            <div class="block-header bg-flat-dark">
                <strong class="block-title" id="maestro-chat-nombre-contacto"></strong>
            </div>
            <div class="block-content maestro-contenedor-listado-mensajes" id="maestro-chat-listado-mensajes"></div>
            <div class="block-content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="input-group">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" id="maestro-chat-boton-cargar-imagen">
                                    <span class="glyphicon glyphicon-picture"></span>
                                </button>
                                <input type="file" class="maestro-input maestro-campo-imagen-subida" name="maestro-input-imagen-subida" id="maestro-input-imagen-subida">
                            </span>
                            <input type="text" class="form-control" placeholder="Mensaje" id="maestro-chat-input-mensaje">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" id="maestro-chat-boton-enviar-mensaje">Enviar</button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="block-content"></div>
        </div>
    </div>
</div>
@endunless

@include('layouts/e_learning/dashboard/modal_tema')
@include('layouts/e_learning/dashboard/modal_tarea')
@include('layouts/e_learning/dashboard/modal_asignar_tarea')
@unless (config('movil.chat'))
@include('layouts/e_learning/dashboard/modal_subir_imagen')
@endunless

<script type="text/javascript" src="{{asset('app/js/e_learning/errores-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/comentarios-de-tarea.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/no-perder-lo-escrito.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/tareas-del-docente.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/tarea-del-docente.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/ventanas-de-tareas.js')}}?version={{ config('version.numero') }}"></script>
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosdocentes.js')}}?version={{ config('version.numero') }}"></script>
