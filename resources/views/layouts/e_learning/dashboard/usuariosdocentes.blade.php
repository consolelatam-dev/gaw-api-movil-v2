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
                        <h3 class="block-title">Cronograma de tareas a calificar</h3>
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
    <div class="block-content" id="content-unidades">
    	<div class="block block-bordered">
            <div class="block-header">
                <h3 class="block-title text-center">Unidades</h3>
            </div>   
            <div class="block-content">
                <div class="row">
                    <div class="col-sm-4 col-lg-4 col-xs-4">
                        <a class="block block-rounded block-link-hover3 text-center" href="javascript:void(0)">
                            <div class="block-content block-content-full bg-success">
                                <div class="h1 font-w700 text-white"><span class="h2 text-white-op">Unidad 1</span></div>
                                <div class="h5 text-white-op text-uppercase push-5-t">Activo <i class="fa fa-check"></i></div>
                            </div>
                            <div class="block-content block-content-full block-content-mini">
                                <i class="fa fa-list text-success"></i> 5 temas
                            </div>
                        </a>
                    </div>
                    <div class="col-sm-4 col-lg-4 col-xs-4">
                        <a class="block block-rounded block-link-hover3 text-center" href="javascript:void(0)">
                            <div class="block-content block-content-full bg-success">
                                <div class="h1 font-w700 text-white"><span class="h2 text-white-op">Unidad 2</span></div>
                                <div class="h5 text-white-op text-uppercase push-5-t">Inactivo <i class="fa fa-check"></i></div>
                            </div>
                            <div class="block-content block-content-full block-content-mini">
                                <i class="fa fa-list text-success"></i> 0 temas
                            </div>
                        </a>
                    </div>
                    <div class="col-xs-2 col-lg-2 col-xs-4">
                        <button class="btn btn-lg btn-success" id="btn-agregar-abrir-modal-add-unidad"><i class="fa fa-plus"></i></button id="boton-nueva-unidad">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="block-content" id="content-temasytareas">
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
                    <div class="col-xs-8"> <form action="page_forms_editors.html" method="post" class="form-horizontal" onsubmit="return false;">
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <textarea class="js-summernote">Hello Summernote!</textarea>
                                    </div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
 </div>
</div>
@include('layouts/e_learning/dashboard/modal_add_unidad')
@include('layouts/e_learning/dashboard/modal_add_tema')
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosdocentes.js')}}"></script>
