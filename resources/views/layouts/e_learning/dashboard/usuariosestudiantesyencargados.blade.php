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
    <div class="block-content">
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
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
                                    Fisica fundamental <label class="label label-success">total tareas : 9</label>
                                </button>
                                <button class="btn btn-lg btn-default" style="border: 1px dashed #46c37b;">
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
 </div>
</div>
<script type="text/javascript" src="{{asset('app/js/e_learning/usuariosestudiantesyencargados.js')}}"></script>