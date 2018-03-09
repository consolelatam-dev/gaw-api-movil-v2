<style type="text/css">
    #contenido-overflow{
          overflow-y: scroll;
          height: 450px;
    }
    #contenido-overflow-cursos{
        overflow-y: scroll;
        height: 450px;
        overflow-x: hidden;
    }
</style>
<div class="content contet-bordered">
 <div class="block">
    <div class="block-content" id="content-inicio" hidden="">
     	<h3 class="text-center">Mi aula virtual</h3>
        <div class="row">
            <div class="col-xs-4 col-lg-4 col-md-4">
                <div class="block block-bordered">
                	<div class="block-header">
                      <div class="row">
                          <div class="col-sm-2">
                              <div class="block-title">CURSOS</div>
                          </div>
                          <div class="col-sm-9">
                            <div class="has-success">
                                <input type="text" name="" class="form-control" placeholder="Busque un curso...">
                            </div>  
                          </div>
                      </div>
                    </div>
                	<div class="block-content">              
                       <div id="contenido-overflow-cursos" >
                            <div class="btn-group-lg ">
                                <button class="btn btn-lg btn-default btn-curso" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                            </div>
                       </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-8 col-lg-8">
                <div class="block block-bordered">
                    <div class="block-header">
                        <h3 class="block-title">Cronograma de tareas</h3>
                    </div>
                    <div class="block-content">
                        <div class="row">
                            <div class="col-sm-12 col-lg-12 col-md-12">
                                <div id="contenido-overflow">
                                    <div class="js-calendar" ></div>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="block-content" id="content-tareas" hidden="">
        <div class="row">
            <div class="col-xs-4">
                <button class="btn btn-info" id="regreso-inicio"><i class="fa fa-list"></i> Inicio</button>
            </div>
        </div>
        <h2 class="text-center text-primary">Curso /<span class="label label-success">Fisica fundamental</span></h2><br>
        <div class="row">
            <div class="col-sm-12">
                <div class="block block-themed" id="block-unidad1">
                    <div class="block-header bg-success">
                        <ul class="block-options">
                            <li>
                                <button type="button" data-toggle="block-option"  data-action="content_toggle" onclick="App.blocks('#block-unidad1', 'content_toggle');"><i class="si si-arrow-up"></i></button>
                            </li>
                            <li>
                                <button type="button" data-toggle="block-option" data-action="fullscreen_toggle" onclick="App.blocks('#block-unidad1', 'fullscreen_toggle');"><i class="si si-size-fullscreen"></i></button>
                            </li>
                        </ul>
                        <h3 class="block-title">Unidad 1</h3>
                    </div>
                    <div class="block-content">
                       <div class="block" id="block-tema1">
                            <div class="block-header" style="border:1px solid #46c37b;">
                                <ul class="block-options">
                                    <li>
                                        <button type="button" data-toggle="block-option"  data-action="content_toggle" onclick="App.blocks('#block-tema1', 'content_toggle');"><i class="si si-arrow-up"></i></button>
                                    </li>
                                </ul>
                                <h3 class="block-title">Caida parabolica</h3>
                            </div>
                            <div class="block-content" >
                                <p class="text-justify">Centrados en el poder de la fisica, y otros elementos que se comunican como un espacio y espectros.</p>
                                <div class="panel-group">
                                    <div class="panel panel-info">
                                      <div class="panel-heading">
                                        <h4 class="panel-title">
                                          <a data-toggle="collapse" href="#collapse1" >Contenidos</a>
                                        </h4>
                                      </div>
                                      <div id="collapse1" class="panel-collapse collapse in">
                                        <div class="list-group">
                                            <li class="list-group-item"><a href="" class="text-success"><i class="fa fa-file-excel-o"></i> Tabla de conversiones</a> </li>
                                            <li class="list-group-item"><a href="" class="text-danger"><i class="fa fa-file-pdf-o"></i> Caida parabolica ejemplos practicos</a></li>
                                            <li class="list-group-item"><a href="" class="text-primary"><i class="fa fa-file-word-o"></i> Referencias de archivos</a></li>
                                            <li class="list-group-item"><a href="" class="text-warning"><i class="fa fa-file-powerpoint-o"></i> Presentación homologada</a></li>
                                        </div>
                                        <div class="panel-footer"></div>
                                      </div>
                                    </div>
                                </div>
                                <div class="panel-group">
                                    <div class="panel panel-info">
                                        <div class="panel-heading">
                                          <h4 class="panel-title">
                                              <a data-toggle="collapse" href="#tareas">Tareas y evaluaciones <span class="badge badge-success badge-new">5</span></a>
                                          </h4>
                                        </div>
                                        <div id="tareas" class="panel-collapse collapse in">
                                            <div class="list-group">
                                                <li class="list-group-item entrega_tarea"><a href="javascript:void();" class="text-success"><i class="glyphicon glyphicon-open-file"></i>10 ecuaciones </a></li>
                                                <li class="list-group-item entrega_tarea"><a href="javascript:void();" class="text-success"><i class=" glyphicon glyphicon-open-file"></i>ejercicio 10-100 libro sl </a></li>
                                                <li class="list-group-item entrega_tarea"><a href="javascript:void();" class="text-danger"><i class="fa fa-files-o"></i> Evalucación corta 1</a></li>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="block-content" id="content-subir-tareas" hidden="">
        <div class="row">
            <div class="col-xs-4">
                <button class="btn btn-info" id="regreso-curso"><i class="fa fa-list"></i> Curso</button>
            </div>
        </div>
        <h3 class="text-center text-primary">Tareas y evaluaciones / <label class="label label-success">10 ejercicios practicos</label></h3><br>
        <div class="row">
            <div class="col-sm-6 col-lg-6 col-md-6">
                <div class="block block-bordered block-themed">
                    <div class="block-header bg-info">
                        <h3 class="block-title text-center">Estado de la tarea</h3>
                    </div>
                    <div class="block-content">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td>Estado de la entrega</td>
                                        <td><button class="btn btn-default btn-info col-xs-12">Recibido por docente</button></td>
                                    </tr>
                                    <tr>
                                        <td>Estado de la calificación</td>
                                        <td><button class="btn btn-default btn-info col-xs-12">Calificado</button></td>
                                    </tr>
                                    <tr>
                                        <td>Fecha entrega</td>
                                        <td>Miercoles, 10 de enero 2017</td>
                                    </tr>
                                    <tr>
                                        <td>Tiempo restante</td>
                                        <td>Tiempo agotado</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-6 col-md-6">
                <div class="block block-bordered block-themed">
                    <div class="block-header bg-info">
                        <h3 class="block-title text-center">Entregar tarea</h3>
                    </div>
                    <div class="block-content">
                        <ul class="list-group">
                            <li class="list-group-item list-group-item-success list-group-item-heading text-center">Archivos Seleccionadas</li>
                            <li class="list-group-item" id="archivo-seleccionado-enviar">Ningún Archivo Cargado</li>
                                            
                        </ul>
                       <div class="btn-group btn-group-lg">
                            <input type="file" id="inputuploadfile"  style="display:none;">
                            <button class="btn btn-lg btn-warning" id="btn-subir-archivo" data-loading-text="Cargando archivo..">CARGAR <i class="si si-cloud-upload"></i></button>
                            <button class="btn btn-lg btn-success">ENVIAR <i class="fa fa-send"></i></button>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 </div>
</div>
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosestudiantesyencargados.js')}}"></script>