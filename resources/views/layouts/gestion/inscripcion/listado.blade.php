<style type="text/css">
.dataTable input {
    max-width: 100px;
}
</style>
<div class="block-content" id="content-listado"  hidden>
    <div class="row items-push hidden-print"> 
         <div class="form-group col-sm-12 col-md-6 col-lg-2">
                <button class="btn btn btn-success btn-content-listado" type="button"><i class="fa fa-list-ul"> Estudiantes</i></button>    
         </div>
    </div>
    <table class="table table-bordered table-striped  display responsive dataTable" width="100%" id="listado-inscripciones-table">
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
    </table>
</div>
@include('layouts.gestion.inscripcion.listado.addcargoaestudiante')
@include('layouts.gestion.inscripcion.listado.editcargoaestudiante')
@include('layouts.gestion.inscripcion.listado.editinscripcionestudiante')