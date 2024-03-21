<style type="text/css">
    /* estilos personalizados */
</style>

<button type="button" class="btn-contactos" id="contenido-estudiante-boton-contactos">
    <span class="glyphicon glyphicon-comment"></span>
</button>

<div class="content content-bordered" id="estudiante-contenedor-pantallas">
    <div class="block">
        <!-- Cursos -->
        <div class="block-content ocultar-pantalla" id="contenido-cursos" style="padding-bottom: 20px;" hidden="">
            <h3 class="text-center">Cursos</h3>
            <div class="row" id="listado-cursos"></div>
        </div>

        <!-- Unidades -->
        <div class="block-content ocultar-pantalla" id="contenido-unidades" style="padding-bottom: 20px;" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row" style="margin-top: 20px; margin-bottom: 20px;">
                <h3 class="text-center"><span id="etiqueta-nombre-curso"></span> / <span class="label label-info">Unidades</span></h3>
            </div>
            <div class="row">
                <div class="col-sm-12" id="listado-unidades"></div>
            </div>
        </div>
        
        <!-- Temas -->
        <div class="block-content ocultar-pantalla" id="contenido-temas" style="padding-bottom: 20px;" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row" style="margin-top: 20px; margin-bottom: 20px;">
                <h3 class="text-center"><span id="etiqueta-nombre-curso"></span> / <span id="etiqueta-nombre-unidad"></span> / <span class="label label-info">Temas</span></h3>
            </div>
            <div class="row" id="listado-temas"></div>
        </div>

        <!-- Tareas -->
        <div class="block-content ocultar-pantalla" id="contenido-tareas" style="padding-bottom: 20px;" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row" style="margin-top: 20px; margin-bottom: 20px;">
                <h3 class="text-center"><span id="etiqueta-nombre-curso"></span> / <span id="etiqueta-nombre-unidad"></span> / <span class="label label-info">Tareas</span></h3>
            </div>
            <div class="block-content list-group" id="listado-tareas"></div>
        </div>

        <!-- Detalle tarea -->
        <div class="block-content ocultar-pantalla" id="contenido-detalle-tarea" style="padding-bottom: 20px;" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
                </div>
            </div>
            <div class="row">
                <div class="block-header">
                    <h3 class="text-center"><span id="etiqueta-nombre-curso"></span> / <span id="etiqueta-nombre-unidad"></span> / <span class="label label-info">Detalle tarea</span></h3>
                </div>
            </div>
            <div class="row">
                <div id="contenido-pestanas">
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active col-xs-6">
                            <a href="#contenido-pestana-detalle-tarea" aria-controls="contenido-pestana-detalle-tarea" role="tab" data-toggle="tab"><i class="fa fa-archive" aria-hidden="true"></i> Tarea</a>
                        </li>
                        <li role="presentation" class="col-xs-6">
                            <a href="#contenido-pestana-comentarios-tarea" aria-controls="contenido-pestana-comentarios-tarea" role="tab" data-toggle="tab"><i class="fa fa-comments" aria-hidden="true"></i> Comentarios</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active block block-content" id="contenido-pestana-detalle-tarea">
                            <div id="detalle-tarea-seccion-titulo">
                                <h4></h4>
                            </div>
                            <div style="height: 1px; background-color: #ddd; margin: 10px 0;"></div>
                            <div id="detalle-tarea-seccion-fechas">
                                <h5>Disponible desde</h5>
                                <p id="disponible-desde"></p>
                                <h5>Disponible hasta</h5>
                                <p id="disponible-hasta"></p>
                            </div>
                            <div style="height: 1px; background-color: #ddd; margin: 10px 0;"></div>
                            <div id="detalle-tarea-seccion-descripcion">
                                <h5>Descripción</h5>
                                <p></p>
                            </div>
                            <div style="height: 1px; background-color: #ddd; margin: 10px 0;"></div>
                            <div id="detalle-tarea-seccion-valor">
                                <h5>Valor</h5>
                                <p></p>
                            </div>
                            <div id="detalle-tarea-contenedor-boton"></div>
                        </div>
                        <div role="tabpanel" class="tab-pane block block-content" id="contenido-pestana-comentarios-tarea" style="height: 530px; margin-bottom: 0;">
                            <div id="seccion-listado-comentarios-tarea" style="height: 90%; overflow-y: auto;"></div>
                            <div id="seccion-envio-comentario" style="height: 10%; margin-top: 10px;">
                                <div class="input-group">
                                    <input id="cuadro-texto-envio-comentario" type="text" class="form-control" placeholder="Comentario">
                                    <span class="input-group-btn">
                                        <button id="boton-enviar-comentario" class="btn btn-default" type="button">Enviar</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- subir tarea -->
        <div class="block-content ocultar-pantalla" id="contenido-subir-tareas" hidden="">
            <div class="row">
                <div class="col-xs-4">
                    <button class="btn btn-info" id="regreso-curso"><i class="fa fa-list"></i> Curso</button>
                </div>
            </div>
            <h3 class="text-center text-primary">Tareas / <label class="label label-info" id="subir-tareas-titulo-tarea"></label></h3><br>
            <div class="row">
                <div class="col-sm-6 col-lg-6 col-md-6">
                    <div class="block block-bordered block-themed">
                        <div class="block-header bg-info">
                            <h3 class="block-title text-center">Detalle de la tarea</h3>
                        </div>
                        <div class="block-content">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>Nombre</td>
                                            <td id="subir-tareas-nombre-tarea"></td>
                                        </tr>
                                        <tr>
                                            <td>Valor</td>
                                            <td id="subir-tareas-valor-tarea"></td>
                                        </tr>
                                        <tr>
                                            <td>Estado</td>
                                            <td><button class="btn btn-default btn-info col-xs-12" id="subir-tareas-estado-tarea"></button></td>
                                        </tr>
                                        <tr>
                                            <td>Calificación</td>
                                            <td><button class="btn btn-default btn-info col-xs-12" id="subir-tareas-calificacion"></button></td>
                                        </tr>
                                        <tr>
                                            <td>Fecha entrega</td>
                                            <td id="subir-tareas-fecha-entrega"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-6 col-md-6" id="subir-tarea-contenedor-tarea">
                    <div class="block block-bordered block-themed" id="subir-tarea-entregar-tarea">
                        <div class="block-header bg-info">
                            <h3 class="block-title text-center">Entregar tarea</h3>
                        </div>
                        <div class="block-content" style="padding-bottom: 20px;">
                            <ul class="list-group">
                                <li class="list-group-item list-group-item-success list-group-item-heading text-center">Archivo seleccionado</li>
                                <li class="list-group-item" id="archivo-seleccionado-enviar">Ningún Archivo Cargado</li> 
                            </ul>
                            <div class="btn-group btn-group-lg">
                                <input type="file" id="input-archivo"  style="display:none;">
                                <button class="btn btn-lg btn-warning" id="btn-cargar-archivo" data-loading-text="Cargando archivo..">CARGAR <i class="si si-cloud-upload"></i></button>
                                <button class="btn btn-lg btn-success" id="btn-enviar-archivo">ENVIAR <i class="fa fa-send"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="block block-bordered block-themed" id="subir-tarea-ver-tarea">
                        <div class="block-header bg-info">
                            <h3 class="block-title text-center">Ver tarea</h3>
                        </div>
                        <div class="block-content" style="padding-bottom: 20px;">
                            <a href="#" class="btn btn-lg btn-info center-block" id="btn-descargar-archivo" download>DESCARGAR <i class="fa fa-download"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<!-- Contactos -->
<div class="ocultar-pantalla" id="contenido-estudiante-vista-contactos">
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
                <ul class="list-group" id="estudiante-listado-contactos"></ul>
            </div>
        </div>
    </div>
</div>

<!-- Chat Personal -->
<div class="ocultar-pantalla" id="contenido-estudiante-vista-chat-personal">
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
                <strong class="block-title" id="estudiante-chat-nombre-contacto"></strong>
            </div>
            <div class="block-content estudiante-contenedor-listado-mensajes" id="estudiante-chat-listado-mensajes"></div>
            <div class="block-content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="input-group">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" id="estudiante-chat-boton-cargar-imagen">
                                    <span class="glyphicon glyphicon-picture"></span>
                                </button>
                                <input type="file" class="estudiante-input estudiante-campo-imagen-subida" name="estudiante-input-imagen-subida" id="estudiante-input-imagen-subida">
                            </span>
                            <input type="text" class="form-control" placeholder="Mensaje" id="estudiante-chat-input-mensaje">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" id="estudiante-chat-boton-enviar-mensaje">Enviar</button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="block-content"></div>
        </div>
    </div>
</div>

@include('layouts/e_learning/dashboard/modal_subir_imagen')

<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosestudiantesyencargados.js')}}"></script>