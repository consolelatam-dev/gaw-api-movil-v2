<button type="button" class="btn-contactos" id="contenido-maestro-boton-contactos">
    <span class="glyphicon glyphicon-comment"></span>
</button>

<div class="content content-bordered" id="maestro-contenedor-pantallas">
    <div class="block">        
        <!-- Grados -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-grados" style="padding-bottom: 20px;">
            <div class="block-header">
                <h3 class="text-center">Grados</h3>
            </div>
            <div class="row" id="listado-maestro-grados"></div>
        </div>

        <!-- Cursos -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-cursos" style="padding-bottom: 20px;">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <h3 class="text-center">Cursos</h3>
                </div>
            </div>
            <div class="row" id="listado-maestro-cursos"></div>
        </div>

        <!-- Unidades -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-unidades" style="padding-bottom: 20px;">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <h3 class="text-center">Unidades</h3>
                </div>
            </div>
            <div class="row" id="listado-maestro-unidades"></div>
        </div>

        <!-- Temas -->
        <div class="block block-content ocultar-pantalla" id="contenido-maestro-temas" style="padding-bottom: 20px;" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <h3 class="text-center">Temas</h3>
                </div>
                <div class="block-header">
                    <button id="contenido-maestro-temas-abrir-modal-nuevo-tema" type="button" class="btn btn-success" aria-label="Left Align">
                        <span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span>
                        Nuevo Tema
                    </button>
                </div>
            </div>
            <div class="row" id="listado-maestro-temas"></div>
        </div>

        <!-- Tareas -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-tareas" style="padding-bottom: 20px;" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <h3 class="text-center">Tareas</h3>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <button id="contenido-maestro-tareas-abrir-modal-nueva-tarea" type="button" class="btn btn-success" aria-label="Left Align">
                        <span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span>
                        Nueva tarea
                    </button>
                </div>
            </div>
            <div class="row">
                <div class="block-content list-group" id="listado-maestro-tareas"></div>
            </div>
        </div>

        <!-- Detalle tarea -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-detalle-tarea">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <h3 class="text-center">Detalle de la tarea</h3>
                </div>
                <div class="block-header">
                    <div class="dropdown">
                        <button class="btn btn-default" id="dLabel" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-ellipsis-v fa-lg"></i>
                        </button>
                        <ul class="dropdown-menu" id="contenido-maestro-detalle-tarea-menu" aria-labelledby="dLabel"></ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div id="contenido-maestro-pestanas">
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active col-xs-6">
                            <a href="#contenido-maestro-pestana-detalle-tarea" aria-controls="contenido-maestro-pestana-detalle-tarea" role="tab" data-toggle="tab"><i class="fa fa-archive" aria-hidden="true"></i> Tarea</a>
                        </li>
                        <li role="presentation" class="col-xs-6">
                            <a href="#contenido-maestro-pestana-comentarios-tarea" aria-controls="contenido-maestro-pestana-comentarios-tarea" role="tab" data-toggle="tab"><i class="fa fa-comments" aria-hidden="true"></i> Comentarios</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active block block-content" id="contenido-maestro-pestana-detalle-tarea">
                            <div id="contenido-maestro-detalle-tarea-seccion-titulo">
                                <h4></h4>
                            </div>
                            <div style="height: 1px; background-color: #ddd; margin: 10px 0;"></div>
                            <div id="contenido-maestro-detalle-tarea-seccion-fechas">
                                <h5>Disponible desde</h5>
                                <p id="contenido-maestro-disponible-desde"></p>
                                <h5>Disponible hasta</h5>
                                <p id="contenido-maestro-disponible-hasta"></p>
                            </div>
                            <div style="height: 1px; background-color: #ddd; margin: 10px 0;"></div>
                            <div id="contenido-maestro-detalle-tarea-seccion-descripcion">
                                <h5>Descripción</h5>
                                <p style="white-space: pre-line;"></p>
                            </div>
                            <div style="height: 1px; background-color: #ddd; margin: 10px 0;"></div>
                            <div id="contenido-maestro-detalle-tarea-seccion-valor">
                                <h5>Valor</h5>
                                <p></p>
                            </div>
                            <div id="contenido-maestro-detalle-tarea-contenedor-boton"></div>
                        </div>
                        <div role="tabpanel" class="tab-pane block block-content" id="contenido-maestro-pestana-comentarios-tarea" style="height: 530px; margin-bottom: 0;">
                            <div id="contenido-maestro-seccion-listado-comentarios-tarea" style="height: 90%; overflow-y: auto;"></div>
                            <div id="contenido-maestro-seccion-envio-comentario" style="height: 10%; margin-top: 10px;">
                                <div class="input-group">
                                    <input id="contenido-maestro-cuadro-texto-envio-comentario" type="text" class="form-control" placeholder="Comentario">
                                    <span class="input-group-btn">
                                        <button id="contenido-maestro-boton-enviar-comentario" class="btn btn-default" type="button">Enviar</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Listado de tareas entregadas -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-tareas-entregadas">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header col-xs-11">
                    <h3 class="text-center">Tareas entregadas</h3>
                </div>
            </div>
            <div class="row">
                <div class="block-content" id="listado-maestro-tareas-entregadas"></div>
            </div>
        </div>

        <!-- Tarea entregada por alumno -->
        <div class="block-content ocultar-pantalla" id="contenido-maestro-tarea-entregada">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header col-xs-11">
                    <h3 class="text-center">Revision</h3>
                </div>
            </div>
            <div class="row">
                <div id="seccion-detalles-tarea">
                    <div id="seccion-estudiante">
                        <div class="col-xs-1">
                            <i class="fa fa-user fa-lg" aria-hidden="true"></i>
                        </div>
                        <div class="col-xs-11">
                            <h5>Estudiante</h5>
                            <p id="seccion-estudiante-texto"></p>
                        </div>
                    </div>
                    <div id="seccion-tipo-archivo">
                        <div class="col-xs-1">
                            <i class="fa fa-file" aria-hidden="true"></i>
                        </div>
                        <div class="col-xs-11">
                            <h5>Tipo de archivo</h5>
                            <p id="seccion-tipo-archivo-texto"></p>
                        </div>
                    </div>
                    <div id="seccion-valor-tarea">
                        <div class="col-xs-1">
                            <i class="fa fa-slack"></i>
                        </div>
                        <div class="col-xs-11">
                            <h5>Valor de la tarea</h5>
                            <p id="seccion-valor-tarea-texto"></p>
                        </div>
                    </div>
                    <div id="seccion-entregado">
                        <div class="col-xs-1">
                            <i class="fa fa-calendar" aria-hidden="true"></i>
                        </div>
                        <div class="col-xs-11">
                            <h5>Entregado</h5>
                            <p id="seccion-entregado-texto"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="block block-content" id="seccion-descargar-archivo"></div>
            </div>
            <div class="row">
                <div id="seccion-calificacion" class="block block-content">
                    <h4 class="text-center">Calificación</h4>
                    <div id="tarea-entregada-contenedor-calificacion"></div>
                </div>
            </div>
        </div>
    </div>
</div>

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

@include('layouts/e_learning/dashboard/modal_nuevo_tema')
@include('layouts/e_learning/dashboard/modal_editar_tema')
@include('layouts/e_learning/dashboard/modal_nueva_tarea')
@include('layouts/e_learning/dashboard/modal_editar_tarea')
@include('layouts/e_learning/dashboard/modal_asignar_tarea')
@include('layouts/e_learning/dashboard/modal_subir_imagen')

<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosdocentes.js')}}"></script>
