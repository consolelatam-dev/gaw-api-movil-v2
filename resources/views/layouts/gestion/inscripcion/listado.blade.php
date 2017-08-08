<style type="text/css">
.dataTable input {
    max-width: 100px;
}
#contenido-estudiantes-cargados{
          overflow-y: scroll;
          height: 400px;
}
</style>
<div class="block-content" id="content-listado"  hidden>
    <div class="row items-push hidden-print"> 
         <div class="form-group col-sm-12 col-md-6 col-lg-2">
                <button class="btn btn btn-success btn-content-listado" type="button"><i class="fa fa-list-ul"> Estudiantes</i></button>    
         </div>
         <div class=" col-sm-12 col-md-6 col-lg-10 alert alert-info">
            <strong>Hola <em>{{ Auth::user()->nombrecompleto}}</em> </strong><p> El administrador de estudiantes  sufrio algunas modificaciones , PARA MEJORA DEL USUARIO. Por lo que sus busquedas seran mas rapidas. ¡ :) GRACIAS !</p>
         </div>
    </div>
    <div class="row items-push">
        <form action="base_forms_elements.html" method="post"  id="form-busqueda-estudiante">
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="css-input css-radio css-radio-success push-10-r">
                                <input type="radio" name="tipobusqueda" checked="" value="1"><span></span> Estudiante
                            </label>
                            <label class="css-input css-radio css-radio-success push-10-r">
                                <input type="radio" name="tipobusqueda" value="2"><span></span> Carnet
                            </label>
                            <div class="input-group input-group-lg has-success">
                                <input class="form-control" type="text" name="busqueda" placeholder="Buscar estudiante" id="input-buscar-estudiante">
                                <span class="input-group-btn">
                                    <button class="btn btn-success" type="submit"><i class="fa fa-search"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
                <div class="block-content" id="container">
                        <table class="table table-hover table-borderless">
                            <thead>
                                <tr>
                                    <th style="width:5%;" class="text-center hidden-xs">#</th>
                                    <th style="width:10%;" class="hidden-xs">Carnet</th>
                                    <th style="width:20%;" class="hidden-xs">Estudiante</th>
                                    <th style="width:20%;" class="hidden-xs">Grado</th>
                                    <!--<th style="width:10%;" class="hidden-xs">Encargado</th>
                                    <th style="width:10%" class="hidden-xs" class="hidden-xs">Inscribio</th>
                                    -->
                                    <th style="width:5%" class="hidden-xs" class="hidden-xs">becado</th>
                                    <th style="width:7%" class="hidden-xs" class="hidden-xs">Estado</th>
                                    <th style="width:20%;" class="hidden-xs">Acción</th>
                                </tr>
                            </thead>
                        </table>
                        <div id="contenido-estudiantes-cargados">
                            <table class="table table-hover table-borderless" id="listado-inscripciones-table"  width="100%">
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>
                </div>
    </div>
    <!--<table class="table table-bordered table-striped  display responsive dataTable" width="100%" id="listado-inscripciones-table">
        <thead>
            <tr>
                <th class="text-center hidden-xs">#</th>
                <th class="hidden-xs" o>Carnet</th>
                <th class="hidden-xs">Estudiante</th >
                <th class="hidden-xs">Grado</th>
                <th class="hidden-xs">Encargado</th>
                <th class="hidden-xs">Inscribio</th>
                <th class="hidden-xs">becado</th>
                <th class="hidden-xs">Estado</th>
                <th class="text-center hidden-xs">Acciones</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </tfoot>
    </table>-->
</div>
@include('layouts.gestion.inscripcion.listado.addcargoaestudiante')
@include('layouts.gestion.inscripcion.listado.editcargoaestudiante')
@include('layouts.gestion.inscripcion.listado.editinscripcionestudiante')