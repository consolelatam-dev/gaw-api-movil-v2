<div class="content contet-bordered">
 <div class="block">
    <div class="block-content" id="content-cursosycronogramas" hidden="">
     	<div class="block block-bordered">
          <div class="block-header">
              <h3 class="block-title text-center">Cursos y cronogramas</h3>
          </div>
          <div class="block-content">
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
                                <div class="btn-group-lg row">
                                    <button class="btn btn-lg col-xs-12 btn-default btn-curso" style="border: 1px dashed #46c37b;">
                                        Ciencias economicas
                                    </button><button class="btn col-xs-12 btn-lg btn-default btn-curso" style="border: 1px dashed #46c37b;">
                                        Matematicas
                                    </button>
                                </div>
                           </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-8 col-lg-8">
                    <div class="block block-bordered">
                        <div class="block-header">
                            <h3 class="block-title text-center">Cronograma de tareas a calificar</h3>
                        </div>
                        <div class="block-content">
                            <div class="row">
                                <div class="col-sm-12 col-lg-12 col-md-12">
                                    <div id="contenido-overflow">
                                        <div class="js-calendar"></div>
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
    <div class="block-content" id="content-programarunidades" hidden="">
    	<div class="block block-bordered">
            <div class="block-header">
                <h3 class="block-title text-center">Unidades</h3>
            </div>   
            <div class="block-content">
                <div class="row">
                    <div class="col-xs-12">
                      <div class="btn-group">               
                            <button class="btn btn-success">
                                <i class="fa fa-list"></i> Inicio
                            </button>
                      </div>
                    </div>
                </div>
                <div class="row">
                    <!--<div class="col-sm-4 col-lg-4 col-xs-4">
                        <a class="block block-rounded block-link-hover3 text-center" href="javascript:void(0)">
                            <div class="block-content block-content-full bg-success">
                                <div class="h1 font-w700 text-white"><span class="h2 text-white-op">Unidad 1</span></div>
                                <div class="h5 text-white-op text-uppercase push-5-t">Activo <i class="fa fa-check"></i></div>
                            </div>
                            <div class="block-content block-content-full block-content-mini">
                                <i class="fa fa-list text-success"></i> 5 temas
                            </div>
                        </a>
                    </div>-->

                    <div class="col-xs-12 col-lg-12 col-xs-12">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="has-success">       
                                    <select class="form-control">
                                        <option value="1">Unidad 1</option>
                                        <option value="2">Unidad 2</option>
                                        <option value="3">Unidad 3</option>
                                    </select>
                                </div>
                                <div class="input-group-addon">        
                                    <button class="btn btn-sm btn-success" id="btn-agregar-abrir-modal-add-unidad"><i class="fa fa-plus"></i></button id="boton-nueva-unidad">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col-xs-4">
                        <form class="js-form-add-event push-30" action="base_comp_calendar.html" method="post">
                            <div class="input-group">
                                <input class="js-add-event form-control" type="text" placeholder="Buscar tema..">
                                <div class="input-group-btn">
                                    <button class="btn btn-default" type="submit" id="btn-abrir-modal-add-tema"><i class="fa fa-plus"></i></button> 
                                </div>
                            </div>
                        </form>
                        <ul class="list list-events">
                            <li style="background-color: #fac5a5;">Conspiraciones</li>
                            <li style="background-color: #b5d0eb;">Relax</li>
                            <li style="background-color: #faeab9;">Gym</li>
                        </ul>
                    </div>
                    <div class="col-xs-8"> 
                        <div class="block block-bordered">
                            <div class="block-header">
                                <div class="block-title text-center">Conspiraciones</div>
                            </div>
                            <div class="block-body">
                                <ul class="nav nav-tabs  nav-tabs-alt" data-toggle="tabs" id="tab">
                                    <li class="">
                                        <a href="#tabs-contenido">Contenido</a>
                                    </li>
                                    <li class="">
                                        <a href="#tabs-tareas">Tareas</a>
                                    </li>
                                    <li class="active">
                                        <a href="#tabs-evaluaciones">Evaluaciones</a>
                                    </li>
                                </ul>
                                <div class="block-content tab-content">
                                    <div class="tab-pane" id="tabs-contenido">
                                        <textarea class="js-summernote">Escriba acá el contenido del tema</textarea>
                                    </div>
                                    <div class="tab-pane" id="tabs-tareas">
                                        <div class="row">
                                            <div class="col-xs-4">
                                                <button class="btn btn-sm btn-success"><i class="fa fa-plus"></i> </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Titulo</th>
                                                        <td>Descripción</td>
                                                        <td>Estado</td>
                                                        <td>Fecha/hora entrega</td>
                                                        <td>Acciones</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>¿Investigación sobre chemaltris?</td>
                                                        <td>Jóvenes buscar sobre el chemaltris..</td>
                                                        <td><label class="label label-success">Activa</label>
                                                        </td>
                                                        <td>Martes, 22 enero 2017</td>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            <button class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                                            <button class="btn btn-sm btn-success" title="Calificar tarea"><i class="fa fa-check"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>¿Qué es el HARP?</td>
                                                        <td>Para esta investigación necesito que reali..</td>
                                                        <td><label class="label label-info">Pendiente</label>
                                                        </td>
                                                        <td>Martes, 4 febrero 2017</td>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            <button class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                                            <button class="btn btn-sm btn-success" title="Calificar tarea"><i class="fa fa-check"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane active" id="tabs-evaluaciones">
                                        <div class="row">
                                            <div class="col-xs-4">
                                                <button class="btn btn-sm btn-success"><i class="fa fa-plus"></i> </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Titulo</th>
                                                        <td>Descripción</td>
                                                        <td>Puntuación</td>
                                                        <td>Preguntas</td>
                                                        <td>Fecha/hora entrega</td>
                                                        <td>Acciones</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>¿Investigación sobre chemaltris?</td>
                                                        <td>Jóvenes buscar sobre el chemaltris..</td>
                                                        <td>10 pts
                                                        </td>
                                                        <td><button class="btn btn-info">Preguntas 9</button></td>
                                                        <td>Martes, 22 enero 2017</td>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            <button class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                                            <button class="btn btn-sm btn-success" title="Calificar tarea"><i class="fa fa-check"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>    
                            </div>
                      </div>
                        <!--<form action="page_forms_editors.html" method="post" class="form-horizontal" onsubmit="return false;">
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <textarea class="js-summernote">Hello Summernote!</textarea>
                                    </div>
                                </div>
                        </form>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="block-content" id="content-temasytareas">
        <div class="block block-bordered block-themed" id="block-temasytareas">
            <div class="block-header bg-success">
                <ul class="block-options">
                    <li>
                        <button type="button" data-toggle="block-option"  data-action="content_toggle" onclick="App.blocks('#block-temasytareas', 'content_toggle');"><i class="si si-arrow-up"></i></button>
                    </li>
                    <li>
                        <button type="button" data-toggle="block-option" data-action="fullscreen_toggle" onclick="App.blocks('#block-temasytareas', 'fullscreen_toggle');"><i class="si si-size-fullscreen"></i></button>
                    </li>
                </ul>
                <h3 class="block-title text-center">Unidad 1</h3>
            </div>
            <div class="block block-content">
                <div class="row">
                    <div class="col-xs-4">
                        <form class="js-form-add-event push-30" action="base_comp_calendar.html" method="post">
                            <div class="input-group">
                                <input class="js-add-event form-control" type="text" placeholder="Buscar tema..">
                                <div class="input-group-btn">
                                    <button class="btn btn-default" type="submit" id="btn-abrir-modal-add-tema"><i class="fa fa-plus"></i></button> 
                                </div>
                            </div>
                        </form>
                        <ul class="list list-events">
                            <li style="background-color: #fac5a5;">Conspiraciones</li>
                            <li style="background-color: #b5d0eb;">Relax</li>
                            <li style="background-color: #faeab9;">Gym</li>
                        </ul>
                    </div>
                    <div class="col-xs-8"> 
                        <div class="block block-bordered">
                            <div class="block-header">
                                <div class="block-title text-center">Conspiraciones</div>
                            </div>
                            <div class="block-body">
                                <ul class="nav nav-tabs  nav-tabs-alt" data-toggle="tabs" id="tab">
                                    <li class="">
                                        <a href="#tabs-contenido">Contenido</a>
                                    </li>
                                    <li class="">
                                        <a href="#tabs-tareas">Tareas</a>
                                    </li>
                                    <li class="active">
                                        <a href="#tabs-evaluaciones">Evaluaciones</a>
                                    </li>
                                </ul>
                                <div class="block-content tab-content">
                                    <div class="tab-pane" id="tabs-contenido">
                                        <textarea class="js-summernote">Escriba acá el contenido del tema</textarea>
                                    </div>
                                    <div class="tab-pane" id="tabs-tareas">
                                        <div class="row">
                                            <div class="col-xs-4">
                                                <button class="btn btn-sm btn-success"><i class="fa fa-plus"></i> </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Titulo</th>
                                                        <td>Descripción</td>
                                                        <td>Estado</td>
                                                        <td>Fecha/hora entrega</td>
                                                        <td>Acciones</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>¿Investigación sobre chemaltris?</td>
                                                        <td>Jóvenes buscar sobre el chemaltris..</td>
                                                        <td><label class="label label-success">Activa</label>
                                                        </td>
                                                        <td>Martes, 22 enero 2017</td>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            <button class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                                            <button class="btn btn-sm btn-success" title="Calificar tarea"><i class="fa fa-check"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>¿Qué es el HARP?</td>
                                                        <td>Para esta investigación necesito que reali..</td>
                                                        <td><label class="label label-info">Pendiente</label>
                                                        </td>
                                                        <td>Martes, 4 febrero 2017</td>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            <button class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                                            <button class="btn btn-sm btn-success" title="Calificar tarea"><i class="fa fa-check"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane active" id="tabs-evaluaciones">
                                        <div class="row">
                                            <div class="col-xs-4">
                                                <button class="btn btn-sm btn-success"><i class="fa fa-plus"></i> </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Titulo</th>
                                                        <td>Descripción</td>
                                                        <td>Puntuación</td>
                                                        <td>Preguntas</td>
                                                        <td>Fecha/hora entrega</td>
                                                        <td>Acciones</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>¿Investigación sobre chemaltris?</td>
                                                        <td>Jóvenes buscar sobre el chemaltris..</td>
                                                        <td>10 pts
                                                        </td>
                                                        <td><button class="btn btn-info">Preguntas 9</button></td>
                                                        <td>Martes, 22 enero 2017</td>
                                                        <td>
                                                            <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                                            <button class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                                            <button class="btn btn-sm btn-success" title="Calificar tarea"><i class="fa fa-check"></i></button>
                                                        </td>
                                                    </tr>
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
        </div>
    </div>-->
 </div>
</div>
@include('layouts/e_learning/dashboard/modal_add_unidad')
@include('layouts/e_learning/dashboard/modal_add_tema')
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosdocentes.js')}}"></script>
